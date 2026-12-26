<?php
// Suivi des collègues côté serveur (AG-076, 05/12/2026).
//
// Avant : les fiches vivaient dans le localStorage de chaque navigateur (prototype). Maintenant : deux tables partagées
// par tous les conseillers (décision de l'utilisateur : chacun voit et modifie tout, comme les ateliers). Deux actions :
//   getCollegues    → { fiches, rattachements } au format du client (mêmes clés que le prototype) ;
//   ecrireCollegues → une liste d'opérations idempotentes (id fourni par le client, comme saveEntry) :
//       { op:'fiche', fiche:{id,nom,prenom,annee,fonction,service,site,cree} }          création ou remplacement
//       { op:'rattachement', r:{id,ficheId,atelierId,date,outils,nature,minutes,resolu,suite,suiteClose,autre,commentaire} }
//       { op:'supprimerFiche', id }   (avec ses passages)      { op:'retirer', id }   (un passage)
//   La réponse renvoie l'état complet après écriture : le client le prend comme référence. Refus par opération
//   (`refus`), jamais d'effet partiel silencieux : une opération refusée n'empêche pas les autres.
// Le journal ne reçoit que des nombres, jamais un nom (RGPD).

require_once __DIR__ . '/base.php';

const COLLEGUES_MOIS = 12;            // conservation (décision de l'utilisateur, 05/12/2026)
const COLLEGUES_CORBEILLE_JOURS = 30;   // comme la Corbeille des ateliers (CORBEILLE_JOURS)
const COLLEGUES_OPS_MAX = 500;
const COLLEGUES_NATURES = ['Prise en main', 'Dépannage', 'Accompagnement', 'Autre'];
const COLLEGUES_RESOLU = ['Sans objet', 'Oui', 'Partiellement', 'Non'];
const COLLEGUES_OUTILS = ['Mail pro', 'Extranet', 'Vote électronique', 'Intranet', 'Teams / visio', 'Agenda / calendrier', 'Entretiens professionnels', 'Session Windows', 'Autre'];

function collegues_schema(PDO $db): void
{
    static $ok = false;
    if ($ok) return;
    foreach (import_requetes_schema() as $sql) {
        if (str_contains($sql, 'EXISTS collegues')) $db->exec($sql);
    }
    // Colonnes ajoutées le 06/12/2026 (précision de « Autre », commentaire) : test d'existence par SHOW COLUMNS (SQL portable MariaDB/MySQL).
    foreach ([['collegues_passages', 'autre', 'VARCHAR(100) NOT NULL DEFAULT \'\''], ['collegues_passages', 'commentaire', 'VARCHAR(500) NOT NULL DEFAULT \'\''],
        ['collegues', 'naissance', 'VARCHAR(10) NOT NULL DEFAULT \'\'']] as [$table, $col, $def]) {
        try {
            if (!$db->query("SHOW COLUMNS FROM $table LIKE '$col'")->fetch()) $db->exec("ALTER TABLE $table ADD COLUMN $col $def");
        } catch (Throwable) {   // deux requêtes simultanées : la seconde trouve la colonne déjà ajoutée
        }
    }
    $ok = true;
}

// Même normalisation que normCollegue (utils.js) : sans accent ni casse, séparateurs réduits à une espace.
function collegues_norm(string $s): string
{
    $s = mb_strtolower($s);
    $s = strtr($s, ['à' => 'a', 'â' => 'a', 'ä' => 'a', 'á' => 'a', 'ã' => 'a', 'å' => 'a', 'ç' => 'c', 'é' => 'e', 'è' => 'e', 'ê' => 'e', 'ë' => 'e',
        'í' => 'i', 'ì' => 'i', 'î' => 'i', 'ï' => 'i', 'ñ' => 'n', 'ó' => 'o', 'ò' => 'o', 'ô' => 'o', 'ö' => 'o', 'õ' => 'o', 'ú' => 'u', 'ù' => 'u',
        'û' => 'u', 'ü' => 'u', 'ý' => 'y', 'ÿ' => 'y', 'œ' => 'oe', 'æ' => 'ae']);
    return trim((string) preg_replace('/[^a-z0-9]+/', ' ', $s));
}

function collegues_texte(mixed $v, int $max): string
{
    return mb_substr(trim((string) ($v ?? '')), 0, $max);
}

// Même règle que suiviMemeIdentite (utils.js) : mêmes nom et prénom, sauf deux dates de naissance connues et différentes ou, à défaut,
// deux années connues et différentes (AG-077).
function collegues_meme_identite(array $a, array $b): bool
{
    if (collegues_norm($a['nom']) !== collegues_norm($b['nom']) || collegues_norm($a['prenom']) !== collegues_norm($b['prenom'])) return false;
    $na = (string) ($a['naissance'] ?? ''); $nb = (string) ($b['naissance'] ?? '');
    if ($na !== '' && $nb !== '') return $na === $nb;
    $x = (string) ($a['annee'] ?? ''); $y = (string) ($b['annee'] ?? '');
    if ($x === '' && $na !== '') $x = substr($na, 0, 4);
    if ($y === '' && $nb !== '') $y = substr($nb, 0, 4);
    return !($x !== '' && $y !== '' && $x !== $y);
}

// Date de naissance facultative : '' ou AAAA-MM-JJ réelle, de 1940 à aujourd'hui.
function collegues_naissance_valide(string $n): bool
{
    if ($n === '') return true;
    if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $n, $m)) return false;
    return checkdate((int) $m[2], (int) $m[3], (int) $m[1]) && (int) $m[1] >= 1940 && $n <= date('Y-m-d');
}

// Date civile AAAA-MM-JJ réelle (le 31 février n'existe pas). Une seule règle pour passage, création de fiche et restauration.
function collegues_date_reelle(string $d): bool
{
    return (bool) preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $d, $m) && checkdate((int) $m[2], (int) $m[3], (int) $m[1]);
}

function collegues_lire(PDO $db): array
{
    $fiches = [];
    foreach ($db->query('SELECT id, nom, prenom, annee, naissance, fonction, service, site, cree FROM collegues ORDER BY nom, prenom, id') as $f) {
        $fiches[] = ['id' => $f['id'], 'nom' => $f['nom'], 'prenom' => $f['prenom'], 'annee' => $f['annee'], 'naissance' => $f['naissance'], 'fonction' => $f['fonction'],
            'service' => $f['service'], 'site' => $f['site'], 'cree' => $f['cree']];
    }
    $r = [];
    foreach ($db->query('SELECT id, fiche_id, atelier_id, date, outils, nature, minutes, resolu, suite, suite_close, autre, commentaire FROM collegues_passages ORDER BY date, id') as $p) {
        $o = ['id' => $p['id'], 'ficheId' => $p['fiche_id'], 'atelierId' => $p['atelier_id'], 'date' => $p['date'],
            'outils' => json_decode((string) $p['outils'], true) ?: [], 'nature' => $p['nature'], 'minutes' => (int) $p['minutes'],
            'resolu' => $p['resolu'], 'suite' => $p['suite'], 'autre' => $p['autre'], 'commentaire' => $p['commentaire']];
        if ($p['suite_close'] !== null) $o['suiteClose'] = (int) $p['suite_close'] === 1;
        $r[] = $o;
    }
    // Corbeille : de quoi reconnaître la fiche et savoir qui l'a supprimée et quand ; jamais le détail des passages.
    $c = [];
    foreach ($db->query('SELECT id, donnees, supprime_le, supprime_par FROM collegues_corbeille ORDER BY supprime_le DESC') as $x) {
        $d = json_decode($x['donnees'], true);
        if (!is_array($d) || !is_array($d['fiche'] ?? null)) continue;
        $c[] = ['id' => $x['id'], 'nom' => $d['fiche']['nom'] ?? '', 'prenom' => $d['fiche']['prenom'] ?? '', 'annee' => $d['fiche']['annee'] ?? '',
            'nbPassages' => count($d['passages'] ?? []), 'supprimeLe' => $x['supprime_le'], 'supprimePar' => $x['supprime_par']];
    }
    return ['fiches' => $fiches, 'rattachements' => $r, 'corbeille' => $c];
}

// Verrou nommé : une seule écriture ou restauration du suivi à la fois (unicité de la paire fiche–atelier et des identités, sans clé
// d'unicité possible en base car l'atelier peut être vide). Libéré dans tous les cas (Codex, AG-076, 05/12/2026).
function collegues_verrou(PDO $db, bool $prendre): bool
{
    if ($prendre) { $s = $db->query("SELECT GET_LOCK('collegues_ecriture', 10)"); return (int) $s->fetchColumn() === 1; }
    $db->query("SELECT RELEASE_LOCK('collegues_ecriture')")->fetchColumn();
    return true;
}

function action_get_collegues(PDO $db): array
{
    collegues_schema($db);
    $db->exec('DELETE FROM collegues_corbeille WHERE supprime_le < NOW() - INTERVAL ' . COLLEGUES_CORBEILLE_JOURS . ' DAY');
    return ['ok' => true] + collegues_lire($db);
}

function action_ecrire_collegues(PDO $db, array $p, string $acteur): array
{
    collegues_schema($db);
    $ops = api_objet($p['ops'] ?? null);
    if ($ops === null || !array_is_list($ops)) return ['ok' => false, 'error' => 'Opérations illisibles'];
    if (count($ops) > COLLEGUES_OPS_MAX) return ['ok' => false, 'error' => COLLEGUES_OPS_MAX . ' opérations au plus par envoi'];
    $refus = [];
    $n = ['fiches' => 0, 'passages' => 0, 'suppr' => 0];
    $annee_max = (int) date('Y');
    if (!collegues_verrou($db, true)) return ['ok' => false, 'error' => 'Suivi occupé, réessaie dans un instant'];
    $db->beginTransaction();
    try {
        foreach ($ops as $i => $op) {
            $type = is_array($op) ? (string) ($op['op'] ?? '') : '';
            if ($type === 'fiche') {
                $f = is_array($op['fiche'] ?? null) ? $op['fiche'] : [];
                $id = collegues_texte($f['id'] ?? '', 64);
                $nom = collegues_texte($f['nom'] ?? '', 100);
                $annee = collegues_texte($f['annee'] ?? '', 4);
                $naissance = collegues_texte($f['naissance'] ?? '', 10);
                if (!array_key_exists('naissance', $f) && $id !== '') {   // ancien client qui ignore ce champ : la date déjà enregistrée est gardée (effacer = envoyer '')
                    $ex = $db->prepare('SELECT naissance FROM collegues WHERE id = ?'); $ex->execute([$id]);
                    $naissance = (string) ($ex->fetchColumn() ?: '');
                }
                if (!collegues_naissance_valide($naissance)) { $refus[] = ['op' => $i, 'id' => $id, 'raison' => 'Date de naissance invalide']; continue; }
                if ($naissance !== '') $annee = substr($naissance, 0, 4);   // l'année se déduit de la date
                if ($id === '' || $nom === '') { $refus[] = ['op' => $i, 'raison' => 'Nom obligatoire']; continue; }
                if ($annee !== '' && !(preg_match('/^\d{4}$/', $annee) && (int) $annee >= 1940 && (int) $annee <= $annee_max)) { $refus[] = ['op' => $i, 'id' => $id, 'raison' => 'Année de naissance invalide']; continue; }
                $cible = ['nom' => $nom, 'prenom' => collegues_texte($f['prenom'] ?? '', 100), 'annee' => $annee, 'naissance' => $naissance];
                $conflit = false;
                foreach ($db->query('SELECT id, nom, prenom, annee, naissance FROM collegues') as $autre) {
                    if ($autre['id'] !== $id && collegues_meme_identite($autre, $cible)) { $conflit = true; break; }
                }
                if ($conflit) { $refus[] = ['op' => $i, 'id' => $id, 'raison' => 'Une autre fiche porte déjà ce nom et ce prénom']; continue; }
                $db->prepare('INSERT INTO collegues (id, nom, prenom, annee, naissance, fonction, service, site, cree, maj, par) VALUES (?,?,?,?,?,?,?,?,?,NOW(),?) '
                    . 'ON DUPLICATE KEY UPDATE nom = VALUES(nom), prenom = VALUES(prenom), annee = VALUES(annee), naissance = VALUES(naissance), fonction = VALUES(fonction), '
                    . 'service = VALUES(service), site = VALUES(site), maj = NOW(), par = VALUES(par)')
                   ->execute([$id, $nom, $cible['prenom'], $annee, $naissance, collegues_texte($f['fonction'] ?? '', 120), collegues_texte($f['service'] ?? '', 120),
                       collegues_texte($f['site'] ?? '', 120), collegues_date_reelle((string) ($f['cree'] ?? '')) ? $f['cree'] : date('Y-m-d'), $acteur]);
                $n['fiches']++;
            } elseif ($type === 'rattachement') {
                $r = is_array($op['r'] ?? null) ? $op['r'] : [];
                $id = collegues_texte($r['id'] ?? '', 64);
                $fid = collegues_texte($r['ficheId'] ?? '', 64);
                if ($id === '' || $fid === '') { $refus[] = ['op' => $i, 'raison' => 'Passage incomplet']; continue; }
                $s = $db->prepare('SELECT COUNT(*) FROM collegues WHERE id = ?'); $s->execute([$fid]);
                if (!(int) $s->fetchColumn()) { $refus[] = ['op' => $i, 'id' => $id, 'raison' => 'Fiche absente']; continue; }
                $nature = (string) ($r['nature'] ?? '');
                $resolu = (string) ($r['resolu'] ?? '');
                if (!in_array($nature, COLLEGUES_NATURES, true) || !in_array($resolu, COLLEGUES_RESOLU, true)) { $refus[] = ['op' => $i, 'id' => $id, 'raison' => 'Nature ou résultat inconnu']; continue; }
                $minutes = (int) ($r['minutes'] ?? 0);
                if ($minutes < 0 || $minutes > 1440) { $refus[] = ['op' => $i, 'id' => $id, 'raison' => 'Minutes invalides']; continue; }
                $outils = array_values(array_unique(array_filter(is_array($r['outils'] ?? null) ? $r['outils'] : [], fn($o) => in_array($o, COLLEGUES_OUTILS, true))));
                $autre = collegues_texte($r['autre'] ?? '', 100);
                $commentaire = collegues_texte($r['commentaire'] ?? '', 500);
                $date = (string) ($r['date'] ?? '');
                if ($date !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) $date = '';
                // Date impossible (31 février) : refusée, jamais comptée dans l'année sans l'être dans le mois (Codex, 06/12/2026).
                if ($date !== '' && !collegues_date_reelle($date)) { $refus[] = ['op' => $i, 'id' => $id, 'raison' => 'Date du passage invalide']; continue; }
                $close = array_key_exists('suiteClose', $r) && $r['suiteClose'] !== null ? ($r['suiteClose'] ? 1 : 0) : null;
                $atelier = collegues_texte($r['atelierId'] ?? '', 100);
                if ($atelier !== '') {
                    // L'atelier doit exister et être actif (pas en Corbeille) ; un seul passage par fiche et par atelier (Codex, AG-076).
                    $s = $db->prepare('SELECT COUNT(*) FROM ateliers WHERE id = ?'); $s->execute([$atelier]);
                    if (!(int) $s->fetchColumn()) { $refus[] = ['op' => $i, 'id' => $id, 'raison' => 'Atelier absent ou supprimé']; continue; }
                    $s = $db->prepare('SELECT COUNT(*) FROM collegues_passages WHERE fiche_id = ? AND atelier_id = ? AND id <> ?'); $s->execute([$fid, $atelier, $id]);
                    if ((int) $s->fetchColumn()) { $refus[] = ['op' => $i, 'id' => $id, 'raison' => 'Déjà rattaché à cet atelier']; continue; }
                }
                // Rejeu identique : aucun effet (ni `maj`, qui prolongerait la conservation d'un passage sans date, ni compte).
                $s = $db->prepare('SELECT fiche_id, atelier_id, date, outils, nature, minutes, resolu, suite, suite_close, autre, commentaire FROM collegues_passages WHERE id = ?'); $s->execute([$id]);
                $avant = $s->fetch(PDO::FETCH_ASSOC);
                if ($avant && $avant['fiche_id'] === $fid && $avant['atelier_id'] === $atelier && $avant['date'] === $date
                    && $avant['outils'] === json_encode($outils, JSON_UNESCAPED_UNICODE) && $avant['nature'] === $nature && (int) $avant['minutes'] === $minutes
                    && $avant['resolu'] === $resolu && $avant['suite'] === collegues_texte($r['suite'] ?? '', 500)
                    && $avant['autre'] === $autre && $avant['commentaire'] === $commentaire
                    && ($avant['suite_close'] === null ? null : (int) $avant['suite_close']) === $close) continue;
                $db->prepare('INSERT INTO collegues_passages (id, fiche_id, atelier_id, date, outils, nature, minutes, resolu, suite, suite_close, autre, commentaire, maj, par) '
                    . 'VALUES (?,?,?,?,?,?,?,?,?,?,?,?,NOW(),?) ON DUPLICATE KEY UPDATE fiche_id = VALUES(fiche_id), atelier_id = VALUES(atelier_id), date = VALUES(date), '
                    . 'outils = VALUES(outils), nature = VALUES(nature), minutes = VALUES(minutes), resolu = VALUES(resolu), suite = VALUES(suite), '
                    . 'suite_close = VALUES(suite_close), autre = VALUES(autre), commentaire = VALUES(commentaire), maj = NOW(), par = VALUES(par)')
                   ->execute([$id, $fid, $atelier, $date, json_encode($outils, JSON_UNESCAPED_UNICODE), $nature, $minutes, $resolu,
                       collegues_texte($r['suite'] ?? '', 500), $close, $autre, $commentaire, $acteur]);
                $n['passages']++;
            } elseif ($type === 'supprimerFiche') {
                $id = collegues_texte($op['id'] ?? '', 64);
                // Corbeille : copie de la fiche et de ses passages avant suppression (30 jours). Rejeu d'une suppression déjà faite : rien.
                $s = $db->prepare('SELECT id, nom, prenom, annee, naissance, fonction, service, site, cree FROM collegues WHERE id = ? FOR UPDATE'); $s->execute([$id]);
                $fiche = $s->fetch(PDO::FETCH_ASSOC);
                if ($fiche) {
                    $s = $db->prepare('SELECT id, fiche_id, atelier_id, date, outils, nature, minutes, resolu, suite, suite_close, autre, commentaire, maj FROM collegues_passages WHERE fiche_id = ?'); $s->execute([$id]);
                    $db->prepare('REPLACE INTO collegues_corbeille (id, donnees, supprime_le, supprime_par) VALUES (?, ?, NOW(), ?)')
                       ->execute([$id, json_encode(['fiche' => $fiche, 'passages' => $s->fetchAll(PDO::FETCH_ASSOC)], JSON_UNESCAPED_UNICODE), $acteur]);
                }
                $db->prepare('DELETE FROM collegues_passages WHERE fiche_id = ?')->execute([$id]);
                $db->prepare('DELETE FROM collegues WHERE id = ?')->execute([$id]);
                $n['suppr']++;
            } elseif ($type === 'retirer') {
                $db->prepare('DELETE FROM collegues_passages WHERE id = ?')->execute([collegues_texte($op['id'] ?? '', 64)]);
                $n['suppr']++;
            } else {
                $refus[] = ['op' => $i, 'raison' => 'Opération inconnue'];
            }
        }
        // Un rejeu sans aucun effet n'ajoute pas de ligne au journal.
        if ($n['fiches'] + $n['passages'] + $n['suppr'] + count($refus) > 0)
            api_journal($db, 'ecrireCollegues', $acteur, 'fiches=' . $n['fiches'] . ' passages=' . $n['passages'] . ' suppr=' . $n['suppr'] . ' refus=' . count($refus), '', 1, 0, '', '');
        $db->commit();
    } catch (Throwable $e) { $db->rollBack(); collegues_verrou($db, false); throw $e; }
    collegues_verrou($db, false);
    return ['ok' => true, 'refus' => $refus] + collegues_lire($db);
}

// Restaure une fiche de la Corbeille avec ses passages. Refusée si l'identifiant existe déjà ou si une autre fiche porte
// la même identité (créée entre-temps) : jamais d'écrasement ni de doublon. Un passage dont l'atelier a disparu depuis
// est abandonné et compté (`passagesPerdus`), pour que l'écran le dise.
function action_restaurer_collegue(PDO $db, array $p, string $acteur): array
{
    $id = collegues_texte($p['id'] ?? '', 64);
    if ($id === '') return ['ok' => false, 'error' => 'Identifiant manquant'];
    collegues_schema($db);
    $db->exec('DELETE FROM collegues_corbeille WHERE supprime_le < NOW() - INTERVAL ' . COLLEGUES_CORBEILLE_JOURS . ' DAY');
    if (!collegues_verrou($db, true)) return ['ok' => false, 'error' => 'Suivi occupé, réessaie dans un instant'];
    $db->beginTransaction();
    try {
        $s = $db->prepare('SELECT donnees FROM collegues_corbeille WHERE id = ? FOR UPDATE'); $s->execute([$id]);
        $brut = $s->fetchColumn();
        $d = $brut === false ? null : json_decode($brut, true);
        $err = null;
        if ($brut === false) $err = 'Fiche absente de la corbeille (déjà restaurée ou purgée)';
        elseif (!is_array($d) || !is_array($d['fiche'] ?? null)) $err = 'Données de la corbeille illisibles';
        else {
            $f = $d['fiche'];
            $s = $db->prepare('SELECT COUNT(*) FROM collegues WHERE id = ?'); $s->execute([$id]);
            if ((int) $s->fetchColumn()) $err = 'Une fiche avec cet identifiant existe déjà';
            else {
                foreach ($db->query('SELECT nom, prenom, annee, naissance FROM collegues') as $autre) {
                    if (collegues_meme_identite($autre, ['nom' => $f['nom'], 'prenom' => $f['prenom'], 'annee' => $f['annee'], 'naissance' => $f['naissance'] ?? ''])) { $err = 'Une autre fiche porte déjà ce nom et ce prénom'; break; }
                }
            }
        }
        if ($err !== null) { $db->rollBack(); collegues_verrou($db, false); return ['ok' => false, 'error' => $err]; }
        $db->prepare('INSERT INTO collegues (id, nom, prenom, annee, naissance, fonction, service, site, cree, maj, par) VALUES (?,?,?,?,?,?,?,?,?,NOW(),?)')
           ->execute([$id, $f['nom'], $f['prenom'], $f['annee'], (string) ($f['naissance'] ?? ''), $f['fonction'], $f['service'], $f['site'], collegues_date_reelle((string) ($f['cree'] ?? '')) ? $f['cree'] : date('Y-m-d'), $acteur]);
        $perdus = 0; $rendus = 0;
        $limite = date('Y-m-d', strtotime('-' . COLLEGUES_MOIS . ' months'));
        foreach ($d['passages'] ?? [] as $r) {
            $a = (string) $r['atelier_id'];
            $maj = (string) ($r['maj'] ?? '');
            // Un passage déjà au-delà de la conservation n'est pas ressuscité par la restauration (compté comme perdu).
            // La date qui compte est celle de l'atelier tel qu'il est aujourd'hui (comme dans les statistiques), pas la copie du passage.
            $dateEff = (string) $r['date'];
            if ($a !== '') { $sd = $db->prepare("SELECT DATE_FORMAT(date, '%Y-%m-%d') FROM ateliers WHERE id = ?"); $sd->execute([$a]); $da = $sd->fetchColumn(); if ($da) $dateEff = (string) $da; }
            // Date impossible (31 février d'une ancienne Corbeille) : jamais réinsérée, comptée comme perdue (Codex, 06/12/2026).
            if ($dateEff !== '' && !collegues_date_reelle($dateEff)) { $perdus++; continue; }
            if (($dateEff !== '' && $dateEff < $limite) || ($dateEff === '' && $maj !== '' && $maj < $limite . ' 00:00:00')) { $perdus++; continue; }
            if ($a !== '') {
                $s = $db->prepare('SELECT COUNT(*) FROM ateliers WHERE id = ?'); $s->execute([$a]);
                $dejaPasse = $db->prepare('SELECT COUNT(*) FROM collegues_passages WHERE fiche_id = ? AND atelier_id = ?'); $dejaPasse->execute([$id, $a]);
                if (!(int) $s->fetchColumn() || (int) $dejaPasse->fetchColumn()) { $perdus++; continue; }
            }
            $ins = $db->prepare('INSERT INTO collegues_passages (id, fiche_id, atelier_id, date, outils, nature, minutes, resolu, suite, suite_close, autre, commentaire, maj, par) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?) '
                . 'ON DUPLICATE KEY UPDATE id = id');
            $ins->execute([$r['id'], $id, $a, $r['date'], $r['outils'], $r['nature'], (int) $r['minutes'], $r['resolu'], $r['suite'], $r['suite_close'] === null ? null : (int) $r['suite_close'],
                (string) ($r['autre'] ?? ''), (string) ($r['commentaire'] ?? ''), $maj !== '' ? $maj : date('Y-m-d H:i:s'), $acteur]);
            if ($ins->rowCount() === 1) $rendus++; else $perdus++;   // identifiant déjà pris : rien d'inséré, donc perdu et non rendu
        }
        $db->prepare('DELETE FROM collegues_corbeille WHERE id = ?')->execute([$id]);
        api_journal($db, 'restaurerCollegue', $acteur, 'passages=' . $rendus . ' perdus=' . $perdus, '', 1, 0, '', '');
        $db->commit();
    } catch (Throwable $e) { $db->rollBack(); collegues_verrou($db, false); throw $e; }
    collegues_verrou($db, false);
    return ['ok' => true, 'passagesPerdus' => $perdus] + collegues_lire($db);
}

// RGPD, conservation (décision de l'utilisateur du 05/12/2026 : 12 mois) : un passage disparaît 12 mois après sa date
// (sans date : 12 mois après sa dernière modification) ; une fiche sans passage disparaît 12 mois après sa création.
// Appelée à chaque connexion réussie, comme les autres purges. Jamais bloquante.
function collegues_purger(PDO $db, int $mois = COLLEGUES_MOIS): void
{
    try {
        collegues_schema($db);
        $limite = date('Y-m-d', strtotime("-$mois months"));
        // Date effective = celle de l'atelier tel qu'il est aujourd'hui (un atelier déplacé ne se purge pas sur la copie périmée du passage) ;
        // à défaut (atelier absent), la copie du passage ; sans aucune date, la dernière modification.
        $eff = "COALESCE(DATE_FORMAT(a.date, '%Y-%m-%d'), NULLIF(p.date, ''))";
        $db->prepare("DELETE p FROM collegues_passages p LEFT JOIN ateliers a ON a.id = p.atelier_id WHERE ($eff IS NOT NULL AND $eff < ?) OR ($eff IS NULL AND p.maj < ?)")->execute([$limite, $limite . ' 00:00:00']);
        $db->exec('DELETE FROM collegues_corbeille WHERE supprime_le < NOW() - INTERVAL ' . COLLEGUES_CORBEILLE_JOURS . ' DAY');
        $db->prepare("DELETE FROM collegues WHERE cree < ? AND NOT EXISTS (SELECT 1 FROM collegues_passages p WHERE p.fiche_id = collegues.id)")->execute([$limite]);
    } catch (Throwable) {
    }
}
