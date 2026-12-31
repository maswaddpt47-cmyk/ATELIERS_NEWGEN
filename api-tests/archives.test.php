<?php
// Import des archives 2022-2025 (AG-080), classeur fictif, base jetable.
require __DIR__ . '/outils.php';
require_once __DIR__ . '/../api/lib/api.php';

$mysql = getenv('ATELIERS_TEST_MYSQL');
if (!$mysql) { echo "(archives non testées : ATELIERS_TEST_MYSQL non défini)\n"; exit(0); }
[$util, $hote] = explode('@', $mysql) + [1 => '127.0.0.1'];
$db = new PDO("mysql:host=$hote;charset=utf8mb4", $util, (string) getenv('ATELIERS_TEST_MYSQL_MDP'), [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$db->exec('DROP DATABASE IF EXISTS ateliers_test_archives');
$db->exec('CREATE DATABASE ateliers_test_archives CHARACTER SET utf8mb4');
$db->exec('USE ateliers_test_archives');
foreach (import_requetes_schema() as $sql) $db->exec($sql);
ateliers_colonne_duree($db);

function egal(string $nom, mixed $attendu, mixed $recu): void
{
    verifier($attendu === $recu, $nom . ($attendu === $recu ? '' : ' : reçu ' . var_export($recu, true)));
}

const TITRES = ['N°', 'Statut', 'Date', 'AM/PM', 'Commune', 'Thématique', 'Inscrits', 'Présents', 'Public', 'Conseiller numérique', 'Classe mobile', 'Multiprise / Rallonge', 'Remarques'];
function onglet(array $lignes): array { return array_merge([['Suivi'], [], TITRES], $lignes); }
function envoyer(PDO $db, array $feuilles, bool $confirmer): array
{
    $f = fabriquer_xlsx($feuilles);
    $r = action_import_archives($db, ['fichier' => base64_encode(file_get_contents($f)), 'confirmer' => $confirmer ? '1' : '0'], 'Admin Test');
    unlink($f);
    return $r;
}
$compte = fn() => (int) $db->query('SELECT COUNT(*) FROM ateliers')->fetchColumn();

// 44610 = 18/02/2022 ; 44930 = 04/01/2023 ; 46023 = 01/01/2026.
$feuilles = [
    '2022' => onglet([
        [1, 'Réalisé', ['d', 44610], 'PM', 'Ste-Bazeille', 'Mail', 5, 4, 'Tous publics', 'Conseiller A / Conseiller B', 'X', 'X', 'Texte libre fictif'],
        [2, 'Annulé', ['d', 44611], null, 'Agen', 'Mail', 6, 'annulé', 'Tous publics', 'Conseiller A'],
        [3],
        [4, 'Réalisé', null, 'PM', 'Agen', 'Atelier sans date', 1, 1, 'Tous publics', 'Conseiller A'],
    ]),
    '2023' => onglet([[1, 'Réalisé', ['d', 44930], 'AM', 'Villeneuve-sur-Lot', 'Web', null, null, 'Jeunes', 'Conseiller A']]),
    'Suivi' => onglet([[1, 'Réalisé', ['d', 46023], 'AM', 'Agen', 'Hors archives', 1, 1, 'Tous publics', 'Conseiller A']]),
];

$r = envoyer($db, $feuilles, false);
egal('analyse ok', true, $r['ok']);
egal('analyse : rien écrit', 0, $compte());
egal('années lues', ['2022', '2023'], array_column($r['annees'], 'annee'));
egal('à importer', [2, 1], array_column($r['annees'], 'a_importer'));
egal('présents 2022', 4, $r['annees'][0]['presents']);
egal('non numériques', 1, $r['annees'][0]['non_numeriques']);
egal('lignes écartées', [1, 0], array_column($r['annees'], 'ecartees'));
egal('communes', ['AGEN', 'SAINTE BAZEILLE', 'VILLENEUVE SUR LOT'], $r['communes']);

$r = envoyer($db, $feuilles, true);
egal('écrits', 3, $r['ecrits']);
egal('en base', 3, $compte());
$a = $db->query("SELECT * FROM ateliers WHERE id = 'arch-2022-4'")->fetch(PDO::FETCH_ASSOC);
egal('conseiller', 'Conseiller A', $a['conseiller'] ?? null);
egal('co-animateur', 'Conseiller B', $a['co_animateur'] ?? null);
egal('date', '2022-02-18', $a['date'] ?? null);
egal('matériel', ['Classe mobile', 'Multiprise'], $db->query("SELECT materiel FROM ateliers_materiel WHERE atelier_id = 'arch-2022-4' ORDER BY materiel")->fetchAll(PDO::FETCH_COLUMN));
egal('présents inconnu = NULL', null, $db->query("SELECT presents FROM ateliers WHERE id = 'arch-2023-4'")->fetchColumn());
egal('remarques non reprises', '', $a['remarques'] ?? null);
egal('numéros distincts', 3, (int) $db->query('SELECT COUNT(DISTINCT n) FROM ateliers')->fetchColumn());

$r = envoyer($db, $feuilles, true);
egal('second envoi : rien', 0, $r['ecrits']);
egal('second envoi : en base', 3, $compte());

// Tout 2023 mis à la Corbeille : ni réimport, ni doublon, et la restauration marche.
action_delete($db, ['_id' => 'arch-2023-4'], 'Admin Test');
$r = envoyer($db, $feuilles, true);
egal('après Corbeille : rien réimporté', 0, $r['ecrits']);
egal('après Corbeille : année dite importée', true, $r['annees'][1]['deja_importee']);
action_restaurer_corbeille($db, ['_id' => 'arch-2023-4'], 'Admin Test');
egal('restauré', 3, $compte());

// Date en erreur sur une ligne décrite : refus.
$r = envoyer($db, ['2024' => onglet([[1, 'Réalisé', '#ERREUR', 'AM', 'Agen', 'Date cassée', 1, 1, 'Tous publics', 'Conseiller A']])], false);
egal('date en erreur : refusée', 1, $r['nb_refus']);

// Une ligne refusée bloque tout l'envoi.
$r = envoyer($db, ['2024' => onglet([
    [1, 'Réalisé', ['d', 45300], 'AM', 'Agen', 'Ok', 1, 1, 'Tous publics', 'Conseiller A'],
    [2, 'Réalisé', ['d', 44610], 'AM', 'Agen', 'Mauvaise année', 1, 1, 'Tous publics', 'Conseiller A'],
])], true);
egal('refus compté', 1, $r['nb_refus']);
egal('refus : rien écrit', 3, $compte());

egal('superviseur exclu', true, in_array('importArchives', API_ACTIONS_ADMIN_SEUL, true) && in_array('importArchives', API_ACTIONS_ADMIN, true));
egal('fichier invalide', false, action_import_archives($db, ['fichier' => base64_encode('pas un zip')], 'x')['ok']);

$db->exec('DROP DATABASE ateliers_test_archives');
echo $echecs ? "\n$echecs échec(s)\n" : "\nTous les tests passent.\n";
exit($echecs ? 1 : 0);
