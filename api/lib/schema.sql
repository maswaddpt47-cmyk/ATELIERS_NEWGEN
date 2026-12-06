-- Schéma de la base des ateliers (refonte GAS + Sheets → PHP + MySQL).
-- Spécification : inventaire de la bascule §1 (git show d4602f5:migration/INVENTAIRE.md),
-- bloc AGORA AG-010.
--
-- Rejouable : chaque table n'est créée que si elle n'existe pas encore.
-- Appliqué par l'import (api/import.php, via lib/import.php) avant de charger les données.
-- Encodage utf8mb4 partout : accents et émojis des remarques passent.

-- Un atelier par ligne. Reprend les 20 colonnes non-matériel de la feuille
-- « Ateliers_next_step ». Une valeur vide dans la feuille devient NULL pour
-- les dates et les nombres ; l'API la renverra en chaîne vide '' comme le
-- faisait GAS (le formulaire distingue « presents vide » de « 0 présent »).
CREATE TABLE IF NOT EXISTS ateliers (
  id                        VARCHAR(64)  NOT NULL,           -- _id, fourni par le client
  n                         INT          NULL,               -- _n, numéro historique de ligne (non unique)
  statut                    VARCHAR(50)  NOT NULL DEFAULT '',
  date                      DATE         NOT NULL,
  horaire                   CHAR(5)      NULL,               -- 'HH:mm'
  duree                     SMALLINT     NULL,               -- minutes, par 30 (AG-017, 03/10/2026)
  fiche_bilan               TEXT         NULL,               -- fiche bilan, JSON validé (AG-020, 04/10/2026)
  ouvert_a_tous             VARCHAR(3)   NOT NULL DEFAULT 'Non', -- 'Oui' / 'Non' (AG-047, 04/11/2026)
  liens                     TEXT         NULL,               -- liens Partage47, JSON [{titre,url}] (AG-065, 19/11/2026)
  ampm                      VARCHAR(10)  NOT NULL DEFAULT '',
  orienteur                 TEXT         NOT NULL,
  commune                   VARCHAR(255) NOT NULL DEFAULT '',
  lieu                      TEXT         NOT NULL,
  thematique                TEXT         NOT NULL,
  inscrits                  INT          NULL,
  presents                  INT          NULL,
  public                    VARCHAR(255) NOT NULL DEFAULT '',
  conseiller                VARCHAR(100) NOT NULL DEFAULT '',
  co_animateur              TEXT         NOT NULL,
  residence                 TEXT         NOT NULL,
  remarques                 TEXT         NOT NULL,
  nb_ordinateurs            INT          NULL,
  date_prelevement_materiel DATE         NULL,
  date_retour_materiel      DATE         NULL,
  PRIMARY KEY (id),
  KEY idx_date (date),
  KEY idx_conseiller (conseiller)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Matériel emprunté : une ligne par (atelier, matériel). Remplace les
-- colonnes OUI/vide de la feuille : un nouveau matériel n'ajoute plus de
-- colonne. Le nom est celui de l'en-tête d'origine (ex. « Classe mobile »).
CREATE TABLE IF NOT EXISTS ateliers_materiel (
  atelier_id VARCHAR(64)  NOT NULL,
  materiel   VARCHAR(100) NOT NULL,
  PRIMARY KEY (atelier_id, materiel),
  CONSTRAINT fk_materiel_atelier FOREIGN KEY (atelier_id)
    REFERENCES ateliers (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Paires clé/valeur de la feuille « Config » (listes, couleurs, e-mails,
-- visibilité, maintenance…). Valeurs gardées en texte, souvent du JSON.
CREATE TABLE IF NOT EXISTS config (
  cle    VARCHAR(100) NOT NULL,
  valeur MEDIUMTEXT   NOT NULL,
  PRIMARY KEY (cle)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Comptes des conseillers. Jamais de mot de passe en clair :
-- hash = password_hash(sha256_hex(mot de passe)). Le SHA-256 intermédiaire
-- permet de reprendre les empreintes existantes de la feuille sans connaître
-- les mots de passe. hash NULL : compte sans mot de passe utilisable, à
-- réinitialiser par un admin. doit_changer : mot de passe à changer à la
-- prochaine connexion (ancien mot de passe resté en clair dans la feuille).
CREATE TABLE IF NOT EXISTS comptes (
  conseiller   VARCHAR(100) NOT NULL,
  hash         VARCHAR(255) NULL,
  role         VARCHAR(20)  NOT NULL DEFAULT 'user',
  actif        TINYINT(1)   NOT NULL DEFAULT 1,
  doit_changer TINYINT(1)   NOT NULL DEFAULT 0,
  PRIMARY KEY (conseiller)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Journal des connexions et des actions (feuille « Logs_Connexion », dont
-- les deux formats historiques sont unifiés à l'import).
-- RGPD : conservé 12 mois (décision de l'utilisateur, 24/09/2026), purgé à
-- chaque connexion réussie (API_JOURNAL_MOIS, lib/api.php).
CREATE TABLE IF NOT EXISTS journal (
  id          BIGINT       NOT NULL AUTO_INCREMENT,
  horodatage  DATETIME     NOT NULL,                -- heure de Paris
  action      VARCHAR(30)  NOT NULL DEFAULT '',
  conseiller  VARCHAR(100) NOT NULL DEFAULT '',
  ref         VARCHAR(100) NOT NULL DEFAULT '',
  role        VARCHAR(20)  NOT NULL DEFAULT '',
  succes      TINYINT(1)   NOT NULL DEFAULT 0,
  tentatives  INT          NOT NULL DEFAULT 0,
  user_agent  VARCHAR(500) NOT NULL DEFAULT '',
  source      VARCHAR(50)  NOT NULL DEFAULT '',
  site        VARCHAR(20)  NOT NULL DEFAULT '',          -- newgen / nextstep (30/09/2026)
  PRIMARY KEY (id),
  KEY idx_horodatage (horodatage)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Jetons de connexion (6 h). On ne garde que l'empreinte SHA-256 du jeton :
-- une fuite de la table ne donne aucun jeton utilisable.
CREATE TABLE IF NOT EXISTS sessions (
  jeton_hash CHAR(64)     NOT NULL,
  conseiller VARCHAR(100) NOT NULL,
  role       VARCHAR(20)  NOT NULL,
  expire     DATETIME     NOT NULL,
  PRIMARY KEY (jeton_hash),
  KEY idx_expire (expire)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Anti-force brute : 5 échecs → blocage 15 min (comme le GAS).
CREATE TABLE IF NOT EXISTS tentatives (
  conseiller    VARCHAR(100) NOT NULL,
  nb            INT          NOT NULL DEFAULT 0,
  bloque_jusqua DATETIME     NULL,
  PRIMARY KEY (conseiller)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- État technique de la base (date du dernier import, empreinte du fichier,
-- verrou d'import après la bascule). Jamais renvoyé par l'API.
CREATE TABLE IF NOT EXISTS meta (
  cle    VARCHAR(100) NOT NULL,
  valeur TEXT         NOT NULL,
  PRIMARY KEY (cle)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- « Mot de passe oublié » (AG-013) : une ligne par lien envoyé par mail.
-- Seule l'empreinte SHA-256 du jeton est gardée ; lien valable 30 min,
-- usage unique. Sert aussi à limiter les demandes (3 par heure et par compte).
CREATE TABLE IF NOT EXISTS reinitialisations (
  jeton_hash CHAR(64)     NOT NULL,
  conseiller VARCHAR(100) NOT NULL,
  cree       DATETIME     NOT NULL,
  expire     DATETIME     NOT NULL,
  utilise    TINYINT(1)   NOT NULL DEFAULT 0,
  PRIMARY KEY (jeton_hash),
  KEY idx_conseiller_cree (conseiller, cree)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Corbeille (AG-014, 25/09/2026) : un atelier supprimé y reste 30 jours,
-- restaurable depuis l'Admin. donnees = l'atelier au format du client
-- (champs + matériel), figé à la date de suppression.
CREATE TABLE IF NOT EXISTS ateliers_corbeille (
  id           VARCHAR(64)  NOT NULL,
  donnees      MEDIUMTEXT   NOT NULL,
  supprime_le  DATETIME     NOT NULL,
  supprime_par VARCHAR(100) NOT NULL DEFAULT '',
  PRIMARY KEY (id),
  KEY idx_supprime_le (supprime_le)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Usage des onglets (29/09/2026) : nombre d'ouvertures par jour, site, page
-- et onglet. ANONYME par construction : aucune colonne ne désigne une
-- personne (décision de l'utilisateur : « savoir quels onglets servent »,
-- pas suivre qui fait quoi). Conservé 24 mois.
CREATE TABLE IF NOT EXISTS usage_onglets (
  jour   DATE        NOT NULL,
  site   VARCHAR(20) NOT NULL,
  page   VARCHAR(10) NOT NULL,
  onglet VARCHAR(40) NOT NULL,
  vues   INT         NOT NULL DEFAULT 0,
  PRIMARY KEY (jour, site, page, onglet)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tickets de l'équipe (02/10/2026, AG-016) : bugs, améliorations, questions.
-- id fourni par le client (comme les ateliers) : un envoi rejoué ne crée pas
-- de second ticket ni de second mail. Visible de toute l'équipe ; réponse et
-- statut par admin/superviseur. Purge : 12 mois après clôture, 24 mois
-- après création pour un ticket jamais clos.
CREATE TABLE IF NOT EXISTS tickets (
  id          VARCHAR(64)   NOT NULL,
  cree_le     DATETIME      NOT NULL,
  auteur      VARCHAR(100)  NOT NULL,
  site        VARCHAR(20)   NOT NULL DEFAULT '',
  version     VARCHAR(30)   NOT NULL DEFAULT '',
  appareil    VARCHAR(20)   NOT NULL DEFAULT '',
  type        VARCHAR(20)   NOT NULL,
  onglet      VARCHAR(40)   NOT NULL DEFAULT '',
  gene        VARCHAR(20)   NOT NULL DEFAULT '',
  titre       VARCHAR(120)  NOT NULL,
  description TEXT          NOT NULL,
  statut      VARCHAR(20)   NOT NULL DEFAULT 'Nouveau',
  reponse     TEXT          NOT NULL,
  repondu_le  DATETIME      NULL,
  repondu_par VARCHAR(100)  NOT NULL DEFAULT '',
  doublon_de  VARCHAR(64)   NOT NULL DEFAULT '',
  clos_le     DATETIME      NULL,
  PRIMARY KEY (id),
  KEY idx_cree_le (cree_le),
  KEY idx_clos_le (clos_le)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Page des travailleurs sociaux (AG-042, 04/11/2026) : comptes à part, jamais
-- dans `comptes` (liste de connexion, rappels, bilans, tickets n'y voient
-- rien). Identifiant = e-mail pro, en minuscules. Empreinte comme `comptes`.
CREATE TABLE IF NOT EXISTS comptes_ts (
  email        VARCHAR(97)  NOT NULL,
  hash         VARCHAR(255) NULL,
  actif        TINYINT(1)   NOT NULL DEFAULT 1,
  doit_changer TINYINT(1)   NOT NULL DEFAULT 1,
  cree_le      DATETIME     NOT NULL,
  hash_oubli   VARCHAR(255) NULL,     -- « mot de passe oublié » (AG-043) : provisoire envoyé par mail,
  oubli_le     DATETIME     NULL,     -- valable 24 h, sans toucher le mot de passe actuel jusqu'à son emploi
  code_hash    VARCHAR(64)  NULL,     -- 2FA par mail (AG-043) : empreinte du code à 6 chiffres,
  defi_hash    VARCHAR(64)  NULL,     -- du jeton de défi rendu au navigateur,
  code_expire  DATETIME     NULL,     -- valable 10 min,
  code_essais  TINYINT      NOT NULL DEFAULT 0,   -- codes faux déjà tentés
  defi_oubli   TINYINT      NOT NULL DEFAULT 0,   -- le défi vient du provisoire d'« oubli » (promu après le code),
  defi_mdp     VARCHAR(255) NULL,     -- empreinte de mot de passe vérifiée à l'étape 1, revérifiée à l'étape 2
  mdp_change_le DATETIME    NULL,     -- 1er changement de mot de passe : NULL = premier accès jamais terminé
  oubli_promu  TINYINT      NOT NULL DEFAULT 0,  -- provisoire d'oubli promu, pas encore remplacé : pas de connexion sans code (AG-046)
  PRIMARY KEY (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Registre des envois de mails de la page TS (AG-043) : une ligne par envoi, pour les
-- quotas sur 24 h (création, oubli, code). Purgé à 7 jours. Adresses de l'équipe du Département.
CREATE TABLE IF NOT EXISTS envois_ts (
  id        BIGINT      NOT NULL AUTO_INCREMENT,
  envoye_le DATETIME    NOT NULL,
  type      VARCHAR(10) NOT NULL,
  email     VARCHAR(97) NOT NULL,
  PRIMARY KEY (id),
  KEY idx_envoye (envoye_le),
  KEY idx_email_type (email, type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- (Inutilisée depuis AG-043 : remplacée par envois_ts ; gardée pour les bases existantes.)
-- Demandes d'accès déposées sur la page TS, purgées à 90 jours (AG-042).
CREATE TABLE IF NOT EXISTS demandes_ts (
  email      VARCHAR(97) NOT NULL,
  demande_le DATETIME    NOT NULL,
  site       VARCHAR(20) NOT NULL DEFAULT '',
  PRIMARY KEY (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Anomalies validées par l'Admin (AG-044) : une ligne par (atelier, catégorie). L'empreinte garde
-- les valeurs concernées au moment de la validation ; si elles changent, l'anomalie réapparaît.
CREATE TABLE IF NOT EXISTS anomalies_validees (
  atelier_id VARCHAR(100) NOT NULL,
  categorie  VARCHAR(20)  NOT NULL,
  empreinte  VARCHAR(200) NOT NULL,
  valide_le  DATETIME     NOT NULL,
  par        VARCHAR(100) NOT NULL DEFAULT '',
  PRIMARY KEY (atelier_id, categorie)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Mémoire « déjà lu » par personne (AG-066) : plus grand numéro de Nouveautés lu (nouveautes_index,
-- nouveautes_admin) et date de la dernière réponse de ticket lue (tickets). Ne diminue jamais.
CREATE TABLE IF NOT EXISTS lectures (
  conseiller VARCHAR(100) NOT NULL,
  cle        VARCHAR(30)  NOT NULL,
  valeur     VARCHAR(30)  NOT NULL,
  maj        DATETIME     NOT NULL,
  PRIMARY KEY (conseiller, cle)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Fil de discussion d'un ticket (25/11/2026) : un message par ligne, de l'Admin ou de l'auteur du ticket, avec ou
-- sans changement de statut. `reponse` / `repondu_le` / `repondu_par` de `tickets` gardent le DERNIER message de
-- l'Admin (pastille et mail de l'auteur, purge). Supprimé avec le ticket ; auteur anonymisé avec lui (RGPD-19).
CREATE TABLE IF NOT EXISTS tickets_messages (
  id        VARCHAR(64)  NOT NULL,
  ticket_id VARCHAR(64)  NOT NULL,
  ordre     BIGINT       NOT NULL AUTO_INCREMENT,
  cree_le   DATETIME     NOT NULL,
  auteur    VARCHAR(100) NOT NULL DEFAULT '',
  par_admin TINYINT(1)   NOT NULL DEFAULT 0,
  texte     TEXT         NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY idx_ordre (ordre),
  KEY idx_ticket (ticket_id, ordre)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Suivi des collègues (AG-076, 05/12/2026) : fiches de collègues accompagnés et leurs passages (un passage = un collègue
-- rattaché à un atelier). Visibles et modifiables par tout conseiller (décision de l'utilisateur, 05/12/2026). Conservation :
-- 12 mois (décision de l'utilisateur) à partir de la date du passage ; une fiche sans passage est supprimée 12 mois après sa
-- création. Aucun nom dans le journal.
CREATE TABLE IF NOT EXISTS collegues (
  id       VARCHAR(64)  NOT NULL,
  nom      VARCHAR(100) NOT NULL,
  prenom   VARCHAR(100) NOT NULL DEFAULT '',
  annee    VARCHAR(4)   NOT NULL DEFAULT '',
  naissance VARCHAR(10) NOT NULL DEFAULT '',
  fonction VARCHAR(120) NOT NULL DEFAULT '',
  service  VARCHAR(120) NOT NULL DEFAULT '',
  site     VARCHAR(120) NOT NULL DEFAULT '',
  cree     VARCHAR(10)  NOT NULL DEFAULT '',
  maj      DATETIME     NOT NULL,
  par      VARCHAR(100) NOT NULL DEFAULT '',
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS collegues_passages (
  id          VARCHAR(64)  NOT NULL,
  fiche_id    VARCHAR(64)  NOT NULL,
  atelier_id  VARCHAR(100) NOT NULL DEFAULT '',
  date        VARCHAR(10)  NOT NULL DEFAULT '',
  outils      TEXT         NULL,
  nature      VARCHAR(30)  NOT NULL DEFAULT '',
  minutes     INT          NOT NULL DEFAULT 0,
  resolu      VARCHAR(20)  NOT NULL DEFAULT 'Sans objet',
  suite       VARCHAR(500) NOT NULL DEFAULT '',
  suite_close TINYINT(1)   NULL,
  autre       VARCHAR(100) NOT NULL DEFAULT '',
  commentaire VARCHAR(500) NOT NULL DEFAULT '',
  maj         DATETIME     NOT NULL,
  par         VARCHAR(100) NOT NULL DEFAULT '',
  PRIMARY KEY (id),
  KEY collegues_passages_fiche (fiche_id),
  KEY collegues_passages_atelier (atelier_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Corbeille des fiches de collègues (05/12/2026, décision de l'utilisateur : même comportement que les ateliers).
-- Une fiche supprimée y reste 30 jours avec ses passages (une ligne, JSON), restaurable par tout conseiller.
CREATE TABLE IF NOT EXISTS collegues_corbeille (
  id           VARCHAR(64)  NOT NULL,
  donnees      MEDIUMTEXT   NOT NULL,
  supprime_le  DATETIME     NOT NULL,
  supprime_par VARCHAR(100) NOT NULL DEFAULT '',
  PRIMARY KEY (id),
  KEY collegues_corbeille_le (supprime_le)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
