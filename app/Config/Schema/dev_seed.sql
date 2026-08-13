-- Development seed data for the ATHENA CakePHP app (local / Cursor Cloud env).
-- Idempotent: safe to run multiple times. Load AFTER dev_reverse_engineered.sql.
--
-- Admin login: username `admin` / password `admin123`
-- (password stored as sha1(Security.salt . plaintext) where Security.salt = 'koko',
--  see app/Config/core.php).

SET FOREIGN_KEY_CHECKS=0;

-- Reference data (populates the dropdowns on the employee form). --
INSERT INTO `departements` (`id`, `name`, `code`) VALUES
  (2, 'Production', 'PROD'),
  (3, 'Logistique', 'LOG')
ON DUPLICATE KEY UPDATE `name`=VALUES(`name`), `code`=VALUES(`code`);

INSERT INTO `societes` (`id`, `nom`, `code`) VALUES
  (1, 'ATHENA SARL', 'ATH')
ON DUPLICATE KEY UPDATE `nom`=VALUES(`nom`), `code`=VALUES(`code`);

INSERT INTO `sections` (`id`, `name`, `code`) VALUES
  (1, 'Section A', 'SA')
ON DUPLICATE KEY UPDATE `name`=VALUES(`name`), `code`=VALUES(`code`);

INSERT INTO `postes` (`id`, `poste`) VALUES
  (1, 'Agent'),
  (2, 'Chef d''equipe')
ON DUPLICATE KEY UPDATE `poste`=VALUES(`poste`);

INSERT INTO `categories` (`id`, `categorite`) VALUES
  (1, 'Categorie 1')
ON DUPLICATE KEY UPDATE `categorite`=VALUES(`categorite`);

INSERT INTO `levels` (`id`, `name`, `id_level`) VALUES
  (1, 'Standard', 1)
ON DUPLICATE KEY UPDATE `name`=VALUES(`name`), `id_level`=VALUES(`id_level`);

-- Admin account used to log in. --
REPLACE INTO `users`
  (`id`, `username`, `password`, `name`, `nom`, `prenom`, `mat`, `type`, `archive`, `departement_id`)
VALUES
  (1, 'admin', SHA1(CONCAT('koko', 'admin123')), 'Admin Root', 'Admin', 'Root', '1', 'Admin', 1, 2);

-- Per-controller/action permissions for the admin (see AppController::isAuthorized). --
DELETE FROM `droits` WHERE `user_id` = 1;
INSERT INTO `droits` (`name`, `user_id`) VALUES
  ('Users|index', 1),
  ('Users|view', 1),
  ('Users|add', 1),
  ('Users|edit', 1),
  ('Users|checkMatClient', 1),
  ('Parametres|index', 1),
  ('Stats|index', 1),
  ('Planings|index', 1);

-- A sample active employee so the employees list is not empty. --
INSERT INTO `users`
  (`id`, `username`, `password`, `name`, `nom`, `prenom`, `mat`, `mat_client`, `type`, `archive`, `departement_id`, `societe_id`, `section_id`, `poste_id`, `categorie_id`)
VALUES
  (2, 'jean.dupont', SHA1(CONCAT('koko', 'test123')), 'Dupont Jean', 'Dupont', 'Jean', '100', 'PAIE100', 'Employee', 1, 2, 1, 1, 1, 1)
ON DUPLICATE KEY UPDATE `nom`=VALUES(`nom`), `prenom`=VALUES(`prenom`), `archive`=VALUES(`archive`), `departement_id`=VALUES(`departement_id`);

SET FOREIGN_KEY_CHECKS=1;
