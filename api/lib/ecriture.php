<?php
// Actions d'écriture de l'API (remplaçant du GAS NEWGEN).
//
// Même contrat que l'ancien gas/GAS_NEWGEN.js (retiré, commit 3da2257) (noms d'action, paramètres, réponses),
// avec ces écarts voulus :
//   - saveEntry valide chaque champ avant d'écrire (date, heure, nombres) :
//     la feuille acceptait tout, la base refuse ce qu'elle ne sait pas typer ;
//   - le verrou LockService devient une transaction SQL : deux écritures
//     simultanées sur le même _id ne créent jamais de doublon (clé primaire) ;
//   - resetPassword tire un mot de passe provisoire aléatoire (plus
//     d'ancien mot de passe devinable), stocké haché, changement forcé ensuite ;
//   - saveLists crée les comptes manquants SANS mot de passe : l'admin
//     fait ensuite « réinitialiser » ;
//   - logLogin ne fait plus rien : checkPassword journalise lui-même la
//     connexion réussie (une ligne de journal ne se forge plus sans jeton) ;
//   - logAccesIndex exige un jeton, et journalise la personne du jeton.

require_once __DIR__ . '/base.php';
require_once __DIR__ . '/import.php';   // IMPORT_COLONNES_MATERIEL

// Politique du GAS pour un mot de passe choisi (GAS_NEWGEN.js:917-920).
const API_MDP_POLITIQUE = 'Le mot de passe doit contenir au moins 12 caractères, une majuscule, une minuscule, un chiffre et un caractère spécial.';

// ── Ateliers ──────────────────────────────────────────────────────────────

function action_save_entry(PDO $db, array $p, string $acteur = ''): array
{
    $d = api_objet($p['entry'] ?? null) ?? $p;
    $err = null;
    $id = api_ecrire_atelier($db, $d, $err, $acteur);
    return $id === null ? ['ok' => false, 'error' => $err] : ['ok' => true, '_id' => $id];
}

// Comme le GAS : chaque entrée est écrite indépendamment, les erreurs sont
// rapportées ensemble. Rejouer le lot est sûr (_id fournis par le client).
function action_save_many(PDO $db, array $p, string $acteur = ''): array
{
    $entries = $p['entries'] ?? null;
    if (is_string($entries)) {
        $entries = json_decode($entries, true);
        if (!is_array($entries)) return ['ok' => false, 'error' => 'JSON invalide'];
    }
    if (!is_array($entries) || !array_is_list($entries)) return ['ok' => false, 'error' => 'entries doit être un tableau'];
    $erreurs = [];
    foreach ($entries as $i => $e) {
        $err = null;
        if (!is_array($e) || api_ecrire_atelier($db, $e, $err, $acteur) === null) {
            $erreurs[] = ['idx' => $i, 'error' => $err ?? 'entrée invalide'];
        }
    }
    if ($erreurs) return ['ok' => false, 'error' => 'Erreurs batch: ' . json_encode($erreurs, JSON_UNESCAPED_UNICODE)];
    return ['ok' => true, 'count' => count($entries)];
}

const CORBEILLE_JOURS = 30;

// Crée la table de la corbeille si besoin (apparue après la bascule du
// 25/09/2026). CREATE TABLE valide toute transaction : appelé avant.
function corbeille_schema(PDO $db): void
{
    foreach (import_requetes_schema() as $sql) {
        if (str_contains($sql, 'ateliers_corbeille')) $db->exec($sql);
    }
}

// Un atelier au format du client (celui de getAll), ou null.
function api_atelier_par_id(PDO $db, string $id): ?array
{
    ateliers_colonne_duree($db);
    $cols = implode(', ', array_map(fn($c) => "`$c`", array_values(API_CHAMPS_ATELIER)));
    $s = $db->prepare("SELECT $cols FROM ateliers WHERE id = ?");
    $s->execute([$id]);
    $l = $s->fetch(PDO::FETCH_ASSOC);
    if (!$l) return null;
    $e = [];
    foreach (API_CHAMPS_ATELIER as $cle => $col) $e[$cle] = $l[$col] ?? '';
    $m = $db->prepare('SELECT materiel FROM ateliers_materiel WHERE atelier_id = ? ORDER BY materiel');
    $m->execute([$id]);
    $e['materiel'] = $m->fetchAll(PDO::FETCH_COLUMN);
    $e['fiche_bilan'] = api_bilan_lu($e['fiche_bilan'] ?? '');
    $e['liens'] = api_liens_lus($e['liens'] ?? '');   // gardés dans la Corbeille (AG-065, Codex n° 3)
    return $e;
}

function action_delete(PDO $db, array $p, string $acteur = ''): array
{
    $id = trim((string) ($p['_id'] ?? ''));
    if ($id === '') return ['ok' => false, 'error' => 'ID manquant'];
    corbeille_schema($db);
    $db->beginTransaction();
    try {
        $s = $db->prepare('SELECT conseiller FROM ateliers WHERE id = ? FOR UPDATE');
        $s->execute([$id]);
        $conseiller = $s->fetchColumn();
        if ($conseiller === false) { $db->rollBack(); return ['ok' => false, 'error' => 'Entrée introuvable']; }
        // Corbeille (AG-014) : copie complète avant suppression, 30 jours.
        $db->prepare('REPLACE INTO ateliers_corbeille (id, donnees, supprime_le, supprime_par) VALUES (?, ?, NOW(), ?)')
           ->execute([$id, json_encode(api_atelier_par_id($db, $id), JSON_UNESCAPED_UNICODE), mb_substr($acteur, 0, 100)]);
        $db->prepare('DELETE FROM ateliers WHERE id = ?')->execute([$id]);   // matériel : ON DELETE CASCADE
        // Auteur = la personne connectée ; le conseiller de l'atelier supprimé
        // reste lisible dans ref (l'atelier n'existe plus pour le retrouver).
        api_journal($db, 'delete', $acteur !== '' ? $acteur : (string) $conseiller, mb_substr("$id ($conseiller)", 0, 100), '', 1, 0, '', '');
        $db->commit();
    } catch (Throwable $e) { $db->rollBack(); throw $e; }
    return ['ok' => true];
}

// Lecture seule : « ces ateliers sont-ils enregistrés ? » (GAS_NEWGEN.js:461-471).
function action_verifier_ids(PDO $db, array $p): array
{
    $ids = array_slice(array_values(array_filter(array_map('trim', explode(',', (string) ($p['ids'] ?? ''))))), 0, 50);
    if (!$ids) return ['ok' => true, 'presents' => []];
    $s = $db->prepare('SELECT id FROM ateliers WHERE id IN (' . implode(',', array_fill(0, count($ids), '?')) . ')');
    $s->execute($ids);
    $trouves = array_flip($s->fetchAll(PDO::FETCH_COLUMN));
    return ['ok' => true, 'presents' => array_values(array_filter($ids, fn($i) => isset($trouves[$i])))];
}

// Valide puis écrit un atelier (création ou remplacement). Renvoie son _id,
// ou null avec la raison dans $err.
// $nImpose : numéro à reprendre pour un atelier absent (restauration depuis
// la corbeille, AG-014) au lieu du suivant. Dans une transaction déjà
// ouverte par l'appelant, écrit dedans sans la valider.
function api_ecrire_atelier(PDO $db, array $d, ?string &$err, string $acteur = '', ?int $nImpose = null): ?string
{
    ateliers_colonne_duree($db);
    // Fiche bilan renvoyée telle qu'elle est en base (le client renvoie
    // l'atelier entier) : pas revalidée. Un choix retiré un jour des listes
    // ne doit pas bloquer la moindre modification d'un ancien atelier
    // (amendement B d'AG-020).
    if (array_key_exists('fiche_bilan', $d) && ($idFiche = trim((string) ($d['_id'] ?? ''))) !== '') {
        $s = $db->prepare('SELECT fiche_bilan FROM ateliers WHERE id = ?');
        $s->execute([$idFiche]);
        $enBase = api_bilan_lu($s->fetchColumn() ?: '');
        $recu = is_string($d['fiche_bilan']) ? (json_decode($d['fiche_bilan'], true) ?? $d['fiche_bilan']) : $d['fiche_bilan'];
        if ($enBase !== '' && $recu == $enBase) unset($d['fiche_bilan']);
    }
    $l = api_valider_atelier($d, $err);
    if ($l === null) return null;
    $ouvertAbsent = !array_key_exists('ouvert_a_tous', $l);
    $materiel = api_materiel_canonique($db, $d['materiel'] ?? []);

    $propre = !$db->inTransaction();
    if ($propre) $db->beginTransaction();
    try {
        // FOR UPDATE : une seconde écriture du même _id attend la fin de
        // celle-ci au lieu de lire un état à moitié écrit.
        $s = $db->prepare('SELECT n FROM ateliers WHERE id = ? FOR UPDATE');
        $s->execute([$l['id']]);
        $n = $s->fetchColumn();
        $creation = $n === false;   // journal : création ou mise à jour (demande de l'utilisateur, 25/11/2026)
        // Ouvert à tous (AG-047) : une création doit le porter. Sans lui, la
        // page est d'avant le 04/11/2026 (règle 40) : refus, jamais un « Non »
        // posé en silence. Une modification sans lui garde la valeur en base.
        if ($n === false && $ouvertAbsent) {
            if ($propre) $db->rollBack();
            $err = 'Ouvert à tous : choix manquant. Rechargez la page pour avoir la dernière version, puis recommencez.';
            return null;
        }
        if ($n === false && $nImpose !== null) {
            $n = $nImpose;   // n n'est pas unique (schema.sql) : aucun conflit
        } elseif ($n === false) {
            // Nouveau : numéro suivant, comme le numéro de ligne du GAS. La
            // corbeille compte aussi : sans elle, un atelier créé après une
            // suppression reprenait le numéro d'un atelier restaurable
            // (#252 à #255 en double le 02/10/2026).
            // n_max (meta, AG-066, 21/11/2026) : plus grand numéro jamais attribué. Sans lui, la purge
            // définitive du dernier atelier faisait reprendre son numéro, et la pastille « nouveaux
            // ateliers » taisait le nouveau chez ceux qui avaient vu l'ancien (Codex).
            $n = max(
                (int) $db->query('SELECT COALESCE(MAX(n), 0) FROM ateliers FOR UPDATE')->fetchColumn(),
                (int) $db->query("SELECT COALESCE(MAX(CAST(JSON_UNQUOTE(JSON_EXTRACT(donnees, '$._n')) AS UNSIGNED)), 0)
                                  FROM ateliers_corbeille WHERE JSON_VALID(donnees) FOR UPDATE")->fetchColumn(),
                (int) $db->query("SELECT COALESCE(MAX(CAST(valeur AS UNSIGNED)), 0) FROM meta WHERE cle = 'n_max' FOR UPDATE")->fetchColumn()
            ) + 1;
            $db->prepare("INSERT INTO meta (cle, valeur) VALUES ('n_max', ?) ON DUPLICATE KEY UPDATE valeur = VALUES(valeur)")->execute([(string) $n]);
        }
        $l['n'] = $n;
        $cols = array_keys($l);
        $sql = 'INSERT INTO ateliers (' . implode(', ', array_map(fn($c) => "`$c`", $cols)) . ') VALUES ('
             . implode(', ', array_fill(0, count($cols), '?')) . ') ON DUPLICATE KEY UPDATE '
             . implode(', ', array_map(fn($c) => "`$c` = VALUES(`$c`)", array_diff($cols, ['id'])));
        $db->prepare($sql)->execute(array_values($l));
        $db->prepare('DELETE FROM ateliers_materiel WHERE atelier_id = ?')->execute([$l['id']]);
        $ins = $db->prepare('INSERT INTO ateliers_materiel (atelier_id, materiel) VALUES (?, ?)');
        foreach ($materiel as $m) $ins->execute([$l['id'], $m]);
        api_journal($db, $creation ? 'creerAtelier' : 'majAtelier', $acteur !== '' ? $acteur : (string) $l['conseiller'], $l['id'], '', 1, 0, '', '');
        if ($propre) $db->commit();
    } catch (Throwable $e) {
        if ($propre) $db->rollBack();
        throw $e;
    }
    return $l['id'];
}

// Fiche bilan d'atelier (AG-020, 04/10/2026) : listes fermées, choix de
// l'utilisateur du 04/10 (champs du CR « option 1 »).
const BILAN_CHOIX = [
    'niveau' => ['Débutant', 'Intermédiaire', 'Avancé'],
    'objectif' => ['Oui', 'Partiellement', 'Non'],
    'difficultes' => ['Matériel', 'Connexion', 'Niveau hétérogène', 'Absences', 'Autre'],
    'supports' => ['Diaporama', 'Fiche pas-à-pas', 'Vidéo', 'Démonstration', 'Exercices pratiques', 'Livret', 'PIX', 'Aucun'],
    'suite' => ['Nouvel atelier', 'Orientation', 'Rien'],
];
const BILAN_MULTIPLES = ['difficultes', 'supports'];

// Bilan reçu (objet ou JSON) → JSON à écrire, ou null si vide. Refus d'une
// clé ou d'une valeur hors liste ($err).
function api_bilan_valide(mixed $v, ?string &$err): ?string
{
    $err = null;
    if (is_string($v)) {
        if (trim($v) === '') return null;
        $v = json_decode($v, true);
    }
    if ($v === null || $v === []) return null;
    if (!is_array($v)) { $err = 'fiche bilan : format invalide'; return null; }
    $b = [];
    // Précision libre quand « Autre » est coché dans les difficultés
    // (demande de l'utilisateur, 04/10/2026), 200 caractères au plus.
    $autre = trim((string) ($v['difficultes_autre'] ?? ''));
    unset($v['difficultes_autre']);
    foreach ($v as $cle => $val) {
        if (!isset(BILAN_CHOIX[$cle])) { $err = "fiche bilan : champ inconnu « $cle »"; return null; }
        if (in_array($cle, BILAN_MULTIPLES, true)) {
            if (!is_array($val)) { $err = "fiche bilan : $cle doit être une liste"; return null; }
            $val = array_values(array_unique(array_map('strval', $val)));
            foreach ($val as $x) if (!in_array($x, BILAN_CHOIX[$cle], true)) { $err = "fiche bilan : « $x » n'est pas un choix de $cle"; return null; }
            if ($val) $b[$cle] = $val;
        } else {
            $val = (string) $val;
            if ($val === '') continue;
            if (!in_array($val, BILAN_CHOIX[$cle], true)) { $err = "fiche bilan : « $val » n'est pas un choix de $cle"; return null; }
            $b[$cle] = $val;
        }
    }
    if ($autre !== '' && in_array('Autre', $b['difficultes'] ?? [], true)) $b['difficultes_autre'] = mb_substr($autre, 0, 200);
    return $b ? json_encode($b, JSON_UNESCAPED_UNICODE) : null;
}

// Bilan lu en base → objet pour le client ('' si aucun).
function api_bilan_lu(mixed $v): array|string
{
    if (!is_string($v) || $v === '') return '';
    $b = json_decode($v, true);
    return is_array($b) ? $b : '';
}

// Convertit un atelier reçu du client en ligne de la table, ou null.
// Liens Partage47 d'un atelier (AG-065, 19/11/2026) : https et hôte partage.lotetgaronne.fr
// seulement, sans identifiants ni port ; aucun fichier n'est stocké chez Alwaysdata.
const API_LIENS_HOTES = ['partage.lotetgaronne.fr', 'www.mentimeter.com', 'www.menti.com'];   // + Mentimeter (09/12/2026)
const API_LIENS_MAX = 5;
// Raison du refus ('' si acceptée), même règle que utils.js (lienPartageRaison). /public.php
// (lien de téléchargement interne de Partage47) ne s'ouvre pas, même connecté (20/11/2026).
const API_LIEN_REFUS_SITE = 'Seules les adresses https de Partage47 (partage.lotetgaronne.fr) ou de Mentimeter sont acceptées';
const API_LIEN_REFUS_PUBLIC = "Ce lien Partage47 ne s'ouvre pas : copiez le lien interne du fichier (barre d'adresse du fichier ouvert) ou son lien de partage";
function api_lien_partage_raison(string $u): string
{
    if ($u === '' || strlen($u) > 500 || preg_match('/[\s\x00-\x1F\x7F"<>\\\\]/', $u)) return API_LIEN_REFUS_SITE;
    $p = parse_url($u);
    if (!(is_array($p) && strtolower($p['scheme'] ?? '') === 'https' && in_array(strtolower($p['host'] ?? ''), API_LIENS_HOTES, true)
        && !isset($p['user']) && !isset($p['pass']) && !isset($p['port']))) return API_LIEN_REFUS_SITE;
    return preg_match('#^/public\.php(/|$)#i', rawurldecode((string) ($p['path'] ?? ''))) ? API_LIEN_REFUS_PUBLIC : '';
}
function api_lien_partage_valide(string $u): bool
{
    return api_lien_partage_raison($u) === '';
}
// Relecture : seuls les liens encore valides sortent, en tableau [{titre, url}].
function api_liens_lus(mixed $v): array
{
    $l = is_string($v) && $v !== '' ? json_decode($v, true) : (is_array($v) ? $v : []);
    if (!is_array($l)) return [];
    $ok = [];
    foreach ($l as $x) if (is_array($x) && api_lien_partage_valide((string) ($x['url'] ?? ''))) $ok[] = ['titre' => (string) ($x['titre'] ?? ''), 'url' => (string) $x['url']];
    return array_slice($ok, 0, API_LIENS_MAX);
}

function api_valider_atelier(array $d, ?string &$err): ?array
{
    $id = trim((string) ($d['_id'] ?? ''));
    if ($id === '') $id = 'entry_' . (int) (microtime(true) * 1000) . '_' . random_int(0, 9999);
    if (mb_strlen($id) > 64) { $err = '_id trop long'; return null; }
    // Retour à la ligne refusé : l'_id devient l'UID de l'export agenda, un
    // CR/LF y créerait un faux événement (audit Codex du 06/10/2026, n° 14).
    if (preg_match('/[\x00-\x1F\x7F]/', $id)) { $err = '_id invalide'; return null; }

    $l = ['id' => $id];
    foreach (IMPORT_COLONNES_ATELIER as $cle => [$type, $max]) {
        if ($cle === '_id' || $cle === '_n') continue;
        $v = $d[$cle] ?? '';
        if (is_array($v) || is_object($v)) { $err = "$cle : valeur invalide"; return null; }
        $v = is_bool($v) ? '' : trim((string) $v);
        switch ($type) {
            case 'texte':
                if ($max > 0 && mb_strlen($v) > $max) { $err = "$cle : trop long (maximum $max caractères)"; return null; }
                if (strlen($v) > 65535) { $err = "$cle : trop long"; return null; }
                $l[$cle] = $v;
                break;
            case 'entier':
                if ($v === '') { $l[$cle] = null; break; }
                if (!preg_match('/^\d+$/', $v)) { $err = "$cle : « $v » n'est pas un nombre entier"; return null; }
                $l[$cle] = (int) $v;
                break;
            case 'date':
            case 'date_ou_vide':
                if ($v === '') {
                    if ($type === 'date') { $err = 'date manquante'; return null; }
                    $l[$cle] = null;
                    break;
                }
                if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $v, $m) || !checkdate((int) $m[2], (int) $m[3], (int) $m[1])) {
                    $err = "$cle : « $v » n'est pas une date aaaa-mm-jj"; return null;
                }
                $l[$cle] = $v;
                break;
            case 'heure':
                if ($v === '') { $l[$cle] = null; break; }
                if (!preg_match('/^(\d{1,2})[:hH](\d{2})$/', $v, $m) || (int) $m[1] > 23 || (int) $m[2] > 59) {
                    $err = "horaire : « $v » n'est pas une heure hh:mm"; return null;
                }
                $l[$cle] = sprintf('%02d:%02d', (int) $m[1], (int) $m[2]);
                break;
        }
    }
    // AM/PM d'après l'heure de début (AG-018, 03/10/2026) : avant 12:00 → AM.
    // Le champ n'est plus saisi ; un client d'avant qui l'envoie est corrigé.
    // Sans horaire (anciens ateliers) : la valeur envoyée est gardée.
    if (($l['horaire'] ?? null) !== null) $l['ampm'] = (int) substr($l['horaire'], 0, 2) < 12 ? 'AM' : 'PM';
    // Inscrits alignés sur les présents (04/12/2026, règle de l'utilisateur : les collègues ne corrigeaient pas, d'où des
    // taux > 100 %). Quand les deux sont des nombres et que les présents dépassent les inscrits, les inscrits prennent la
    // valeur des présents. Ici, donc pour toute voie d'écriture (saveEntry, saveMany, import, statut groupé, page en
    // cache) ; l'écran applique la même règle avant l'envoi (alignerInscrits, utils.js). Un champ vide n'est jamais inventé.
    if (($l['inscrits'] ?? null) !== null && ($l['presents'] ?? null) !== null && $l['presents'] > $l['inscrits']) $l['inscrits'] = $l['presents'];
    // Fiche bilan (AG-020) : absente de l'envoi → inchangée (client en cache).
    if (array_key_exists('fiche_bilan', $d)) {
        $b = api_bilan_valide($d['fiche_bilan'], $err);
        if ($err !== null) return null;
        $l['fiche_bilan'] = $b;
    }
    // Ouvert à tous (AG-047) : 'Oui' ou 'Non'. Absent de l'envoi (page en
    // cache) : colonne inchangée en modification, refus en création
    // (api_ecrire_atelier).
    if (array_key_exists('ouvert_a_tous', $d)) {
        $v = $d['ouvert_a_tous'];
        if (!is_string($v) || !in_array($v, ['Oui', 'Non'], true)) {
            $err = 'Ouvert à tous : choisir Oui ou Non'; return null;
        }
        $l['ouvert_a_tous'] = $v;
    }
    // Structure partenaire (AG-069) : absente de l'envoi (page ouverte avant le déploiement) → colonne inchangée ;
    // jamais en même temps qu'un co-animateur conseiller ; un nom retiré de la liste reste modifiable sur les
    // ateliers déjà enregistrés (aucune comparaison avec la liste ici).
    if (array_key_exists('structure_partenaire', $d)) {
        $v = $d['structure_partenaire'];
        if (is_array($v) || is_object($v)) { $err = 'structure_partenaire : valeur invalide'; return null; }
        $v = is_bool($v) || $v === null ? '' : trim((string) $v);
        if (mb_strlen($v) > 100) { $err = 'structure_partenaire : trop long (maximum 100 caractères)'; return null; }
        if (preg_match('/[\x00-\x1F\x7F]/', $v)) { $err = 'structure_partenaire : caractères invalides'; return null; }
        if ($v !== '' && ($l['co_animateur'] ?? '') !== '') { $err = 'Un seul co-animateur : un conseiller ou une structure partenaire, pas les deux.'; return null; }
        $l['structure_partenaire'] = $v;
    }
    // Liens Partage47 (AG-065, amendement 2 de Codex) : jamais écrits par saveEntry / saveMany. Le statut
    // groupé, le volet ou une page ancienne renvoient l'atelier entier : une liste périmée effacerait un lien
    // ajouté ailleurs, ou en remettrait un retiré. Une valeur reçue ici est ignorée ; seule l'action
    // lienAtelier (ajouter / retirer un lien précis) les modifie, et la restauration de la Corbeille.
    // Durée en minutes (AG-017). Absente de l'envoi (client d'avant, en
    // cache) : la colonne n'est pas touchée, la durée déjà saisie reste.
    // Vide, pareil (AG-062, écart de Codex, 16/11/2026) : un onglet ouvert
    // avant le remplissage renvoie l'ancienne durée vide (statut groupé, volet)
    // et effaçait la valeur en base. Aucun écran ne vide une durée (requise
    // depuis le 03/10) ; une création sans durée reste à NULL.
    if (array_key_exists('duree', $d)) {
        $v = $d['duree'];
        if (is_array($v) || is_object($v)) { $err = 'duree : valeur invalide'; return null; }
        $v = trim((string) $v);
        if ($v === '') { /* vide = non envoyée : la valeur en base reste */ }
        elseif (!preg_match('/^\d+$/', $v) || (int) $v < 30 || (int) $v > 480 || (int) $v % 30) {
            $err = "duree : « $v » n'est pas une durée valide (30 à 480 minutes, par demi-heure)"; return null;
        } else $l['duree'] = (int) $v;
    }
    return $l;
}

// Le client envoie les matériels sous le nom de la liste Admin (« Vidéo-
// projecteur ») ; la base garde le nom d'origine de la colonne
// (« Videoprojecteur »). Même rapprochement que _normMat du GAS.
function api_materiel_canonique(PDO $db, mixed $brut): array
{
    if (is_string($brut)) {
        $s = trim($brut);
        $j = str_starts_with($s, '[') ? json_decode($s, true) : null;
        $brut = is_array($j) ? $j : ($s === '' ? [] : explode(str_contains($s, '|') ? '|' : ',', $s));
    }
    if (!is_array($brut)) return [];
    $connus = [];
    $liste = api_liste((string) ($db->query("SELECT valeur FROM config WHERE cle = 'list_materiels'")->fetchColumn() ?: ''));
    foreach (array_merge(IMPORT_COLONNES_MATERIEL, $liste) as $nom) {
        $connus[api_norm_mat((string) $nom)] ??= (string) $nom;
    }
    $sortie = [];
    foreach ($brut as $m) {
        $m = trim((string) $m);
        if ($m === '') continue;
        $nom = mb_substr($connus[api_norm_mat($m)] ?? $m, 0, 100);
        $sortie[$nom] = true;
    }
    return array_keys($sortie);
}

// Port de _normMat (GAS_NEWGEN.js:998).
function api_norm_mat(string $s): string
{
    $s = mb_strtolower(trim($s));
    $s = strtr($s, ['é' => 'e', 'è' => 'e', 'ê' => 'e', 'ë' => 'e', 'à' => 'a', 'â' => 'a', 'ä' => 'a',
        'î' => 'i', 'ï' => 'i', 'ô' => 'o', 'ö' => 'o', 'ù' => 'u', 'û' => 'u', 'ü' => 'u', 'ç' => 'c']);
    $s = preg_replace('/[^a-z0-9]/', '', $s);
    return preg_replace('/s$/', '', $s);
}

// JSON reçu en texte ou déjà décodé → tableau, sinon null.
function api_objet(mixed $v): ?array
{
    if (is_array($v)) return $v;
    if (is_string($v) && $v !== '') {
        $d = json_decode($v, true);
        return is_array($d) ? $d : null;
    }
    return null;
}

// ── Journal ───────────────────────────────────────────────────────────────

// AG-011, amendement 1 : le journal attribue l'accès à la personne
// CONNECTÉE (celle du jeton) ; le conseiller choisi dans le sélecteur
// d'Index, qui peut être un autre, va dans ref.
function action_log_acces_index(PDO $db, array $p, array $session): array
{
    api_journal($db, 'accesIndex', $session['conseiller'], (string) ($p['conseiller'] ?? ''), $session['role'], 1, 0, (string) ($p['userAgent'] ?? ''), 'index.html');
    return ['ok' => true];
}

function action_get_logs(PDO $db, array $p): array
{
    $n = max(1, min(1000, (int) ($p['n'] ?? 100) ?: 100));
    $site = journal_colonne_site($db) ? 'site' : "'' AS site";
    // sansAdmin (AG-036, 28/10/2026) : les passages réussis du rôle Admin sont
    // écartés AVANT la limite, sinon ils occupaient 418 des 500 lignes et
    // l'équipe ne remontait qu'à 13 jours. Les échecs restent toujours.
    $admin = "role = 'admin' AND succes = 1";
    $sansAdmin = !empty($p['sansAdmin']);
    $l = $db->query("SELECT id, horodatage, action, conseiller, ref, role, succes, tentatives, user_agent, source, $site FROM journal"
        . ($sansAdmin ? " WHERE NOT ($admin)" : '') . " ORDER BY id DESC LIMIT $n")->fetchAll(PDO::FETCH_ASSOC);
    $r = ['ok' => true];
    if ($sansAdmin) {
        // Lignes écartées sur la même période que les lignes rendues. Aucune
        // ligne rendue : total sur tout le journal, dit comme tel (toutJournal),
        // jamais « 0 » par défaut (AG-036, Codex n° 2).
        $plusAncien = $l ? (int) end($l)['id'] : 0;
        $s = $db->prepare("SELECT COUNT(*) FROM journal WHERE $admin AND id >= ?");
        $s->execute([$plusAncien]);
        $r['nbMasques'] = (int) $s->fetchColumn();
        if (!$l) $r['toutJournal'] = true;
    }
    $paris = new DateTimeZone('Europe/Paris');
    return $r + ['logs' => array_map(fn($r) => [
        // Même format que le GAS : ISO 8601 en UTC.
        'timestamp' => (new DateTimeImmutable($r['horodatage'], $paris))->setTimezone(new DateTimeZone('UTC'))->format('Y-m-d\TH:i:s.v\Z'),
        'conseiller' => $r['conseiller'], 'role' => $r['role'],   // vide = inconnu (tâche, nom inexistant) : plus de « user » par défaut
        'success' => (int) $r['succes'] === 1, 'tentatives' => (int) $r['tentatives'],
        'user_agent' => $r['user_agent'], 'source' => $r['source'], 'site' => $r['site'], 'action' => $r['action'], 'ref' => $r['ref'],
    ], $l)];
}

// ── Configuration (admin) ─────────────────────────────────────────────────

function api_set_config(PDO $db, string $cle, string $valeur): void
{
    $db->prepare('INSERT INTO config (cle, valeur) VALUES (?, ?) ON DUPLICATE KEY UPDATE valeur = VALUES(valeur)')->execute([$cle, $valeur]);
}

function action_set_config(PDO $db, array $p): array
{
    $cle = trim((string) ($p['key'] ?? ''));
    if ($cle === '') return ['ok' => false, 'error' => 'Clé manquante'];
    if (mb_strlen($cle) > 100) return ['ok' => false, 'error' => 'Clé trop longue'];
    $v = $p['value'] ?? '';
    api_set_config($db, $cle, is_array($v) ? json_encode($v, JSON_UNESCAPED_UNICODE) : (string) $v);
    return ['ok' => true];
}

// saveVisibility / saveColors / saveEmails : un objet JSON sous une clé.
function action_set_json(PDO $db, string $cle, mixed $v): array
{
    $o = api_objet($v) ?? [];
    api_set_config($db, $cle, $o === [] ? '{}' : json_encode($o, JSON_UNESCAPED_UNICODE));
    return ['ok' => true];
}

function action_save_lists(PDO $db, array $p): array
{
    $lists = api_objet($p['lists'] ?? null) ?? [];
    // Structures partenaires (AG-069) : jamais un nom de conseiller (casse et accents ignorés), sinon un menu
    // ambigu ; aucune n'a de compte. Page ancienne sans `structures` : la liste en base est gardée.
    $nomsC = array_map(fn($n) => mb_strtolower(trim((string) $n)), (array) ($lists['conseillers'] ?? []));
    foreach ((array) ($lists['structures'] ?? []) as $n) {
        if (mb_strlen(trim((string) $n)) > 100) return ['ok' => false, 'error' => 'Structure partenaire : nom trop long (maximum 100 caractères)'];
        if (in_array(mb_strtolower(trim((string) $n)), $nomsC, true)) return ['ok' => false, 'error' => '« ' . trim((string) $n) . ' » est déjà un conseiller : une structure partenaire a un autre nom.'];
    }
    $db->beginTransaction();
    try {
        foreach (array_key_exists('structures', $lists) ? ['statuts', 'conseillers', 'publics', 'materiels', 'structures'] : ['statuts', 'conseillers', 'publics', 'materiels'] as $k) {
            $v = is_array($lists[$k] ?? null) ? array_map('strval', $lists[$k]) : [];
            api_set_config($db, "list_$k", implode("\n", $v));
        }
        // Comme _ensureCompte : tout conseiller de la liste a un compte. Créé
        // sans mot de passe utilisable : l'admin le réinitialise pour en
        // obtenir un provisoire.
        $ins = $db->prepare("INSERT IGNORE INTO comptes (conseiller, hash, role, actif, doit_changer) VALUES (?, NULL, 'user', 1, 1)");
        foreach ((array) ($lists['conseillers'] ?? []) as $nom) {
            $nom = trim((string) $nom);
            if ($nom !== '' && mb_strlen($nom) <= 100) $ins->execute([$nom]);
        }
        // Un conseiller retiré de la liste perd son compte (sinon il restait dans les menus de connexion). Jamais un
        // admin ni un superviseur ; jamais si la page n'a pas envoyé de liste de conseillers (page ancienne, liste vide).
        $gardes = array_values(array_filter(array_map(fn($n) => trim((string) $n), (array) ($lists['conseillers'] ?? [])), fn($n) => $n !== ''));
        if (array_key_exists('conseillers', $lists) && $gardes) {
            $ph = implode(',', array_fill(0, count($gardes), '?'));
            $db->prepare("DELETE FROM sessions WHERE conseiller IN (SELECT conseiller FROM comptes WHERE role = 'user' AND conseiller NOT IN ($ph))")->execute($gardes);
            $db->prepare("DELETE FROM comptes WHERE role = 'user' AND conseiller NOT IN ($ph)")->execute($gardes);
        }
        $db->commit();
    } catch (Throwable $e) { $db->rollBack(); throw $e; }
    return ['ok' => true];
}

// ── Comptes ───────────────────────────────────────────────────────────────

function action_save_compte(PDO $db, array $p): array
{
    $nom = trim((string) ($p['conseiller'] ?? ''));
    if ($nom === '') return ['ok' => false, 'error' => 'Nom manquant'];
    $s = $db->prepare('SELECT role, actif FROM comptes WHERE conseiller = ?');
    $s->execute([$nom]);
    $c = $s->fetch(PDO::FETCH_ASSOC);
    if (!$c) return ['ok' => false, 'error' => 'Compte introuvable'];
    $role = isset($p['role']) ? (string) $p['role'] : $c['role'];
    if (!in_array($role, ['admin', 'superviseur', 'user'], true)) return ['ok' => false, 'error' => 'Rôle inconnu'];
    $actif = isset($p['actif']) ? ((string) $p['actif'] === 'NON' ? 0 : 1) : (int) $c['actif'];
    $db->prepare('UPDATE comptes SET role = ?, actif = ? WHERE conseiller = ?')->execute([$role, $actif, $nom]);
    // Rôle changé : ses connexions en cours tombent, sinon il garderait
    // jusqu'à 6 h les droits d'avant. L'interrupteur « actif » (accès Admin)
    // n'a pas besoin de ça : il est relu à chaque action d'administration,
    // et couper les sessions déconnecterait aussi Index.
    if ($role !== $c['role']) {
        $db->prepare('DELETE FROM sessions WHERE conseiller = ?')->execute([$nom]);
    }
    return ['ok' => true];
}

function action_reset_password(PDO $db, array $p): array
{
    $nom = trim((string) ($p['conseiller'] ?? ''));
    if ($nom === '') return ['ok' => false, 'error' => 'Nom manquant'];
    // Sans caractères ambigus (0/O, 1/l/I) : il sera recopié à la main.
    $alphabet = 'abcdefghjkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    $mdp = '';
    for ($i = 0; $i < 12; $i++) $mdp .= $alphabet[random_int(0, strlen($alphabet) - 1)];
    $u = $db->prepare('UPDATE comptes SET hash = ?, doit_changer = 1 WHERE conseiller = ?');
    $u->execute([password_hash(hash('sha256', $mdp), PASSWORD_DEFAULT), $nom]);
    if ($u->rowCount() === 0) return ['ok' => false, 'error' => 'Conseiller introuvable'];
    api_apres_changement_mdp($db, $nom, null);
    $db->prepare('DELETE FROM tentatives WHERE conseiller = ?')->execute([$nom]);
    return ['ok' => true, 'newPassword' => $mdp];
}

// Admin : change le mot de passe d'un compte (écran « Changer mon mot de
// passe »). Le mot de passe ACTUEL de ce compte est exigé (audit du
// 24/09/2026 : sans lui, un Admin resté ouvert suffisait à prendre le
// compte) ; un échec compte comme une connexion ratée. Pour un collègue qui
// a oublié le sien : resetPassword, ou « mot de passe oublié ».
function action_set_password(PDO $db, array $p, array $session): array
{
    $nom = trim((string) ($p['conseiller'] ?? ''));
    $actuel = trim((string) ($p['currentPwd'] ?? ''));
    if ($nom === '' || $actuel === '') return ['ok' => false, 'error' => 'Mot de passe actuel requis'];
    $bloque = api_blocage($db, $nom);
    if ($bloque !== null) return ['ok' => false, 'error' => $bloque];
    $s = $db->prepare('SELECT hash FROM comptes WHERE conseiller = ?');
    $s->execute([$nom]);
    $hash = $s->fetchColumn();
    if (!$hash || !password_verify(hash('sha256', $actuel), $hash)) {
        if ($hash !== false) api_echec_mdp($db, $nom, '', 'admin');
        return ['ok' => false, 'error' => 'Mot de passe actuel incorrect'];
    }
    $garder = $nom === ($session['conseiller'] ?? '') ? ($session['jeton_hash'] ?? null) : null;
    return api_changer_mdp($db, $nom, (string) ($p['password'] ?? ''), $garder);
}

// Conseiller : change SON mot de passe — toujours celui du jeton. Le mot de
// passe actuel est exigé, sauf pour quitter un mot de passe provisoire
// (doit_changer = 1) : sans lui, une session restée ouverte suffisait à
// prendre le compte (audit Codex du 06/10/2026, n° 2 ; AG-023, option 1).
// Un échec compte comme une connexion ratée.
function action_self_set_password(PDO $db, array $p, array $session): array
{
    $nom = (string) $session['conseiller'];
    // Même verrou que le passage à « doit changer » (AG-060, Codex) ; schémas préparés AVANT la transaction (un
    // CREATE TABLE la validerait en cours de route). Le jeton est revérifié sous le verrou.
    require_once __DIR__ . '/reinit.php';
    reinit_schema($db);
    $db->beginTransaction();
    try {
        $r = api_self_set_password_verrou($db, $p, $session, $nom);
        if ($db->inTransaction()) $db->commit();   // l'échec de l'actuel reste compté (api_echec_mdp)
        return $r;
    } catch (Throwable $e) {
        if ($db->inTransaction()) $db->rollBack();
        throw $e;
    }
}

function api_self_set_password_verrou(PDO $db, array $p, array $session, string $nom): array
{
    $s = $db->prepare('SELECT hash, doit_changer FROM comptes WHERE conseiller = ? FOR UPDATE');
    $s->execute([$nom]);
    $c = $s->fetch(PDO::FETCH_ASSOC);
    if (!$c) return ['ok' => false, 'error' => 'Conseiller introuvable'];
    $j = $db->prepare('SELECT 1 FROM sessions WHERE jeton_hash = ? AND expire > NOW()');
    $j->execute([(string) ($session['jeton_hash'] ?? '')]);
    if (!$j->fetchColumn()) return ['ok' => false, 'error' => 'Non autorisé : jeton manquant ou expiré', 'auth' => true];
    if ((int) $c['doit_changer'] !== 1) {
        $bloque = api_blocage($db, $nom);
        if ($bloque !== null) return ['ok' => false, 'error' => $bloque];
        $actuel = trim((string) ($p['currentPwd'] ?? ''));
        if ($actuel === '') return ['ok' => false, 'error' => 'Mot de passe actuel requis'];
        if ($c['hash'] === null || !password_verify(hash('sha256', $actuel), $c['hash'])) {
            api_echec_mdp($db, $nom, '', '');
            return ['ok' => false, 'error' => 'Mot de passe actuel incorrect'];
        }
    }
    return api_changer_mdp($db, $session['conseiller'], (string) ($p['password'] ?? ''), $session['jeton_hash'] ?? null);
}

// Après tout changement de mot de passe (audit Codex du 06/10/2026, n° 3 et
// 5) : les liens « mot de passe oublié » en cours tombent, et les autres
// connexions du compte avec — sinon un jeton ou un lien copié survivait au
// changement. $garder : empreinte de la session qui fait le changement, qui
// reste ouverte (null : toutes tombent).
function api_apres_changement_mdp(PDO $db, string $nom, ?string $garder): void
{
    require_once __DIR__ . '/reinit.php';
    reinit_schema($db);
    $db->prepare('UPDATE reinitialisations SET utilise = 1 WHERE conseiller = ?')->execute([$nom]);
    $db->prepare('DELETE FROM sessions WHERE conseiller = ? AND jeton_hash <> ?')->execute([$nom, (string) $garder]);
    // Sa session de la page TS (AG-042) tombe aussi.
    $db->prepare('DELETE FROM sessions WHERE conseiller = ?')->execute(['ts:' . $nom]);
}

// Règle du mot de passe (API_MDP_POLITIQUE), unique : au choix d'un mot de passe ET à chaque
// connexion (AG-060, 13/11/2026 : un mot de passe hors règle n'est plus accepté sans changement).
function api_mdp_conforme(string $mdp): bool
{
    return strlen($mdp) >= 12 && preg_match('/[A-Z]/', $mdp) && preg_match('/[a-z]/', $mdp)
        && preg_match('/[0-9]/', $mdp) && preg_match('/[^A-Za-z0-9]/', $mdp);
}

function api_changer_mdp(PDO $db, string $nom, string $mdp, ?string $garder = null): array
{
    $mdp = trim($mdp);
    if ($nom === '' || $mdp === '') return ['ok' => false, 'error' => 'Paramètres manquants'];
    if (!api_mdp_conforme($mdp)) {
        return ['ok' => false, 'error' => API_MDP_POLITIQUE];
    }
    $u = $db->prepare('UPDATE comptes SET hash = ?, doit_changer = 0 WHERE conseiller = ?');
    $u->execute([password_hash(hash('sha256', $mdp), PASSWORD_DEFAULT), $nom]);
    if ($u->rowCount() === 0) {
        // rowCount vaut 0 aussi si rien n'a changé : vérifier l'existence.
        $s = $db->prepare('SELECT 1 FROM comptes WHERE conseiller = ?');
        $s->execute([$nom]);
        if (!$s->fetchColumn()) return ['ok' => false, 'error' => 'Conseiller introuvable'];
    }
    api_apres_changement_mdp($db, $nom, $garder);
    return ['ok' => true];
}

// ── Usage des onglets (29/09/2026) ────────────────────────────────────────
// Compteurs ANONYMES : la session prouve seulement qu'un agent est connecté,
// son nom n'est jamais écrit. Le client envoie un lot par visite (fermeture
// ou mise en arrière-plan de l'onglet du navigateur).
const USAGE_MOIS = 24;
const USAGE_SITES = ['newgen', 'nextstep'];
const USAGE_PAGES = ['index', 'admin'];

function usage_schema(PDO $db): void
{
    foreach (import_requetes_schema() as $sql) {
        if (str_contains($sql, 'usage_onglets')) $db->exec($sql);
    }
}

function action_usage_onglets(PDO $db, array $p): array
{
    $site = (string) ($p['site'] ?? '');
    $page = (string) ($p['page'] ?? '');
    $vues = json_decode((string) ($p['vues'] ?? ''), true);
    if (!in_array($site, USAGE_SITES, true) || !in_array($page, USAGE_PAGES, true) || !is_array($vues)) {
        return ['ok' => false, 'error' => 'Paramètres invalides'];
    }
    // Garde-fous : noms d'onglet courts et sans surprise, 30 onglets et
    // 500 ouvertures au plus par envoi.
    $lignes = [];
    foreach (array_slice($vues, 0, 30, true) as $onglet => $n) {
        if (!is_string($onglet) || !preg_match('/^[a-z0-9_]{1,40}$/', $onglet)) continue;
        $n = (int) $n;
        if ($n >= 1) $lignes[$onglet] = min($n, 500);
    }
    if (!$lignes) return ['ok' => true, 'enregistres' => 0];
    usage_schema($db);
    $s = $db->prepare('INSERT INTO usage_onglets (jour, site, page, onglet, vues) VALUES (?, ?, ?, ?, ?)
                       ON DUPLICATE KEY UPDATE vues = vues + VALUES(vues)');
    $jour = date('Y-m-d');   // heure de Paris, pas CURDATE() (serveur MySQL possiblement en UTC)
    foreach ($lignes as $onglet => $n) $s->execute([$jour, $site, $page, $onglet, $n]);
    return ['ok' => true, 'enregistres' => count($lignes)];
}

// 12 dernières semaines, par semaine ISO ; purge au-delà de 24 mois.
function action_get_usage_onglets(PDO $db): array
{
    usage_schema($db);
    $db->exec('DELETE FROM usage_onglets WHERE jour < CURDATE() - INTERVAL ' . USAGE_MOIS . ' MONTH');
    $l = $db->query("SELECT DATE_FORMAT(jour, '%x-S%v') AS semaine, site, page, onglet, SUM(vues) AS vues
                     FROM usage_onglets WHERE jour >= CURDATE() - INTERVAL 12 WEEK
                     GROUP BY semaine, site, page, onglet ORDER BY semaine, site, page, onglet")->fetchAll(PDO::FETCH_ASSOC);
    return ['ok' => true, 'usage' => array_map(fn($r) => [
        'semaine' => $r['semaine'], 'site' => $r['site'], 'page' => $r['page'],
        'onglet' => $r['onglet'], 'vues' => (int) $r['vues'],
    ], $l)];
}

// ── Corbeille (AG-014) ────────────────────────────────────────────────────

// Un conseiller (hors admin/superviseur) ne voit et ne restaure que les
// ateliers qu'il animait ou co-animait au moment de la suppression (AG-034,
// 27/10/2026). Comparaison faite par la base, avec la collation des colonnes
// d'ateliers (utf8mb4_unicode_ci : casse et accents ignorés), comme pour les
// avis (avis.php) — choix de l'utilisateur après la réponse de Codex.
// $limite = null : tout.
function corbeille_filtre_sql(?string $limite): array
{
    if ($limite === null) return ['', []];
    $champ = fn($c) => "CONVERT(JSON_UNQUOTE(JSON_EXTRACT(donnees, '$.$c')) USING utf8mb4) COLLATE utf8mb4_unicode_ci";
    return [' AND ? <> \'\' AND (' . $champ('conseiller') . ' = ? OR ' . $champ('co_animateur') . ' = ?)', [$limite, $limite, $limite]];
}

function action_get_corbeille(PDO $db, ?string $limite = null): array
{
    corbeille_schema($db);
    $db->exec('DELETE FROM ateliers_corbeille WHERE supprime_le < NOW() - INTERVAL ' . CORBEILLE_JOURS . ' DAY');
    [$filtre, $params] = corbeille_filtre_sql($limite);
    $s = $db->prepare("SELECT id, donnees, supprime_le, supprime_par FROM ateliers_corbeille WHERE 1 $filtre ORDER BY supprime_le DESC");
    $s->execute($params);
    $l = $s->fetchAll(PDO::FETCH_ASSOC);
    // `filtre` : la vue dit au conseiller qu'il ne voit que ses ateliers ;
    // l'Admin, même sur Index, voit tout (amendement Codex, AG-034).
    return ['ok' => true, 'jours' => CORBEILLE_JOURS, 'filtre' => $limite !== null, 'ateliers' => array_map(function ($r) {
        $e = json_decode($r['donnees'], true) ?: [];
        return ['_id' => $r['id'], 'supprime_le' => $r['supprime_le'], 'supprime_par' => $r['supprime_par'],
                'date' => $e['date'] ?? '', 'horaire' => $e['horaire'] ?? '', 'thematique' => $e['thematique'] ?? '',
                'commune' => $e['commune'] ?? '', 'conseiller' => $e['conseiller'] ?? '',
                // Pour repérer l'atelier dans la liste (02/10/2026).
                '_n' => $e['_n'] ?? '', 'statut' => $e['statut'] ?? '', 'lieu' => $e['lieu'] ?? '',
                'orienteur' => $e['orienteur'] ?? '', 'public' => $e['public'] ?? ''];
    }, $l)];
}

// Remet l'atelier tel qu'il était. Refusé si un atelier de même _id existe
// (recréé entre-temps) : jamais d'écrasement silencieux.
// Liens Partage47 d'un atelier (AG-065, amendement 2 de Codex) : une action dédiée, qui ajoute ou retire
// UN lien sur la valeur en base (verrou FOR UPDATE), jamais une liste entière recopiée d'une page.
// Rejouable : ajouter un lien déjà présent ou retirer un lien absent ne change rien et le dit (deja).
// Journal : identifiant et opération seulement, jamais l'adresse (elle peut ouvrir un document).
function action_lien_atelier(PDO $db, array $p, string $acteur = ''): array
{
    ateliers_colonne_duree($db);
    $id = trim((string) ($p['_id'] ?? ''));
    $op = (string) ($p['op'] ?? '');
    $url = trim((string) ($p['url'] ?? ''));
    $titre = trim((string) ($p['titre'] ?? ''));
    if ($id === '' || !in_array($op, ['ajouter', 'retirer', 'renommer'], true)) return ['ok' => false, 'error' => 'Demande de lien invalide'];
    if (($raison = api_lien_partage_raison($url)) !== '') return ['ok' => false, 'error' => $raison];
    if (($op === 'ajouter' || $op === 'renommer') && (mb_strlen($titre) > 80 || preg_match('/[\x00-\x1F\x7F]/', $titre))) return ['ok' => false, 'error' => 'Titre invalide (80 caractères au plus)'];
    $db->beginTransaction();
    try {
        $s = $db->prepare('SELECT liens FROM ateliers WHERE id = ? FOR UPDATE');
        $s->execute([$id]);
        $brut = $s->fetchColumn();
        if ($brut === false) { $db->rollBack(); return ['ok' => false, 'error' => 'Atelier introuvable']; }
        $liens = api_liens_lus($brut);
        $present = in_array($url, array_column($liens, 'url'), true);
        // Renommer (23/11/2026, demande de l'utilisateur) : seul le titre du lien change ; même titre = rien à faire.
        if ($op === 'renommer' && !$present) { $db->rollBack(); return ['ok' => false, 'error' => 'Ce lien n\'est plus attaché à l\'atelier']; }
        $memeTitre = $op === 'renommer' && in_array(['titre' => $titre, 'url' => $url], $liens, true);
        if (($op === 'ajouter' && $present) || ($op === 'retirer' && !$present) || $memeTitre) {
            $db->rollBack();
            return ['ok' => true, 'liens' => $liens, 'deja' => true];
        }
        if ($op === 'ajouter') {
            if (count($liens) >= API_LIENS_MAX) { $db->rollBack(); return ['ok' => false, 'error' => API_LIENS_MAX . ' liens au plus par atelier']; }
            $liens[] = ['titre' => $titre, 'url' => $url];
        } elseif ($op === 'renommer') {
            $liens = array_map(fn($x) => $x['url'] === $url ? ['titre' => $titre, 'url' => $url] : $x, $liens);
        } else {
            $liens = array_values(array_filter($liens, fn($x) => $x['url'] !== $url));
        }
        $db->prepare('UPDATE ateliers SET liens = ? WHERE id = ?')
           ->execute([$liens ? json_encode($liens, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null, $id]);
        api_journal($db, 'lienAtelier', $acteur, mb_substr("$id $op", 0, 100), '', 1, 0, '', '');
        $db->commit();
    } catch (Throwable $e) { $db->rollBack(); throw $e; }
    return ['ok' => true, 'liens' => $liens];
}

function action_restaurer_corbeille(PDO $db, array $p, string $acteur, ?string $limite = null): array
{
    $id = trim((string) ($p['_id'] ?? ''));
    if ($id === '') return ['ok' => false, 'error' => 'ID manquant'];
    corbeille_schema($db);
    // Une seule transaction : vérification, écriture et retrait de la
    // corbeille passent ensemble ou pas du tout (amendement AG-014).
    $db->beginTransaction();
    try {
        // Atelier d'un autre : introuvable, même réponse qu'un atelier absent (AG-034).
        [$filtre, $params] = corbeille_filtre_sql($limite);
        $s = $db->prepare("SELECT donnees FROM ateliers_corbeille WHERE id = ? $filtre FOR UPDATE");
        $s->execute(array_merge([$id], $params));
        $donnees = $s->fetchColumn();
        $s = $db->prepare('SELECT 1 FROM ateliers WHERE id = ? FOR UPDATE');
        $s->execute([$id]);
        $d = $donnees === false ? null : json_decode($donnees, true);
        // Atelier supprimé avant le champ « Ouvert à tous » (AG-047, Codex n° 1) :
        // sa copie n'en a pas, il revient à « Non » comme les ateliers d'avant.
        // Seul ce chemin le pose : une création ordinaire sans lui est refusée.
        if (is_array($d) && !array_key_exists('ouvert_a_tous', $d)) $d['ouvert_a_tous'] = 'Non';
        $err = null;
        if ($donnees === false) $err = 'Atelier absent de la corbeille (déjà restauré ou purgé)';
        elseif ($s->fetchColumn() !== false) $err = 'Un atelier avec cet identifiant existe déjà';
        elseif (!is_array($d)) $err = 'Données de la corbeille illisibles';
        // Chemin d'écriture normal : validé comme une saisie, numéro d'origine repris.
        elseif (api_ecrire_atelier($db, $d, $err, $acteur, (int) ($d['_n'] ?? 0) ?: null) !== null) {
            // Liens de la copie (AG-065, Codex n° 3) : remis tels quels, les seuls encore valides.
            $liens = api_liens_lus($d['liens'] ?? []);
            if ($liens) $db->prepare('UPDATE ateliers SET liens = ? WHERE id = ?')->execute([json_encode($liens, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), $id]);
            $db->prepare('DELETE FROM ateliers_corbeille WHERE id = ?')->execute([$id]);
        }
        if ($err !== null) { $db->rollBack(); return ['ok' => false, 'error' => $err]; }
        $db->commit();
    } catch (Throwable $e) { $db->rollBack(); throw $e; }
    return ['ok' => true, 'entry' => api_atelier_par_id($db, $id)];
}

// Suppression définitive avant les 30 jours (13/10/2026, AG-024, amendé par
// Codex). Réservée admin/superviseur, même quand la Corbeille est ouverte aux
// conseillers (api.php ne l'ajoute pas à la porte « corbeille ouverte »).
// `ids` : tableau JSON (pas de séparateur ambigu), 200 au plus. Une seule
// transaction : retrait de la corbeille, avis et jeton QR de ces ateliers (s'ils
// n'ont pas été recréés), une ligne de journal par atelier — tout ou rien.
const CORBEILLE_PURGE_MAX = 200;
function action_purger_corbeille(PDO $db, array $p, array $session): array
{
    $ids = json_decode((string) ($p['ids'] ?? ''), true);
    if (!is_array($ids)) return ['ok' => false, 'error' => 'Liste d\'ateliers manquante'];
    $ids = array_values(array_unique(array_map(fn($x) => trim((string) $x), $ids)));
    $ids = array_values(array_filter($ids, fn($x) => $x !== ''));
    if (!$ids) return ['ok' => false, 'error' => 'Liste d\'ateliers manquante'];
    if (count($ids) > CORBEILLE_PURGE_MAX) return ['ok' => false, 'error' => 'Trop d\'ateliers d\'un coup (' . CORBEILLE_PURGE_MAX . ' au plus)'];
    foreach ($ids as $id) if (mb_strlen($id) > 64) return ['ok' => false, 'error' => '_id trop long'];
    // Tables créées avant la transaction : un CREATE TABLE la validerait.
    corbeille_schema($db);
    avis_schema($db);
    journal_colonne_site($db);   // son ALTER éventuel validerait aussi la transaction
    $ph = implode(',', array_fill(0, count($ids), '?'));
    $db->beginTransaction();
    try {
        $s = $db->prepare("SELECT id FROM ateliers_corbeille WHERE id IN ($ph) FOR UPDATE");
        $s->execute($ids);
        $trouves = $s->fetchAll(PDO::FETCH_COLUMN);
        if ($trouves) {
            $ph2 = implode(',', array_fill(0, count($trouves), '?'));
            $db->prepare("DELETE FROM ateliers_corbeille WHERE id IN ($ph2)")->execute($trouves);
            foreach (['avis', 'avis_jetons'] as $t) {
                $db->prepare("DELETE FROM $t WHERE atelier_id IN ($ph2) AND atelier_id NOT IN (SELECT id FROM ateliers)")->execute($trouves);
            }
            foreach ($trouves as $id) {
                api_journal($db, 'purgerCorbeille', $session['conseiller'], $id, $session['role'], 1, 0, '', 'admin');
            }
        }
        $db->commit();
    } catch (Throwable $e) { $db->rollBack(); throw $e; }
    return ['ok' => true, 'supprimes' => count($trouves)];
}

// ── Sauvegardes (AG-014) : état en lecture seule, copie à la demande ─────

function action_etat_sauvegardes(): array
{
    require_once __DIR__ . '/copie.php';
    $d = sauvegarde_dossier();
    $f = glob("$d/ateliers-*.sql.gz") ?: [];
    rsort($f);
    // Marqueur déposé par le workflow de la copie chiffrée (ateliers-backups).
    $m = "$d/.derniere-copie-chiffree";
    return ['ok' => true, 'jours' => SAUVEGARDE_JOURS,
        'copies' => array_map(fn($x) => ['nom' => basename($x), 'ko' => (int) ceil(filesize($x) / 1024), 'date' => date('Y-m-d H:i:s', filemtime($x))], $f),
        'chiffree' => is_file($m) ? trim((string) file_get_contents($m)) : ''];
}

// Au plus une copie toutes les 5 minutes : le bouton ne doit pas pouvoir
// remplir l'espace disque du compte.
function action_copie_maintenant(): array
{
    require_once __DIR__ . '/copie.php';
    $f = glob(sauvegarde_dossier() . '/ateliers-*.sql.gz') ?: [];
    $derniere = $f ? max(array_map('filemtime', $f)) : 0;
    if ($derniere > time() - 300) return ['ok' => false, 'error' => 'Une copie a déjà été faite il y a moins de 5 minutes.'];
    $r = sauvegarde_faire();
    return $r['ok'] ? ['ok' => true, 'fichier' => $r['fichier']] : ['ok' => false, 'error' => 'Copie impossible : ' . $r['message']];
}
