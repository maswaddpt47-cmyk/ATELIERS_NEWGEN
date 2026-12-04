<?php
// Bilan mensuel des ateliers, envoyé à la superviseure (demande de
// l'utilisateur, 03/10/2026).
//
//   php ~/www/api/lib/bilan.php                    envoi réel, mois écoulé
//   php ~/www/api/lib/bilan.php --mois=2026-09     un autre mois
//   php ~/www/api/lib/bilan.php --test=adresse     un seul mail [TEST] à
//                                                  cette adresse, rien d'autre
//   php ~/www/api/lib/bilan.php --mois=AAAA-MM --chiffres
//                                                  JSON de nombres seulement (AG-072),
//                                                  ni mail ni journal : sert à la comparaison automatique
//
// Lancé le 5 de chaque mois par une tâche planifiée Alwaysdata (cron `0 8 5 * *`,
// décalé du 1er au 5 le 03/11/2026 à la demande de l'utilisateur : laisser aux
// conseillers le temps de mettre à jour leurs ateliers du mois écoulé).
//
// Destinataires : comptes « superviseur » actifs ayant une adresse dans
// Listes → mails. Contenu : chiffres du mois comparés au mois précédent, par
// conseiller, par partenaire, points d'attention ; depuis le 04/10/2026,
// qualité des ateliers réalisés : fiches bilan et avis des stagiaires, en
// chiffres seulement — jamais les remarques libres, qui ne partent pas par
// mail. Ni par conseiller : la satisfaction n'est pas une évaluation d'agent.
//
// N'écrit sur la sortie qu'un décompte, jamais de nom ni d'adresse : la
// sortie finit dans les journaux de tâches et les mails d'erreur.

if (PHP_SAPI !== 'cli') { http_response_code(403); exit; }

require_once __DIR__ . '/base.php';
require_once __DIR__ . '/mail.php';
require_once __DIR__ . '/api.php';   // api_config_base, api_json, api_journal

const BILAN_URL_APPLI = 'https://maswaddpt47-cmyk.github.io/ateliers-cd47_NextStep/';
// Mail de test seulement (demande de l'utilisateur, 15/11/2026) : rappel de
// la vérification avant l'envoi automatique du 5.
const BILAN_VERIF_TEST = 'À vérifier avant l\'envoi automatique du 5 : soumettez ce mail à Claude (captures) pour le comparer au recomptage indépendant (dépôt ateliers-backups, Actions, « Bilan mensuel — recomptage indépendant »).';
const BILAN_MOIS_FR = ['', 'janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'];

$test = null;
$chiffres = false;   // --chiffres : JSON de nombres, rien n'est envoyé ni journalisé (AG-072)
$mois = date('Y-m', strtotime('first day of last month'));
foreach (array_slice($argv, 1) as $arg) {
    if (str_starts_with($arg, '--test=')) $test = substr($arg, 7);
    elseif (str_starts_with($arg, '--mois=')) $mois = substr($arg, 7);
    elseif ($arg === '--chiffres') $chiffres = true;
    else {
        // Option inconnue : on s'arrête. Le 03/10/2026, un « --adresse » sans
        // « test= » a lancé un envoi réel toutes les 5 minutes.
        fwrite(STDERR, "bilan : option inconnue (attendu --test=adresse, --mois=AAAA-MM ou --chiffres)\n");
        exit(1);
    }
}
if ($chiffres && $test !== null) {
    fwrite(STDERR, "bilan : --chiffres ne se combine pas avec --test\n");
    exit(1);
}
if ($test !== null && !filter_var($test, FILTER_VALIDATE_EMAIL)) {
    fwrite(STDERR, "bilan : adresse de test invalide\n");
    exit(1);
}
if (!preg_match('/^(\d{4})-(0[1-9]|1[0-2])$/', $mois, $m)) {
    fwrite(STDERR, "bilan : mois invalide (attendu AAAA-MM)\n");
    exit(1);
}
// Mois terminés seulement (AG-038, choix de l'utilisateur du 28/10/2026) : un
// mois en cours compterait les ateliers à venir, que l'écran met à part.
if ($mois >= date('Y-m')) {
    fwrite(STDERR, "bilan : mois $mois pas encore terminé (seuls les mois écoulés sont envoyés)\n");
    exit(1);
}

$db = api_base();
ateliers_colonne_duree($db);
$debut = "$mois-01";
$fin = date('Y-m-t', strtotime($debut));
$precDebut = date('Y-m-01', strtotime("$debut -1 month"));
$precFin = date('Y-m-t', strtotime($precDebut));
$suivDebut = date('Y-m-01', strtotime("$debut +1 month"));
$suivFin = date('Y-m-t', strtotime($suivDebut));
$aujourdhui = date('Y-m-d');   // heure de Paris (base.php)

// Statut ramené à son libellé officiel, sans tenir compte de la casse ni des
// espaces autour (l'import Excel accepte un texte libre) ; inconnu : tel quel.
function bilan_statut(string $statut): string
{
    $s = trim($statut);
    foreach (['Réalisé', 'Planifié', 'Annulé', 'Reporté', 'Non réalisé'] as $officiel) {
        if (mb_strtolower($s) === mb_strtolower($officiel)) return $officiel;
    }
    return $s !== '' ? $s : '—';
}

// Chiffres d'une période : nombre par statut ; inscrits et présents des
// ateliers réalisés (même règle que kpiHistorique côté pages).
function bilan_chiffres(PDO $db, string $de, string $a, string $grouper = ''): array
{
    $col = $grouper !== '' ? "$grouper AS cle," : "'' AS cle,";
    $st = $db->prepare("SELECT $col statut, COUNT(*) AS n,
                               SUM(CASE WHEN statut = 'Réalisé' THEN COALESCE(inscrits, 0) ELSE 0 END) AS inscrits,
                               SUM(CASE WHEN statut = 'Réalisé' THEN COALESCE(presents, 0) ELSE 0 END) AS presents,
                               SUM(CASE WHEN statut = 'Réalisé' AND inscrits > 0 AND presents IS NOT NULL THEN inscrits ELSE 0 END) AS inscrits_taux,
                               SUM(CASE WHEN statut = 'Réalisé' AND inscrits > 0 AND presents IS NOT NULL THEN presents ELSE 0 END) AS presents_taux
                        FROM ateliers WHERE date BETWEEN ? AND ? GROUP BY cle, statut");
    $st->execute([$de, $a]);
    $r = [];
    foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $l) {
        $k = trim((string) $l['cle']) !== '' ? trim((string) $l['cle']) : '—';
        $r[$k] ??= ['total' => 0, 'statuts' => [], 'inscrits' => 0, 'presents' => 0, 'inscrits_taux' => 0, 'presents_taux' => 0];
        $r[$k]['total'] += (int) $l['n'];
        // Clé de statut canonique (audit Codex du 15/11/2026, défauts 1 et 2) : la
        // collation compare sans casse, la clé doit donc l'ignorer aussi, et deux
        // lignes fusionnées (partenaire vide et « — ») s'additionnent.
        $stt = bilan_statut((string) $l['statut']);
        $r[$k]['statuts'][$stt] = ($r[$k]['statuts'][$stt] ?? 0) + (int) $l['n'];
        $r[$k]['inscrits'] += (int) $l['inscrits'];
        $r[$k]['presents'] += (int) $l['presents'];
        $r[$k]['inscrits_taux'] += (int) $l['inscrits_taux'];
        $r[$k]['presents_taux'] += (int) $l['presents_taux'];
    }
    return $grouper !== '' ? $r : ($r['—'] ?? ['total' => 0, 'statuts' => [], 'inscrits' => 0, 'presents' => 0, 'inscrits_taux' => 0, 'presents_taux' => 0]);
}

// Taux de présence : même règle que tauxPresence() (utils.js) et
// bilanTrimestriel() (logic.js), arrêtée le 20/10/2026 — ateliers réalisés dont
// les inscrits sont > 0 et les présents saisis ; les autres sortent du taux.
// Les lignes « Inscrits » / « Présents » restent des totaux.
function bilan_taux(int $presents, int $inscrits): string
{
    return $inscrits > 0 ? round($presents / $inscrits * 100) . ' %' : '—';
}

// Par conseiller : animé ou co-animé (AG-037, D1, 28/10/2026), comme l'écran
// « Bilans » ; un atelier co-animé compte pour ses deux animateurs.
function bilan_par_conseiller(PDO $db, string $de, string $a): array
{
    $r = bilan_chiffres($db, $de, $a, 'conseiller');
    unset($r['—']);
    $co = bilan_chiffres($db, $de, $a, "CASE WHEN co_animateur <> conseiller THEN co_animateur ELSE '' END");
    unset($co['—']);
    foreach ($co as $nom => $c) {
        $r[$nom] ??= ['total' => 0, 'statuts' => [], 'inscrits' => 0, 'presents' => 0, 'inscrits_taux' => 0, 'presents_taux' => 0];
        foreach (['total', 'inscrits', 'presents', 'inscrits_taux', 'presents_taux'] as $k) $r[$nom][$k] += $c[$k];
        foreach ($c['statuts'] as $st => $n) $r[$nom]['statuts'][$st] = ($r[$nom]['statuts'][$st] ?? 0) + $n;
    }
    return $r;
}

$ce = bilan_chiffres($db, $debut, $fin);
$prec = bilan_chiffres($db, $precDebut, $precFin);
$parConseiller = bilan_par_conseiller($db, $debut, $fin);
$parPartenaire = bilan_chiffres($db, $debut, $fin, 'orienteur');
ksort($parConseiller, SORT_STRING | SORT_FLAG_CASE);
uasort($parPartenaire, fn($x, $y) => ($y['statuts']['Réalisé'] ?? 0) <=> ($x['statuts']['Réalisé'] ?? 0) ?: $y['total'] <=> $x['total']);
$st = $db->prepare("SELECT COUNT(*) FROM ateliers WHERE statut = 'Planifié' AND date BETWEEN ? AND ? AND date < ?");
$st->execute([$debut, $fin, $aujourdhui]);
$enRetard = (int) $st->fetchColumn();
$st = $db->prepare("SELECT COUNT(*) FROM ateliers WHERE statut = 'Planifié' AND date BETWEEN ? AND ?");
$st->execute([$suivDebut, $suivFin]);
$aVenir = (int) $st->fetchColumn();

// Qualité des ateliers réalisés du mois (04/10/2026) : fiches bilan (champs à
// choix seulement, pas la précision libre) et avis des stagiaires (notes et
// réponses fermées, pas les remarques).
function bilan_qualite(PDO $db, string $de, string $a): array
{
    $st = $db->prepare("SELECT fiche_bilan FROM ateliers WHERE statut = 'Réalisé' AND date BETWEEN ? AND ?");
    $st->execute([$de, $a]);
    $q = ['realises' => 0, 'fiches' => 0, 'objectif' => [], 'difficultes' => [], 'suite' => []];
    foreach ($st->fetchAll(PDO::FETCH_COLUMN) as $f) {
        $q['realises']++;
        $b = api_bilan_lu($f);
        if (!is_array($b) || !$b) continue;
        $q['fiches']++;
        foreach (['objectif', 'suite'] as $k) if (is_string($b[$k] ?? null)) $q[$k][$b[$k]] = ($q[$k][$b[$k]] ?? 0) + 1;
        foreach ((array) ($b['difficultes'] ?? []) as $d) if (is_string($d)) $q['difficultes'][$d] = ($q['difficultes'][$d] ?? 0) + 1;
    }
    avis_schema($db);
    $st = $db->prepare("SELECT COUNT(*) n, COUNT(DISTINCT v.atelier_id) ateliers, AVG(v.attentes) attentes, AVG(v.clarte) clarte, COUNT(v.attentes) attentes_n, COUNT(v.clarte) clarte_n,
                               SUM(v.aise = 'Oui') aise_oui, SUM(v.aise IS NOT NULL) aise_n,
                               SUM(v.autonomie = 'Oui') autonomie_oui, SUM(v.autonomie IS NOT NULL) autonomie_n
                        FROM avis v JOIN ateliers a ON a.id = v.atelier_id
                        WHERE a.statut = 'Réalisé' AND a.date BETWEEN ? AND ?");
    $st->execute([$de, $a]);
    $q['avis'] = array_map(fn($v) => $v === null ? null : $v + 0, $st->fetch(PDO::FETCH_ASSOC));
    return $q;
}
$qualite = bilan_qualite($db, $debut, $fin);

// Chiffres du mail en JSON, nombres seulement (AG-072, 04/12/2026) : mêmes sections et mêmes clés que
// outils/recompter-bilan.php (dépôt ateliers-backups), pour que le contrôle automatique compare clé à clé.
// Aucun nom : conseillers C1… et partenaires P1… par rang (tri du mail). Valeurs prises dans les
// variables du mail, jamais recalculées ici : ce qui est comparé est ce qui part.
function bilan_mesures(array $c): array
{
    $officiels = ['Réalisé', 'Planifié', 'Annulé', 'Reporté', 'Non réalisé'];
    $st = fn($k) => (int) ($c['statuts'][$k] ?? 0);
    $autres = 0;
    foreach ($c['statuts'] ?? [] as $k => $n) if (!in_array($k, $officiels, true)) $autres += (int) $n;
    $m = ['total' => (int) $c['total'], 'realises' => $st('Réalisé'), 'planifies' => $st('Planifié'), 'annules' => $st('Annulé'),
          'reportes' => $st('Reporté'), 'non_realises' => $st('Non réalisé'), 'statuts_autres' => $autres,
          'inscrits' => (int) $c['inscrits'], 'presents' => (int) $c['presents'],
          'taux_inscrits' => (int) $c['inscrits_taux'], 'taux_presents' => (int) $c['presents_taux']];
    $m['taux_pct'] = $m['taux_inscrits'] > 0 ? round(100 * $m['taux_presents'] / $m['taux_inscrits']) : null;
    return $m;
}
function bilan_json(string $mois, string $aujourdhui, array $ce, array $prec, array $parConseiller, array $parPartenaire, int $enRetard, int $aVenir, array $qualite): string
{
    $o = ['version' => 1, 'mois' => (int) str_replace('-', '', $mois), 'date_calcul_paris' => (int) str_replace('-', '', $aujourdhui)];
    $o['mois_demande'] = bilan_mesures($ce);
    $o['mois_precedent'] = bilan_mesures($prec);
    $o['ecarts'] = [];
    foreach (['total', 'realises', 'planifies', 'annules', 'reportes', 'non_realises', 'inscrits', 'presents'] as $k) $o['ecarts'][$k] = $o['mois_demande'][$k] - $o['mois_precedent'][$k];
    $o['conseillers'] = new stdClass();   // $parConseiller est déjà trié par nom (tri du mail)
    foreach (array_values($parConseiller) as $i => $c) $o['conseillers']->{'C' . ($i + 1)} = bilan_mesures($c);
    // Ordre des partenaires du mail ; départage par le nom pour être déterministe, une égalité reste déclarée ambiguë.
    ksort($parPartenaire, SORT_STRING | SORT_FLAG_CASE);
    uasort($parPartenaire, fn($x, $y) => ($y['statuts']['Réalisé'] ?? 0) <=> ($x['statuts']['Réalisé'] ?? 0) ?: $y['total'] <=> $x['total']);
    $effectifs = [];
    foreach ($parPartenaire as $c) { $k = ($c['statuts']['Réalisé'] ?? 0) . ':' . $c['total']; $effectifs[$k] = ($effectifs[$k] ?? 0) + 1; }
    $o['partenaires'] = new stdClass();
    foreach (array_values($parPartenaire) as $i => $c) {
        $m = bilan_mesures($c);
        $m['rang_ambigu'] = (int) ($effectifs[($c['statuts']['Réalisé'] ?? 0) . ':' . $c['total']] > 1);
        $o['partenaires']->{'P' . ($i + 1)} = $m;
    }
    $q = $qualite + ['realises' => 0, 'fiches' => 0, 'objectif' => [], 'difficultes' => [], 'suite' => [], 'avis' => []];
    $o['qualite'] = ['realises' => (int) $q['realises'], 'fiches' => (int) $q['fiches']];
    $cles = ['objectif' => ['Oui' => 'oui', 'Partiellement' => 'partiellement', 'Non' => 'non'],
             'difficultes' => ['Matériel' => 'materiel', 'Connexion' => 'connexion', 'Niveau hétérogène' => 'niveau_heterogene', 'Absences' => 'absences', 'Autre' => 'autre'],
             'suite' => ['Nouvel atelier' => 'nouvel_atelier', 'Orientation' => 'orientation', 'Rien' => 'rien']];
    foreach ($cles as $champ => $liste) foreach ($liste as $libelle => $cle) $o['qualite'][$champ . '_' . $cle] = (int) ($q[$champ][$libelle] ?? 0);
    $av = $q['avis'] + ['n' => 0, 'ateliers' => 0, 'attentes' => null, 'clarte' => null, 'attentes_n' => 0, 'clarte_n' => 0, 'aise_oui' => 0, 'aise_n' => 0, 'autonomie_oui' => 0, 'autonomie_n' => 0];
    $o['avis'] = ['nombre' => (int) $av['n'], 'ateliers' => (int) $av['ateliers'],
        'attentes_reponses' => (int) $av['attentes_n'], 'clarte_reponses' => (int) $av['clarte_n'],
        'aise_oui' => (int) $av['aise_oui'], 'aise_reponses' => (int) $av['aise_n'],
        'autonomie_oui' => (int) $av['autonomie_oui'], 'autonomie_reponses' => (int) $av['autonomie_n'],
        'attentes_moyenne_sur_5' => $av['attentes'] === null ? null : round((float) $av['attentes'], 1),
        'clarte_moyenne_sur_5' => $av['clarte'] === null ? null : round((float) $av['clarte'], 1)];
    foreach (['aise', 'autonomie'] as $k) { $o['avis'][$k . '_base'] = (int) $av['n']; $o['avis'][$k . '_sans_reponse'] = (int) $av['n'] - (int) $av[$k . '_n']; }
    $o['attention'] = ['planifies_passes' => $enRetard, 'planifies_mois_suivant' => $aVenir];
    // Barrière de sortie : des nombres et rien d'autre (la sortie finit dans des journaux de tâches).
    $verifier = function ($v) use (&$verifier): void {
        if (is_array($v) || is_object($v)) { foreach ($v as $x) $verifier($x); }
        elseif ($v !== null && !is_int($v) && !is_float($v)) throw new RuntimeException('chiffres : valeur non numérique');
    };
    $verifier($o);
    return json_encode($o, JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR);
}
if ($chiffres) {
    echo bilan_json($mois, $aujourdhui, $ce, $prec, $parConseiller, $parPartenaire, $enRetard, $aVenir, $qualite), "\n";
    exit(0);   // ni mail ni journal
}

// Mail : sujet, texte, HTML. Tout ce qui vient de la base est échappé.
function bilan_mail(string $mois, array $ce, array $prec, array $parConseiller, array $parPartenaire, int $enRetard, int $aVenir, bool $test, array $qualite = []): array
{
    $h = fn($x) => htmlspecialchars((string) $x, ENT_QUOTES, 'UTF-8');
    [$an, $mm] = explode('-', $mois);
    $libelle = BILAN_MOIS_FR[(int) $mm] . " $an";
    $libPrec = BILAN_MOIS_FR[(int) date('n', strtotime("$mois-01 -1 month"))];
    $libSuiv = BILAN_MOIS_FR[(int) date('n', strtotime("$mois-01 +1 month"))];
    $s = fn($c, $k) => (int) ($c['statuts'][$k] ?? 0);
    $ecart = function (int $a, int $b): string {
        $d = $a - $b;
        return $d === 0 ? '=' : ($d > 0 ? "+$d" : (string) $d);
    };
    $sujet = ($test ? '[TEST] ' : '') . "Bilan des ateliers — $libelle";

    $lignesChiffres = [
        ['Ateliers au total', $ce['total'], $prec['total']],
        ['Réalisés', $s($ce, 'Réalisé'), $s($prec, 'Réalisé')],
        ['Planifiés', $s($ce, 'Planifié'), $s($prec, 'Planifié')],
        ['Annulés', $s($ce, 'Annulé'), $s($prec, 'Annulé')],
        ['Reportés', $s($ce, 'Reporté'), $s($prec, 'Reporté')],
        ['Non réalisés', $s($ce, 'Non réalisé'), $s($prec, 'Non réalisé')],
        ['Inscrits (ateliers réalisés)', $ce['inscrits'], $prec['inscrits']],
        ['Présents (ateliers réalisés)', $ce['presents'], $prec['presents']],
    ];
    $texte = "Bilan des ateliers numériques — $libelle\n\n" . ($test ? BILAN_VERIF_TEST . "\n\n" : '');
    foreach ($lignesChiffres as [$l, $a, $b]) $texte .= "$l : $a ($libPrec : $b, " . $ecart($a, $b) . ")\n";
    $texte .= 'Taux de présence : ' . bilan_taux($ce['presents_taux'], $ce['inscrits_taux']) . " ($libPrec : " . bilan_taux($prec['presents_taux'], $prec['inscrits_taux']) . ")\n\nPar conseiller (un atelier co-animé compte pour ses deux animateurs) :\n";
    foreach ($parConseiller as $nom => $c) $texte .= "- $nom : " . $s($c, 'Réalisé') . " réalisé(s) sur {$c['total']}, {$c['presents']} présent(s) / {$c['inscrits']} inscrit(s)\n";
    $texte .= "\nPar partenaire :\n";
    foreach ($parPartenaire as $nom => $c) $texte .= "- $nom : " . $s($c, 'Réalisé') . " réalisé(s) sur {$c['total']}\n";
    // Qualité (fiches bilan, avis) : ordre des choix comme dans la fiche.
    $q = $qualite + ['realises' => 0, 'fiches' => 0, 'objectif' => [], 'difficultes' => [], 'suite' => [], 'avis' => []];
    $av = $q['avis'] + ['n' => 0, 'ateliers' => 0, 'attentes' => null, 'clarte' => null, 'attentes_n' => 0, 'clarte_n' => 0, 'aise_oui' => 0, 'aise_n' => 0, 'autonomie_oui' => 0, 'autonomie_n' => 0];
    $repart = function (array $compte, string $cle): string {
        $ordre = BILAN_CHOIX[$cle] ?? [];
        $cles = array_merge(array_values(array_filter($ordre, fn($k) => isset($compte[$k]))), array_diff(array_keys($compte), $ordre));
        return $cles ? implode(', ', array_map(fn($k) => "$k : {$compte[$k]}", $cles)) : '—';
    };
    $note = fn($v) => $v === null ? '—' : str_replace('.', ',', (string) round((float) $v, 1)) . '/5';
    // Base = tous les avis, non-réponses dites (AG-032, 26/10/2026) : même base
    // que le bilan trimestriel, « 1 sur 3 avis (2 sans réponse) ».
    $part = fn($o, $repondu, $total) => $total ? "$o sur $total avis" . ($total > $repondu ? ' (' . ($total - $repondu) . ' sans réponse)' : '') : '—';
    $effectif = fn($moy, int $rep, int $total) => $moy === null ? '' : " — $rep réponse" . ($rep > 1 ? 's' : '') . " sur $total avis";
    $lignesQualite = [
        ['Fiches bilan remplies', $q['fiches'] . ' sur ' . $q['realises'] . ' atelier(s) réalisé(s)'],
        ['Objectif atteint', $repart($q['objectif'], 'objectif')],
        ['Difficultés rencontrées', $repart($q['difficultes'], 'difficultes')],
        ['Suite à donner', $repart($q['suite'], 'suite')],
        ['Avis des stagiaires', $av['n'] . ' avis sur ' . $av['ateliers'] . ' atelier(s)'],
        // Effectif des notes affiché (choix de l'utilisateur, 15/11/2026).
        ['Réponse aux attentes', $note($av['attentes']) . $effectif($av['attentes'], (int) $av['attentes_n'], (int) $av['n'])],
        ['Clarté', $note($av['clarte']) . $effectif($av['clarte'], (int) $av['clarte_n'], (int) $av['n'])],
        ['Plus à l\'aise (« oui »)', $part((int) $av['aise_oui'], (int) $av['aise_n'], (int) $av['n'])],
        ['Pourra refaire seul(e) (« oui »)', $part((int) $av['autonomie_oui'], (int) $av['autonomie_n'], (int) $av['n'])],
    ];
    $texte .= "\nQualité des ateliers réalisés :\n";
    foreach ($lignesQualite as [$l, $v]) $texte .= "- $l : $v\n";
    $texte .= "\nPoints d'attention :\n- $enRetard atelier(s) de $libelle encore « Planifié » alors que leur date est passée\n- $aVenir atelier(s) planifié(s) en $libSuiv\n\nApplication : " . BILAN_URL_APPLI . "\n";

    $td = 'padding:6px 10px;border-bottom:1px solid #e2e8f0';
    $th = 'padding:8px 10px;text-align:left;color:#718096;background:#f7fafc';
    $tableau = function (array $entetes, array $lignes) use ($h, $td, $th): string {
        $r = '<table style="width:100%;border-collapse:collapse;font-size:13px;margin:6px 0 18px"><thead><tr>';
        foreach ($entetes as $i => $e) $r .= '<th style="' . $th . ($i ? ';text-align:right' : '') . '">' . $h($e) . '</th>';
        $r .= '</tr></thead><tbody>';
        foreach ($lignes as $l) {
            $r .= '<tr>';
            foreach ($l as $i => $v) $r .= '<td style="' . $td . ($i ? ';text-align:right' : ';font-weight:600') . '">' . $h($v) . '</td>';
            $r .= '</tr>';
        }
        return $r . '</tbody></table>';
    };
    $chiffres = array_map(fn($l) => [$l[0], $l[1], $l[2], $ecart($l[1], $l[2])], $lignesChiffres);
    $chiffres[] = ['Taux de présence', bilan_taux($ce['presents_taux'], $ce['inscrits_taux']), bilan_taux($prec['presents_taux'], $prec['inscrits_taux']), ''];
    $cons = [];
    foreach ($parConseiller as $nom => $c) $cons[] = [$nom, $s($c, 'Réalisé') . ' / ' . $c['total'], $c['presents'] . ' / ' . $c['inscrits'], bilan_taux($c['presents_taux'], $c['inscrits_taux'])];
    $part = [];
    foreach ($parPartenaire as $nom => $c) $part[] = [$nom, $s($c, 'Réalisé'), $c['total']];
    $titre = fn($t) => '<h3 style="color:#1e3a8a;font-size:15px;margin:14px 0 4px">' . $h($t) . '</h3>';
    $html = '<div style="font-family:sans-serif;max-width:680px;margin:0 auto">'
          . '<div style="background:#1e3a8a;color:#fff;padding:20px 24px;border-radius:8px 8px 0 0"><h2 style="margin:0;font-size:18px">Bilan des ateliers — ' . $h($libelle) . '</h2>'
          . ($test ? '<p style="margin:6px 0 0;font-size:12px;opacity:.8">— MAIL DE TEST —</p>' : '') . '</div>'
          . '<div style="background:#fff;padding:12px 24px 20px;border:1px solid #e2e8f0;border-top:none;border-radius:0 0 8px 8px">'
          . ($test ? '<p style="background:#fef3c7;color:#b91c1c;padding:10px 12px;border-radius:6px;font-size:13px">' . $h(BILAN_VERIF_TEST) . '</p>' : '')
          . $titre('Chiffres du mois') . $tableau(['', ucfirst($libelle), ucfirst($libPrec), 'Écart'], $chiffres)
          . $titre('Par conseiller') . ($cons ? $tableau(['Conseiller', 'Réalisés / total', 'Présents / inscrits', 'Taux'], $cons)
              . '<p style="color:#718096;font-size:12px;margin-top:-10px">Un atelier co-animé compte pour chacun de ses animateurs : les lignes ne s\'additionnent pas.</p>' : '<p style="color:#718096">Aucun atelier ce mois-ci.</p>')
          . $titre('Par partenaire') . ($part ? $tableau(['Partenaire', 'Réalisés', 'Total'], $part) : '<p style="color:#718096">Aucun atelier ce mois-ci.</p>')
          . $titre('Qualité des ateliers réalisés') . $tableau(['', ucfirst($libelle)], $lignesQualite)
          . '<p style="color:#718096;font-size:12px;margin-top:-10px">Avis anonymes des stagiaires ; les remarques libres ne sont pas reprises dans ce mail (Mes bilans / Dashboard de l\'application).</p>'
          . $titre('Points d\'attention')
          . '<ul style="color:#4a5568;font-size:13px;padding-left:18px">'
          . '<li><strong>' . $enRetard . '</strong> atelier(s) de ' . $h($libelle) . ' encore « Planifié » alors que leur date est passée</li>'
          . '<li><strong>' . $aVenir . '</strong> atelier(s) planifié(s) en ' . $h($libSuiv) . '</li></ul>'
          . '<p style="color:#718096;font-size:12px">Inscrits et présents : ateliers réalisés seulement. Un atelier mis à jour après l\'envoi n\'est pas repris ici.</p>'
          . '<div style="text-align:center;margin-top:16px"><a href="' . $h(BILAN_URL_APPLI) . '" style="display:inline-block;background:#1e3a8a;color:#ffffff;padding:12px 28px;border-radius:8px;text-decoration:none;font-weight:700"><span style="color:#ffffff">Ouvrir l\'application</span></a></div>'
          . '</div></div>';
    return [$sujet, $texte, $html];
}

[$sujet, $texte, $html] = bilan_mail($mois, $ce, $prec, $parConseiller, $parPartenaire, $enRetard, $aVenir, $test !== null, $qualite);

if ($test !== null) {
    $ok = mail_envoyer($test, $sujet, $texte, $html);
    echo "bilan $mois : test " . ($ok ? 'envoyé' : 'ÉCHEC') . " ({$ce['total']} atelier(s))\n";
    exit($ok ? 0 : 1);
}

$cfg = api_config_base($db);
$emails = api_json($cfg['emails'] ?? '', []);
if (!is_array($emails)) $emails = [];
$noms = $db->query("SELECT conseiller FROM comptes WHERE role = 'superviseur' AND actif = 1")->fetchAll(PDO::FETCH_COLUMN);
$envoyes = 0; $echecs = 0; $sansAdresse = 0;
// Un seul bilan par mois et par destinataire, même si la tâche est lancée
// plusieurs fois (tâche mal réglée, relance) : le journal fait foi.
$dejaEnvoye = $db->prepare("SELECT COUNT(*) FROM journal WHERE action = 'bilanMensuel' AND conseiller = ? AND ref = ?");
$doublons = 0;
foreach ($noms as $nom) {
    $dejaEnvoye->execute([$nom, $mois]);
    if ((int) $dejaEnvoye->fetchColumn() > 0) { $doublons++; continue; }
    $e = $emails[$nom] ?? '';
    $adresse = trim((string) (is_array($e) ? ($e['email'] ?? '') : $e));
    if (!filter_var($adresse, FILTER_VALIDATE_EMAIL)) { $sansAdresse++; continue; }
    if (mail_envoyer($adresse, $sujet, $texte, $html)) {
        $envoyes++;
        api_journal($db, 'bilanMensuel', (string) $nom, $mois, '', 1, 0, '', 'tache');
    } else {
        $echecs++;
    }
}
printf("bilan %s : %d mail(s) envoyé(s), %d échec(s), %d superviseur(s) sans adresse, %d déjà servi(s)\n", $mois, $envoyes, $echecs, $sansAdresse, $doublons);
exit($echecs ? 1 : 0);
