<?php
// Import des ateliers 2022-2025 depuis l'ancien classeur « Suivi ateliers » (AG-080).
//
// Seuls les onglets « 2022 » à « 2025 » sont lus : ni « Suivi » (année en cours,
// périmé), ni les partenaires (contacts). Sans « confirmer » = '1', rien n'est
// écrit : l'action ne rend que des comptes. Une année qui contient déjà un
// atelier est refusée en entier : pas de doublon avec une saisie, et un second
// envoi ne fait rien.

require_once __DIR__ . '/xlsx.php';
require_once __DIR__ . '/ecriture.php';

const ARCHIVES_ANNEES = ['2022', '2023', '2024', '2025'];
const ARCHIVES_TAILLE_MAX = 5_000_000;
const ARCHIVES_MATERIEL = [
    'Vidéoprojecteur' => 'Videoprojecteur', 'Écran' => 'Ecran', 'Classe mobile' => 'Classe mobile',
    'Boitier 4G' => 'Boitier 4G', 'Tablette' => 'Tablette', 'Scanner' => 'Scanner',
    'Multiprise / Rallonge' => 'Multiprise',
];
// Colonnes sans lesquelles l'onglet est refusé.
const ARCHIVES_OBLIGATOIRES = ['Statut', 'Date', 'Commune', 'Thématique', 'Inscrits', 'Présents', 'Public', 'Conseiller numérique'];
// Orthographes relevées dans l'ancien classeur → forme utilisée par l'appli.
const ARCHIVES_COMMUNES = [
    'VILLENEUVE-SUR-LOT' => 'VILLENEUVE SUR LOT',
    'TEMPLE SUR LOT' => 'LE TEMPLE SUR LOT',
    'STE BAZEILLE' => 'SAINTE BAZEILLE',
    'STE-BAZEILLE' => 'SAINTE BAZEILLE',
    'MONSEMPRON LIBOS' => 'MONSEMPRON-LIBOS',
    'SAINTE-LIVRADE' => 'SAINTE LIVRADE SUR LOT',
    "SAINT PARDOUX D'ISAAC" => 'SAINT PARDOUX ISAAC',
];

function archives_texte(mixed $v): string
{
    if ($v === null || is_bool($v) || $v instanceof XlsxDate) return '';
    $s = trim(preg_replace('/\s+/u', ' ', (string) $v) ?? '');
    return $s === '#ERREUR' ? '' : $s;
}

function archives_commune(string $c): string
{
    $c = mb_strtoupper(str_replace('’', "'", $c));
    return ARCHIVES_COMMUNES[$c] ?? $c;
}

// Lit un onglet : ['ateliers' => [[champs, matériel, ligne]], 'refus' => [phrases], 'ignores' => n].
function archives_onglet(string $annee, array $lignes): array
{
    $r = ['ateliers' => [], 'refus' => [], 'non_numeriques' => 0];
    $index = null;
    foreach ($lignes as $i => $ligne) {
        $titres = array_map('archives_texte', $ligne);
        if (in_array('Date', $titres, true) && in_array('Statut', $titres, true)) {
            $index = [];
            foreach ($titres as $j => $t) if ($t !== '' && !isset($index[$t])) $index[$t] = $j;
            $debut = $i + 1;
            break;
        }
    }
    $manquantes = array_diff(ARCHIVES_OBLIGATOIRES, array_keys($index ?? []));
    if ($manquantes) {
        $r['refus'][] = "Onglet $annee : colonnes introuvables (" . implode(', ', $manquantes) . ').';
        return $r;
    }
    foreach (array_slice($lignes, $debut, null, true) as $i => $ligne) {
        $num = $i + 1;
        $brut = fn(string $col) => isset($index[$col]) ? ($ligne[$index[$col]] ?? null) : null;
        $txt = fn(string $col) => archives_texte($brut($col));
        $date = $brut('Date');
        if (!$date instanceof XlsxDate) {
            // Ligne préparée (numéro, listes) mais sans date : pas un atelier.
            if (archives_texte($date) !== '') $r['refus'][] = "Onglet $annee ligne $num : date illisible.";
            continue;
        }
        if (substr($date->jour(), 0, 4) !== $annee) {
            $r['refus'][] = "Onglet $annee ligne $num : date hors de l'année.";
            continue;
        }
        $nombres = [];
        foreach (['inscrits' => 'Inscrits', 'presents' => 'Présents'] as $cle => $col) {
            $v = $txt($col);
            // Texte dans une colonne de nombres (« - », « annulé ») : inconnu, et compté.
            if ($v !== '' && !preg_match('/^\d+$/', $v)) { $r['non_numeriques']++; $v = ''; }
            $nombres[$cle] = $v;
        }
        $noms = array_values(array_filter(array_map('trim', explode('/', $txt('Conseiller numérique')))));
        $entree = [
            '_id' => "arch-$annee-$num",
            'statut' => $txt('Statut'),
            'date' => $date->jour(),
            'ampm' => $txt('AM/PM'),
            'orienteur' => $txt('Orienteur'),
            'commune' => archives_commune($txt('Commune')),
            'lieu' => $txt("Lieu de l'atelier"),
            'thematique' => $txt('Thématique'),
            'public' => $txt('Public'),
            'conseiller' => $noms[0] ?? '',
            'co_animateur' => implode(' / ', array_slice($noms, 1)),
            'residence' => $txt('Résidence des participants'),
            'remarques' => $txt('Remarques'),
            'ouvert_a_tous' => 'Non',
        ] + $nombres;
        $err = null;
        $l = api_valider_atelier($entree, $err);
        if ($l === null) { $r['refus'][] = "Onglet $annee ligne $num : $err."; continue; }
        $materiel = [];
        foreach (ARCHIVES_MATERIEL as $col => $nom) if ($txt($col) !== '') $materiel[] = $nom;
        $r['ateliers'][] = [$l, $materiel];
    }
    return $r;
}

function action_import_archives(PDO $db, array $p, string $acteur): array
{
    $contenu = base64_decode((string) ($p['fichier'] ?? ''), true);
    if ($contenu === false || $contenu === '') return ['ok' => false, 'error' => 'Fichier absent ou illisible'];
    if (strlen($contenu) > ARCHIVES_TAILLE_MAX) return ['ok' => false, 'error' => 'Fichier trop gros (5 Mo au plus)'];
    $confirmer = (string) ($p['confirmer'] ?? '') === '1';

    $chemin = tempnam(sys_get_temp_dir(), 'arch');
    try {
        file_put_contents($chemin, $contenu);
        $feuilles = xlsx_lire($chemin);
    } catch (RuntimeException $e) {
        return ['ok' => false, 'error' => $e->getMessage()];
    } finally {
        @unlink($chemin);
    }

    $onglets = array_intersect_key($feuilles, array_flip(ARCHIVES_ANNEES));
    if (!$onglets) return ['ok' => false, 'error' => 'Aucun onglet « 2022 » à « 2025 » dans ce classeur'];

    $annees = [];
    $refus = [];
    $aEcrire = [];
    $communes = [];
    $db->beginTransaction();
    try {
        $compte = $db->prepare('SELECT COUNT(*) FROM ateliers WHERE date >= ? AND date < ? FOR UPDATE');
        foreach (ARCHIVES_ANNEES as $annee) {
            if (!isset($onglets[$annee])) continue;
            $o = archives_onglet($annee, $onglets[$annee]);
            $compte->execute(["$annee-01-01", ((int) $annee + 1) . '-01-01']);
            $deja = (int) $compte->fetchColumn();
            $statuts = [];
            $presents = 0;
            $sansPresents = 0;
            foreach ($o['ateliers'] as [$l]) {
                $statuts[$l['statut']] = ($statuts[$l['statut']] ?? 0) + 1;
                if ($l['statut'] === 'Réalisé') {
                    if ($l['presents'] === null) $sansPresents++; else $presents += $l['presents'];
                }
            }
            $annees[] = [
                'annee' => $annee, 'lus' => count($o['ateliers']), 'deja_en_base' => $deja,
                'a_importer' => $deja ? 0 : count($o['ateliers']), 'statuts' => (object) $statuts,
                'presents' => $presents, 'sans_presents' => $sansPresents, 'non_numeriques' => $o['non_numeriques'],
            ];
            $refus = array_merge($refus, $o['refus']);
            if (!$deja) foreach ($o['ateliers'] as $a) { $aEcrire[] = $a; $communes[$a[0]['commune']] = true; }
        }
        // Une ligne refusée : rien n'est écrit, à corriger dans le classeur.
        $ecrits = 0;
        if ($confirmer && !$refus && $aEcrire) {
            $n = max(
                (int) $db->query('SELECT COALESCE(MAX(n), 0) FROM ateliers FOR UPDATE')->fetchColumn(),
                (int) $db->query("SELECT COALESCE(MAX(CAST(valeur AS UNSIGNED)), 0) FROM meta WHERE cle = 'n_max' FOR UPDATE")->fetchColumn()
            );
            $lignes = [];
            $materiel = [];
            foreach ($aEcrire as [$l, $mats]) {
                $l['n'] = ++$n;
                $lignes[] = $l;
                foreach ($mats as $m) $materiel[] = [$l['id'], $m];
            }
            import_inserer($db, 'ateliers', array_keys($lignes[0]), array_map('array_values', $lignes));
            import_inserer($db, 'ateliers_materiel', ['atelier_id', 'materiel'], $materiel);
            $db->prepare("INSERT INTO meta (cle, valeur) VALUES ('n_max', ?) ON DUPLICATE KEY UPDATE valeur = VALUES(valeur)")->execute([(string) $n]);
            api_journal($db, 'importArchives', $acteur, count($lignes) . ' ateliers', '', 1, 0, '', '');
            $ecrits = count($lignes);
        }
        $db->commit();
    } catch (Throwable $e) {
        $db->rollBack();
        throw $e;
    }
    $communes = array_keys($communes);
    sort($communes);
    return ['ok' => true, 'annees' => $annees, 'refus' => array_slice($refus, 0, 30), 'nb_refus' => count($refus),
            'communes' => $communes, 'ecrits' => $ecrits];
}
