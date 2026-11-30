-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : ven. 23 jan. 2026 à 06:53
-- Version du serveur : 5.7.40
-- Version de PHP : 8.0.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `ballon_dor`
--

DELIMITER $$
--
-- Procédures
--
DROP PROCEDURE IF EXISTS `creer_article`$$
CREATE DEFINER=`root`@`localhost` PROCEDURE `creer_article` (IN `p_utilisateur_id` INT, IN `p_titre` VARCHAR(255), IN `p_contenu` TEXT)   BEGIN
    DECLARE v_auteur_id INT;

    -- récupérer l'auteur lié à l'utilisateur
    SELECT auteur_id INTO v_auteur_id
    FROM auteur
    WHERE utilisateur_id = p_utilisateur_id;

    IF v_auteur_id IS NULL THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Utilisateur non auteur';
    END IF;

    -- insertion article
    INSERT INTO article (auteur_id, titre, contenu, date_publication)
    VALUES (v_auteur_id, p_titre, p_contenu, NOW());
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Structure de la table `article`
--

DROP TABLE IF EXISTS `article`;
CREATE TABLE IF NOT EXISTS `article` (
  `article_id` int(11) NOT NULL AUTO_INCREMENT,
  `auteur_id` int(11) NOT NULL,
  `titre` varchar(255) NOT NULL,
  `contenu` text NOT NULL,
  `date_publication` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`article_id`),
  KEY `auteur_id` (`auteur_id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `article`
--

INSERT INTO `article` (`article_id`, `auteur_id`, `titre`, `contenu`, `date_publication`) VALUES
(1, 1, 'Mbappe Ballon d\'or', 'hfgvh bn,', '2026-01-22 17:38:30');

-- --------------------------------------------------------

--
-- Structure de la table `auteur`
--

DROP TABLE IF EXISTS `auteur`;
CREATE TABLE IF NOT EXISTS `auteur` (
  `auteur_id` int(11) NOT NULL AUTO_INCREMENT,
  `utilisateur_id` int(11) DEFAULT NULL,
  `nom` varchar(100) DEFAULT NULL,
  `prenom` varchar(100) DEFAULT NULL,
  `pays` varchar(50) DEFAULT NULL,
  `media` varchar(100) DEFAULT NULL,
  `utilisateur_utilisateur_id` int(11) NOT NULL,
  PRIMARY KEY (`auteur_id`),
  UNIQUE KEY `utilisateur_id` (`utilisateur_id`),
  KEY `fk_auteur_utilisateur1_idx` (`utilisateur_utilisateur_id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `auteur`
--

INSERT INTO `auteur` (`auteur_id`, `utilisateur_id`, `nom`, `prenom`, `pays`, `media`, `utilisateur_utilisateur_id`) VALUES
(1, 6, 'rara', 'ra', 'France', 'BFMTV', 6);

-- --------------------------------------------------------

--
-- Structure de la table `a_vote`
--

DROP TABLE IF EXISTS `a_vote`;
CREATE TABLE IF NOT EXISTS `a_vote` (
  `a_vote_id` int(11) NOT NULL AUTO_INCREMENT,
  `utilisateur_id` int(11) NOT NULL,
  PRIMARY KEY (`a_vote_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Structure de la table `ballon_dor`
--

DROP TABLE IF EXISTS `ballon_dor`;
CREATE TABLE IF NOT EXISTS `ballon_dor` (
  `ballon_id` int(11) NOT NULL AUTO_INCREMENT,
  `saison_id` int(11) NOT NULL,
  `joueur_id` int(11) NOT NULL,
  `points_obtenus` int(11) DEFAULT NULL,
  `saison_saison_id` int(11) NOT NULL,
  `joueur_joueur_id` int(11) NOT NULL,
  PRIMARY KEY (`ballon_id`),
  UNIQUE KEY `saison_id` (`saison_id`),
  KEY `fk_ballon_joueur` (`joueur_id`),
  KEY `fk_ballon_dor_saison_idx` (`saison_saison_id`),
  KEY `fk_ballon_dor_joueur1_idx` (`joueur_joueur_id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Structure de la table `code_journaliste`
--

DROP TABLE IF EXISTS `code_journaliste`;
CREATE TABLE IF NOT EXISTS `code_journaliste` (
  `code` varchar(50) NOT NULL,
  `utilisateur_id` int(11) DEFAULT NULL,
  `est_utilise` tinyint(1) DEFAULT '0',
  `date_utilisation` datetime DEFAULT NULL,
  PRIMARY KEY (`code`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `code_journaliste`
--

INSERT INTO `code_journaliste` (`code`, `utilisateur_id`, `est_utilise`, `date_utilisation`) VALUES
('7A642893B5', 1, 1, '2026-01-07 11:13:12'),
('E5B736079F', NULL, 0, NULL),
('791FDDE232', NULL, 0, NULL),
('A7D812573F', NULL, 0, NULL),
('701001A461', NULL, 0, NULL),
('B59ECB81F0', NULL, 0, NULL),
('93A0E02572', NULL, 0, NULL),
('0D7679B676', NULL, 0, NULL),
('40A998B7CC', NULL, 0, NULL),
('7398BA0351', NULL, 0, NULL),
('771D224034', NULL, 0, NULL),
('7E3C26D320', NULL, 0, NULL),
('F4A029F37A', NULL, 0, NULL),
('B5A0751A2B', NULL, 0, NULL),
('83F4039D79', NULL, 0, NULL),
('334827813A', NULL, 0, NULL),
('DB38B2BD7E', NULL, 0, NULL),
('A75BC78848', NULL, 0, NULL),
('E9E317D25F', NULL, 0, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `commentaire`
--

DROP TABLE IF EXISTS `commentaire`;
CREATE TABLE IF NOT EXISTS `commentaire` (
  `commentaire_id` int(11) NOT NULL AUTO_INCREMENT,
  `article_id` int(11) NOT NULL,
  `utilisateur_id` int(11) NOT NULL,
  `contenu` text NOT NULL,
  `date_commentaire` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`commentaire_id`),
  KEY `article_id` (`article_id`),
  KEY `utilisateur_id` (`utilisateur_id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Structure de la table `demande_admin`
--

DROP TABLE IF EXISTS `demande_admin`;
CREATE TABLE IF NOT EXISTS `demande_admin` (
  `demande_id` int(11) NOT NULL AUTO_INCREMENT,
  `utilisateur_id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `date_de_naissance` date DEFAULT NULL,
  `est_employe` tinyint(1) NOT NULL,
  `numero_immatriculation` varchar(50) DEFAULT NULL,
  `contact_nom` varchar(100) DEFAULT NULL,
  `contact_prenom` varchar(100) DEFAULT NULL,
  `contact_role` varchar(100) DEFAULT NULL,
  `date_demande` datetime DEFAULT CURRENT_TIMESTAMP,
  `statut` enum('en_attente','validee','refusee') DEFAULT 'en_attente',
  PRIMARY KEY (`demande_id`),
  KEY `fk_utilisateur` (`utilisateur_id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Structure de la table `demande_journaliste`
--

DROP TABLE IF EXISTS `demande_journaliste`;
CREATE TABLE IF NOT EXISTS `demande_journaliste` (
  `demande_id` int(11) NOT NULL AUTO_INCREMENT,
  `utilisateur_id` int(11) NOT NULL,
  `code_journaliste` varchar(255) NOT NULL,
  `date_demande` datetime DEFAULT CURRENT_TIMESTAMP,
  `statut` enum('en_attente','validee','refusee') DEFAULT 'en_attente',
  PRIMARY KEY (`demande_id`),
  UNIQUE KEY `id_utilisateur` (`utilisateur_id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `demande_journaliste`
--

INSERT INTO `demande_journaliste` (`demande_id`, `utilisateur_id`, `code_journaliste`, `date_demande`, `statut`) VALUES
(2, 1, '7A642893B5', '2026-01-07 11:13:12', 'validee');

-- --------------------------------------------------------

--
-- Structure de la table `demande_media`
--

DROP TABLE IF EXISTS `demande_media`;
CREATE TABLE IF NOT EXISTS `demande_media` (
  `demande_id` int(11) NOT NULL AUTO_INCREMENT,
  `utilisateur_id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `nom_media` varchar(150) NOT NULL,
  `type_media` varchar(100) NOT NULL,
  `a_numero_journaliste` tinyint(1) NOT NULL,
  `numero_journaliste` varchar(100) DEFAULT NULL,
  `fifa_numero` int(11) DEFAULT NULL,
  `date_demande` datetime DEFAULT CURRENT_TIMESTAMP,
  `statut` enum('en_attente','validee','refusee') DEFAULT 'en_attente',
  PRIMARY KEY (`demande_id`),
  UNIQUE KEY `id_utilisateur` (`utilisateur_id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `demande_media`
--

INSERT INTO `demande_media` (`demande_id`, `utilisateur_id`, `nom`, `prenom`, `nom_media`, `type_media`, `a_numero_journaliste`, `numero_journaliste`, `fifa_numero`, `date_demande`, `statut`) VALUES
(3, 6, 'rara', 'ra', 'bfmtv', 'tv', 0, '123456', NULL, NULL, 'validee');

-- --------------------------------------------------------

--
-- Structure de la table `joueur`
--

DROP TABLE IF EXISTS `joueur`;
CREATE TABLE IF NOT EXISTS `joueur` (
  `joueur_id` int(11) NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `nationalite` varchar(50) DEFAULT NULL,
  `date_naissance` date DEFAULT NULL,
  `poste` varchar(50) DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `numero_licence` varchar(50) DEFAULT NULL,
  `club` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`joueur_id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `joueur`
--

INSERT INTO `joueur` (`joueur_id`, `nom`, `prenom`, `nationalite`, `date_naissance`, `poste`, `age`, `numero_licence`, `club`) VALUES
(1, 'Mbappé', 'Kylian', 'France', '1998-12-20', 'Attaquant', 27, 'FR123456', 'Paris SG'),
(2, 'Haaland', 'Erling', 'Norvège', '2000-07-21', 'Attaquant', 25, 'NO234567', 'Manchester City'),
(3, 'Messi', 'Lionel', 'Argentine', '1987-06-24', 'Milieu offensif', 38, 'AR345678', 'Inter Miami'),
(4, 'Bellingham', 'Jude', 'Angleterre', '2003-06-29', 'Milieu central', 22, 'UK456789', 'Real Madrid'),
(5, 'Vinícius', 'Júnior', 'Brésil', '2000-07-12', 'Ailier gauche', 25, 'BR567890', 'Real Madrid'),
(6, 'Salah', 'Mohamed', 'Égypte', '1992-06-15', 'Ailier droit', 33, 'EG678901', 'Liverpool'),
(7, 'De Bruyne', 'Kevin', 'Belgique', '1991-06-28', 'Milieu offensif', 34, 'BE789012', 'Manchester City'),
(8, 'Kane', 'Harry', 'Angleterre', '1993-07-28', 'Attaquant', 32, 'UK890123', 'Bayern Munich'),
(9, 'Lewandowski', 'Robert', 'Pologne', '1988-08-21', 'Attaquant', 37, 'PL901234', 'FC Barcelone'),
(10, 'Modric', 'Luka', 'Croatie', '1985-09-09', 'Milieu central', 40, 'HR012345', 'Real Madrid');

-- --------------------------------------------------------

--
-- Structure de la table `messages`
--

DROP TABLE IF EXISTS `messages`;
CREATE TABLE IF NOT EXISTS `messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `expediteur_id` int(11) NOT NULL,
  `destinataire_id` int(11) NOT NULL,
  `contenu` text NOT NULL,
  `date_envoi` datetime DEFAULT CURRENT_TIMESTAMP,
  `lu` tinyint(1) DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `expediteur_id` (`expediteur_id`),
  KEY `destinataire_id` (`destinataire_id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Structure de la table `performance`
--

DROP TABLE IF EXISTS `performance`;
CREATE TABLE IF NOT EXISTS `performance` (
  `performance_id` int(11) NOT NULL AUTO_INCREMENT,
  `joueur_id` int(11) NOT NULL,
  `saison_id` int(11) NOT NULL,
  `nb_buts` int(11) DEFAULT '0',
  `passes_decisives` int(11) DEFAULT '0',
  `matchs_joues` int(11) DEFAULT '0',
  `trophées_remportes` int(11) DEFAULT '0',
  `note_moyenne` decimal(4,2) DEFAULT NULL,
  `saison_saison_id` int(11) NOT NULL,
  `joueur_joueur_id` int(11) NOT NULL,
  PRIMARY KEY (`performance_id`,`joueur_joueur_id`),
  KEY `fk_perf_joueur` (`joueur_id`),
  KEY `fk_perf_saison` (`saison_id`),
  KEY `fk_performance_saison1_idx` (`saison_saison_id`),
  KEY `fk_performance_joueur1_idx` (`joueur_joueur_id`)
) ENGINE=MyISAM AUTO_INCREMENT=11 DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `performance`
--

INSERT INTO `performance` (`performance_id`, `joueur_id`, `saison_id`, `nb_buts`, `passes_decisives`, `matchs_joues`, `trophées_remportes`, `note_moyenne`, `saison_saison_id`, `joueur_joueur_id`) VALUES
(1, 1, 2025, 34, 12, 38, 3, '8.75', 2025, 1),
(2, 2, 2025, 30, 8, 36, 2, '8.40', 2025, 2),
(3, 3, 2025, 18, 20, 32, 1, '8.90', 2025, 3),
(4, 4, 2025, 12, 10, 35, 2, '8.20', 2025, 4),
(5, 5, 2025, 16, 14, 34, 1, '8.50', 2025, 5),
(6, 6, 2025, 22, 9, 37, 1, '8.30', 2025, 6),
(7, 7, 2025, 10, 18, 33, 2, '8.60', 2025, 7),
(8, 8, 2025, 25, 6, 36, 0, '8.10', 2025, 8),
(9, 9, 2025, 21, 5, 34, 1, '8.25', 2025, 9),
(10, 10, 2025, 6, 12, 32, 1, '8.00', 2025, 10);

-- --------------------------------------------------------

--
-- Structure de la table `reponse_sondage`
--

DROP TABLE IF EXISTS `reponse_sondage`;
CREATE TABLE IF NOT EXISTS `reponse_sondage` (
  `reponse_id` int(11) NOT NULL AUTO_INCREMENT,
  `utilisateur_id` int(11) DEFAULT NULL,
  `sondage_id` int(11) NOT NULL,
  `choix` tinyint(4) NOT NULL COMMENT '1=Oui, 2=Non',
  `date_vote` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `utilisateur_utilisateur_id` int(11) NOT NULL,
  `sondage_sondage_id` int(11) NOT NULL,
  PRIMARY KEY (`reponse_id`,`utilisateur_utilisateur_id`),
  KEY `fk_reponsesondage_utilisateur` (`utilisateur_id`),
  KEY `fk_reponsesondage_sondage` (`sondage_id`),
  KEY `fk_reponse_sondage_utilisateur1_idx` (`utilisateur_utilisateur_id`),
  KEY `fk_reponse_sondage_sondage1_idx` (`sondage_sondage_id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Structure de la table `saison`
--

DROP TABLE IF EXISTS `saison`;
CREATE TABLE IF NOT EXISTS `saison` (
  `saison_id` int(11) NOT NULL AUTO_INCREMENT,
  `periode` varchar(20) NOT NULL,
  PRIMARY KEY (`saison_id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Structure de la table `sondage`
--

DROP TABLE IF EXISTS `sondage`;
CREATE TABLE IF NOT EXISTS `sondage` (
  `sondage_id` int(11) NOT NULL AUTO_INCREMENT,
  `titre` varchar(255) DEFAULT NULL,
  `description` text,
  `date_creation` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `date_fin` date DEFAULT NULL,
  `etat` enum('ouvert','ferme') DEFAULT 'ouvert',
  PRIMARY KEY (`sondage_id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `sondage`
--

INSERT INTO `sondage` (`sondage_id`, `titre`, `description`, `date_creation`, `date_fin`, `etat`) VALUES
(1, 'Ballon d’Or 2025 — Vote du public', 'Quel joueur mérite le Ballon d’Or cette saison ? Votez pour votre favori parmi les 10 nominés.', '2025-12-13 21:05:06', '2026-01-31', 'ouvert'),
(2, 'Meilleur buteur de la saison 2025', 'Selon vous, quel joueur a été le plus impressionnant en termes de buts marqués cette saison ?', '2025-12-13 21:05:06', '2026-01-30', 'ouvert'),
(3, 'Meilleur passeur de la saison 2025', 'Quel joueur s’est distingué par sa vision du jeu et ses passes décisives ?', '2025-12-13 21:05:06', '2026-01-30', 'ouvert'),
(4, 'Joueur le plus complet de 2025', 'Qui combine le mieux technique, efficacité, leadership et régularité cette saison ?', '2025-12-13 21:05:06', '2026-01-30', 'ouvert'),
(5, 'Révélation de l’année 2025', 'Quel jeune joueur a explosé cette saison et mérite une reconnaissance spéciale ?', '2025-12-13 21:05:06', '2026-01-30', 'ouvert');

-- --------------------------------------------------------

--
-- Structure de la table `utilisateur`
--

DROP TABLE IF EXISTS `utilisateur`;
CREATE TABLE IF NOT EXISTS `utilisateur` (
  `utilisateur_id` int(11) NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `role` enum('user','auteur','journaliste','admin') DEFAULT 'user',
  `date_creation` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `status` varchar(20) DEFAULT 'actif',
  PRIMARY KEY (`utilisateur_id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `utilisateur`
--

INSERT INTO `utilisateur` (`utilisateur_id`, `nom`, `prenom`, `email`, `mot_de_passe`, `role`, `date_creation`, `status`) VALUES
(1, 'test', 'te', 'test@ballondor.fr', '$2y$10$4MYRVqTVwlr9/O58tjku4uJ/iOURIHHjtzA.QFDBKuwKt6LL24wsG', 'journaliste', '2025-11-30 23:00:00', 'actif'),
(2, 'admin1', 'survaillant', 'admin1@ballondor.fr', '$2y$10$vchxZ/.wduVIrovDa62T/OkUJ.fZMqqegUE.pIJBVqu8vnw3mqyeS', 'admin', '2025-12-13 00:24:12', 'actif'),
(4, 'va', 'ga', 'vaga@ballondor.fr', '$2y$10$q2ZESRNgtFebLGMMu9hzK.PfGtCH1QjdwnpnjZAhVZAs/js2lSu.u', 'user', '2026-01-20 23:00:00', 'actif'),
(5, 'yu', 'io', 'yuio@ballondor.fr', '$2y$10$T/3pD2nMlzYfAtDZToI8HuUnPDdpazDIGRceLCj3kbwzTVz7gV3Fi', 'user', '2026-01-20 23:00:00', 'actif'),
(6, 'rara', 'ra', 'rara@exemple.fr', '$2y$10$/6OKajp7Ga47eYZcDiic1.IAtkBuvDROk3nrKTcuoFMQJ4Xxc.rtm', 'auteur', '2026-01-21 23:00:00', 'actif');

-- --------------------------------------------------------

--
-- Structure de la table `vote`
--

DROP TABLE IF EXISTS `vote`;
CREATE TABLE IF NOT EXISTS `vote` (
  `vote_id` int(11) NOT NULL AUTO_INCREMENT,
  `cle_vote` varchar(255) DEFAULT NULL,
  `joueur_joueur_id` int(11) NOT NULL,
  PRIMARY KEY (`vote_id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
