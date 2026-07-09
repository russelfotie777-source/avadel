
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";
SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS `diploma_certification` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `diploma_certification`;

CREATE TABLE IF NOT EXISTS `admins` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('superadmin','admin') DEFAULT 'admin',
  `institution_name` varchar(150) DEFAULT NULL COMMENT 'Nom de l''académie/institut pour un admin secondaire',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `admins` (`id`, `username`, `password_hash`, `role`, `created_at`) VALUES
(1, 'admin', '$2y$10$kOR1j0SgvFTPvQVpANc0pusrKgv9kAeYLl9EbNVLtsVa24v6fG7OG', 'superadmin', NOW());

CREATE TABLE IF NOT EXISTS `students` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `matricule` varchar(20) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `date_naissance` date DEFAULT NULL,
  `lieu_naissance` varchar(100) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `telephone` varchar(20) DEFAULT NULL,
  `niveau` varchar(50) DEFAULT NULL,
  `salle` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `matricule` (`matricule`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `diplomas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `student_id` int(11) NOT NULL,
  `institution` varchar(200) NOT NULL DEFAULT 'IUT Douala',
  `filiere` varchar(150) NOT NULL,
  `specialite` varchar(150) DEFAULT NULL,
  `niveau` varchar(50) NOT NULL,
  `annee_academique` varchar(9) NOT NULL,
  `session` varchar(20) DEFAULT NULL,
  `date_delivrance` date NOT NULL,
  `mention` varchar(50) DEFAULT NULL,
  `moyenne` decimal(4,2) DEFAULT NULL,
  `credits_ects` int(11) DEFAULT NULL,
  `grade` varchar(50) DEFAULT NULL,
  `diplome_original_path` varchar(255) DEFAULT NULL COMMENT 'PDF du diplôme original uploadé par l''étudiant',
  `statut` enum('en_attente','soumis','certifie','rejete') DEFAULT 'en_attente',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `student_id` (`student_id`),
  CONSTRAINT `diplomas_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `courses` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `diploma_id` int(11) NOT NULL,
  `code_module` varchar(20) NOT NULL,
  `intitule_module` varchar(200) NOT NULL,
  `credits` int(11) DEFAULT 3,
  `coefficient` int(11) DEFAULT 1,
  `note` decimal(4,2) DEFAULT NULL,
  `decision` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `diploma_id` (`diploma_id`),
  CONSTRAINT `courses_ibfk_1` FOREIGN KEY (`diploma_id`) REFERENCES `diplomas` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `certifications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `diploma_id` int(11) NOT NULL,
  `hash` varchar(64) NOT NULL,
  `qr_code_path` varchar(255) DEFAULT NULL,
  `pdf_path` varchar(255) DEFAULT NULL,
  `blockchain_tx_hash` varchar(100) DEFAULT NULL,
  `block_number` int(11) DEFAULT NULL,
  `gas_used` int(11) DEFAULT 21000,
  `smart_contract_address` varchar(42) DEFAULT '0x742d35Cc6634C0532925a3b844Bc454e4438f44e',
  `network_chain` varchar(50) DEFAULT 'AvadelChain (réseau de certification distribué)',
  `blockchain_status` enum('pending','confirmed','failed') DEFAULT 'pending',
  `certified_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `diploma_id` (`diploma_id`),
  UNIQUE KEY `hash` (`hash`),
  CONSTRAINT `certifications_ibfk_1` FOREIGN KEY (`diploma_id`) REFERENCES `diplomas` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `verifications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `certification_id` int(11) NOT NULL,
  `verifier_ip` varchar(45) DEFAULT NULL,
  `verifier_user_agent` text DEFAULT NULL,
  `result` enum('valid','invalid','pending') DEFAULT NULL,
  `verified_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `certification_id` (`certification_id`),
  CONSTRAINT `verifications_ibfk_1` FOREIGN KEY (`certification_id`) REFERENCES `certifications` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `attestation_templates` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `institution_name` varchar(150) NOT NULL,
  `nom_modele` varchar(150) DEFAULT 'Modèle standard',
  `theme_color_primary` varchar(7) DEFAULT '#0A1F44',
  `theme_color_secondary` varchar(7) DEFAULT '#C9A227',
  `theme_color_accent` varchar(7) DEFAULT '#F5E7C4',
  `background_pattern` varchar(50) DEFAULT 'prestige' COMMENT 'prestige | moderne | academique | elegant',
  `font_family` varchar(50) DEFAULT 'Playfair Display',
  `logo_path` varchar(255) DEFAULT NULL,
  `signature_path` varchar(255) DEFAULT NULL,
  `signataire_nom` varchar(150) DEFAULT NULL,
  `signataire_titre` varchar(150) DEFAULT NULL,
  `ai_style_metadata` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`ai_style_metadata`)),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `attestation_templates`
(`institution_name`,`nom_modele`,`theme_color_primary`,`theme_color_secondary`,`theme_color_accent`,`background_pattern`,`font_family`,`signataire_nom`,`signataire_titre`) VALUES
('Avadel Academy', 'Prestige Doré', '#0A1F44', '#C9A227', '#F5E7C4', 'prestige', 'Playfair Display', 'Dr. A. NGONO', 'Directeur Général'),
('Institut Privé d\'Excellence', 'Modèle Moderne', '#0F172A', '#06B6D4', '#E0F2FE', 'moderne', 'Poppins', 'M. J. FOTSO', 'Responsable Pédagogique');

CREATE TABLE IF NOT EXISTS `attestations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `student_id` int(11) NOT NULL,
  `template_id` int(11) NOT NULL,
  `intitule_certification` varchar(255) NOT NULL,
  `description_competences` text DEFAULT NULL,
  `date_obtention` date NOT NULL,
  `score_final` varchar(10) DEFAULT NULL,
  `mention` varchar(50) DEFAULT NULL,
  `hash` varchar(64) DEFAULT NULL,
  `qr_code_path` varchar(255) DEFAULT NULL,
  `pdf_path` varchar(255) DEFAULT NULL,
  `blockchain_tx_hash` varchar(100) DEFAULT NULL,
  `block_number` int(11) DEFAULT NULL,
  `blockchain_status` enum('pending','confirmed','failed') DEFAULT 'pending',
  `ai_customized` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `student_id` (`student_id`),
  KEY `template_id` (`template_id`),
  UNIQUE KEY `hash` (`hash`),
  CONSTRAINT `attestations_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  CONSTRAINT `attestations_ibfk_2` FOREIGN KEY (`template_id`) REFERENCES `attestation_templates` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `pwa_notifications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `user_type` enum('student','admin') NOT NULL,
  `title` varchar(150) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `activity_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `admin_id` int(11) DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `details` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `admin_id` (`admin_id`),
  CONSTRAINT `activity_logs_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `settings` (
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  PRIMARY KEY (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `settings` (`setting_key`, `setting_value`) VALUES
('ai_external_api_key', ''),
('prix_certification_diplome', '2500'),
('prix_attestation', '1500'),
('devise', 'FCFA');

INSERT INTO `students` (`matricule`, `nom`, `prenom`, `date_naissance`, `lieu_naissance`, `email`, `telephone`, `niveau`) VALUES
('23A001', 'KAMGUE', 'Pierre', '2000-05-15', 'Douala', 'pierre.kamgue@email.com', '699000001', 'Licence 3'),
('23B002', 'MBARGA', 'Jean', '1999-11-20', 'Yaoundé', 'jean.mbarga@email.com', '699000002', 'Master 2'),
('23C003', 'TCHINDA', 'Sophie', '2001-03-10', 'Bafoussam', 'sophie.tchinda@email.com', '699000003', 'Licence 3'),
('23D004', 'ABONA', 'Marie', '2000-08-22', 'Ebolowa', 'marie.abona@email.com', '699000004', 'DUT 2'),
('23E005', 'EKOTTO', 'Roger', '1998-12-05', 'Kribi', 'roger.ekotto@email.com', '699000005', 'Master 2');

INSERT INTO `diplomas` (`student_id`, `institution`, `filiere`, `specialite`, `niveau`, `annee_academique`, `session`, `date_delivrance`, `mention`, `moyenne`, `credits_ects`, `grade`, `statut`) VALUES
(1, 'IUT Douala', 'Génie Informatique', 'Génie Logiciel', 'Licence', '2023-2024', 'Normale', '2024-07-20', 'Bien', 15.50, 180, 'B', 'certifie'),
(2, 'IUT Douala', 'Gestion des Entreprises', 'Comptabilité', 'Master', '2023-2024', 'Normale', '2024-07-20', 'Très Bien', 16.75, 300, 'A', 'certifie'),
(3, 'IUT Douala', 'Réseaux & Télécoms', NULL, 'Licence', '2023-2024', 'Rattrapage', '2024-09-15', 'Assez Bien', 13.20, 180, 'C', 'soumis'),
(4, 'IUT Douala', 'Génie Mécanique', 'Maintenance', 'DUT', '2023-2024', 'Normale', '2024-07-20', 'Passable', 11.05, 120, 'D', 'en_attente'),
(5, 'IUT Douala', 'Logistique', 'Transport', 'Master', '2023-2024', 'Normale', '2024-07-20', 'Bien', 14.90, 300, 'B', 'en_attente');

COMMIT;
