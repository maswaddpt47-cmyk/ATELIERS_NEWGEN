# Chantiers en cours — ATELIERS_NEWGEN

**État au 05/12/2026, 20:49 (Paris) — suivi des collègues, EN PRODUCTION.** Fiches partagées au serveur
(tables `collegues`, `collegues_passages`, `collegues_corbeille`), conservées 12 mois, Corbeille 30 jours restaurable par tout
conseiller (page « Collègues » et onglet 🗑️ Corbeille), année de naissance facultative, valeurs suggérées. Décisions de
l'utilisateur (05/12) : tout conseiller voit et modifie toutes les fiches comme les ateliers ; pas d'attente du DPD ; pas
d'interrupteur Admin ; confirmation sur la ✕ du volet. NEWGEN `main` : serveur `2f5b8c1` (API déployée ✅ ; pages relancées à la
main après une panne GitHub, ✅) puis écran porté (commit suivant) ; NextStep `main` `8dda8ea` (pages ✅). **Fait le 05/12** : fiche T8 du registre RGPD (`ateliers-backups` `93991dd`, V0.8 non remise corrigée sur place), copie locale
séparée par compte, boutons de la fiche en haut, consigne « pas de donnée de santé ». **Restent** : avis du DPO sur T8
(écarts 16 et 17 du registre : mention d'information, suppression définitive immédiate), règle des homonymes sans année dans
un collage (comportement actuel gardé : une seule fiche candidate = même personne), contrôle de la livraison par Codex (bloc
AG-076, verdict amendé le 05/12 ; corrigé le 05/12 : copie historique gardée jusqu'à la lecture serveur et reprise en ajouts seuls, identité figée pendant envoi/lecture/restauration, verrou serveur sur les écritures du suivi, restauration sans passage de plus de 12 mois ni faux compte, journal sans ligne sur rejeu vide ; T8 complétée `a3545d2`). Copie locale effacée à la déconnexion (file gardée seulement si des opérations n'ont pas été envoyées), registre V0.9. Décidés le 05/12 : unicité en base fiche–atelier non, atelier supprimé avec passage actif et date vide d'un passage laissés (défauts antérieurs). Bloc AG-076 sorti d'AGORA. **06/12** : champ « Commentaire » (500 car.) et « Précise » (100 car., obligatoire si « Autre » coché dans outils ou nature) sur chaque passage, serveur + CSV + Corbeille + T8. **06/12, AG-077 (date de naissance au serveur, contacts sur l'appareil, export GDIN) : verdict Codex amendé, corrigé le 06/12 (import par en-têtes, œ/æ, date gardée par un ancien client, réponse retardée après déconnexion) ; Décisions du 06/12 : GDIN pas à l'ordre du jour (bouton d'export retiré, libellés « masque de saisie »), contacts gardés dans le local storage avec mention à l'écran, avis du DPD abandonné (registre T8 à jour).** **06/12, refonte** : les fiches se créent dans l'onglet Collègues (une à une avec contrôle de doublon, ou import CSV/texte, modèle CSV vierge téléchargeable) ; dans l'atelier on rattache seulement (recherche ou liste de noms), un nom inconnu n'est jamais créé ; modifier/supprimer une fiche reste sur la page Collègues. **06/12, AG-077 (option A)** : date de naissance complète au serveur (identité des doublons, année déduite) ; téléphone, mail, adresse **sur l'appareil seulement** (`suivi_contacts_v1:<compte>`), export « GDIN » local ; import CSV à 9 colonnes. Restent : avis du DPD, réponse de Codex à AG-077, registre T8 (finalité GDIN, contacts locaux). Annonce « Nouveautés » : après la démo du 08/12/2026, accord explicite sur le texte
requis. Aucun chiffre du suivi dans le bilan mensuel avant l'audit de la règle 33. Piège : ne jamais `git add -A` dans un
worktree où `node_modules` est un lien symbolique.

**Passation — 05/12/2026, 09:27 (Paris) — suivi des collègues.** L'utilisateur
retient le prototype de Claude pour tous les collègues, quelle que soit leur
fonction. Parcours retenu : Historique → volet de l'atelier → Collègues →
coller la liste ou importer un CSV, puis retrouver les fiches et les suites
dans la page Collègues. Claude prend en charge la publication sur `main`.
Le prototype de Codex (`4a770fb`, NEWGEN `sandbox`) reste une référence.

**État vérifié de NextStep à la passation.** La branche `sandbox` pointe sur
`3265f62`, avec date courante de l'atelier, minutes et résolution saisies
par passage, et clôture de suite indépendante. Les manifestes publics servent
`e403d50` en production et `8a8e1fd` dans le bac à sable NextStep. Le commit
du prototype reste à confirmer dans le manifeste après publication.

**Reprise.** Vérifier avec Claude le commit publié et le parcours avec des
données fictives. Les fiches du prototype sont locales au navigateur.
AG-070 propose des tables serveur pour les fiches, rattachements et suites. Chaque conseiller
gère ses fiches, l'Admin voit l'ensemble. La durée reste à fixer avec le
DPD et les Archives (12 mois après dernière activité proposés).
Les décisions et contrôles à reprendre sont dans AG-070, AG-071 et AG-074.
Réexaminer les chiffres après passage au serveur et avant toute diffusion
dans le bilan mensuel (règle 33).

État au **29/11/2026** — Garde-fou cache-busting, bases `main` NEWGEN `4714ad6` et NextStep
`1032c44`. Tests locaux sous Node 20 (399 succès) et Playwright (94 succès). Les six suites PHP
du bac à sable passent sur MySQL 8.0.46, base jetable fictive. Les deux mutations
(retrait de `ts.html`, comparaison inversée) échouent après un passage témoin réussi, puis les
copies restaurées repassent. Rejeu du tri : `21a2ecf` est rejeté pour `avis.html` et `ts.html` ;
la plage `21a2ecf^..4714ad6` passe après le rattrapage déjà publié. Aucun HTML à corriger.
Parité vérifiée : 5 écarts voulus déjà recensés, aucun nouvel écart.

État au **25/11/2026, 18:50** (Paris), `main` : NEWGEN `e65a450` (`shared.js` v357), NextStep `a547830` (v331), déploiements des pages ✅ (17:43-17:45 UTC). **Tout est en ligne** : API avec le fil des tickets, pages NEWGEN (le fil y est enfin, après 5 échecs « No artifacts named github-pages »), pages NextStep. **Archives des tickets (25/11, demande de l'utilisateur)** : formulaire Admin des tickets clos replié derrière « ⚙️ Statut et réponse… », bouton « ▴ Tout replier » ; test `e2e/tickets-fil.spec.js`, mutation rejetée. **Étape « Attendre l'artefact Pages »** ajoutée à `deploy.yml` des deux dépôts (60 s d'interrogation de l'API avant `deploy-pages`) : deux déploiements ✅ du premier coup, **non concluant** (échecs par rafales) ; piste à clore après un déploiement qui aurait échoué sans elle. Alerte « copie trop vieille » : pas encore une surveillance (règle 36), passages à recompter. Tables `lectures` et `tickets_messages` à inscrire au registre RGPD (ateliers-backups).

**Fil de discussion des tickets (25/11, demande de l'utilisateur ; sans bloc AGORA ni annonce, ses décisions du 25/11)** : l'Admin et l'auteur ajoutent des commentaires sans changer le statut, les autres lisent ; table `tickets_messages`, action `commenterTicket`, message facultatif au changement de statut, « 💬 à répondre » côté Admin, mails, purge et anonymisation avec le ticket (RGPD-19). Testé : suite PHP, 8 mutations serveur et 6 client rejetées. **À constater par l'utilisateur** : commenter un ticket dans l'Admin sans changer le statut, puis ouvrir le même ticket côté auteur (message, pastille, mail). Piège : `ADD COLUMN IF NOT EXISTS` passe sous MariaDB (local) mais pas sous le MySQL de la CI — SQL portable (`SHOW COLUMNS`).

**Règles de la passation du 25/11 (règle 32)** : (b) *SQL portable* → `CLAUDE.md` § 5 et (c) *critère 1 d'AGORA, colonne ou table à chaud sans bloc* → § 8, approuvées et écrites le 25/11 (`1b6e860`). (a) *absence* (rien en production quand l'utilisateur est en déplacement) **écartée** : il ne se souvient pas d'avoir donné cette consigne et la juge absurde ; confusion de passation, règle non écrite. Livraison toujours sur `main` (§ 1).

**Structures partenaires co-animatrices (25/11, AG-069, demande de l'utilisateur)** : liste « Structures partenaires » dans Admin → Listes
(aucun compte) ; proposées dans « Co-animateur » (groupe à part), colonne séparée `structure_partenaire`, **hors de toute statistique** (choix de
l'utilisateur : l'atelier reste compté pour le conseiller qui l'anime). NEWGEN et NextStep. Validé à l'écran par l'utilisateur, annonce 42 publiée (texte approuvé). Bloc AG-069
**retiré par l'utilisateur** (pas de calcul, colonne défaisable), comme AG-068. **Volet NextStep corrigé (25/11)** : choisir un conseiller dans « Conseiller » ou « Co-animateur » changeait le filtre de
conseiller et fermait le volet (écouteur `change` d'`app.js`, qui exclut désormais `.side-panel`) ; test `e2e/structures.spec.js`.

**25/11** : (1) **diagnostic temporaire de la cloche** dans l'Admin (ligne sous le menu, numéros seulement : par année,
dernier vu au chargement → plus grand chargé, « départ » = année sans mémoire, « sans serveur » = mémoire serveur absente au
calcul) — à lire par l'utilisateur au prochain atelier ajouté par une collègue, puis **retirer** ; hypothèses non vérifiées :
année sans mémoire (2027), mémoire serveur arrivée après le calcul, ou simples mises à jour. (2) Journal : `creerAtelier` /
`majAtelier` au lieu de `saveEntry` (ancien, ambigu) ; Admin : « Création », « Mise à jour », « Enregistrement », « Suppression ».
(3) Nouveauté 41 complétée (renommer un lien ✏️ ; pas de nouvelle pastille pour qui l'a déjà lue). (4) Critère 7 : un compteur
d'alerte n'ouvre pas de bloc (consignes des deux projets). NEWGEN `94a4491`, NextStep `cd87937`, ✅ 09:55.

**Bandeau « en attente de mise à jour » (23/11, décision de l'utilisateur)** : Index = ses seuls ateliers (animés ou
co-animés), « N de vos ateliers… », quel que soit le filtre ; Admin = filtre conseiller, bandeau cliquable qui n'affiche que ces
ateliers. NEWGEN `8c31f49`, NextStep `5023f6c`/`ca0dded`. Bloc AG-068 ouvert puis **retiré : jugé disproportionné par
l'utilisateur** (compteur d'alerte). Publication NextStep : incident GitHub (« No artifacts named github-pages ») ; relancer
une tâche échouée crée un doublon d'artefact — relancer le workflow entier (`workflow_dispatch`), fait, ✅ 15:36.

**Liens Partage47 renommables (23/11, demande de l'utilisateur)** : bouton ✏️ dans le volet (Reporting), action `lienAtelier` op `renommer` (titre seul, à sa place ; même nom = « déjà » ; test PHP, mutation rejetée). NEWGEN `11ee692`, NextStep `2d04d11`. **Validé par l'utilisateur le 23/11** ; annonce Nouveautés à proposer.

**AG-067 (23/11, signalé par l'utilisateur)** : pastille Tickets de l'Admin recalculée sur la liste chargée (restait à 1 sans
ticket « Nouveau ») ; clic « 🔔 nouveaux ateliers » depuis un autre onglet que l'Historique appliqué au montage (ouvrait
l'Historique filtré sur le conseiller connecté). Poussé : NextStep `fa277d5`, NEWGEN `a1c1c07`/`7c93366` ; tests Node et
navigateur verts dans les deux. **Revue Codex (23/11, `ab6f459`) : 4 écarts, corrigés le 23/11** (NEWGEN `b1828a2`, NextStep `4260323`) : total global des « Nouveau » renvoyé par l'API à chaque lecture/écriture des Tickets, ancien `getAll` sans effet sur la pastille, cloche consommée une seule fois au chargement de l'Historique. **Reste** : essai de l'utilisateur au prochain atelier créé par une collègue (diagnostic de la cloche, plus haut), puis clore AG-067.

**Rappels par mail (22/11/2026)** : chaque atelier renvoie vers son volet NextStep après connexion, sur « Détail » pour un statut à mettre à jour ou « Reporting » pour une fiche bilan. Le lien peut charger l'année de l'atelier dans cet onglet. Le choix d'années mémorisé reste celui de l'utilisateur. Les deux clients comprennent les liens. Le bouton générique reste disponible dans les mails.

**Versions du bac à sable (22/11/2026)** : les deux `version.json` indiquent le SHA de leur checkout en plus des versions de scripts. Le workflow « Déploiement du bac à sable » compare les SHA servis aux SHA attendus après la copie et rapporte le résultat pour chaque application dans le résumé GitHub Actions.

**AG-066 (21/11)** : la mémoire « déjà lu » des Nouveautés et des tickets passe côté serveur (demande de l'utilisateur : un « hard reset »
rallumait toutes les annonces). Table `lectures`, action `marquerLu`, champ `lu` dans `getAll` ; valeur jamais diminuée ; le
`localStorage` reste un secours, **propre à chaque personne** (la plus haute des deux valeurs). Revue Codex du 21/11 (`AGORA.md`) : trois
écarts corrigés le jour même (secours par personne, acquittement des tickets après chargement réussi, dates validées et bornées), voir
« Suite — auteur ». Testé : suite PHP, `e2e/lu-serveur.spec.js` (4 parcours) sur les deux applis, mutations rejetées. **À faire** : mention
de la table `lectures` au registre RGPD (ateliers-backups, hors de cette session) ; annonce Nouveautés non décidée (sujets et texte à faire
approuver) ; AG-066 à clore par l'utilisateur. **À savoir** : après la mise en ligne, les pastilles se rallument une fois pour chacun
(anciennes clés locales non reprises) jusqu'à la première ouverture de Nouveautés. **Extension (21/11, demande de l'utilisateur)** : la pastille des
nouveaux ateliers garde aussi sa mémoire au serveur, **une par année** (`ateliers_index_AAAA` / `ateliers_admin_AAAA`), **partagée entre
NEWGEN et NextStep** par page (confirmé par l'utilisateur le 21/11). Revue Codex (4 écarts) corrigée : années séparées, numéros jamais
réutilisés après purge (`meta.n_max`), acquittement en échec repris au chargement suivant, rien envoyé à une API d'avant. **Pas couvert** :
les numéros purgés avant le 21/11 restent inconnus de `n_max`.
**Purge (22/11, demande de l'utilisateur)** : à chaque connexion, mémoire `lectures` effacée sans compte actif ou sans connexion réussie
depuis 12 mois (`lectures_purger`, AG-066). Reste à inscrire au registre RGPD avec la table (ateliers-backups).
À constater
par l'utilisateur : nettoyer les données du site sur son téléphone, se reconnecter, vérifier qu'aucune annonce ne repasse en « Nouveau ».
Toutes les livraisons du 20/11 sont en production (déploiements ✅) ; rien en attente dans le bac à sable ni sur la branche de session.
En attente de l'utilisateur : essai de la pastille retenue (atelier créé par une collègue, puis rechargement) ; registre RGPD V0.8 à présenter au DPO (écart n° 15).
Reprise : actualiser les deux `main` (`fetch` + `merge --ff-only`), relire les consignes et ce fichier ; aucun brouillon à
réappliquer. Revues closes jusqu'à AG-065 (AG-064 retiré) : ne pas les relancer d'office. **Autorisations ChatGPT non résolues** :
confirmation `create_tree` encore vue malgré « Autoriser toutes les actions », cause non établie.
**AG-065 en production le 20/11** (NEWGEN `4ec17dd`, NextStep `4f5c8d5`, déploiements ✅) : liens Partage47 (5 max, action
`lienAtelier`), volet en onglets Détail / Reporting (QR en tête, liens, fiche bilan remplissable avant « Réalisé »), QR visible sur
téléphone (barre du bas sous le volet ouvert ; ne pas remonter le volet au-dessus de 4000). AG-065 clos le 20/11 ;
annonce 41 publiée, 23 et 28 mises à jour (textes approuvés). Piège : un test ne clique jamais un nombre seul (MD-LIB règle 75).
Pastille des nouveaux ateliers (20/11, au serveur depuis le 21/11 : AG-066) : mémoire par page et par personne (plus grand `_n` vu) ; 1re visite = point de départ.
Anomalies : liste « Validées » retirée (20/11) ; l'action `annulerAnomalie` reste dans l'API, sans bouton.
Liens `/public.php` refusés (20/11, navigateur et API) : ils ne s'ouvrent pas, même connecté ; lien interne (`/index.php/apps/files/…`) ou de partage (`/s/…`) seulement. Registre RGPD V0.8 corrigée sur place (ateliers-backups) : liens Partage47 inscrits, écart n° 15 à présenter au DPO.
**AG-063 clos le 19/11** (avis en graphes, période ou atelier ; non annoncé) : règles dans « Points à ne pas défaire ».
**Impression des graphes (19/11)** : depuis la vue en graphes, « Imprimer / PDF » sort les graphes affichés (SVG, 2 pages A4
sur un essai fictif) ; liste des ateliers avec l'orienteur. Pas de bloc AGORA : mêmes chiffres, aucun calcul nouveau
(décision de l'utilisateur ; précision ajoutée au critère 7 le 19/11 avec son accord). **Validé à l'écran par
l'utilisateur le 19/11** (impression des graphes).
Le 17/11 : coupure d'urgence éprouvée sur la page NextStep du bac à sable ; annonce AGORA « publiée dans <dépôt> » et
relecteur de l'autre éditeur dans les consignes.

**Clôture Codex — 21/11 (règle 32)** : aucune nouvelle règle convenue non écrite ; règles 73 à 75 de MD-LIB relues,
déjà inscrites. Trois `main` actualisés, sans reprise de brouillons ni réaudit des blocs clos. Vérification AG-066 :
3 tests unitaires ciblés et 2 parcours navigateur existants passent sur NEWGEN avec API fictive ; deux défauts client
rejoués sur les fonctions réelles, validateur de date relu. Pas de test SQL, donnée réelle ou déploiement vérifié
par Codex ce tour. Aucun code modifié : réponse dans AGORA, passations mises à jour séparément.
Prochaine action : l'auteur corrige AG-066 et livre le portage NextStep ; conserver le suivi du bilan mensuel
ci-dessous et la limite de l'annulation d'AG-062. Ne pas reprendre les scripts temporaires hors Git.

**AG-061 et AG-062 clos le 16/11** par l'utilisateur ; bandeau « nouvelle version » **non annoncé** (sa décision du 16/11).
**AG-062 (16/11)** : 168 durées vides sur 339 remplies à 1 h 30 en base (`durees-vides.yml`, recompté 0), à la demande de
l'utilisateur, qui remplace sa décision du 05/10. Annulable par le mode `annuler` ; table `durees_vides_20261116` à
supprimer après le 16/12/2026 si rien n'est annulé. La Corbeille n'est pas touchée.
**Tous les conseillers** : aucun filtre par conseiller (ceux de l'utilisateur l'étaient depuis le 05/10, les 168 sont ceux
de l'équipe) ; recompté le 16/11 à 20:50 et 20:54 : 0 sur 339. Bac à sable (base fictive) non touché. Une page ouverte
avant 20:31 montre l'ancien état : recharger.
**Écart de Codex corrigé (16/11)** : un onglet d'avant 20:31 renvoyait la durée vide (statut groupé) et l'API effaçait le
90 ; depuis, une durée vide envoyée garde la valeur en base (`ecriture.php`, test AG-062). « annuler » remettrait à vide une
durée ressaisie à 90 depuis : contrôler avant.
**Bandeau « nouvelle version » (16/11)** : `version.json` écrit au déploiement (Pages et bac à sable), lu hors cache par
`shared.js` ; **jamais vu en vrai** : à constater sur un téléphone (page ouverte avant un déploiement, bandeau après).

**Avant le 05/12 — audit Codex du bilan mensuel (règle 33)** : consigne `ateliers-backups/documents/sources/consigne-audit-codex-bilan.md`
(« pull » à Codex dans ateliers-backups). Le 4 de chaque mois à 09:17, « Bilan mensuel — envoi de test » et « … —
recomptage indépendant » partent seuls (Actions d'ateliers-backups, secret `BILAN_ADRESSE_TEST`) ; essai d'octobre (15/11) : 0 écart. Rappel programmé
le 04/12 à 09:45 pour le tableau affiché / recompté / écart. Octobre : 1 réalisé à 13 présents pour 4 inscrits (probable
faute de saisie, signalé). Fuseau vérifié le 15/11 : MySQL et PHP en heure de Paris.
**Bilan mensuel, défauts 3 et 4 de Codex (15/11)** : rubriques lues sans état commun (`bilan.php:121-155`) ; deux
lancements simultanés enverraient deux fois (`bilan.php:275-285`). Risque faible tant que l'envoi part une fois à 08:00.

Fichier transitoire (`MD-LIB/hygiene-instructions.md`). Contradiction : `AGORA.md`.

---

## En production depuis le 25/09/2026

NextStep (équipe) et NEWGEN (utilisateur) : **même API PHP chez Alwaysdata** (compte `ateliers-numeriques`), **même
base MySQL** (AG-009).

- **Google supprimé** (29/09 et 01/10). **Import verrouillé** : le lever = requête SQL délibérée, sinon un second import
  écraserait les saisies.
- Tâches planifiées : rappels de retard **08:00** chaque jour (`rappels.php`, interrupteur `rappels_actifs`) ; **bilan
  mensuel** à la superviseure le **5** à 08:00 (`bilan.php`, cron `0 8 5 * *`, déclaré par l'utilisateur, non vérifié).
- Sauvegardes : natives (**3 jours**) ; copie de nuit 03:00 (`~/sauvegardes/`, 30 j, restauration prouvée par
  `sauvegarde.test.php`) ; copie **chiffrée** hors site 04:15 (`ateliers-backups`, branche `copies`, `age`, 90 j,
  rattrapages 11:47 et 17:47). Corbeille et onglet Sauvegardes (AG-014) ; **pas** de restauration complète par bouton.
- Sécurité : jeton exigé en lecture, dans le corps POST (AG-011) ; mails rendus aux seuls admin/superviseur ; aucun script
  externe (`vendor/`, RGPD-17) ; seuls tiers : API Géo et fonds OSM France ; 2FA GitHub et Alwaysdata ; journal 12 mois ;
  CodeQL, `semgrep.yml` (non bloquant), Dependabot (aveugle à `vendor/`), secret scanning, push protection.
- **Documents à diffusion restreinte** (`ateliers-backups/documents/`) : registres sécurité et RGPD en V0.x jusqu'à
  validation DPO/DSI (V1), un cran par mise à jour ; rendu par `documents/sources/rendre.js`. Prochaine révision : audit du 01/01/2027 (ACME Alwaysdata à vérifier).
- **Bac à sable** (AG-019, AG-033) : `…alwaysdata.net/sandbox/` et `sandbox/nextstep/`, comptes « Démo … » (secret
  `SANDBOX_MDP_DEMO`), fausses données. Republié à chaque push de code sur `main` de NEWGEN. **Livraison directe sur
  `main` sauf demande du bac à sable.**

## 🔧 Parité NEWGEN/NextStep (AG-015)

**5 écarts, tous `voulu`** (`APP_NS`, `App`, `injectCSS`, `VueHistorique`… : navigation et design propres à chaque appli).
`node scripts/parite.js ../ateliers-cd47_NextStep` (constat), `--maj` (réécrit `parite-ecarts.json`, ce qui a bougé
repasse en `à trancher` : remettre `voulu` à la main). **Ordre de push : NextStep, puis NEWGEN** ; `pre-push` refuse NEWGEN
si la parité n'est pas à jour ou si NextStep a des commits non poussés. **Ne pas uniformiser la charte graphique** (26/09).

## Reste ouvert

**Nouveautés** : prochain `id` **41** (non annoncés : bandeau « nouvelle version », 16/11 ; avis en graphes, 19/11) ; jamais `admin: true` ; jamais 12, 16, 19, 24, 25, 26 ni 29 (publiés puis retirés).

1. **Bac à sable NextStep** (AG-033) : coupure d'urgence éprouvée le 17/11 ; restent à voir au navigateur les
   requêtes vers `api-sandbox` et un avis fictif par le QR.
2. **Supports par atelier (pptx, docx) — mis de côté le 04/10** : supports sur un réseau interne, qu'une page https
   n'ouvre pas en `file://` (hypothèse) ; il faudrait SharePoint/OneDrive ou Alwaysdata. Bloc AGORA au choix (critère 1).
   **Fait nouveau 19/11** : l'utilisateur demande d'attacher des fichiers (CSV d'un diagnostic PIX, résultats WoocLight).
   Options exposées, en attente de son choix : (a) lien vers OneDrive/SharePoint du CD47, aucun fichier chez nous ;
   (b) dépôt de fichiers chez Alwaysdata (données nominatives probables d'un export PIX : registre RGPD, durée, purge,
   contrôle d'accès, quota, sauvegardes ; blocs AGORA critères 1 et 6, Codex sécurité) ; (c) import du CSV dans le
   navigateur pour n'enregistrer que des chiffres agrégés par atelier (règle 57 ; SheetJS 0.18.5 à rouvrir si .xlsx).
3. **Réimport Outlook** : un rendez-vous simple importé avant le 03/10 puis déplacé n'est pas reconnu (nouveau + supprimé).
   Calendrier publié et Microsoft 365 écartés pour l'instant (DPO / DSI).
4. **Thématique « TBD »** (sans urgence) : visible dans les statistiques.

**Audit trimestriel** : routine `trig_01J6ZMsLHKbgXAQsRYgQL16q` (6 dépôts, prochaine le 01/01/2027), **non modifiable par
Claude** ; ses commits vont sur des branches `claude/…` à fusionner. **Rappels de l'audit Codex** à 08:52 :
`trig_012uCnnzo6MZhyWNYr6JAFqv` (2 janvier), `trig_01XC6RefYHqVbN2Wcjz3kkXo` (1er avril, juillet, octobre).

## À ne pas réapprendre — Alwaysdata et déploiement

- **Coupure d'urgence** (AG-027) : `coupure-urgence.yml`, cible `tout` ou `bac-a-sable` (9 à 13 s) ; secours SSH :
  `echo 'Require all denied' > www/.htaccess`.
- **Veilleur d'intégrité** (AG-028, AG-039/040) : un contrôle par heure, tuile dans Admin → Sauvegardes ; arrêt : Disable
  workflow. Après la boucle du 31/10-02/11 (3 603 échecs en 34 h) : relève espacée d'un `intervalle`, alerte sur le dernier
  succès, requête-témoin GET `logLogin` (absente = IMPOSSIBLE) ; jour en cours non compté (AG-029) ; `veilleur.test.js` et `integrite.test.js` bloquants. Éprouvé en réel le
  04/11. Un passage par veilleur (24 relèves par jour), laissé tel quel. Jamais vus en vrai : relance par le filet, pastille « ! ». La tuile lit les runs `status=success`
  de GitHub (peut omettre un run récent, hypothèse non vérifiée).
- **Alerte « copie trop vieille »** (24/11/2026, demande de l'utilisateur) : `copies-fraicheur.yml`, 3 passages par jour
  (≈05:23, 11:23, 17:23 Paris en hiver), mêmes règles que les tuiles Admin (nuit 02:00-04:59, chiffrée, seuil 26 h) via
  `scripts/fraicheur-copies.sh` ; échec rouge = mail GitHub. Lecture seule (noms de fichiers + date du marqueur). Test :
  `fraicheur.test.js` (bloquant, deploy.yml), 5 mutations tuées. **À éprouver en réel par l'utilisateur** : Actions →
  « Fraîcheur des copies » → Run workflow avec `test_alerte` (le mail arrive-t-il ?), puis un passage normal (vert attendu).
  Arrêt : Disable workflow. Jamais vu en vrai : le chemin SSH réel et le format du marqueur `.derniere-copie-chiffree`.
- **Correctif PHP : redémarrer le site** (Web → Sites ; version servie : `diagnostic-api.yml`). **SSH par clé seule**. Un
  secret GitHub ne part qu'au déploiement suivant.
- Utilisateur MySQL **sensible à la casse** ; `api/lib/` fermé par `.htaccess` (403 vérifié à chaque déploiement).
- Identifiants : Secrets GitHub, écrits par `deploy-api.yml` dans `~/config-api.php` (hors `www`, 600). Claude ne joint pas Alwaysdata : ses yeux sont les
  workflows manuels (`diagnostic-api.yml`, `durees-vides.yml`), qui n'affichent que des nombres.
- **Date du jour : `date('Y-m-d')` en PHP, jamais `CURDATE()`** ; `NOW()` ailleurs (corbeille, journal, sessions) : même
  piège possible, non traité (fuseau Paris vérifié le 15/11).
- **Poste pro de l'utilisateur sans invite de commandes** : terminal web d'Alwaysdata, une commande courte, sans `~`.
- **Tests PHP en session** : si MariaDB refuse (`Connection refused`), `service mariadb start`, root `testmdp`.

## Décisions de l'utilisateur à ne pas « corriger »

- **Origine web partagée avec GDINV2 : séparation abandonnée le 04/11** (« ne plus me la rappeler »), sauf fait nouveau.
- **Planning et Calendrier (04/11)** : on garde l'existant ; sur téléphone, seuls lundi et mardi tiennent.
- **Fiches bilan** : interrupteur « 📋 Fiches bilan vides » rallumé le 28/10, ateliers du 01/11/2026 et après ; la fenêtre
  au passage en « Réalisé » n'annonce le mail que s'il partira (`rappelFichePrevu`).
- **Bilan mensuel le 5** : « planifiés en <mois> » garde tout le mois (bloc critère 7 si cela gêne).
- **Écartés** : PWA (AG-012), nouveau modèle de données, PHPWord/TCPDF.
- **Plus de démarche DPD ni Archives départementales (16/10)** ; écarts du registre RGPD V0.7 ouverts dans le registre ;
  mention d'information des agents classée sans suite le 04/11.
- **Risques acceptés (02/10)** : `StrictHostKeyChecking=accept-new` ; blocage 15 min après 5 échecs par compte, sans IP ;
  SheetJS 0.18.5 (**rouvrir** si un import `.xlsx` apparaît côté navigateur).
- **Mots de passe** : l'actuel exigé pour changer le sien, sauf provisoire (AG-023) ; l'Admin envoie un lien par mail
  (`envoyerLienReinit`).
  Provisoire imposé par l'API : pas fait, par choix.
- **Interrupteur « login »** = accès à l'Admin seulement ; couper un agent = supprimer son compte ; noms à accès Admin
  lisibles sans connexion : accepté. Le superviseur garde ses pouvoirs et n'apparaît pas à la connexion d'Index.
- **Déconnexion d'Index après 30 min** d'inactivité, jamais pendant une saisie.
- **Interfaces** : `PanneauAtelier` commun ; filtre public à choix multiples ; « Effacer » vide tout ; frise à une ligne
  par conseiller ; « ⚠️ ordi » clignotant ; chevron « › » de NEWGEN (écart voulu).
- **Avis des stagiaires** : anonymes, sans âge ni recontact ; un par appareil, plafond = présents (à défaut inscrits) ;
  réservés à l'animateur et au co-animateur ; sous **3 avis**, le nombre seul (`AVIS_SEUIL`) ; export CSV formules neutralisées.
- **Côté conseillers** : « Mes bilans » limité aux ateliers animés ou co-animés, masquable ; pas de satisfaction par conseiller.

## ⚠️ Pièges connus

- **« Récupérable 30 jours dans la Corbeille »** (Nouveautés 9 et 15, suppression multiple) : vrai tant que la Corbeille
  est ouverte (Admin → Visibilité). Si on la referme, revoir ces textes.
- **Page HTML en cache sur téléphone** : `index.html` n'a pas de `?v=`. Le bandeau du 16/11 propose de recharger ; avant
  d'accuser un bug après livraison, faire recharger.
- **« Ordinateurs prêtés » vidé au premier enregistrement** (23/09, non reproduit). Hypothèse : molette sur le champ
  numérique. Si ça revient : demander s'il affiche vide ou « 0 ».
- **Plafond d'avis** : sans mise à jour des présents, le 5ᵉ stagiaire est refusé (4 inscrits par défaut).

## Points à ne pas défaire

Déjà dans `CLAUDE.md` §4-5 et verrouillés par les tests : `_id` client, écritures jamais doublées, plafonds, aucun appel
superflu, `sw.js` de désinscription.

- **Chiffres (AG-032, 25/10)** : participations = présences cumulées sur les ateliers à présents saisis, couverture
  affichée ; taux seulement sur les réalisés à inscrits > 0, sinon « — » ; un zéro saisi est un vrai zéro ; durée absente
  = 1 h 30 ; avis en % de tous les avis avec « Sans réponse » ; année non chargée = aucun chiffre. Pas de seuil ni
  d'objectif sans décision métier.
- **Bilans (AG-035, 037/038)** : onglet « 📈 Bilans » Mois / Trimestre, `bilanPeriode` commun écran, impression et mail ;
  « À venir » sans estimation ; co-animé compté pour les deux ; sujets d'avis multiples, `bilanAvis` exige `format=2`.
- **Journal de connexion (AG-036)** : connexions Admin réussies écartées avant la limite ; `getUsageOnglets` non journalisé.
- **Saisie (25/10)** : formulaire, cycle et préparatifs Outlook gardés en mémoire entre onglets, jamais stockés ni envoyés ;
  identifiants d'une écriture non confirmée stables à la reprise.
- **Graphiques (24/10)** : Liquid Glass ; activité janvier → décembre, années côte à côte, couleurs réservées aux statuts ;
  l'habillage ne touche ni valeurs, ni échelles, ni filtres, ni échappement. Démonstration : jamais sans `bac_a_sable=true`.
- **Tickets (AG-041 à 046)** : modifiables par toute l'équipe tant que « Nouveau » ; jeton TS limité ; code par mail sauf
  première connexion (jamais pour un « oubli », ni au-delà de 30 jours) ; rattrapages uniques (`ts_rattrapage_unique`) ;
  ancien état comparé en `BINARY` ; chaque « pas de
  mail » dit sa raison.
- **Corbeille** : un conseiller ne voit que ses ateliers (AG-034) ; l'Admin voit tout, sans suivre le sélecteur ; purge réservée admin/superviseur (AG-024).
- **Matériel (AG-002, AG-022)** : seul le stock d'ordinateurs compte, à l'heure près ; un conseiller compte une fois, au max
  de ses quantités (5 + 2 + 2 = 5, repère « ↳ 2 ») ; prêt sur plusieurs jours = journées entières. Rouvrir seulement sur
  une alerte d'un créneau réellement libre.
- **Ouvert à tous (AG-047/048, AG-053)** : `Oui` / `Non` obligatoire à la création (colonne posée dans
  `api_action_protegee`, avant toute transaction) ; filtre de l'Historique sur tuiles et
  compteurs, pas le filtre de statut ; page TS : l'Admin choisit (`ts_ouvert:Oui` / `ts_ouvert:Non`, `ts_filtre_ouvert` n'est plus lu).
- **Page TS (AG-049, AG-050)** : « accès désactivé » seulement avec le bon mot de passe ; provisoire envoyé par mail,
  affiché seulement si le mail échoue, jamais relancé (`GAS_SANS_REPRISE`).
- **Admin** : sections repliables (`admin-replie`, `data-ouvert`), fermées à l'arrivée, ouvertes mémorisées (`admin_sections_ouvertes`).
- **Planning, vue Mois (AG-051)** : une demi-journée ne montre que ses ateliers actifs (`ateliersDemiCase`).
- **Statut groupé (05/11, un `saveMany`)** : « Annulé » propose la liste à supprimer dans Outlook (`listeSuppressionOutlook`), pas un .ics d'annulation (essai raté :
  Outlook a créé « Annulé : … » à côté). Ne pas le remettre sans essai concluant.
- **Volet Détail (05/11)** : commune, lieu, orienteur, conseiller, co-animateur modifiables ; champ vidé = valeur gardée.
- **Heure de Paris côté navigateur** : copie de nuit de 02:00 à 04:59 (AG-052, `derniereCopieNuit`, `ageHeuresParis`) ; « Planifié, date
  passée » sur `jourParis()` (AG-061). Jamais le fuseau de l'appareil.
- **Anomalies (AG-044, AG-061)** : une validation sort l'anomalie tant que la valeur ne change pas ; durée absente =
  empreinte `(vide)`. Aucun autre calcul n'en tient compte.
- **Avis en graphes (AG-063, 19/11)** : même population que le tableau « Avis par atelier » (tous statuts) ; % sur tous les
  avis, « Sans réponse » à part ; radar = réponses favorables (4-5 étoiles, « Adapté », « Oui », « Oui ») sur les avis qui
  ont répondu, non tracé si une question est vide ; vue restreinte : masquage sous 3 avis sur le plus petit compte, lecture
  cohérente (`avis_masque_restreint`) ; calcul `resumeAvisAteliers`, total = `detail.total`. Écran et impression partagent
  `optionsGraphesAvis` et `textesGraphesAvis` : ne pas recréer un second jeu d'options pour l'un des deux.
- **Durée (AG-017, AG-062)** : absente ou vide dans un envoi = la valeur en base reste ; aucun écran ne vide une durée.
- **`check-chantiers.sh`** (copie de référence ici) : alerte au-delà de 300 lignes **ou 30 Ko** (MD-LIB 8ter, 16/11).
- **Stockage navigateur préfixé** (`lsKey`, `APP_NS`) : origine `github.io` partagée. Couche réseau client gardée (4G terrain).

## Pistes d'amélioration

Règle 22. Ne pas reproposer une piste écartée sans fait nouveau. **En attente** : 25/11 — **échecs intermittents du déploiement GitHub Pages** (« No artifacts named github-pages », étape `deploy-pages`). Relevé NEWGEN : 7 échecs sur les 37 derniers déploiements (15/11 → 25/11), en rafales (20/11 matin, 21/11 matin, 24/11 soir, 25/11 14:40-15:03), jamais liés à un commit. **Fait établi** : dans le run en échec `45640473832`, l'artefact existe (créé à 15:03:25) alors que `deploy-pages` l'a cherché à 15:03:26 et en a trouvé 0. Mesuré au journal du run `45660434815` : artefact finalisé à 17:04:29,01, recherché à 17:04:29,35 (0,3 s). NEWGEN a échoué 3 fois de suite à la publication du 25/11 17:00 (NextStep, mêmes minutes : succès du premier coup). **Hypothèse non vérifiée** : course côté GitHub (artefact visible avec un léger retard), cohérente avec un échec par rafales ; page d'état de GitHub inaccessible depuis cette session. **Proposé** : étape « attendre l'artefact » (interrogation de l'API jusqu'à 60 s) entre l'envoi et `deploy-pages`, dans `deploy.yml` des deux dépôts ; bénéfice : plus de relance manuelle ; charge : un petit script et un essai ; à mesurer sur les prochains déploiements. Relancer le **workflow entier** (`workflow_dispatch`), pas la seule tâche. Purge de `lectures` faite le 22/11, voir AG-066. Coupure d'urgence éprouvée sur NextStep du bac à sable le 17/11 (06:21-06:22, runs `44023528386` / `44023579101` : 3 URL en 403 puis 200).

1. **Faite le 29/11/2026 — Détecter les versions de scripts oubliées avant publication.** Le garde-fou commun aux deux dépôts découvre les références locales `?v=` des balises script/link dans les pages HTML à la racine, dont `ts.html`, et couvre désormais `logic.js` dans NEWGEN. Le test Node sur dépôt Git fictif précède le garde-fou en CI. Le contrôle compare les références versionnées présentes aux deux extrémités de la plage. Il couvre aussi le chargement différé de `xlsxstyle.js` par `admin_app.js` et recense les autres chargements différés, dont le chemin `vendor/` porte la version.
2. **Écartée par l'utilisateur le 29/11/2026 — Garder le tri choisi pendant la navigation.** Raison : gain non établi (il dépend des allers-retours, aucune plainte), 4 fichiers touchés dans les deux applications, tri validé tel quel ; à reprendre seulement si le choix est souvent refait. (Proposition d'origine :) Chaque ouverture de l'Historique repart sur « Date » et réinitialise la flèche (`shared.js:3319-3320`, `app.js:745-746`, NextStep `shared.js:3140-3141`). Conserver le mode et le sens dans la page jusqu'au rechargement pour éviter de refaire le choix en revenant de Saisie ou d'un autre onglet. Charge estimée d'une demi-journée pour les deux applications. Le gain dépend de la fréquence de ces allers-retours avec un tri spécifique.

3. **Proposée le 04/12/2026 — Comparaison automatique du mail et du recomptage (bilan mensuel).** Problème : la vérification du 04/12 a demandé des captures, un recompte à la main et plusieurs échanges ; l'utilisateur l'a abandonnée (« trop compliqué »). Le recomptage de Codex (`ateliers-backups/outils/recompter-bilan.php`) sort déjà un JSON à clés fixes, nombres seulement ; `api/lib/bilan.php` n'a pas de sortie équivalente. Idée : un mode `--chiffres` de `bilan.php` (mêmes valeurs que le mail, nombres seulement) et un workflow qui compare les deux JSON, rouge au moindre écart (le mail d'échec GitHub est éprouvé, 29/11). Bénéfice : plus de captures, contrôle à chaque mois, deux calculs écrits par deux IA différentes (règle 33). Charge estimée : une demi-journée à une journée (estimation) ; critère 7 d'AGORA à examiner (nouvelle sortie des chiffres du mail, sans nouveau calcul). Hypothèses non vérifiées : les clés du JSON de `bilan.php` se calent sans ambiguïté sur celles du recomptage (rang des partenaires ex æquo à traiter, `rang_ambigu=1`).
4. **Proposée le 04/12/2026 — Contrôles de cohérence dans le mail lui-même.** Problème : un taux de 283 % et deux partenaires « UNA » / « UNA 47 » n'ont été vus que par une relecture humaine. Idée : « Points d'attention » signale un taux > 100 %, des partenaires aux noms proches, les non-réponses et les sommes qui ne tombent pas juste. Bénéfice : l'anomalie est visible par la superviseure comme par l'utilisateur dès le mail de test. Charge estimée : une demi-journée (estimation) ; compteur d'alerte, pas de bloc AGORA (décision du 23/11).
5. **Proposée le 04/12/2026 — Un contrôle à heure fixe avant l'envoi réel.** Problème : les workflows de test d'`ateliers-backups` sont planifiés le 4 à 08:17 UTC mais ont tourné à 17:02 UTC (GitHub décale les planifications, constaté aussi pour « Fraîcheur des copies ») ; le contrôle arrive donc tard, parfois trop près de l'envoi du 5 à 08:00 (tâche Alwaysdata). Idée : lancer le contrôle le 3 ou le 4 au matin, ou le déclencher depuis la tâche Alwaysdata, et ne laisser l'envoi réel partir que si la comparaison est verte. Bénéfice : on corrige avant l'envoi, pas après. Charge estimée : à chiffrer ; décision sur un blocage de l'envoi à prendre par l'utilisateur.

6. **Proposées le 04/12/2026 — Trois façons de rajouter les collègues à un atelier (projet suivi des collègues, AG-070 et AG-071).** *Coller la liste des présents* : le conseiller colle la feuille d'émargement (Excel ou CSV), l'application la rapproche des fiches existantes et propose les nouveaux ; un seul geste pour un groupe, aucune infrastructure nouvelle (**recommandée**). *QR code de l'atelier* : les collègues s'ajoutent eux-mêmes en scannant (le QR existe déjà pour les avis) ; plus de saisie pour le conseiller, mais identité non fiable et doublons. *Depuis l'invitation Outlook* : l'import d'agenda existant propose les invités à cocher « présent » ; zéro ressaisie, mais les invités ne sont pas les présents et les adresses entrent dans le registre RGPD. Rien n'est codé : le stockage attend les trois décisions de la note remise le 04/12 (où ranger, qui voit quoi, combien de temps). Codex construit en parallèle un prototype dans le bac à sable de NEWGEN ; pas de double travail, le port vers NextStep se fait après sa relecture.

**Écartées** (date — piste — raison)
- 25/10 — tableaux thématiques × communes et partenaires × conseillers — alourdissent la page, jugés inutiles.
- 03/10 — abonnement agenda pour les partenaires ; tri des onglets par usage ; aide « Premiers pas » — « pour l'instant ».
- 10/10 — heure pré-remplie au clic sur l'Agenda — gardée sans correction (horaires variés).
- 10/10 — progression début → fin de cycle dans les avis — « pour l'instant », à reprendre quand un cycle sera bouclé.
- 12/10 — synchroniser l'import Outlook PC ↔ téléphone — « trop compliqué » : passerait par le serveur (donnée personnelle).
- 12/10 — envoi du .ics par mail ou bouton de partage — « reste manuel » : une seule étape gagnée.

## Retest du 25/11/2026 — reprise de l'API et de la base communes (NEWGEN + NextStep)

Version testée : 6ebf0ada7ded73c3c4b876eed902ecfa1f45a7c5
Données : fictives
Verdict : partiel
Preuves :
- Diff 04095c1 → 6ebf0ad lu : touchent la reprise le schéma (`tickets_messages`, colonne `structure_partenaire`, `schema.sql`), les actions de journal importables (`creerAtelier`, `majAtelier`, `import.php`), l'alerte de fraîcheur des copies (`copies-fraicheur.yml`, `fraicheur-copies.sh`) et `deploy.yml`. `copie.php` / `sauvegarde.php` (export) : inchangés ; l'export est un `mysqldump` de toute la base, la nouvelle table y entre sans liste à tenir à jour.
- Suites PHP sur MariaDB 10.11 jetable : api 496 ok, sauvegarde 6, import 28, bilan 20, rappels 11, sandbox 9, 0 échec ; Node : fraicheur 7, integrite 12, veilleur 18, 0 échec.
- Reprise simulée : ancienne version (04095c1, schéma d'époque) crée atelier, ticket et réponse fictifs → export `mysqldump` aux options de `copie.php` (« Dump completed » présent) → restauration dans une base neuve → nouvelle version (6ebf0ad) : colonne et table absentes avant tout appel, créées à l'usage ; atelier restauré relu avec `structure_partenaire` vide ; réponse d'avant le fil reprise comme 1er message ; commentaires auteur et admin ajoutés (statut inchangé) ; structure enregistrée, refusée avec un co-animateur conseiller ; journal `majAtelier`. 14/14. Export de la base migrée : `tickets_messages` incluse, restauration à neuf relue (3 messages, 1 ticket, 1 atelier avec structure).
- Commun NextStep : même API et même base, un seul jeu de vérifications (voir son CHANTIERS). Déploiements relevés : `deploy-api.yml` ✅ 17:01 UTC sur 9efefbc (code API identique à 6ebf0ad) ; « Fraîcheur des copies » : 2 exécutions ✅ (manuelle 24/11, planifiée 25/11 14:32 UTC).
Limites :
- Restauration complète de bout en bout (SSH Alwaysdata, copie chiffrée hors site, clé de déchiffrement) non rejouée : aucun fichier de la chaîne n'a changé, et ces accès exigent des secrets absents d'ici. « Accès et copie hors site à confirmer » reste donc non confirmé.
- La fraîcheur réelle des copies et la lecture SSH n'ont pas été vérifiées : seul le script est testé, avec horloge figée et dates fictives. Une exécution planifiée est observée sur 1 jour : pas encore une surveillance (règle 36).
- MariaDB local (10.11), pas le MySQL d'Alwaysdata ni celui de la CI ; la production n'a pas été touchée.
- Pages github.io inaccessibles depuis cette session (proxy, 403) : l'accès Pages réel et le CORS vers la production n'ont pas été éprouvés ; CORS testé en local seulement (en-tête limité à github.io, suite api).
- Bac à sable et mail non testés. Aucune « référence validée » : décision de l'utilisateur.

## Retest du 25/11/2026 (2ᵉ passage) — reprise de l'API et de la base communes, version 39aee62

Version testée : 39aee620db29c7b8b17be28067979f273aa65898
Données : fictives
Verdict : partiel
Preuves :
- Diff : depuis 6ebf0ad (1er retest), seul `CHANTIERS.md` change (+17 lignes) ; aucun fichier de code. Le périmètre de reprise de 04095c1 → 39aee62 est donc celui du 1er retest : schéma (`tickets_messages`, `structure_partenaire`), actions de journal importables, alerte de fraîcheur des copies, `deploy.yml` ; `copie.php` / `sauvegarde.php` inchangés.
- Rejoué à ce SHA, MariaDB 10.11 jetable : suites PHP api 496, sauvegarde 6, import 28, bilan 20, rappels 11, sandbox 9, 0 échec ; Node fraîcheur 7, intégrité 12, veilleur 18, 0 échec.
- Reprise simulée rejouée de bout en bout : ancienne version 04095c1 (données fictives) → `mysqldump` aux options de `copie.php` (« Dump completed ») → restauration dans une base neuve → code 39aee62 : 14/14 (table et colonne créées à l'usage, atelier et ticket relus, réponse d'avant le fil reprise, commentaires auteur et admin, structure partenaire, journal `majAtelier`).
- Observation : « Fraîcheur des copies » n'a que 2 exécutions (manuelle 24/11 20:44 UTC, planifiée 25/11 14:32 UTC) ; le passage prévu à 16:23 UTC n'apparaît pas. Hypothèse non vérifiée : planification GitHub retardée ou abandonnée.
Limites :
- Restauration complète réelle (SSH Alwaysdata, copie chiffrée hors site, clé de déchiffrement) non rejouée : aucun fichier de la chaîne n'a changé et les secrets sont absents ; « accès et copie hors site à confirmer » reste non confirmé.
- La fraîcheur réelle des copies n'est pas vérifiée (script testé à horloge figée) ; la planification n'est pas fiable à ce jour (voir observation), donc pas une surveillance (règle 36).
- MariaDB local, pas le MySQL d'Alwaysdata ni celui de la CI ; production non touchée.
- `github.io` inaccessible depuis la session (proxy, 403) : accès Pages et CORS réels non éprouvés, CORS testé en local seulement.
- Aucune « référence validée » : décision de l'utilisateur.

## Retest du 26/11/2026 — reprise commune NEWGEN et NextStep en local

Version testée : 39aee620db29c7b8b17be28067979f273aa65898
Données : fictives
Verdict : partiel
Preuves :
- [V] Le 26/11/2026 vers 00 h 03 (Paris), base fictive créée avec NEWGEN `04095c1`, exportée par `mariadb-dump` puis restaurée dans une base MariaDB 10.11 neuve. Avant l'essai, la cible contenait le ticket fictif et la table `tickets_messages` était absente.
- [V] Chromium a ouvert NextStep `238e3ac` et utilisé l'API PHP NEWGEN `39aee62`, servie sur la même origine locale. Le parcours Admin a lu le ticket restauré et sa réponse d'avant sauvegarde, puis ajouté un commentaire. L'application a affiché le commentaire. Une requête MariaDB a confirmé une seule ligne correspondante dans la cible et l'absence de la table de messages dans la base source.
Limites :
- La reprise fonctionnelle commune est vérifiée en local pour ce parcours Admin. La récupération de la copie chiffrée hors site et la bascule sur l'hébergement de secours, dont CORS si les origines diffèrent, restent à vérifier. Les URL de test sont locales. La production et les références techniques sont conservées.

## Retest du 26/11/2026 — NEWGEN `067d0a8`, reprise commune sur deux origines (D-016)

Version testée : 067d0a858cae0dd396202fed634067538c4b5823
Données : fictives
Verdict : partiel
Preuves :
- Diff `04095c1` → `067d0a8` : colonne `structure_partenaire`, table `tickets_messages`, actions `creerAtelier` et `majAtelier` acceptées à l'import, contrôle de fraîcheur et attente de l'artefact Pages. Les générateurs de copie et d'export existants sont inchangés. Depuis le code déjà essayé à `39aee62`, seul `CHANTIERS.md` évolue. Le contrôle ciblé reprend donc l'état d'un schéma ancien, sans répéter le cycle de copie et de restauration.
- Une base MariaDB 11.8 jetable créée à partir du schéma `04095c1` contenait un atelier et un ticket fictifs, sans la colonne ni la table nouvelles. Avec Chromium, origine Pages et origine de l'API distinctes, routées exclusivement vers localhost, le conseiller NEWGEN a relu l'atelier et enregistré une structure. L'Admin a lu la réponse historique et ajouté un commentaire en gardant le statut « En cours ». MariaDB confirme la structure, le journal `majAtelier` et les deux messages. NextStep a ensuite utilisé cette même API et cette même base. Le contrôle final compte un atelier, un ticket et trois messages distincts, avec des connexions des deux applications.
- Sur données fictives, import XLSX des deux actions de journal réussi, 7/7 contrôles de fraîcheur réussis à horloge figée, attente Pages vérifiée avec artefact visible au 3e appel et absent après 12 appels. La boucle d'attente est commune à NextStep.
- En lecture seule, Pages Index et Admin répondent HTTP 200. L'API actuelle annonce `Access-Control-Allow-Origin: https://maswaddpt47-cmyk.github.io`. Sur l'API PHP locale, 11 requêtes de Chromium depuis cette origine ont été acceptées. Le navigateur a bloqué la lecture depuis une autre origine fictive. L'exécution planifiée listée le 26/11/2026 à 01 h 29 (Paris) a réussi ses étapes SSH et contrôle de fraîcheur. Seuls les états d'exécution ont été consultés. [Exécution GitHub Actions](https://github.com/maswaddpt47-cmyk/ATELIERS_NEWGEN/actions/runs/45729140773)
Limites :
- Le verdict de la routine planifiée ne donne ni l'horodatage exact du point de reprise hors site ni la preuve de sa récupération ou de son déchiffrement. Les accès de secours d'une personne habilitée, le MySQL d'Alwaysdata et la reprise effective sous un jour restent à éprouver. Première étape : confirmer les accès de secours et relever la date du dernier point hors site utilisable auprès du responsable habilité, sans ouvrir les données.

## Retest du 26/11/2026 — exercice de secours NEWGEN et NextStep (résultats de l'utilisateur)

Version testée : 01b859c73a5bc3887743ad9e57da3bea049a7543
Données : fictives
Verdict : partiel
Preuves :
- Source : document « Exercice de secours NEWGEN et NextStep » rempli par l'utilisateur, le 26/11/2026 (case « date » vide dans le document ; date déduite des relevés). **Tout est déclaré, non vérifié par Claude** (règle 54) : aucun accès SSH, phpMyAdmin, coffre ni secret côté session ; aucun contenu de copie lu.
- Étape 1 — connexion Alwaysdata avec 2FA, codes de secours dans le gestionnaire de mots de passe : OK (déclaré).
- Étape 2 — SSH, `ls ~/sauvegardes/` et lecture du marqueur : OK. Copie de nuit relevée `ateliers-2026-11-26_030041.sql.gz` ; marqueur de la copie chiffrée daté 2026-11-26 11:56:10 (fuseau non précisé), soit moins de 26 h (déclaré).
- Étape 3 — phpMyAdmin en lecture seule : base chargée, tables visibles dont `tickets_messages` : OK (déclaré).
- Étape 4 — dépôt privé `ateliers-backups`, branche `copies` : « 91 fichiers, 90 jours au plus / 1 hour ago » au 2026-11-26 : OK. Seule ligne que Codex peut vérifier (métadonnées).
- Étape 5 — clé de déchiffrement `age` rangée hors GitHub et hors Alwaysdata (coffre + copie hors ligne), test réussi sur un fichier fictif : OK (déclaré).
- Étape 6 — `age -d … | gzip -t` sur une copie réelle, sans lecture : « OK » : déclaré.
- Étape 7 — secrets GitHub `ALWAYSDATA_SSH_KEY` et `ALWAYSDATA_COMPTE` présents de NEWGEN (noms seulement) : OK (déclaré).
- Étape 8 — hébergement de secours : nom retenu, accès créés d'avance ; bascule = changer `API_PROD_URL` (`utils.js` de NextStep) et l'origine autorisée de la nouvelle API : OK (déclaré).
- Étape 9 — personne habilitée autre que l'utilisateur : **aucune**. Seule étape qui n'est pas un « oui ».
Limites :
- Ce retest ne prouve que ce que l'utilisateur déclare : sauf l'étape 4 (vérifiable par Codex), rien n'a été constaté par une session.
- La bascule sur l'hébergement de secours n'est pas essayée, seulement préparée (étape 8). La planification de « Fraîcheur des copies » reste non vérifiée (voir le retest du 25/11, passage à 16:23 UTC manquant).
- Risque ouvert : aucune personne habilitée autre que l'utilisateur pour la reprise (étape 9). **Risque accepté par l'utilisateur le 26/11/2026** (sa décision) ; à réexaminer s'il désigne quelqu'un.
- Aucune « référence validée » : décision de l'utilisateur.

**29/11/2026 — tri par ordre de saisie dans l'Historique (demande de l'utilisateur)** : boutons « Date » et « Saisie » ; « Saisie » trie sur `_n`, le numéro attribué à la création (aucune heure de saisie n'est stockée), sans numéro lisible en dernier. NEWGEN `21a2ecf` + `bdfb73b` (`utils.js` v76, `shared.js` v358), NextStep `d4a8193` + `50bcf97` (v73, v332), déploiements ✅. **Validé à l'écran par l'utilisateur le 29/11.** Pas de bloc AGORA (tri, aucun calcul ni chiffre) ; annonce Nouveautés non décidée. Piège : `utils.js` est aussi chargé par `avis.html` et `ts.html` — bumper son `?v=` dans toutes les pages (le garde-fou CI l'a rappelé). Limite : l'ordre des anciens ateliers importés suit leur ancien numéro (hypothèse non vérifiée).

**29/11/2026, 17:23 (Paris) — comptage des exécutions de « Fraîcheur des copies » (règle 36)** : constat de l'utilisateur sur les captures de la page Actions (« 10 workflow runs »). 1 exécution manuelle (24/11 21:44) + **9 planifiées, toutes vertes** : 25/11 15:32 ; 26/11 01:29 et 14:59 ; 27/11 01:39 et 14:58 ; 28/11 01:06, 14:11 et 23:30 ; 29/11 14:29 (heures de Paris, relevées sur les captures). Fait établi : le plus long intervalle entre deux passages est de 15 h (28/11 23:30 → 29/11 14:29), sous le seuil de 26 h : une copie trop vieille serait donc vue dans la journée. Écart avec la planification écrite (`cron '23 4,10,16 * * *'`, soit 05:23, 11:23, 17:23 à Paris) : environ 2 passages par jour au lieu de 3, et **aucun aux heures prévues** (ils tombent vers 01:00 et 14:30). Cause non établie ; hypothèse non vérifiée : planification GitHub au mieux (retards, passages perdus). Vert = le script a répondu « OK » (copie de nuit et copie hors site de moins de 26 h) ; je n'ai pas relu les journaux. **Statut : surveillance observée et fonctionnelle, pas garantie à heure fixe.** Reste manuel : essai de la fausse alerte (`test_alerte`) pour confirmer l'arrivée du mail.

**29/11/2026, 17:26 (Paris) — essai de la fausse alerte « Fraîcheur des copies » : mail reçu.** Exécution manuelle #11 (`test_alerte`, run `46283836614`, lancée à 17:24 Paris) : échec volontaire constaté au journal (« ALERTE (TEST) … aucune anomalie réelle »). Constat de l'utilisateur : le mail de GitHub « Fraîcheur des copies : All jobs have failed » est arrivé, capture à 17:26, donc moins de 2 minutes après le lancement (d'abord non vu à 17:25, puis reçu). **Prouvé** : un échec de ce workflow lancé à la main prévient l'utilisateur par mail. **Pas prouvé** : le même mail pour une exécution *planifiée* en échec (les passages réels ont tous été verts, aucun échec réel n'a encore été observé) ; hypothèse non vérifiée : GitHub notifie la personne dont l'identité a modifié le cron, ici la même. Un mail peut arriver avec quelques minutes de retard : ne pas conclure à l'absence avant ~10 min.
**29/11/2026 — point « heures de passage de Fraîcheur des copies » fermé par l'utilisateur.** Écart constaté : environ 2 passages par jour vers 01:00 et 14:30 (Paris) au lieu des 3 prévus à 05:23, 11:23 et 17:23. Décision : **accepté tel quel**, aucune enquête ni modification du cron. Raisons consignées : plus long intervalle observé 15 h, sous le seuil de 26 h ; l'alerte par mail est éprouvée sur un échec manuel. Cause non établie (hypothèse non vérifiée : planification GitHub au mieux). À rouvrir seulement si un intervalle dépasse 26 h ou si un échec planifié ne déclenche aucun mail.

## Retest du 02/12/2026 — reprise ciblée D-016

Version testée : 10d455aabbd53f85194ce7de3cf2655973dd38bd
Données : fictives
Verdict : partiel
Preuves : Le diff depuis 098fa99 porte sur l’Historique et le contrôle de déploiement. Sur deux origines locales distinctes, Pages et API fictive, CORS permet aux parcours conseiller et admin de charger 2026 et 2027. Les tuiles affichent les deux années et réagissent aux tris Date et Saisie. Pour les deux ateliers fictifs, le XLSX et l’aperçu d’impression suivent Saisie avec les dates complètes, et l’ICS reste chronologique. Les 189 tests Node ciblés passent, dont les quatre cas Git fictifs du garde-fou, qui accepte aussi la plage demandée. Les quatre pages publiques répondent en HTTP 200 et le manifeste identifie le SHA testé. Le contrôle planifié « Fraîcheur des copies » du 02/12/2026 à 09:03 (Paris) a réussi ([exécution GitHub Actions](https://github.com/maswaddpt47-cmyk/ATELIERS_NEWGEN/actions/runs/46837829572)). La tête de la branche copies porte un commit daté du même jour à 08:18 (Paris).
Limites : Le diff conserve l’API, les imports, le stockage et la chaîne de sauvegarde. Les métadonnées attestent l’activité du contrôle et de la branche. Le dernier point hors site utilisable reste à dater. L’exercice d’accès du 26/11/2026 est déclaré. Faire confirmer par la personne habilitée les accès Pages, Alwaysdata, dépôt de copies et clé, puis chronométrer une bascule isolée sur données fictives. Pour l’exercice, pointer les deux clients vers la même URL API de secours (utils.js) et autoriser l’origine Pages exacte sur l’API de secours (api/index.php). Le délai de reprise sous un jour reste à éprouver.

**30/11/2026 — cloche « nouveaux ateliers » : chacun les siens, l'Admin tous (demande de l'utilisateur).** Avant : sur l'Index, la cloche signalait les ateliers créés par *d'autres* et excluait les siens. Maintenant : sur l'Index, un conseiller ne voit que les nouveaux ateliers **à son nom, animés ou co-animés** (`nouveauxDepuis(…, siens)`), jamais ceux des collègues ; sans identité connue, rien ; la page Admin garde la règle d'avant (tous les ateliers d'autres). Pas de bloc AGORA : compteur d'alerte (décision du 23/11). Tests : unitaires (3 cas) et navigateur (« l'atelier d'une collègue n'est jamais signalé »), mutation rejetée. Fixtures de `e2e/lu-serveur.spec.js` (et `saisie-session.spec.js`, NEWGEN) : l'atelier « nouveau » est ajouté à son nom. **Limites** : un atelier créé par le conseiller lui-même depuis un autre appareil est signalé une fois (on ne sait pas qui a créé) ; le chemin du rafraîchissement en cours de session (filtre `nouvs` d'`app.js`) n'a pas de test navigateur dédié (hypothèse non vérifiée). Mon premier essai du jour, un tri « Saisie » réservé à l'Admin, était une mauvaise lecture de la demande : retiré avant publication, le tri reste tel que validé.

**À constater au prochain atelier ajouté (30/11/2026)** : cloche « ses ateliers » en production (NEWGEN `1cfae63`, NextStep `8a8e1fd`). Attendu : le conseiller dont le nom est sur l'atelier voit la cloche sur l'Index, les autres conseillers non, l'Admin la voit sur sa page. À noter par l'utilisateur ; je ne crée aucun atelier, même fictif, en production. Le diagnostic temporaire de la cloche dans l'Admin (ligne sous le menu) est toujours à lire à cette occasion, puis à retirer.

**04/12/2026, 18:08 — vérification du mail de test du bilan mensuel de novembre 2026 (envoi automatique le 05/12).** Source : 4 captures de l'utilisateur. Recompté par commande : les totaux sont cohérents en interne (statuts 33 = 27+0+4+1+1 ; octobre 21 ; écarts exacts ; taux 112,2 % et 85,9 % ; tableaux par conseiller et par partenaire = 27 réalisés, 33 au total, 304 présents, 271 inscrits). **Incohérences relevées** : (1) un conseiller à 283 % de présence (102 présents pour 36 inscrits, 4 ateliers réalisés), cause du 112 % global, non signalée aux « Points d'attention » ; (2) « UNA » et « UNA 47 » comptés comme deux partenaires (même structure, hypothèse non vérifiée) ; (3) bases inégales dans « Qualité » : « Objectif atteint » 23 sur 27 fiches et « Suite à donner » 18 sur 27 sans mention des « sans réponse », alors que « Plus à l'aise » l'affiche ; « 7 sur 14 avis (1 sans réponse) » garde les 14 au dénominateur. **L'utilisateur déclare les incohérences corrigées** (lesquelles précisément : non indiqué ; déclaré, non vérifié). **Non prouvé** : comparaison avec le recomptage indépendant d'ateliers-backups (chiffres non reçus) ; audit Codex du bilan (règle 33, avant le 05/12) non constaté. À faire avant l'envoi : relancer le mail de test après correction et le recompter, puis confronter au recomptage indépendant.

**04/12/2026, soir — bilan de novembre : « UNA » corrigé (déclaré par l'utilisateur, non vérifié).** Les lignes « UNA » et « UNA 47 » étaient comptées séparément ; l'utilisateur déclare l'avoir corrigé (fusion ou renommage non précisé). À constater sur le prochain mail de test. Audit Codex du 04/12 (rapport reçu) : 28 lignes comparées à écart 0, 40 indéterminées (valeurs non fournies), aucun écart non nul ; il recommande de différer l'envoi tant que le taux supérieur à 100 % (un atelier à 70 présents pour 4 inscrits, hors lequel le taux tombe à 87,6 %) n'est pas expliqué ou corrigé. La décision d'envoyer ou de différer appartient à l'utilisateur.

**04/12/2026, 18:50 — bilan de novembre : vérification avant l'envoi abandonnée par l'utilisateur (« trop compliqué »).** L'envoi réel part le 05/12 à 08:00 (tâche Alwaysdata `0 8 5 * *`) **sans nouveau mail de test ni recomptage après sa correction** : les derniers runs d'`ateliers-backups` (recomptage et envoi de test, 18:02 et 18:03 Paris) précèdent la correction déclarée (saisie, « UNA »), dont l'effet sur les chiffres n'est donc **pas constaté**. Audit Codex du 04/12 : recommandait de différer tant que le taux > 100 % n'était pas expliqué ou corrigé ; l'utilisateur déclare les taux corrigés, non vérifié. Décision de l'utilisateur, risque accepté. Si l'envie revient : lancer « recomptage indépendant » puis « envoi de test » avec `mois` = `2026-11` (Actions d'ateliers-backups) et comparer ; le même contrôle reste possible après l'envoi sur le mois écoulé.

**04/12/2026, soir — deux changements prêts, NON déployés, à publier APRÈS l'envoi du bilan du 05/12 à 08:00 (décision de l'utilisateur).** Code sur la branche de session `ccr-2eb26db7-ssnvew` (NEWGEN `58c954c` et `ad72ed0`, NextStep `e403d50`) ; `main` n'a pas ce code, donc aucun déploiement ne touche `bilan.php` avant l'envoi. **Après 08:00 le 05/12** : fusionner la branche dans `main` des deux dépôts, déployer, vérifier. (1) `bilan.php --chiffres` (AG-072) : JSON de nombres du mail, mêmes clés que le recomptage de Codex ; essai de bout en bout sur données fictives : 114 clés communes sans écart (09/2026), 101 (04/2026), 10 écarts sur 06/2026 tous dus à un statut `réalisé` en minuscules (le mail le compte réalisé, le recomptage « autre statut ») ; question de définition ouverte (voir AG-072). Reste à écrire : le workflow de comparaison dans `ateliers-backups` (accès en écriture à confirmer). (2) **Inscrits alignés sur les présents** quand ceux-ci sont plus nombreux (règle simple de l'utilisateur, sans bloc AGORA : AG-073 ouvert puis retiré le jour même) : règle serveur dans `api_valider_atelier` (toute voie d'écriture) et même règle avant l'envoi côté écran (`alignerInscrits`, `utils.js`, message « Inscrits portés à N pour égaler les présents »). Tests : unitaires, PHP (5 cas, 3 mutations rejetées), navigateur (2 tests, mutation rejetée) ; suites complètes vertes. **Ne change pas les ateliers déjà enregistrés** : un rattrapage de l'existant reste une décision séparée de l'utilisateur (opération unique, annulable, nombre annoncé avant). Effets à connaître : les inscrits montent, le taux de présence plafonne à 100 % pour ces ateliers, l'anomalie « présents > inscrits » ne naît plus d'une saisie ; l'inscrit d'origine n'est pas conservé.

**04/12/2026, 21:00 — suivi des collègues : piste « coller la liste des présents » en essai dans le bac à sable de NextStep (prototype, rien en production).** Choix de l'utilisateur (piste 1) ; les trois décisions de la note du 04/12 sont acceptées par lui (serveur, chacun ses fiches et l'Admin tout, durée à valider avec le DPD et les Archives), **mais le stockage serveur n'est pas écrit** : ce prototype garde les fiches dans le navigateur. Code : NextStep branche `sandbox` (`80cd8e8`, partie de `main`), onglet « 👥 Collègues » du volet d'un atelier ; logique de collage et de rapprochement dans `utils.js` (`analyserListeCollegues`, `rapprocherCollegues`, `outilsPourTheme`), 7 tests unitaires et 3 tests navigateur, 4 mutations rejetées. Règles retenues : un seul choix d'outils, de nature et de temps pour le groupe ; « Résolu » à « Sans objet » (hors taux de résolution) ; temps individuel à 0 ; fiche déjà connue retrouvée avec sa suite ouverte, sans doublon ; homonyme signalé. Déployé via « Déploiement du bac à sable » de NEWGEN lancé à la main sur la branche `sandbox` (run `19:56 UTC`, ✅), qui a republié aussi le NEWGEN `sandbox` de Codex dans son dernier état (`4a770fb`) sans le modifier. **Non vérifié** : que l'écran servi est bien celui-ci (accès au bac à sable impossible depuis la session de Claude) ; à constater par l'utilisateur. Codex travaille en parallèle sur le même sujet dans NEWGEN `sandbox` : pas de fusion avant comparaison des deux écrans.

**04/12/2026, 22:30 — suivi des collègues : prototype NextStep validé à l'écran par l'utilisateur (bac à sable, rien en production).** NextStep branche `sandbox` (`7cc8677`) : onglet « Collègues » du volet d'un atelier (coller la liste ou importer un CSV, rapprochement avec les fiches connues, modification en touchant le nom), page « 👥 Collègues » (vue d'ensemble, recherche, modifier, supprimer, export CSV) et onglet « 👥 Collègues » du Dashboard (statistiques, règles validées par l'utilisateur le 04/12 : collègues = fiches, taux de résolution hors « sans objet », temps individuel seulement). Fiches et statistiques **dans le navigateur**, aucun envoi au serveur. **Validé par l'utilisateur** : saisie, import, modification, statistiques (« ça fonctionne »). **Reste** : réponse de Codex à AG-071 et AG-074 ; comparer avec son prototype dans NEWGEN `sandbox` (pas de fusion avant) ; décision du stockage serveur avec le DPD (note du 04/12, trois décisions acceptées par l'utilisateur) ; durée de conservation à fixer avec le DPD et les Archives ; aucun chiffre dans le bilan mensuel avant stockage serveur et audit (règle 33). URL : bac à sable NextStep `https://ateliers-numeriques.alwaysdata.net/sandbox/nextstep/index.html` (Admin : `…/sandbox/nextstep/admin.html`).
