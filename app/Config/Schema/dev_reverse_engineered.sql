-- ---------------------------------------------------------------------------
-- ATHENA - Reverse-engineered development schema (MariaDB 10.11 / MySQL)
--
-- This schema was reconstructed by reading the CakePHP 2.x application code
-- (Models, Controllers, Views). There is NO authoritative SQL schema for the
-- business tables in the repository, so column names/types were inferred from:
--   * Model $useTable, associations ($belongsTo/$hasMany/$hasAndBelongsToMany)
--     and $validate rules
--   * Controller code: Model.column references, request->data['Model']['field'],
--     raw SQL strings, find() conditions/fields/order
--   * View templates: $x['Model']['column'] and form field names
--
-- Types are intentionally permissive and nullable so the app can boot & run.
-- No real FOREIGN KEY constraints are declared (to avoid ordering/data issues).
-- All identifiers are backtick-quoted (many are French / reserved words).
-- ---------------------------------------------------------------------------

SET FOREIGN_KEY_CHECKS=0;

-- ===========================================================================
-- users  (Model/User.php -> `users`) : central table
-- ===========================================================================
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(255) NULL,
  `password` VARCHAR(255) NULL,
  `name` VARCHAR(255) NULL,
  `nom` VARCHAR(255) NULL,
  `prenom` VARCHAR(255) NULL,
  `mat` VARCHAR(255) NULL,
  `mat_client` VARCHAR(255) NULL,
  `CIN` VARCHAR(255) NULL,
  `CNSS` VARCHAR(255) NULL,
  `type` VARCHAR(255) NULL,
  `type_contrat` VARCHAR(255) NULL,
  `archive` INT NULL DEFAULT 1,
  `supervisor` INT NULL,
  `departement_id` INT NULL,
  `id_level` INT NULL,
  `poste_id` INT NULL,
  `section_id` INT NULL,
  `categorie_id` INT NULL,
  `societe_id` INT NULL,
  `chantier_id` INT NULL,
  `bus_id` INT NULL,
  `pointeuse_id` INT NULL,
  `pointeus_id` INT NULL,
  `categorie` VARCHAR(255) NULL,
  `cat` VARCHAR(255) NULL,
  `adjoint_chef` VARCHAR(255) NULL,
  `badge` VARCHAR(255) NULL,
  `badge_type` VARCHAR(255) NULL,
  `base_vie` VARCHAR(255) NULL,
  `date` VARCHAR(255) NULL,
  `date_emboche` DATE NULL,
  `date_fincontrat` DATE NULL,
  `date_fin_emboche` DATE NULL,
  `date_naissance` DATE NULL,
  `Emploi_occupe` VARCHAR(255) NULL,
  `excel` VARCHAR(255) NULL,
  `fin_badge` VARCHAR(255) NULL,
  `genre` VARCHAR(255) NULL,
  `heure_sup` VARCHAR(255) NULL,
  `indemnite_panier` VARCHAR(255) NULL,
  `indemnite_representation` VARCHAR(255) NULL,
  `indemnite_tournee` VARCHAR(255) NULL,
  `indemnite_transport` VARCHAR(255) NULL,
  `lieu_naissance` VARCHAR(255) NULL,
  `loyer` VARCHAR(255) NULL,
  `nbenfants` INT NULL,
  `NIVEAU_SCOLAIRE` VARCHAR(255) NULL,
  `photo` VARCHAR(255) NULL,
  `prime_chef` VARCHAR(255) NULL,
  `prime_hotesse` VARCHAR(255) NULL,
  `prime_maitre_chien` VARCHAR(255) NULL,
  `prime_poste` VARCHAR(255) NULL,
  `resp1` VARCHAR(255) NULL,
  `resp2` VARCHAR(255) NULL,
  `situation_familiale` VARCHAR(255) NULL,
  `transport` VARCHAR(255) NULL,
  `tel` VARCHAR(255) NULL,
  `zip` VARCHAR(255) NULL,
  `com` TEXT NULL,
  `etat` INT NULL,
  `file` VARCHAR(255) NULL,
  `ids` VARCHAR(255) NULL,
  `reset` VARCHAR(255) NULL,
  `search` VARCHAR(255) NULL,
  `user_id` INT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ===========================================================================
-- droits  (Model/Droit.php -> `droits`)
-- ===========================================================================
CREATE TABLE IF NOT EXISTS `droits` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NULL,
  `user_id` INT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ===========================================================================
-- dayoffs  (Model/Dayoff.php -> `dayoffs`)
-- ===========================================================================
CREATE TABLE IF NOT EXISTS `dayoffs` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `date` DATE NULL,
  `group` INT NULL,
  `nom` VARCHAR(255) NULL,
  `repeater` INT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ===========================================================================
-- departements  (Model/Departement.php -> `departements`)
-- ===========================================================================
CREATE TABLE IF NOT EXISTS `departements` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NULL,
  `code` VARCHAR(255) NULL,
  `ville` VARCHAR(255) NULL,
  `planing` INT NULL,
  `section_id` INT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ===========================================================================
-- sections  (Model/Section.php -> `sections`)
-- ===========================================================================
CREATE TABLE IF NOT EXISTS `sections` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NULL,
  `section` VARCHAR(255) NULL,
  `code` VARCHAR(255) NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ===========================================================================
-- chantiers  (Model/Chantier.php -> `chantiers`)
-- ===========================================================================
CREATE TABLE IF NOT EXISTS `chantiers` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `nom` VARCHAR(255) NULL,
  `code` VARCHAR(255) NULL,
  `societe_id` INT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ===========================================================================
-- societes  (Model/Societe.php -> `societes`)
-- ===========================================================================
CREATE TABLE IF NOT EXISTS `societes` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `nom` VARCHAR(255) NULL,
  `code` VARCHAR(255) NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ===========================================================================
-- chantiers_sections  (HABTM join: Chantier <-> Section, no surrogate PK)
-- ===========================================================================
CREATE TABLE IF NOT EXISTS `chantiers_sections` (
  `chantier_id` INT NULL,
  `section_id` INT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ===========================================================================
-- postes  (Model/Poste.php $useTable='postes')
-- ===========================================================================
CREATE TABLE IF NOT EXISTS `postes` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `poste` VARCHAR(255) NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ===========================================================================
-- categories  (Model/Categorie.php $useTable='categories')
-- ===========================================================================
CREATE TABLE IF NOT EXISTS `categories` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `categorite` VARCHAR(255) NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ===========================================================================
-- levels  (Model/Level.php $useTable='levels')
-- ===========================================================================
CREATE TABLE IF NOT EXISTS `levels` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NULL,
  `id_level` INT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ===========================================================================
-- buses  (Model/Bus.php -> `buses`)
-- ===========================================================================
CREATE TABLE IF NOT EXISTS `buses` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `nom` VARCHAR(255) NULL,
  `matricule` VARCHAR(255) NULL,
  `nb_max` INT NULL,
  `nb_users` INT NULL,
  `nom_chauffeur` VARCHAR(255) NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ===========================================================================
-- planing  (Model/Planing.php $useTable='planing' -- irregular singular)
-- ===========================================================================
CREATE TABLE IF NOT EXISTS `planing` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `user_id` INT NULL,
  `refplanning_id` INT NULL,
  `date` DATE NULL,
  `type` VARCHAR(255) NULL,
  `heure_debut1` VARCHAR(255) NULL,
  `heure_fin1` VARCHAR(255) NULL,
  `automatique` INT NULL,
  `erreur` VARCHAR(255) NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ===========================================================================
-- planingdeprts  (Model/Planingdeprt.php -> `planingdeprts`)
-- ===========================================================================
CREATE TABLE IF NOT EXISTS `planingdeprts` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `departement_id` INT NULL,
  `refplanning_id` INT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ===========================================================================
-- refplannings  (Model/Refplanning.php -> `refplannings`)
-- ===========================================================================
CREATE TABLE IF NOT EXISTS `refplannings` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `code` VARCHAR(255) NULL,
  `break` VARCHAR(255) NULL,
  `endhour` VARCHAR(255) NULL,
  `start_hour` VARCHAR(255) NULL,
  `totalhour` VARCHAR(255) NULL,
  `marge_retard` VARCHAR(255) NULL,
  `debut_entree` VARCHAR(255) NULL,
  `fin_entree` VARCHAR(255) NULL,
  `debut_sorti` VARCHAR(255) NULL,
  `fin_sorti` VARCHAR(255) NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ===========================================================================
-- heursups  (Model/Heursup.php -> `heursups`)
-- ===========================================================================
CREATE TABLE IF NOT EXISTS `heursups` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NULL,
  `refplanning_id` INT NULL,
  `heure_debut` VARCHAR(255) NULL,
  `heure_fin` VARCHAR(255) NULL,
  `jour` VARCHAR(255) NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ===========================================================================
-- pointages  (Model/Pointage.php -> `pointages`)
-- ===========================================================================
CREATE TABLE IF NOT EXISTS `pointages` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `user_id` INT NULL,
  `date` DATETIME NULL,
  `etat` INT NULL,
  `archive` INT NULL,
  `ip` VARCHAR(255) NULL,
  `pointeuse_id` INT NULL,
  `add_by` VARCHAR(255) NULL,
  `data` TEXT NULL,
  `data_b64` TEXT NULL,
  `file` VARCHAR(255) NULL,
  `min` VARCHAR(255) NULL,
  `time` VARCHAR(255) NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ===========================================================================
-- pointeuses  (Model/Pointeus.php -> `pointeuses`)
-- ===========================================================================
CREATE TABLE IF NOT EXISTS `pointeuses` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NULL,
  `ip` VARCHAR(255) NULL,
  `type` VARCHAR(255) NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ===========================================================================
-- poste_nuits  (Model/PosteNuit.php $useTable='poste_nuits')
-- ===========================================================================
CREATE TABLE IF NOT EXISTS `poste_nuits` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NULL,
  `date_nuit` DATE NULL,
  `user_id` INT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ===========================================================================
-- taches  (Model/Tache.php $useTable='taches')
-- ===========================================================================
CREATE TABLE IF NOT EXISTS `taches` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NULL,
  `date_tache` DATE NULL,
  `user_id` INT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ===========================================================================
-- conges  (Model/Conge.php -> `conges`)
-- ===========================================================================
CREATE TABLE IF NOT EXISTS `conges` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `user_id` INT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ===========================================================================
-- calculs  (Model/Calcul.php -> `calculs`)
-- ===========================================================================
CREATE TABLE IF NOT EXISTS `calculs` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `user_id` INT NULL,
  `refplanning_id` INT NULL,
  `date` DATE NULL,
  `type` VARCHAR(255) NULL,
  `tache` VARCHAR(255) NULL,
  `manual` INT NULL,
  `valide` INT NULL,
  `def_entrer` VARCHAR(255) NULL,
  `def_entrer_retard` VARCHAR(255) NULL,
  `def_sortie` VARCHAR(255) NULL,
  `def_sortie_enticipe` VARCHAR(255) NULL,
  `duree_heures_minutes` VARCHAR(255) NULL,
  `duree_minutes` VARCHAR(255) NULL,
  `excess_hours` VARCHAR(255) NULL,
  `heure_debut_planing` VARCHAR(255) NULL,
  `heure_fin_planing` VARCHAR(255) NULL,
  `heure_entree` VARCHAR(255) NULL,
  `heure_sortie` VARCHAR(255) NULL,
  `heures_pratiques` VARCHAR(255) NULL,
  `heures_pratiques_str` VARCHAR(255) NULL,
  `heures_sup` VARCHAR(255) NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ===========================================================================
-- remarques  (Model/Remarque.php -> `remarques`)
-- ===========================================================================
CREATE TABLE IF NOT EXISTS `remarques` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `user_id` INT NULL,
  `add_id` INT NULL,
  `remaque` TEXT NULL,
  `com` TEXT NULL,
  `responsable` VARCHAR(255) NULL,
  `date_pointage` DATE NULL,
  `created` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ===========================================================================
-- autorisations  (Model/Autorisation.php -> `autorisations`)
-- UserSecond belongsTo uses foreignKey 'nom_complet' -> column on this table
-- ===========================================================================
CREATE TABLE IF NOT EXISTS `autorisations` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NULL,
  `user_id` INT NULL,
  `nom_complet` VARCHAR(255) NULL,
  `cin` VARCHAR(255) NULL,
  `date` DATE NULL,
  `motif` TEXT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ===========================================================================
-- parms  (Model/Parm.php -> `parms`)  : system pointing tolerances
-- ===========================================================================
CREATE TABLE IF NOT EXISTS `parms` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `absent` VARCHAR(255) NULL,
  `in_avant` VARCHAR(255) NULL,
  `in_apres` VARCHAR(255) NULL,
  `in_retard` VARCHAR(255) NULL,
  `out_avant` VARCHAR(255) NULL,
  `out_apres` VARCHAR(255) NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ===========================================================================
-- parametres  (Model/Parametre.php -> `parametres`) : no columns referenced,
-- created permissively so the model can be loaded.
-- ===========================================================================
CREATE TABLE IF NOT EXISTS `parametres` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NULL,
  `value` VARCHAR(255) NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ===========================================================================
-- infos  (Model/Info.php -> `infos`) : company/global info (info_globale view)
-- ===========================================================================
CREATE TABLE IF NOT EXISTS `infos` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `titre` VARCHAR(255) NULL,
  `adresse` VARCHAR(255) NULL,
  `tel` VARCHAR(255) NULL,
  `ice` VARCHAR(255) NULL,
  `ifiscal` VARCHAR(255) NULL,
  `rc` VARCHAR(255) NULL,
  `image` VARCHAR(255) NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ===========================================================================
-- mails  (Model/Mail.php -> `mails`)
-- ===========================================================================
CREATE TABLE IF NOT EXISTS `mails` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NULL,
  `jour` VARCHAR(255) NULL,
  `nbjour` INT NULL,
  `heure` VARCHAR(255) NULL,
  `function` VARCHAR(255) NULL,
  `mails` TEXT NULL,
  `users` TEXT NULL,
  `departements` TEXT NULL,
  `variables` TEXT NULL,
  `created` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ===========================================================================
-- typerhs  (Model/Typerh.php -> `typerhs`)
-- ===========================================================================
CREATE TABLE IF NOT EXISTS `typerhs` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NULL,
  `code` VARCHAR(255) NULL,
  `color` VARCHAR(255) NULL,
  `rapport` VARCHAR(255) NULL,
  `rapport_cnss` VARCHAR(255) NULL,
  `rapport_reduction` VARCHAR(255) NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ===========================================================================
-- tablehoraires  (Model/Tablehoraire.php -> `tablehoraires`)
-- day columns 1..7 (date("N") Monday..Sunday) store a refplanning id or 0
-- ===========================================================================
CREATE TABLE IF NOT EXISTS `tablehoraires` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NULL,
  `1` INT NULL,
  `2` INT NULL,
  `3` INT NULL,
  `4` INT NULL,
  `5` INT NULL,
  `6` INT NULL,
  `7` INT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ===========================================================================
-- reseaus  (Model/Reseau.php -> `reseaus`) : network access rules
-- ===========================================================================
CREATE TABLE IF NOT EXISTS `reseaus` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `ip` VARCHAR(255) NULL,
  `token` VARCHAR(255) NULL,
  `archive` INT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ===========================================================================
-- devices  (Model/Device.php $useTable='devices')
-- ===========================================================================
CREATE TABLE IF NOT EXISTS `devices` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NULL,
  `etat` INT NULL,
  `id_device` VARCHAR(255) NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ===========================================================================
-- vehicules  (Model/Vehicule.php -> `vehicules`)
-- ===========================================================================
CREATE TABLE IF NOT EXISTS `vehicules` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NULL,
  `matricule` VARCHAR(255) NULL,
  `immatriculation` VARCHAR(255) NULL,
  `marque` VARCHAR(255) NULL,
  `modele` VARCHAR(255) NULL,
  `couleur` VARCHAR(255) NULL,
  `type` VARCHAR(255) NULL,
  `date` VARCHAR(255) NULL,
  `user_id` INT NULL,
  `active` INT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ===========================================================================
-- vehicule_logs  (Model/VehiculeLog.php $useTable='vehicule_logs')
-- ===========================================================================
CREATE TABLE IF NOT EXISTS `vehicule_logs` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `vehicule_id` INT NULL,
  `plate` VARCHAR(255) NULL,
  `date_event` DATETIME NULL,
  `confidence` INT NULL,
  `camera_id` VARCHAR(255) NULL,
  `result_id` VARCHAR(255) NULL,
  `raw` TEXT NULL,
  `created` DATETIME NULL,
  `modified` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ===========================================================================
-- visiteurs  (Model/Visiteur.php $useTable='visiteurs')
-- ===========================================================================
CREATE TABLE IF NOT EXISTS `visiteurs` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `nom_complet` VARCHAR(255) NULL,
  `cin` VARCHAR(255) NULL,
  `date_entree` DATETIME NULL,
  `date_fin` DATETIME NULL,
  `badge` VARCHAR(255) NULL,
  `user_id` INT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

SET FOREIGN_KEY_CHECKS=1;
