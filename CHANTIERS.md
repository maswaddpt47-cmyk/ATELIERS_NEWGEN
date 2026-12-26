# Chantiers en cours — ATELIERS_NEWGEN

État au **26/12/2026**, 19:55 (Paris) — essai de style « néon » **en bac à sable seulement** (branche `sandbox`, `aa9a7e9e`,
`shared.js?v=396`, 146 tests navigateur ✅, déploiement ✅). **Rien en production** (`main` : `shared.js?v=387`) ; NextStep non touché.

**Passation — essai de style**
- **Fait** : fond et liserés néon sur les onglets, mise en page commune (angles 14 px, intérieur 16 px, titres), mini-KPI habillés comme la
  Synthèse (2 colonnes sur téléphone), journées Agenda/Calendrier détourées, frise et Densité de la Roadmap suivant le thème sombre.
  L'essentiel est dans `shared.js` (bloc `.neon-vue` sous `@media screen`), classe posée sur `main` dans `app.js` et `admin_app.js`.
  Voir `git diff main sandbox`. Dernier retour de l'utilisateur : « Super ».
- **Pas vérifié** : thème clair et écran PC après les derniers commits ; onglets Carte, Logs, Listes, Connexions, Tickets ; Bingo avec
  données ; impression depuis le mode sombre ; fluidité sur téléphone. Le bac à sable n'est pas joignable depuis la session cloud.
- **À décider** : mise en production (question posée, **pas encore de oui**). Si oui : porter sur NEWGEN **et** NextStep (son `shared.js`
  diffère : reporter, pas copier), bumper les `?v=`, vérifier avec `attendre-deploiement.sh`. Nouveautés : texte à faire approuver.
- **À savoir** : les liserés des cartouches des Bilans annulent le « sans liseré » du 28/10, à la demande de l'utilisateur.
  Un push de **code** sur `main` écrase l'essai dans le bac à sable (la branche `sandbox` le conserve). Les pages NextStep du bac à
  sable viennent actuellement de sa branche `sandbox`, en retard sur son `main`.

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

- **Incident de l'hébergeur Alwaysdata du 15/12/2026 (mail du 18/12/2026)** : renouvellement des secrets en cours, suivi détaillé tenu hors de ce dépôt public. État au 18/12/2026 : l'accès de déploiement a été renouvelé et vérifié par un déploiement réussi ; le déploiement de l'API reste en échec tant que la connexion à la base avec les nouveaux identifiants n'est pas rétablie (reprise en cours). Décisions en attente de l'utilisateur : changement forcé des mots de passe de l'application ; information du DPD du CD47 et inscription au registre des violations.
  - Fait le 18/12/2026 : clé SSH de déploiement, mot de passe et nom de l'utilisateur MySQL de production renouvelés ; `deploy-api.yml` vert de bout en bout (run 50312468868). Piège rencontré : un secret GitHub contenait une valeur collée au mauvais champ ; contrôle sans afficher le secret : lire `~/config-api.php` côté serveur et tester la connexion (longueur du mot de passe, OK/échec).
  - Fait aussi le 18/12/2026 : clé d'import, mots de passe MySQL (principal, bac à sable) et secrets du bac à sable renouvelés ; `deploy-api.yml` et `deploy-sandbox.yml` verts (runs 50315781125, 50315785578) ; fichier temporaire effacé. Contrôle d'intégrité (`integrite-api.yml`) : `authorized_keys` vide lu comme état sain (`dbaf456`) ; il est resté rouge pour « ~/.ssh modifié depuis … » (`authorized_keys` réécrit le 18/12/2026 à 14:03 Paris, rotation de clé de l'utilisateur ; aucune action de workflow n'écrit dans `~/.ssh` du serveur) tant que la fenêtre glissante de 2 jours (`DEPUIS`) incluait le 18/12 ; vert constaté le 22/12/2026 (runs de 04:53, 05:53 et 06:53 UTC). Un rouge sur les clés SSH est de nouveau une vraie alerte. Copie chiffrée hors site (`ateliers-backups`) : en échec du 18/12 16:57 au 20/12 (clé SSH du secret périmée après la rotation), rétablie le 20/12 à 19:28 Paris par renouvellement du secret `ALWAYSDATA_SSH_KEY` ; le 19/12 n'est pas dans la branche `copies` (la copie ne prend que la dernière copie de nuit, trou accepté par l'utilisateur) ; mot de passe SSH Alwaysdata toujours actif, laissé tel quel sur décision de l'utilisateur (20/12). Registre de sécurité V0.12 publié dans `ateliers-backups` (`07f71e6`), enregistrements du 15/12 à 14h04 confirmés par l'utilisateur ; audit Codex après ce changement d'hébergement : non lancé (l'utilisateur a écarté la relecture Codex pour le script d'intégrité, 18/12). Sessions ouvertes purgées le 18/12/2026 (3 supprimées), mode maintenance levé par l'utilisateur. Changement de mot de passe imposé le 18/12/2026 aux 6 comptes de l'application (`doit_changer = 1`) ; décision de l'utilisateur : pas de notification au DPD ; entrée de registre à reporter dans `ateliers-backups` (hors de ce dépôt). Reste : comptes stagiaires (`comptes_ts`) non concernés, levée du mode maintenance après accord de l'utilisateur.
  - Reste à renouveler (valeurs jamais écrites ici ; les générer dans le terminal Alwaysdata, les saisir à la main dans le formulaire Alwaysdata ET dans le secret GitHub, puis `shred -u ~/mdp.txt`) : `ALWAYSDATA_CLE_IMPORT` ; mot de passe MySQL de l'utilisateur principal ; mot de passe MySQL du bac à sable + `SANDBOX_DB_MOT_DE_PASSE` ; `SANDBOX_MDP_DEMO` (aucune boîte mail sur le compte, rien à renouveler de ce côté). Génération : `for n in CLE_IMPORT PRINCIPAL SBX DEMO; do echo "$n $(openssl rand -hex 16)"; done | tee ~/mdp.txt`. Équivalent PowerShell (poste Windows, non essayé ici) : `foreach($n in 'CLE_IMPORT','PRINCIPAL','SBX','DEMO'){$b=New-Object byte[] 16;[Security.Cryptography.RandomNumberGenerator]::Create().GetBytes($b);"$n "+(-join($b|%{$_.ToString('x2')}))}` (affiche seulement ; à noter à la main, rien n'est écrit sur le disque). Contrôle d'une connexion MySQL : `mysql -h mysql-ateliers-numeriques.alwaysdata.net -u <utilisateur> -p -e "select 1"`. Le mode maintenance reste actif tant que la rotation n'est pas finie.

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

**Page de connexion unique, codée le 08/12/2026 (AG-079)** : `checkPassword` renvoie `destination` (rôle ET interrupteur « accès Admin ») ; Index envoie vers `admin.html` si `admin`, Admin reprend la session de l'onglet mais fait confirmer le droit par `getComptes` ; les superviseurs figurent dans la liste d'Index (décision de l'utilisateur, 08/12/2026, qui lève celle du 26/09/2026 ; la saisie du nom a été retirée). **Réservé à l'admin, superviseur refusé côté serveur** (`API_ACTIONS_ADMIN_SEUL`, demande du 08/12/2026) : Listes (`saveLists`, `saveCompte`, `saveEmails`), Sauvegardes (`etatSauvegardes`, `copieMaintenant`), Connexions (`getLogs`, `tsStats`), purge définitive de la Corbeille (`purgerCorbeille`). Le superviseur garde Corbeille (voir, restaurer), Tickets, Logs. **Visibilité** : « Collègues » (`visibility.collegues`, visible par défaut) masquable par l'Admin sur Index (08/12/2026). Superviseurs **hors des vues d'activité des conums** (Roadmap, Dashboard, Planning, accueil Index) via `getAll.superviseurs` ; restent dans le sélecteur « Conseiller » de saisie et dans le menu de connexion (non demandé). `admin.html` garde son formulaire (signets, maintenance, liens de retour). Reste à voir par l'utilisateur au bac à sable, puis à annoncer plus tard (Nouveautés, accord requis). Réponse de Codex dans `AGORA.md`.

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
- 20/12 — désactiver (ou renouveler) le mot de passe SSH Alwaysdata après le piratage du 18/12, puis supprimer le secret `ALWAYSDATA_SSH_PASSWORD` — « laisse tomber » : accès par clé seule déjà utilisé partout, aucun workflow n'emploie le mot de passe ; à reprendre sur fait nouveau (connexion suspecte par mot de passe, nouvel incident).

## Retest du 06/12/2026 — reprise sur le delta du suivi des collègues
Version testée : 44427255d5bc391d5af7037f3148a4274325f6e9
Données : fictives
Verdict : échec
Testeur : Codex, session du 06/12/2026
Preuves : Lecture du delta depuis `10d455a`. CI verte pour [api-tests PHP sur MySQL jetable](https://github.com/maswaddpt47-cmyk/ATELIERS_NEWGEN/actions/runs/47682037021) et [Node, e2e Playwright, test et garde-fou de cache](https://github.com/maswaddpt47-cmyk/ATELIERS_NEWGEN/actions/runs/47682036985) au SHA `44427255d5bc391d5af7037f3148a4274325f6e9`. Sur une seule instance MySQL 8 isolée et avec l’API NEWGEN commune, `mysqldump` et la restauration de la copie fictive issue du schéma `10d455a` ont rendu 0. À l’ouverture de la version actuelle, les tables du suivi passent de 0 à 3. Les 5 ateliers et leurs champs d’origine, les 3 comptes, la configuration témoin et la table de garde correspondent à la copie (`cmp` 0). Chromium sur les deux chemins Pages reproduits en HTTPS local a connecté les quatre profils testés (Conseiller et Admin dans chaque client), avec 5 ateliers relus en HTTP 200. CORS a permis la lecture depuis l’origine commune GitHub Pages et bloqué côté navigateur la lecture depuis l’origine tierce fictive malgré HTTP 200. Dans chaque client, une création et un rattachement par l’interface, puis le rejeu strict du rattachement depuis l’autre client, ont donné 1 fiche et 1 passage par cas sans doublon. Chaque client a supprimé une fiche et restauré celle supprimée par l’autre (HTTP 200, 1 passage restauré et 0 perdu dans chaque cas). État partagé final de ce parcours : 2 fiches, 2 passages, 0 en Corbeille. Le passage Chromium groupé a rendu 2 après interruption du harnais pendant l’attente du corps de la réponse de déconnexion. Le contrôle des déconnexions en série a rendu 0, avec HTTP 200 et 1 → 0 clé de copie nominative dans chaque client. Purge sur connexion réussie (code 0) : 4 → 2 fiches et passages de test, 2 → 1 entrée en Corbeille. Le cas récent et celui de l’atelier déplacé restent, le passage ancien d’atelier disparu et le passage ancien sans date sortent. Les 2 fiches témoins restent. Le mode local `scripts/durees-vides.php supprimer` a rendu 0 deux fois. Seule la table `durees_vides_20261116` disparaît, le journal gagne une ligne au total, les autres tables sont identiques (`cmp` 0), dont 1 durée vide sur 5. Cloche au premier chargement, avec le n° 1 déjà vu : Conseiller 2/2 (n° 2 et 4, animation et co-animation), Admin 3/4 (n° 2, 3 et 4). Le n° 5 attribué à l’Admin lui-même est filtré dans les deux clients (`utils.js:746`).
Limites : Exercice de secours hébergé non chronométré. Accès Pages, Alwaysdata, dépôt de copies et clé à confirmer par la personne habilitée. Aucune donnée réelle lue. Pages et CORS rejoués localement, sans bascule hébergée ni workflow SSH. Les suites déjà couvertes par la CI, les parcours d’import et d’export CSV, `bilan --chiffres` et l’arrivée de nouveaux ateliers pendant une session ouverte n’ont pas été rejoués.


## Retest du 06/12/2026 — correction de la cloche Admin
Version testée : f49f421add13b97b608474cb40b62b0ec355be6c
Données : fictives
Verdict : réussi
Testeur : Claude, session ccr-a3cd0f54-lu0ewj, 06/12/2026
Preuves : delta depuis 0a1040c limité à utils.js, utils.test.js et la version de utils.js dans les pages (v87 → v88) ; CI de ce SHA citée sans relance : Parité, Push on main, Déploiement du bac à sable, Semgrep, Deploy to GitHub Pages : success ; `node --check utils.js` code 0 ; `node --test utils.test.js` code 0 (« cloche au premier chargement » : Admin 4 sur 4 [2, 3, 4, 5], Conseiller 2 sur 2 [2, 4], sans identité 0) ; mutation (exclusion `e.conseiller !== moi` rétablie dans `nouveauxDepuis`) : le test Admin échoue, copie restaurée (`git status` propre) ; reprise (migration, suivi des collègues, Corbeille, purge) : voir le bloc du 06/12/2026.
Limites : test unitaire sur jeu fictif seulement ; pas de rendu de la cloche au navigateur ni de parcours de bout en bout ; aucune donnée réelle ; page Admin sur téléphone non vue.

## Retest du 09/12/2026 — droits et connexion
Version testée : f93a57f80770571644cc4e206d1ca8c55378db2e
Données : fictives
Verdict : échec
Testeur : Codex, session du 09/12/2026
Preuves : Delta depuis `f49f421`. Sur une seule base MySQL fictive avec l’API PHP commune, Chromium a ouvert les deux clients. Pour chaque client, une seule authentification HTTP 200 mène le conseiller vers Index, l’Admin et le superviseur vers Admin, sans second formulaire. Le superviseur figure dans le menu Index comme décidé le 08/12 (AG-079). Après retrait, le menu passe de 4 à 3 noms, le conseiller retiré ne peut plus se connecter et ses anciens jetons sont révoqués. L’Admin et le superviseur gardent leurs comptes même retirés de la liste d’activité. Pour chaque client, le conseiller et le superviseur obtiennent chacun 8 refus d’API (HTTP 200, `ok:false`) sur les actions dédiées de Listes, Sauvegardes, Connexions et purge de la Corbeille. L’Admin passe, purge 1 atelier fictif par client et crée une copie locale fictive, listée depuis l’autre client (intégrité de l’archive, `gzip -t` 0). **Écarts qui motivent l’échec** : le serveur accepte encore deux écritures génériques de Listes par le superviseur, avec modification constatée à la relecture depuis les deux clients (`api/lib/api.php:44–47,153–161,222–224` et `api/lib/ecriture.php:483–490` dans NEWGEN). Les valeurs fictives ont été remises à leur état initial. L’accueil Index écarte bien le superviseur (3 tuiles, 1 atelier). La Roadmap l’écarte du filtre mais affiche 9 participations au lieu de 2. Le Planning l’affiche en Mois et Semaine. Le Dashboard affiche sa barre (2 catégories au lieu de 1). Atelier témoin du superviseur : 7 participations. Roadmap `shared.js:6543–6555`, Planning `shared.js:6322,6334`, Dashboard `shared.js:7077,7850`. Premier passage code 2 sur des sélecteurs du harnais de Planning et Dashboard. Contrôles restants repris avec ces sélecteurs corrigés, code 1 pour écarts mesurés, aucun contrôle interrompu lors de cette reprise. CI verte citée sans relance : [Pages (Node, cache-busting, Playwright)](https://github.com/maswaddpt47-cmyk/ATELIERS_NEWGEN/actions/runs/48140456934) et [bac à sable (tests PHP sur MySQL jetable)](https://github.com/maswaddpt47-cmyk/ATELIERS_NEWGEN/actions/runs/48140457277) au SHA testé. [Déploiement API](https://github.com/maswaddpt47-cmyk/ATELIERS_NEWGEN/actions/runs/48138150096) au dernier SHA serveur `5854c2662ad04a70652575c19a54153acafd8892`, sans différence dans `api/` et `api-tests/` depuis.
Limites : Aucun accès réel lu. Clients exécutés dans Chromium avec routage local, sans accès à Pages ni à Alwaysdata. Exercice de reprise, parcours général du suivi des collègues, restauration de Corbeille, accès Admin désactivé et changement de mot de passe non rejoués.

Suite du retest du 09/12/2026 (correction, 09/12/2026) : `setConfig`/`saveConfig` : un non-admin n'écrit que les clés d'une liste fermée comparées telles quelles (`API_CLES_CONFIG_NON_ADMIN`, `api.php` ; une liste de refus laissait passer les variantes de casse, d'accents ou d'espace que MySQL tient pour la même clé, 2e retest Codex du 09/12) ; ateliers des superviseurs écartés de Roadmap, Planning et Dashboard (`entriesActivite`, `app.js`/`admin_app.js`, décision AG-079 du 08/12). Tests : `api-tests/api.test.php`, `e2e/connexion-unique.spec.js`. Carte, Bingo, Agenda, Calendrier, Historique n'ont pas été touchés : à confirmer par l'utilisateur s'ils comptent comme « vues d'activité ».

## Retest du 09/12/2026 — correction des droits de Listes et des vues d'activité
Version testée : 3c5ece19f18ad9c4e0d791eaa341e9bd6b56f594
Données : fictives
Verdict : échec
Testeur : Codex, session du 09/12/2026
Preuves : Delta depuis `f93a57f` : droits de Listes et vues d’activité, tests et versions de cache, avec documentation de retest et métadonnées de parité côté NEWGEN. Même base MySQL fictive avec les comptes conseiller, superviseur et Admin du premier retest. L’API commune fournit toujours les deux ateliers témoins (2 et 7 participations). Sur HTTP local, `setConfig` et `saveConfig` refusent la clé canonique testée au conseiller et au superviseur (2 refus chacun), l’Admin passe (2 écritures persistées). La lecture des chemins d’écriture de Listes accessibles par session n’a identifié que ces deux actions génériques. **Écart qui motive l’échec** : les deux actions acceptent encore des variantes de la clé que MySQL considère équivalentes. Les 4 écritures d’un superviseur sont acceptées et constatées à la relecture depuis chaque client (HTTP 200, `ok:true`). Le conseiller est refusé. La comparaison d’autorisation et la collation de la base diffèrent (`api/lib/api.php:166–170`, `api/lib/ecriture.php:478–489`, `api/lib/schema.sql:56–60`, dans NEWGEN). Les valeurs fictives initiales ont été restaurées et relues après chaque essai. Les trois vues passent dans Chromium, côté Index et Admin : Roadmap 2 participations, Planning 0 présence du superviseur en Mois et Semaine, Dashboard 1 catégorie et 2 participations. L’atelier témoin du superviseur contribue 0 dans les trois vues. `app.js:305,754–759` et `admin_app.js:253,636–640`. Premier passage code 2 avec écarts d’autorisation mesurés et une mesure des vues perturbée par l’initialisation de session et le temps d’animation. Reprise ciblée des seules vues restantes après correction du harnais, code 0. CI verte citée sans relance : [Pages (Node, Playwright, cache)](https://github.com/maswaddpt47-cmyk/ATELIERS_NEWGEN/actions/runs/48273440295) et [API commune (PHP sur MySQL jetable, copie de l’API et vérification de réponse déployée)](https://github.com/maswaddpt47-cmyk/ATELIERS_NEWGEN/actions/runs/48273440284) au SHA testé.
Limites : Rejeu limité au delta des deux défauts, sur l’API et les clients locaux. Connexion unique, orientation par rôle, retrait d’un conseiller, droits Admin généraux et actions dédiées déjà vérifiés le 09/12. Aucune donnée réelle ni accès direct à Alwaysdata. Variantes de clés et cas d’animation en équipe hors du jeu testé non vérifiés.

## Retest du 09/12/2026 — correction des variantes de clé de Listes
Version testée : 42b52f46d5b26fadc69e701336a4413b9f2cd586
Données : fictives
Verdict : réussi
Testeur : Codex, session du 09/12/2026
Preuves : Depuis `3c5ece1`, la correction des droits touche `api/lib/api.php` et `api-tests/api.test.php`. « Espace conseiller » ajoute un lien vers Index avec la session existante. Mentimeter modifie la validation des URL d’atelier, y compris dans `api/lib/ecriture.php`. Ces deux changements ne modifient pas les droits de rôle. Rejeu HTTP sur la même base MySQL fictive et les mêmes comptes actifs du premier retest, avec les deux identifiants de site. Pour chaque site et chaque action (`setConfig`, `saveConfig`), le conseiller et le superviseur ont chacun 10/10 refus explicites (HTTP 200, `ok:false`) sans changement de la table `config` : une clé canonique et neuf variantes, dont sept équivalentes en MySQL `utf8mb4_unicode_ci`. Le superviseur écrit les quatre clés exactes de la liste fermée (4/4) et se voit refuser les quatre variantes testées d’une clé de cette liste. Le conseiller est refusé sur les quatre clés autorisées au superviseur, conformément au contrôle de rôle. L’Admin passe 5/5, avec la clé de Listes témoin et les quatre clés de configuration. Écritures positives relues en SQL, valeurs fictives remises à l’état initial après chaque essai, table `config` strictement identique avant/après. Rejeu code 0, aucun écart. Lecture des chemins de clés dans NEWGEN : `api/lib/api.php:51,157–170,232–237` mène aux deux seules écritures génériques de Listes identifiées. `getConfig` filtre des clés en lecture (`api/lib/api.php:621–628`). `marquerLu` valide des clés pour la table `lectures` (`api/lib/lectures.php:83–88,119–123`). Le contrôle de clés dans `api/lib/import.php:333–335` valide le format d’import. CI verte citée sans relance : [Pages (Node, Playwright, cache)](https://github.com/maswaddpt47-cmyk/ATELIERS_NEWGEN/actions/runs/48359720270) et [API commune (PHP sur MySQL jetable, copie de l’API et vérification de réponse déployée)](https://github.com/maswaddpt47-cmyk/ATELIERS_NEWGEN/actions/runs/48359720426) au SHA testé.
Limites : Contrôle des écritures via l’API HTTP locale. Les vues d’activité, les parcours de connexion et les actions dédiées déjà validés sont hors de ce rejeu. Vérification du déploiement API par GitHub Actions, sans accès direct à Alwaysdata. Aucune donnée réelle lue.

## Retest du 20/12/2026 — reprise ciblée du contrôle d’intégrité
Version testée : 1d7985ee5e458fa73cb486b22ea840d917cdd96e
Données : fictives
Verdict : partiel
Preuves : Le delta depuis 42b52f4 touche le contrôle d’intégrité SSH. Dans le harnais fictif, les deux tests ciblés passent. Le fichier vide est lu sans erreur d’empreinte et le fichier non vide malformé reste signalé. Un fichier fictif daté du 18/12 à 15 h conserve l’alerte de modification au seuil du 18/12, puis l’alerte disparaît au seuil du 19/12. CI du SHA demandé verte pour [CodeQL](https://github.com/maswaddpt47-cmyk/ATELIERS_NEWGEN/actions/runs/50327356166) et [Parité](https://github.com/maswaddpt47-cmyk/ATELIERS_NEWGEN/actions/runs/50478103929). La [CI Pages incluant les tests d’intégrité](https://github.com/maswaddpt47-cmyk/ATELIERS_NEWGEN/actions/runs/50325971252) est verte sur dbaf456, dont le seul écart vers le SHA testé est CHANTIERS.md. Les deux pages Index publiques répondent en HTTP 200.
Limites : Le rejeu couvre le contrôle d’intégrité, sur fichiers fictifs. L’[intégrité du 20/12 à 09 h 02](https://github.com/maswaddpt47-cmyk/ATELIERS_NEWGEN/actions/runs/50599553847) échoue après connexion SSH et la [fraîcheur du 19/12 à 20 h 52](https://github.com/maswaddpt47-cmyk/ATELIERS_NEWGEN/actions/runs/50532292675) échoue à la lecture et à l’évaluation de l’état des copies (heure de Paris). La copie hors site a échoué cinq fois après le succès du 18/12 à 09 h 17, la dernière fois à la récupération et au chiffrement. Ces métadonnées laissent la cause précise, le dernier point hors site utilisable, les accès de secours et la reprise sous un jour à confirmer. Prochaine étape sur un poste habilité : vérifier les accès et relever l’horodatage du point utilisable. Pour l’exercice de bascule, pointer les deux utils.js vers la même URL API de secours et autoriser l’origine Pages commune dans api/index.php sur l’API de secours.
