# Chantiers en cours — ATELIERS_NEWGEN

**Années chargées selon le mois (01/01/2027, demande de l'utilisateur, AG-081)** : janvier à septembre N-1 et N, octobre à décembre N et N+1 (date de Paris) ; avant octobre, N+1 n'est pas proposée ; sur Index le choix mémorisé est ajusté une fois par période (`anneesAjustees`, `utils.js`). Testé (`e2e/annees.spec.js`, trois dates figées) ; à confirmer à l'écran par l'utilisateur ; Codex peut relire. Réconcilié avec `sandbox` (AG-080) le 01/01/2027. En ligne le 01/01/2027 (NextStep `07ccbb4`, NEWGEN `4dec9f6`) ; CI sous Node 24 verte (`067108c`, `528a8ec`).

État au **26/12/2026**, 21:40 (Paris) — style « néon » **EN PRODUCTION** sur NEWGEN (`main` `128887b`, `shared.js?v=397`, `app.js?v=66`,
`admin_app.js?v=127`, pages ✅) et NextStep (`main` `c73bc87`, `shared.js?v=374`, `app.js?v=74`, `admin_app.js?v=128`, pages ✅). Accord de l'utilisateur
(« oui, produis ») après contrôle du thème clair et de l'écran PC 1280x720 (onglets Carte, Logs, Listes, Connexions, Tickets, données fictives).

**Pensée du jour — en production le 28/12/2026** : bandeau **sur les seules pages de connexion** d'Index et d'Admin des deux sites (décision de l'utilisateur), texte 19 px, défile **de droite à gauche** dès l'ouverture, à vitesse constante (pause au survol, fixe si « réduire les animations ») ; 365 Chuck Norris dans `pensees.js` (async, ~9 Ko compressé ; bumper `?v=` à toute retouche), une par jour de Paris. **Bandeau validé par l'utilisateur le 28/12/2026** (« c'est bon »). **Reste** : relecture des 365 phrases (non confirmée) ; Nouveauté (id 44) seulement avec son accord.

**« Nouveau » pendant une modification (31/12/2026)** : question « Continuer / Abandonner » (Index et Admin, deux applis), demande de l'utilisateur ; verrouillé par `e2e/saisie-session.spec.js`. Une saisie neuve reste conservée sans question. **Validé par l'utilisateur le 31/12/2026** (« le site fonctionne », déclaré).

**Passation — style néon**
- **Bingo confirmé par l'utilisateur le 26/12/2026** avec ses données (capture du téléphone, déclaré). **Interface (UI) en suspens** (décision du 26/12/2026) : aucun nouveau changement visuel sans demande ; seule l'impression depuis le mode sombre reste non confirmée.
- **Validé par l'utilisateur le 26/12/2026** : nouveau look sur son téléphone (« Tout est bon », déclaré). Parité remise au vert (`437fb2c`). Ce constat remplace le « fluidité sur téléphone » non vérifiée ci-dessous ; Bingo réel et impression en mode sombre restent non confirmés.
- **Fait** : bloc `.neon-vue` dans `shared.js` ; classe posée sur `main` (`app-main-v2`) dans NEWGEN, sur `.app-main` dans NextStep (mise en page à
  barre latérale, sans `app-main-v2` : la règle de fond vise les deux). 146 tests NEWGEN et 128 tests NextStep ✅ avant push.
- **Pas vérifié** : Bingo avec données réelles, impression depuis le mode sombre, fluidité sur téléphone, rendu NextStep sur le serveur
  (pages Pages non ouvertes depuis la session cloud : hôte refusé). L'utilisateur confirme sur ses appareils.
- **À vérifier (hors dépôt, 26/12/2026)** : `integrite.yml` de PAPPERBOARD (se connecte à Alwaysdata, dernier passage le 21/10) pas relancé depuis la rotation de clés ; secret `ALWAYSDATA_SSH_PASSWORD` d'`ateliers-backups` (3 mois, inutilisé par ses workflows) supprimable ; poste de l'utilisateur : fichiers `cle_backups` à effacer et historique du presse-papiers à vider (déclaré, non vérifié).
- **Fait aussi** : Nouveauté 43 « Nouveau look » publiée sur les deux sites (NEWGEN `128887b`, `shared.js?v=397` ; NextStep `c73bc87`, `shared.js?v=374`), texte approuvé par l'utilisateur. La branche `sandbox` n'a plus de raison d'avance (elle suit `main`).

---

Acquis au **06/12/2026**, 16:40 (Paris) — suivi des collègues, **EN PRODUCTION** (NEWGEN `main` code `047ea52`, pages ✅ ; NextStep `main` `72361fe`, pages ✅).
Fiches partagées au serveur (tables `collegues`, `collegues_passages`, `collegues_corbeille`), conservées 12 mois, Corbeille 30 jours
restaurable par tout conseiller ; tout conseiller voit et modifie toutes les fiches ; copie locale par compte, effacée à la déconnexion
(file gardée seulement si des opérations n'ont pas été envoyées) ; registre RGPD V0.9 (T8) à jour (`ateliers-backups` `3cabd0e`).
**Acquis du 06/12** : passage = « Commentaire » (500 car.) + « Précise Autre » (100 car., obligatoire si « Autre » coché dans outils ou
nature, y compris dans le volet de rattachement, affiché sous les outils) ; **les fiches se créent seulement dans l'onglet Collègues**
(une à une avec contrôle de doublon, ou « Importer masque de saisie » CSV/texte, « Masque de saisie vierge » téléchargeable), le volet de
l'atelier ne fait que rattacher des fiches existantes (recherche ou liste de noms, jamais de création) ; **AG-077 (option A)** : date de
naissance au serveur et dans la règle d'identité des homonymes, téléphone/mail/adresse **uniquement dans le local storage** du navigateur
(par compte, jamais envoyés au serveur ni dans le CSV du bilan, note affichée à l'écran) ; verdict Codex amendé, corrigé (import lu par
en-têtes avec lignes refusées et motif, œ/æ, date gardée par un ancien client, réponse retardée après déconnexion). **Décisions du
06/12** : GDIN hors ordre du jour (bouton d'export retiré, plus aucune mention à l'écran), contacts gardés en local storage sans usage
d'export, avis du DPD abandonné (registre dit « sans avis du DPO »), AG-076 tranché (pas de clé unique fiche–atelier, atelier supprimé
avec passage actif et date vide d'un passage laissés).
**Audit règle 33 (Codex, 06/12, verdict amendé)** : purge sur la date de l'atelier d'aujourd'hui et passage du 31 février refusé, corrigés (API) ; « Ateliers concernés » sans les passages sans atelier (AG-078 clos, NEWGEN `e01cc78`, NextStep `e8d5e5e`) ; recontrôle de Codex fait (06/12) : purge et « Ateliers concernés » confirmés ; restauration depuis la Corbeille corrigée ensuite (`4f1a487`, passage au 31 février compté perdu). tour des chemins de date fait le 06/12 (naissance validée à l'écriture ; passage, `cree` à l'écriture et à la restauration : `collegues_date_reelle`), pas de nouveau passage de Codex (règle 58). **Contrôle réel de l'utilisateur : ne sera pas fait (décision du 06/12, pas le temps)** : les chiffres du suivi restent « non contrôlés en réel » ; limite à rappeler avant toute diffusion ; **aucun chiffre du suivi dans le bilan ni à la hiérarchie avant**. **Restent** : démo de l'utilisateur mardi 08/12 ; **Nouveautés** à annoncer seulement après la démo, texte approuvé par l'utilisateur ;
audit règle 33 avant tout chiffre du suivi dans le bilan mensuel ; écarts 16 et 17 du registre (mention d'information des collègues,
suppression définitive immédiate) ; homonymes sans année dans un collage : **décidé le 06/12 par l'utilisateur** — signaler et demander confirmation, jamais de rattachement automatique (**en production le 06/12** (NEWGEN `4e803bb`, NextStep `8fb14ac`, pages ✅) : statut `a_confirmer`, décoché par défaut ; seulement si la fiche trouvée porte une date ou une année, sinon aucun homonyme possible selon la règle d identité) ;
V0.9 corrigée sur place tant qu'elle n'est pas remise (si remise : V0.10 et archiver V0.9). Contacts : ne suivent pas le conseiller d'un
appareil à l'autre (limite connue). Pièges : ne jamais `git add -A` dans `/tmp/wt-ng2` (`node_modules` en lien symbolique) ;
`pkill -f e2e/server.js` dans une commande qui contient ce texte se tue elle-même (écrire `[e]2e/server.js`) ; un test Playwright qui
clique juste après le menu Collègues doit d'abord écarter la souris (la barre latérale recouvre le bouton) ; une page à boutons plus
longs peut déclencher ce piège sur un test jusque-là vert.

**Reste à surveiller (ménage du 06/12/2026 ; le détail des anciens états est dans `git log -p CHANTIERS.md`).**
- **AG-062** : table `durees_vides_20261116` supprimée le 06/12/2026 (mode `supprimer`, 379 ateliers, 0 durée vide) ; annulation impossible désormais.
- **Bandeau « nouvelle version »** (`version.json` lu hors cache par `shared.js`) : jamais vu en vrai ; à constater sur un téléphone (page ouverte avant un déploiement). Non annoncé (décision du 16/11).
- **Cloche « nouveaux ateliers »** : chacun les siens, l'Admin tous (30/11, NEWGEN `1cfae63`, NextStep `8a8e1fd`) ; à constater au prochain atelier ajouté par une collègue. Diagnostic temporaire de la cloche dans l'Admin (25/11, numéros seulement) : à retirer après lecture par l'utilisateur.
- **Bilan mensuel** : audit Codex de la règle 33 (consigne `ateliers-backups/documents/sources/consigne-audit-codex-bilan.md`) ; envoi automatique le 5 à 08:00 (tâche Alwaysdata), mail de test et recomptage indépendant le 4 à 09:17. Défauts 3 et 4 de Codex (15/11) : rubriques sans état commun, deux lancements simultanés enverraient deux fois (risque faible).
- **Mémoire « déjà lu »** (AG-066) : table `lectures` et sa purge à 12 mois ; vérifier qu'elles figurent au registre RGPD. Les numéros purgés avant le 21/11 restent inconnus de `meta.n_max`.
- **Reprise D-016 (retests des 25/11 au 02/12, verdict partiel)** : rejouée en local sur données fictives (schéma d'époque `04095c1` → dump → restauration → API actuelle : OK). Non prouvé : restauration réelle (SSH Alwaysdata, copie chiffrée hors site, clé `age`), bascule sur l'hébergement de secours, CORS vers la production. **Aucune personne habilitée autre que l'utilisateur pour la reprise : risque accepté le 26/11** ; « Fraîcheur des copies » ne passe qu'environ 2 fois par jour au lieu de 3 (point fermé par l'utilisateur le 29/11). Les étapes de l'exercice de secours du 26/11 sont déclarées, non constatées.
- **Autorisations ChatGPT** non résolues (confirmation `create_tree` encore vue malgré « Autoriser toutes les actions »). Revues Codex closes jusqu'à AG-065 : ne pas les relancer d'office.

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

- **Audit trimestriel du 01/01/2027** : rien de critique ; **à traiter, non corrigé** : un contrôle de droits côté serveur, deux suites de l'incident hébergeur, le stockage navigateur sur l'origine partagée (fait nouveau depuis le 04/11). Détail, non publié ici : `ateliers-backups/documents/sources/audit-trimestriel-2027-01-01.md` (privé).

- **Planning, liste des mois** (01/01/2027, signalé par l'utilisateur : 2026 absente) : de janvier de l'année précédente à décembre de la suivante, élargie aux années chargées. En ligne NEWGEN `7ddf2ed`, NextStep `ef31378` ; liste depuis janvier 2026 constatée à l'écran.
- **Années sans atelier en base = libres** (01/01/2027, « ok base ») : Disponibilités les propose, sans bandeau ; le bandeau ne vaut que pour une année qui a des ateliers non chargés (`anneesConnues`, `utils.js` ; précise l'amendement d'AG-081). Constaté par l'utilisateur à l'écran (Planning mai 2028, sans bandeau).
- **Corrections Codex AG-081 / AG-082 (01/01/2027, « ok corrections »)** : exports partenaire complets ou refusés au-delà de 6 ans ; Disponibilités ne propose rien dans une année non chargée ; année de référence à l'heure de Paris ; année courante ajoutée au choix mémorisé à chaque changement de période. Bandeau « année non chargée » aussi dans le Planning (demande de l'utilisateur, en ligne NEWGEN `3c503dc`, NextStep `916578f`). À constater à l'écran.
- **Jusqu'à 6 années chargées (01/01/2027, AG-082, demande de l'utilisateur)** au lieu de 3. Validé par l'utilisateur le 01/01/2027 (« ça fonctionne »). Relecture Codex en cours (déclaré).
- **Archives 2022-2025 importées en production le 01/01/2027 à 17 h 11** (AG-080, par l'utilisateur, déclaré et vu en capture) : 587 ateliers (49, 129, 156, 253), aucune ligne écartée, copie faite avant (17 h 09). Retrait possible : `DELETE FROM ateliers WHERE id LIKE 'arch-%'`. **Reste** : corriger dans l'appli les communes vides, « MULTIPLES » et « TBD » ; vérifier les années à l'écran sur les deux applis ; audit des chiffres (règle 33, autre éditeur) avant toute diffusion aux élus ou à la hiérarchie. Écran d'import dans l'Admin NEWGEN seulement. Alerte d'intégrité du 01/01 (13 h à 16 h) : `archives.php` resté dans `api-sandbox` après un redéploiement depuis `main` (`deploy-sandbox.yml` copie l'API sans `--delete`), production identique ; à corriger pour qu'elle ne revienne pas au prochain essai sur `sandbox`.
- **01/01/2027, 16 h** : `main` intégré aux deux branches `sandbox`, bac à sable redéployé (NEWGEN `1644347`, NextStep `6006aa0`, run `53155629582` vert). **Nouveau, sur `sandbox` seulement** : le sélecteur d'années est alimenté par les données (`getAll.annees_base`, `anneesProposees` dans `utils.js`) : années présentes en base, année en cours, N+1 dès octobre, années cochées ; 3 au plus. Constaté par l’utilisateur le 01/01/2027 (captures) : 2022 à 2027 proposées sur les deux applis ; bouton OK coupé sur téléphone, corrigé (NEWGEN `352470b`, NextStep `eaeb92e`). Avant la production : trancher la parité (`VueImportArchives` absent de NextStep).

- **Incident de l'hébergeur Alwaysdata du 15/12/2026 (mail du 18/12/2026)** : secrets renouvelés le 18/12/2026, suivi détaillé tenu hors de ce dépôt public.
  - Fait le 18/12 : clé SSH de déploiement, clé d'import, mots de passe MySQL (production, bac à sable, avec le nom d'utilisateur de production) et secrets du bac à sable ; `deploy-api.yml` et `deploy-sandbox.yml` verts. Piège : un secret GitHub contenait une valeur collée au mauvais champ ; contrôle sans afficher le secret : lire `~/config-api.php` côté serveur et tester la connexion (longueur du mot de passe, OK/échec ; `mysql -h mysql-ateliers-numeriques.alwaysdata.net -u <utilisateur> -p -e "select 1"`).
  - Accès : sessions ouvertes purgées (3), mode maintenance levé par l'utilisateur, changement de mot de passe imposé aux 6 comptes de l'application (`doit_changer = 1` ; comptes stagiaires `comptes_ts` non concernés). Décisions de l'utilisateur : pas de notification au DPD ; pas d'audit Codex pour le script d'intégrité (18/12). Registre de sécurité V0.12 dans `ateliers-backups` (`07f71e6`) ; **entrée « mots de passe imposés » à reporter dans `ateliers-backups`** (hors de ce dépôt), non vérifiée.
  - SSH : `authorized_keys` réécrit le 18/12 à 14:03 Paris (rotation de clé de l'utilisateur ; aucune action de workflow n'écrit dans `~/.ssh` du serveur). Le contrôle d'intégrité (`integrite-api.yml`) est resté rouge tant que sa fenêtre glissante de 2 jours (`DEPUIS`) incluait le 18/12 ; vert constaté le 22/12/2026 ; un rouge sur les clés SSH est de nouveau une vraie alerte. `authorized_keys` vide = état sain (`dbaf456`).
  - Copie chiffrée hors site (`ateliers-backups`) : en échec du 18/12 au 20/12 (secret `ALWAYSDATA_SSH_KEY` du dépôt périmé après la rotation ; les secrets sont propres à chaque dépôt) ; rétablie le 20/12 à 19:28 Paris. Le 19/12 manque dans la branche `copies` (elle ne prend que la dernière copie de nuit de moins de 26 h ; trou accepté par l'utilisateur). Mot de passe SSH Alwaysdata laissé actif sur décision de l'utilisateur (piste écartée, voir Pistes).

**Nouveautés** : prochain `id` **44** (non annoncés : bandeau « nouvelle version », 16/11 ; avis en graphes, 19/11) ; jamais `admin: true` ; jamais 12, 16, 19, 24, 25, 26 ni 29 (publiés puis retirés).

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

**Page de connexion unique, codée le 08/12/2026 (AG-079)** : `checkPassword` renvoie `destination` (rôle ET interrupteur « accès Admin ») ; Index envoie vers `admin.html` si `admin`, Admin reprend la session de l'onglet mais fait confirmer le droit par `getComptes` ; les superviseurs figurent dans la liste d'Index (décision de l'utilisateur, 08/12/2026, qui lève celle du 26/09/2026 ; la saisie du nom a été retirée). **Réservé à l'admin, superviseur refusé côté serveur** (`API_ACTIONS_ADMIN_SEUL`, demande du 08/12/2026) : Listes (`saveLists`, `saveCompte`, `saveEmails`), Sauvegardes (`etatSauvegardes`, `copieMaintenant`), Connexions (`getLogs`, `tsStats`), purge définitive de la Corbeille (`purgerCorbeille`). Le superviseur garde Corbeille (voir, restaurer), Tickets, Logs. **Visibilité** : « Collègues » (`visibility.collegues`, visible par défaut) masquable par l'Admin sur Index (08/12/2026). Superviseurs **hors des vues d'activité des conums** (Roadmap, Dashboard, Planning, accueil Index) via `getAll.superviseurs` ; restent dans le sélecteur « Conseiller » de saisie et dans le menu de connexion (non demandé). `admin.html` garde son formulaire (signets, maintenance, liens de retour). Reste à voir par l'utilisateur au bac à sable, puis à annoncer plus tard (Nouveautés, accord requis). Réponse de Codex dans `AGORA.md`.

Règle 22. Ne pas reproposer une piste écartée sans fait nouveau. **En attente** : 25/11 — **échecs intermittents du déploiement GitHub Pages** (« No artifacts named github-pages », étape `deploy-pages`) : 7 échecs sur 37 déploiements NEWGEN (15/11 → 25/11), en rafales, jamais liés à un commit ; **fait établi** : l'artefact existe quand `deploy-pages` le cherche, 0,3 s trop tôt (runs `45640473832`, `45660434815`) ; **hypothèse non vérifiée** : course côté GitHub. **Proposé** : étape « attendre l'artefact » (interrogation de l'API jusqu'à 60 s) dans `deploy.yml` des deux dépôts ; à mesurer sur les prochains déploiements. En attendant, relancer le **workflow entier** (`workflow_dispatch`), pas la seule tâche.

- **Proposée le 04/12/2026 — Comparaison automatique du mail et du recomptage (bilan mensuel).** Problème : la vérification du 04/12 a demandé des captures, un recompte à la main et plusieurs échanges ; l'utilisateur l'a abandonnée (« trop compliqué »). Le recomptage de Codex (`ateliers-backups/outils/recompter-bilan.php`) sort déjà un JSON à clés fixes, nombres seulement ; `api/lib/bilan.php` n'a pas de sortie équivalente. Idée : un mode `--chiffres` de `bilan.php` (mêmes valeurs que le mail, nombres seulement) et un workflow qui compare les deux JSON, rouge au moindre écart (le mail d'échec GitHub est éprouvé, 29/11). Bénéfice : plus de captures, contrôle à chaque mois, deux calculs écrits par deux IA différentes (règle 33). Charge estimée : une demi-journée à une journée (estimation) ; critère 7 d'AGORA à examiner (nouvelle sortie des chiffres du mail, sans nouveau calcul). Hypothèses non vérifiées : les clés du JSON de `bilan.php` se calent sans ambiguïté sur celles du recomptage (rang des partenaires ex æquo à traiter, `rang_ambigu=1`).
- **Proposée le 04/12/2026 — Contrôles de cohérence dans le mail lui-même.** Problème : un taux de 283 % et deux partenaires « UNA » / « UNA 47 » n'ont été vus que par une relecture humaine. Idée : « Points d'attention » signale un taux > 100 %, des partenaires aux noms proches, les non-réponses et les sommes qui ne tombent pas juste. Bénéfice : l'anomalie est visible par la superviseure comme par l'utilisateur dès le mail de test. Charge estimée : une demi-journée (estimation) ; compteur d'alerte, pas de bloc AGORA (décision du 23/11).
- **Proposée le 04/12/2026 — Un contrôle à heure fixe avant l'envoi réel.** Problème : les workflows de test d'`ateliers-backups` sont planifiés le 4 à 08:17 UTC mais ont tourné à 17:02 UTC (GitHub décale les planifications, constaté aussi pour « Fraîcheur des copies ») ; le contrôle arrive donc tard, parfois trop près de l'envoi du 5 à 08:00 (tâche Alwaysdata). Idée : lancer le contrôle le 3 ou le 4 au matin, ou le déclencher depuis la tâche Alwaysdata, et ne laisser l'envoi réel partir que si la comparaison est verte. Bénéfice : on corrige avant l'envoi, pas après. Charge estimée : à chiffrer ; décision sur un blocage de l'envoi à prendre par l'utilisateur.

- **Trois façons de rajouter les collègues à un atelier (AG-070, AG-071, proposées le 04/12/2026)** : l'import « masque de saisie » CSV/texte est en production depuis le 06/12 (suivi des collègues). Restent non décidés et non codés : *QR code de l'atelier* (collègues qui s'ajoutent seuls ; identité non fiable, doublons) et *depuis l'invitation Outlook* (les invités ne sont pas les présents ; adresses au registre RGPD).

**Écartées** (date — piste — raison)
- 29/11 — garder le tri choisi pendant la navigation — gain non établi (aucune plainte), 4 fichiers touchés dans les deux applications ; à reprendre seulement si le choix est souvent refait.
- 25/10 — tableaux thématiques × communes et partenaires × conseillers — alourdissent la page, jugés inutiles.
- 03/10 — abonnement agenda pour les partenaires ; tri des onglets par usage ; aide « Premiers pas » — « pour l'instant ».
- 10/10 — heure pré-remplie au clic sur l'Agenda — gardée sans correction (horaires variés).
- 10/10 — progression début → fin de cycle dans les avis — « pour l'instant », à reprendre quand un cycle sera bouclé.
- 12/10 — synchroniser l'import Outlook PC ↔ téléphone — « trop compliqué » : passerait par le serveur (donnée personnelle).
- 12/10 — envoi du .ics par mail ou bouton de partage — « reste manuel » : une seule étape gagnée.
- 20/12 — désactiver (ou renouveler) le mot de passe SSH Alwaysdata après le piratage du 18/12, puis supprimer le secret `ALWAYSDATA_SSH_PASSWORD` — « laisse tomber » : accès par clé seule déjà utilisé partout, aucun workflow n'emploie le mot de passe ; à reprendre sur fait nouveau (connexion suspecte par mot de passe, nouvel incident).
