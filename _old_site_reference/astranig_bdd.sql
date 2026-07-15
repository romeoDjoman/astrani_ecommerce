-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Hôte : localhost:3306
-- Généré le : sam. 28 mars 2026 à 14:25
-- Version du serveur : 10.11.16-MariaDB-cll-lve
-- Version de PHP : 8.4.18

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `astranig_bdd`
--

-- --------------------------------------------------------

--
-- Structure de la table `about_valeurs`
--

CREATE TABLE `about_valeurs` (
  `id` int(11) NOT NULL,
  `a_propos_id` int(11) NOT NULL,
  `valeur` varchar(255) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `about_valeurs`
--

INSERT INTO `about_valeurs` (`id`, `a_propos_id`, `valeur`) VALUES
(49, 1, 'En quête d\'excellence et d’élégance authentique nous avons fait du “100% cuir” notre marque de fabrique afin de refléter ce que nous appelons chez ASTRANI “l’Esthétisme Eloquent” alliant confort finesse et grâce'),
(47, 1, 'Nous aspirons à évoluer vers des pratiques de production éthiques et durables non seulement respectueuses de l\'environnement et des communautés locales mais aussi à booster les économies locales afin de créer un impact positif à long terme'),
(48, 1, 'Portés par le désir profond d’être identifiés tel l\'avant-garde de l\'innovation dans l\'industrie de la mode en Afrique nous veillons avec minutie eau respect de nos process de fabrication');

-- --------------------------------------------------------

--
-- Structure de la table `address_delivery_customers`
--

CREATE TABLE `address_delivery_customers` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `address` varchar(255) NOT NULL,
  `city` varchar(100) NOT NULL,
  `country` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `is_default` tinyint(1) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `address_delivery_customers`
--

INSERT INTO `address_delivery_customers` (`id`, `user_id`, `address`, `city`, `country`, `phone`, `is_default`, `created_at`, `updated_at`) VALUES
(2, 1, 'Abidjan Marcory', 'Abidjan', 'Côte d’Ivoire', '612408531', 0, '2025-07-09 21:48:28', '2025-07-09 21:48:28'),
(3, 1, 'Guinée', 'conakry', 'Guinée', '628161708', 1, '2025-07-10 18:55:45', '2025-07-10 19:21:17'),
(4, 1, 'Guinée', 'conakry', 'Guinée', '628161708', 0, '2025-07-10 19:19:08', '2025-07-10 19:21:17'),
(5, 2, '10 chemin du bout de la ville', 'Mitry-Mory', 'France', '0784325257', 1, '2025-07-31 21:02:04', '2025-07-31 21:02:04');

-- --------------------------------------------------------

--
-- Structure de la table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `nom_complet` varchar(100) DEFAULT NULL,
  `date_creation` timestamp NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password_hash`, `nom_complet`, `date_creation`) VALUES
(2, 'Bourgeoisie', '$2y$10$SWLJm8hhO3Hdw8v7mxhX1Ozhp644QxVbDrV8qavkut31Y2ZZeO2AC', 'Administrateur Principal', '2025-04-02 22:26:52'),
(3, 'admin', '$2y$10$LsMnXRUoHjrSuu/SOjxMg.qqHKJyAeSrsLRoomJD5pn6Nh.AGkyY2', 'Administrateur Principal', '2025-04-02 22:31:52');

-- --------------------------------------------------------

--
-- Structure de la table `articles`
--

CREATE TABLE `articles` (
  `id` int(11) NOT NULL,
  `nom` varchar(255) NOT NULL,
  `marque` varchar(100) NOT NULL DEFAULT 'Bourgeoisie',
  `description` mediumtext DEFAULT NULL,
  `prix` decimal(10,2) NOT NULL,
  `prix_solde` decimal(10,2) DEFAULT NULL,
  `stock` int(11) DEFAULT 0,
  `poids` decimal(6,3) NOT NULL,
  `categorie_nom` varchar(255) NOT NULL,
  `tailles` varchar(255) DEFAULT NULL,
  `couleurs` varchar(255) DEFAULT NULL,
  `date_ajout` timestamp NULL DEFAULT current_timestamp(),
  `date_modification` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `articles`
--

INSERT INTO `articles` (`id`, `nom`, `marque`, `description`, `prix`, `prix_solde`, `stock`, `poids`, `categorie_nom`, `tailles`, `couleurs`, `date_ajout`, `date_modification`) VALUES
(64, 'La Stratège Cuir lisse', 'Bourgeoisie', 'Qu\'il s\'agisse du cadre personnel ou du milieu professionnel, la simplicité révélera toujours votre authenticité, et amplifiera votre capacité à influencer votre cercle. Les chaussures que vous portez en disent long sur votre caractère. Notre modèle La \"Stratège\" vous accompagne au quotidien.\r\n\r\nAvec notre collection de chaussures en cuir haut de gamme, dont la \"Stratège\", marchez avec confiance et l\'élégance. Parce que le succès n\'est pas seulement une destination, mais un style de vie.\r\n\r\nCaractéristiques du produit:\r\n• Type : Mocassin-femmes\r\n• Matière : 100% cuir (cuir Lisse)\r\n• Semelle extérieure : Gomme antidérapante\r\n• Montage : Cousue à la main\r\n• Lieu de fabrication : Côte d’ivoire', 60000.00, NULL, 50, 0.010, 'Mocassins', '36, 37, 38, 39, 40, 41, 42, 43', 'Black, Brown, Blue', '2025-08-01 13:22:42', '2025-08-03 00:54:22'),
(65, 'La Stratège Cuir grainé', 'Bourgeoisie', 'Qu\'il s\'agisse du cadre personnel ou du milieu professionnel, la simplicité révélera toujours votre authenticité, et amplifiera votre capacité à influencer votre cercle. Les chaussures que vous portez en disent long sur votre caractère. Notre modèle La \"Stratège\" vous accompagne au quotidien.\r\n\r\nAvec notre collection de chaussures en cuir haut de gamme, dont la \"Stratège\", marchez avec confiance et l\'élégance. Parce que le succès n\'est pas seulement une destination, mais un style de vie. \r\n\r\nCaractéristiques du produit:\r\n• Type : Mocassin-femmes\r\n• Matière : 100% cuir (grainé)\r\n• Semelle extérieure : Gomme antidérapante\r\n• Montage : Cousue à la main\r\n• Lieu de fabrication : Côte d’ivoire', 62500.00, NULL, 50, 0.010, 'Mocassins', '36, 37, 38, 39, 40, 41, 42, 43', 'Black, Brown, Blue', '2025-08-01 13:29:41', '2025-08-03 01:03:21'),
(66, 'La Gracieuse sans boucle', 'Bourgeoisie', 'La grâce est une force silencieuse, une élégance innée qui transcende le temps. Le modèle \"La Gracieuse\" de notre catalogue femme, est pensé et conçu, pour celles qui avancent avec assurance et raffinement. \r\n\r\nSi comme nous vous pensez également que la grâce se manifeste dans chaque geste, chaque mouvement, laissez votre présence être à la fois puissante et gracieuse. \r\n\r\nChaque pas que vous faites est une déclaration de sophistication et de force intérieure. \r\n\r\nL\'élégance est intemporelle, la grâce est éternelle. Avec ASTRANI, découvrez l’art de la grâce dans chaque détail.\r\n\r\n\r\nCaractéristiques du produit:\r\n• Type : Mocassin-femme\r\n• Matière : 100% cuir \r\n• Semelle extérieure : cuir et antidérapante\r\n• Montage : Cousue à la main\r\n• Lieu de fabrication : Côte d’ivoire', 60000.00, NULL, 50, 0.010, 'Mocassins', '36, 37, 38, 39, 40, 41, 42, 43', 'Black, Brown, Blue', '2025-08-01 13:37:39', '2025-08-03 00:22:14'),
(67, 'La Prestigieuse ', 'Bourgeoisie', 'Le prestige est un sentiment puissant, qui force l’admiration et la reconnaissance lorsque nous réalisons nos projets.\r\n\r\nLe modèle \"La prestigieuse\" de notre catalogue femme, est pensé et conçu, pour celles qui s’engagent de manière durable et constante dans la réalisation de leur raison d’être et dans la recherche de l’excellence.  Si comme nous vous pensez également que le prestige est un vecteur de l’accomplissement continu, laissez-nous être en votre compagnie, dans vos projets en vous dotant d’un modèle « La Prestigieuse ».  \r\n\r\nGrâce au modèle « La Prestigieuse», chaque pas que vous faites est une déclaration et de force intérieure et d’élégance, \r\n\r\n\r\nCaractéristiques du produit:\r\n• Type : Mocassin-femme\r\n• Matière : 100% cuir (glacé)\r\n• Semelle extérieure : cuir \r\n• Montage : Cousue à la main\r\n• Lieu de fabrication : Côte d’ivoire', 62500.00, NULL, 50, 0.010, 'Mocassins', '36, 37, 38, 39, 40, 41, 42, 43', 'Black, Brown, Blue', '2025-08-01 13:45:27', '2025-08-03 00:24:29'),
(68, 'La gracieuse avec boucle', 'Bourgeoisie', 'La grâce est une force silencieuse, une élégance innée qui transcende le temps. Le modèle \"La Gracieuse\" de notre catalogue femme, est pensé et conçu, pour celles qui avancent avec assurance et raffinement. \r\n\r\nSi comme nous vous pensez également que la grâce se manifeste dans chaque geste, chaque mouvement, laissez votre présence être à la fois puissante et gracieuse. \r\n\r\nChaque pas que vous faites est une déclaration de sophistication et de force intérieure. \r\n\r\nL\'élégance est intemporelle, la grâce est éternelle. Avec ASTRANI, découvrez l’art de la grâce dans chaque détail.\r\n\r\n\r\nCaractéristiques du produit:\r\n• Type : Mocassin-femme\r\n• Matière : 100% cuir \r\n• Semelle extérieure : cuir et antidérapante\r\n• Montage : Cousue à la main\r\n• Lieu de fabrication : Côte d’ivoire', 63000.00, NULL, 50, 0.010, 'Mocassins', '36, 37, 38, 39, 40, 41, 42, 43', 'Black, Brown, Blue', '2025-08-01 13:50:47', '2025-08-03 00:44:03'),
(69, 'La Passionnée ', 'Bourgeoisie', 'La passion est un sentiment puissant, souvent irrationnel, qui nous donne une sensation d\'épanouissement et de satisfaction lorsque nous réalisons nos projets.\r\n\r\nLe modèle \"La passionnée\" de notre catalogue femme, est pensé et conçu, pour celles qui s’engagent de manière durable et constante dans la réalisation de leur raison d’être et dans la recherche du bonheur absolu.  Si comme nous vous pensez également que la passion est un vecteur de l’accomplissement personnel, laissez-nous être en votre compagnie, dans vos projets en vous dotant d’un modèle « La Passionnée ».  \r\n\r\nGrâce au modèle « La passionnée », chaque pas que vous faites est une déclaration de sophistication et de force intérieure. \r\n\r\nCaractéristiques du produit:\r\n• Type : Mocassin-femme\r\n• Matière : 100% cuir (glacé)\r\n• Semelle extérieure : cuir et antidérapante\r\n• Montage : Cousue à la main\r\n• Lieu de fabrication : Côte d’ivoire', 65000.00, NULL, 50, 0.010, 'Mocassins', '36, 37, 38, 39, 40, 41, 42, 43', 'Black, Brown, Blue', '2025-08-01 14:01:12', '2025-08-03 00:25:35'),
(71, 'Objectif  Cuir grainé', 'Bourgeoisie', 'Tendance et confortable, la bottine « L’Objectif » est le mariage parfait entre tradition et modernité.\r\n\r\nSon cuir grainé de qualité supérieur et sa silhouette fidèle à ses racines est réalisée avec exigence et savoir-faire par des artisans expérimentés. Sa semelle extérieure vous offre une excellente adhérence au sol, et un équilibre parfait entre élégance et robustesse.\r\n\r\nSoyez tendance et confortable dans vos chaussures. Avec son style original, la bottine « L’objectif » accompagnera parfaitement vos différents styles.\r\n\r\n\r\nCaractéristiques du produit :\r\n• Type : Bottine-hommes\r\n• Matière : 100% cuir (grainé)\r\n• Semelle extérieure : cuir et antidérapante\r\n• Montage : Cousue à la main\r\n• Lieu de fabrication : Côte d’ivoire', 85000.00, NULL, 50, 0.010, 'Bottes', '40, 41, 42, 43, 44, 45, 46, 47, 48', 'Black, Brown, Blue', '2025-08-01 14:15:12', '2025-08-02 23:50:49'),
(73, 'Intemporel Semelle dégradée', 'Bourgeoisie', 'Elégante et raffinée, votre mocassin « L’INTEMPOREL » semelle dégradée est conçue pour les hommes ambitieux et exigeants, recherchant un équilibre entre tradition et modernité, confort et style.\r\n\r\nSes lignes épurées, son design moderne travaillé avec soin épouse la forme naturelle du pied pour un ajustement parfait et un confort supérieur tout au long de la journée.\r\nSes matériaux résistants vous offrent un soutien durable et un amorti exceptionnel à chaque pas. Sa semelle extérieure antidérapante est conçue pour une adhérence maximale sur toutes les surfaces, réduisant les risques de glissade.\r\n\r\nLe mocassin « l’INTEMPOREL » au design élégant s\'adaptent aussi bien à un look décontracté qu\'à une tenue plus habillée, vous permettant de les porter en toute occasion.\r\n\r\n\r\nCaractéristiques du produit :\r\n• Type : Mocassins-hommes\r\n• Matière : 100% cuir \r\n• Semelle extérieure : cuir et antidérapante \r\n• Montage : Cousue à la main\r\n• Lieu de fabrication : Côte d’ivoire', 72000.00, NULL, 50, 0.010, 'Mocassin', '40, 41, 42, 43, 44, 45, 46, 47, 48', 'Black, Brown, Blue', '2025-08-01 14:32:38', '2025-08-03 00:05:27'),
(74, 'Intemporel Semelle Unie', 'Bourgeoisie', 'Elégante et raffinée, votre mocassin « l’INTEMPOREL » est conçu pour les hommes ambitieux et exigeants, recherchant un équilibre entre tradition et modernité, confort et style.\r\n\r\nSes lignes épurées, son design moderne travaillé avec soin épouse la forme naturelle du pied pour un ajustement parfait et un confort supérieur tout au long de la journée.\r\nSes matériaux résistants vous offrent un soutien durable et un amorti exceptionnel à chaque pas. Sa semelle extérieure antidérapante est conçue pour une adhérence maximale sur toutes les surfaces, réduisant les risques de glissade.\r\n\r\nLe mocassin « l’INTEMPOREL » au design élégant s\'adaptent aussi bien à un look décontracté qu\'à une tenue plus habillée, vous permettant de les porter en toute occasion.\r\n\r\nCaractéristiques du produit :\r\n• Type : Mocassins-hommes\r\n• Matière : 100% cuir \r\n• Semelle extérieure : cuir et antidérapante \r\n• Montage : Cousue à la main\r\n• Lieu de fabrication : Côte d’ivoire', 69000.00, NULL, 50, 0.010, 'Mocassin', '40, 41, 42, 43, 44, 45, 46, 47, 48', 'Black, Brown, Blue', '2025-08-01 14:40:23', '2025-08-03 00:06:27'),
(76, 'Objectif  Cuir lisse', 'Bourgeoisie', 'Tendance et confortable, la bottine « L’Objectif » est le mariage parfait entre tradition et modernité.\r\n\r\nSon cuir de qualité supérieur et sa silhouette fidèle à ses racines est réalisée avec exigence et savoir-faire par des artisans expérimentés. Sa semelle extérieure vous offre une excellente adhérence au sol, et un équilibre parfait entre élégance et robustesse.\r\n\r\nSoyez tendance et confortable dans vos chaussures. Avec son style original, la bottine « L’objectif » accompagnera parfaitement vos différents styles.\r\n\r\n\r\nCaractéristiques du produit :\r\n• Type : Bottine-hommes\r\n• Matière : 100% cuir\r\n• Semelle extérieure : cuir et antidérapante\r\n• Montage : Cousue à la main\r\n• Lieu de fabrication : Côte d’ivoire', 82000.00, NULL, 50, 0.010, 'Bottes', '40, 41, 42, 43, 44, 45, 46, 47, 48', 'Black, Brown, Blue', '2025-08-01 21:25:52', '2025-08-02 23:52:53'),
(78, 'Le Corporate Cuir glacé', 'Bourgeoisie', 'Classe, sobre et sophistiquée, le richelieu le «Corporate » permet grâce à ses lignes épurées et ses superbes finitions d\'habiller votre pied avec finesse et sobriété. Le confort n\'étant pas laissé de côté, le richelieu \"Corporate\" épousera parfaitement les contours de votre pied et vous offrira une marche agréable et libérée de toute sensation contraignante. Sa semelle extérieure antidérapante est conçue pour une adhérence maximale sur toutes les surfaces, entraînant les risques de glissade. \r\n\r\nPièce maîtresse d\'un homme actif et dynamique, le richelieu \"Corporate\" vous accompagnera aussi bien le jour que la nuit et vous assurera style et élégance à tout moment de la journée. \r\n\r\nCaractéristiques du produit : \r\n• Type : Richelieu - hommes \r\n• Matière : 100% cuir \r\n• Semelle extérieure : cuir et antidérapante \r\n• Montage : Cousue à la main \r\n• Lieu de fabrication : Côte d\'Ivoire', 79000.00, NULL, 50, 0.010, 'Richelieu', '40, 41, 42, 43, 44, 45, 46, 47, 48', 'Black, Brown, Blue', '2025-08-01 22:04:55', '2025-08-03 00:01:26'),
(80, 'Le Corporate Cuir pointillé', 'Bourgeoisie', 'Classe, sobre et sophistiquée, le richelieu \"Corporate\" permet grâce à ses lignes épurées et ses superbes finitions d’habiller votre pied avec finesse et sobriété.  \r\n\r\nLe confort n\'étant pas laissé de côté, le richelieu \"Corporate\" épousera parfaitement les contours de votre pied et vous offrira une marche agréable et libérée de toute sensation contraignante. Sa semelle extérieure antidérapante est conçue pour une adhérence maximale sur toutes les surfaces, réduisant les risques de glissade.\r\n\r\nPièce maîtresse d\'un homme actif et dynamique, le richelieu \"Corporate\" vous accompagnera aussi bien le jour que la nuit et vous assurera style et élégance à tout moment de la journée.\r\n\r\n\r\nCaractéristiques du produit :\r\n• Type : Richelieu-hommes\r\n• Matière : 100% cuir \r\n• Semelle extérieure : cuir et antidérapante \r\n• Montage : Cousue à la main\r\n• Lieu de fabrication : Côte d’ivoire', 75000.00, NULL, 50, 0.010, 'Richelieu', '40, 41, 42, 43, 44, 45, 46, 47, 48', 'Black, Brown, Blue', '2025-08-01 22:25:08', '2025-08-03 00:03:03'),
(83, 'Le Corporate', 'Bourgeoisie', 'Classe, sobre et sophistiquée, le richelieu \"Corporate\" permet grâce à ses lignes épurées et ses superbes finitions d’habiller votre pied avec finesse et sobriété.  \r\n\r\nLe confort n\'étant pas laissé de côté, le richelieu \"Corporate\" épousera parfaitement les contours de votre pied et vous offrira une marche agréable et libérée de toute sensation contraignante. Sa semelle extérieure antidérapante est conçue pour une adhérence maximale sur toutes les surfaces, réduisant les risques de glissade.\r\n\r\nPièce maîtresse d\'un homme actif et dynamique, le richelieu \"Corporate\" vous accompagnera aussi bien le jour que la nuit et vous assurera style et élégance à tout moment de la journée.\r\n\r\n\r\nCaractéristiques du produit :\r\n• Type : Richelieu-hommes\r\n• Matière : 100% cuir \r\n• Semelle extérieure : cuir et antidérapante \r\n• Montage : Cousue à la main\r\n• Lieu de fabrication : Côte d’ivoire', 72000.00, NULL, 50, 0.010, 'Richelieu', '40, 41, 42, 43, 44, 45, 46, 47, 48', 'Black, Brown, Blue', '2025-08-01 22:41:57', '2025-08-03 00:03:40'),
(85, 'Orateur', 'Bourgeoisie', 'Elégante et polyvalente, le richelieu « l’ORATEUR » est un mélange harmonieux de style classique et de détails modernes.\r\n\r\nLe richelieu « l’ORATEUR » se distingue grâce à ses lignes élégantes, ses perforations réalisés avec exigence et savoir-faire par des artisans expérimentés. Sa semelle extérieure antidérapante est conçue pour une adhérence maximale sur toutes les surfaces, réduisant les risques de glissade. \r\n\r\nLa combinaison parfaite de son confort, sa souplesse et sa légèreté vous offrira une expérience de marche sans pareille.\r\nQue ce soit avec un costume ou un jean, le richelieu « l’ORATEUR » reste élégante et s\'impose comme un incontournable de votre vestiaire formel. \r\n\r\n\r\nCaractéristiques du produit :\r\n• Type : Richelieu-hommes\r\n• Matière : 100% cuir \r\n• Semelle extérieure : cuir et antidérapante \r\n• Montage : Cousue à la main\r\n• Lieu de fabrication : Côte d’ivoire', 79000.00, NULL, 50, 0.010, 'Richelieu', '40, 41, 42, 43, 44, 45, 46, 47, 48', 'Black, Brown, Blue', '2025-08-01 23:00:25', '2025-08-03 00:11:21');

-- --------------------------------------------------------

--
-- Structure de la table `articles_pictures`
--

CREATE TABLE `articles_pictures` (
  `id` int(11) NOT NULL,
  `article_id` int(11) NOT NULL,
  `filename` varchar(255) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 1,
  `uploaded_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `articles_pictures`
--

INSERT INTO `articles_pictures` (`id`, `article_id`, `filename`, `sort_order`, `uploaded_at`) VALUES
(297, 71, 'bourgeoisie_688ea45878f019.14552763.png', 1, '2025-08-02 23:50:49'),
(298, 71, 'bourgeoisie_688ea458bb5848.66184574.png', 2, '2025-08-02 23:50:49'),
(299, 71, 'bourgeoisie_688ea458ea9818.55965467.png', 3, '2025-08-02 23:50:49'),
(300, 71, 'bourgeoisie_688ea4591f3474.60784094.png', 4, '2025-08-02 23:50:49'),
(301, 76, 'bourgeoisie_688ea4d49a5ff6.17314020.png', 1, '2025-08-02 23:52:53'),
(302, 76, 'bourgeoisie_688ea4d4cef764.78475935.png', 2, '2025-08-02 23:52:53'),
(303, 76, 'bourgeoisie_688ea4d505eaf2.33952332.png', 3, '2025-08-02 23:52:53'),
(304, 76, 'bourgeoisie_688ea4d52de512.74829329.png', 4, '2025-08-02 23:52:53'),
(305, 78, 'bourgeoisie_688ea6d4f1b094.59343327.png', 1, '2025-08-03 00:01:26'),
(306, 78, 'bourgeoisie_688ea6d55c8066.07404994.png', 2, '2025-08-03 00:01:26'),
(307, 78, 'bourgeoisie_688ea6d5a587a3.27714647.png', 3, '2025-08-03 00:01:26'),
(308, 78, 'bourgeoisie_688ea6d5ea1a31.78407416.png', 4, '2025-08-03 00:01:26'),
(309, 80, 'bourgeoisie_688ea7366df324.81980567.png', 1, '2025-08-03 00:03:03'),
(310, 80, 'bourgeoisie_688ea736ab6cd4.98275177.png', 2, '2025-08-03 00:03:03'),
(311, 80, 'bourgeoisie_688ea736e05123.96712609.png', 3, '2025-08-03 00:03:03'),
(312, 80, 'bourgeoisie_688ea7371723a8.45166345.png', 4, '2025-08-03 00:03:03'),
(313, 83, 'bourgeoisie_688ea75c0a4204.18525178.png', 1, '2025-08-03 00:03:40'),
(314, 83, 'bourgeoisie_688ea75c5a6be2.96163403.png', 2, '2025-08-03 00:03:40'),
(315, 83, 'bourgeoisie_688ea75c8f6e89.81711502.png', 3, '2025-08-03 00:03:40'),
(316, 73, 'bourgeoisie_688ea7c6359700.31596309.png', 1, '2025-08-03 00:05:27'),
(317, 73, 'bourgeoisie_688ea7c675c938.29318552.png', 2, '2025-08-03 00:05:27'),
(318, 73, 'bourgeoisie_688ea7c6d5fce9.81607005.png', 3, '2025-08-03 00:05:27'),
(319, 73, 'bourgeoisie_688ea7c711f165.81877838.png', 4, '2025-08-03 00:05:27'),
(320, 73, 'bourgeoisie_688ea7c74bbeb9.06420574.png', 5, '2025-08-03 00:05:27'),
(321, 74, 'bourgeoisie_688ea802d5e247.32888181.png', 1, '2025-08-03 00:06:27'),
(322, 74, 'bourgeoisie_688ea8031c8508.64904202.png', 2, '2025-08-03 00:06:27'),
(323, 74, 'bourgeoisie_688ea8034e4f92.61970899.png', 3, '2025-08-03 00:06:27'),
(324, 74, 'bourgeoisie_688ea80372f124.54796813.png', 4, '2025-08-03 00:06:27'),
(325, 85, 'bourgeoisie_688ea9286d2534.75871445.png', 1, '2025-08-03 00:11:21'),
(326, 85, 'bourgeoisie_688ea928f3cbc6.48568119.png', 2, '2025-08-03 00:11:21'),
(327, 85, 'bourgeoisie_688ea929413655.69520422.png', 3, '2025-08-03 00:11:21'),
(328, 85, 'bourgeoisie_688ea9297e5c39.06080897.png', 4, '2025-08-03 00:11:21'),
(333, 66, 'bourgeoisie_688eabb5512231.56995828.png', 1, '2025-08-03 00:22:14'),
(334, 66, 'bourgeoisie_688eabb594daa4.50785188.png', 2, '2025-08-03 00:22:14'),
(335, 66, 'bourgeoisie_688eabb5ca9656.40390651.png', 3, '2025-08-03 00:22:14'),
(336, 66, 'bourgeoisie_688eabb63c43c4.48369215.png', 4, '2025-08-03 00:22:14'),
(337, 67, 'bourgeoisie_688eac3caf3bd3.22811600.png', 1, '2025-08-03 00:24:29'),
(338, 67, 'bourgeoisie_688eac3cdaf678.27362354.png', 2, '2025-08-03 00:24:29'),
(339, 67, 'bourgeoisie_688eac3d0bdad2.07253541.png', 3, '2025-08-03 00:24:29'),
(340, 67, 'bourgeoisie_688eac3d440dd4.10344754.png', 4, '2025-08-03 00:24:29'),
(341, 67, 'bourgeoisie_688eac3d6d84c6.88231902.png', 5, '2025-08-03 00:24:29'),
(346, 69, 'bourgeoisie_688eaddf76eda8.26284423.png', 1, '2025-08-03 00:31:28'),
(347, 69, 'bourgeoisie_688eaddfbe58f8.70320561.png', 2, '2025-08-03 00:31:28'),
(348, 69, 'bourgeoisie_688eade02036a1.45051000.png', 3, '2025-08-03 00:31:28'),
(355, 68, 'bourgeoisie_688eb195da0b19.72174734.png', 1, '2025-08-03 00:47:18'),
(356, 68, 'bourgeoisie_688eb196187d79.60772895.png', 2, '2025-08-03 00:47:18'),
(357, 68, 'bourgeoisie_688eb1964634e7.21511749.png', 3, '2025-08-03 00:47:18'),
(362, 64, 'bourgeoisie_688eb39739e4b0.42177810.png', 1, '2025-08-03 00:55:52'),
(363, 64, 'bourgeoisie_688eb3976ff965.09929503.png', 2, '2025-08-03 00:55:52'),
(364, 64, 'bourgeoisie_688eb397c9a705.70918817.png', 3, '2025-08-03 00:55:52'),
(365, 64, 'bourgeoisie_688eb3982771a7.75360127.png', 4, '2025-08-03 00:55:52'),
(366, 65, 'bourgeoisie_688eb5586b0023.10499299.png', 1, '2025-08-03 01:03:21'),
(367, 65, 'bourgeoisie_688eb558a6ecd6.23336823.png', 2, '2025-08-03 01:03:21'),
(368, 65, 'bourgeoisie_688eb558d623e5.71394102.png', 3, '2025-08-03 01:03:21'),
(369, 65, 'bourgeoisie_688eb559086fd3.97471525.png', 4, '2025-08-03 01:03:21');

-- --------------------------------------------------------

--
-- Structure de la table `article_banners`
--

CREATE TABLE `article_banners` (
  `id` int(11) NOT NULL,
  `article_id` int(11) NOT NULL,
  `banner_text` varchar(255) NOT NULL,
  `banner_type` enum('info','solde','rupture','autre') DEFAULT 'info',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `a_propos`
--

CREATE TABLE `a_propos` (
  `id` int(11) NOT NULL,
  `section_about_titre` varchar(255) NOT NULL,
  `section_about_contenu` text DEFAULT NULL,
  `section_histoire_titre` varchar(255) NOT NULL,
  `section_histoire_contenu` text DEFAULT NULL,
  `section_valeurs_titre` varchar(255) NOT NULL,
  `section_valeurs_contenu` text DEFAULT NULL,
  `section_image_about` varchar(255) DEFAULT NULL,
  `section_image_histoire` varchar(255) DEFAULT NULL,
  `section_image_valeurs` varchar(255) DEFAULT NULL,
  `section_story_titre` varchar(255) DEFAULT NULL,
  `section_story_contenu` text DEFAULT NULL,
  `section_image_story` varchar(255) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `a_propos`
--

INSERT INTO `a_propos` (`id`, `section_about_titre`, `section_about_contenu`, `section_histoire_titre`, `section_histoire_contenu`, `section_valeurs_titre`, `section_valeurs_contenu`, `section_image_about`, `section_image_histoire`, `section_image_valeurs`, `section_story_titre`, `section_story_contenu`, `section_image_story`) VALUES
(1, 'Chez ASTRANI,', 'Nous croyons que l\'excellence véritable réside dans l\'authenticité et l\'originalité. Nous souhaitons que nos clients se perçoivent tels des astres, capables de rehausser leurs standards et de se montrer à la hauteur de ceux-ci. Et pour nos “Astres”, nous racontons des histoires, qui inspirent et qui transcendent les tendances éphémères ; afin de leur offrir, un morceau d\'Afrique dans chaque création.\r\n\r\nNotre promesse :\r\nNous promettons à nos clients, non seulement des produits raffinés de qualité supérieure ; mais aussi une histoire, une émotion et l’occasion de booster leur “personnal branding”, en leur permettant d’incarner le “Black Excellence”, à travers l’usage de nos produits. ', 'Notre Vision', 'Promouvoir le “Black Excellence”,\r\nASTRANI est le résultat d’une volonté profonde de promouvoir le “Black Excellence” , dans l’optique de rendre un hommage mérité à la Terre Mère, notre chère Afrique, en redorant son blason sur la scène internationale. Nous aspirons à devenir une référence majeure, dans le secteur du luxe et un modèle entrepreneurial de “succes-story made by Africa”. Notre ambition est de valoriser l’artisanat et le savoir-faire africain, à travers des créations authentiques qui marient l\'élégance intemporelle à l\'héritage culturel africain. Nous nous engageons à offrir à nos clients une expérience unique, alliant qualité exceptionnelle, design innovant et respect des méthodologies artisanales. Notre Raison d’être est d\'accompagner nos clients dans la création de leur image de marque personnelle, en leur proposant des produits de qualité supérieure, personnifiant l’excellence du savoir-faire africain.', '', NULL, 'WhatsApp Image 2024-06-19 à 15.42.31_64ffe55a.jpg_6893b5e6735341.81905603.jpg', 'WhatsApp Image 2024-06-19 à 15.43.26_a0b49d3e.jpg_6893b5e673c814.72370579.jpg', '', 'Notre histoire', '“Il était une fois....\r\nASTRANI” ASTRANI est l\'histoire de deux juristes africains, Paul et André, qui, animés par leur passion pour la mode et leur désir de valoriser l’artisanat africain, ont créé une marque de luxe mêlant tradition et modernité. \r\n\r\nPaul et André : de l’expatriation académique à une amitié solide \r\nPaul, originaire de Côte d\'Ivoire, et André, du Cameroun, grandissent respectivement dans leurs pays d’origine, aux côtés de leurs proches, avec la conviction que l\'éducation est la clé d\'un avenir meilleur. Ambitieux et déterminés, ils intègrent l\'Université Sorbonne Paris Nord, où ils entament leurs études de droit. \r\n\r\nLes premiers jours à Paris sont alors marqués par l\'isolement et la nostalgie. Cependant, leur rencontre fortuite après un cours de droit administratif marque le début d’une amitié profonde. Ensemble, ils surmontent les défis de l’immigration académique, du choc culturel à la gestion administrative des documents de séjour, en passant par l\'équilibre entre études et jobs étudiants. \r\n\r\nDes passions communes : le Droit, la Mode, et la Black Excellence  \r\n\r\nOutre leurs études de droit, Paul et André se découvrent des passions communes pour la mode, le football, la gastronomie africaine, et la promotion de la \"Black Excellence\". Ils constatent avec regret, les stéréotypes dégradants autour de la communauté afro et la sous-représentation de cette dernière, dans les sphères influentes. Déterminés à changer cette perception, ils s’engagent à promouvoir l\'excellence noire et le savoir-faire africain. Pour eux, la mode est un marqueur fort d’affirmation de soi, un moyen d\'expression culturelle et un excellent outil de promotion de l\'identité africaine. ', 'WhatsApp Image 2024-06-19 à 15.41.09_0af3460e.jpg_6893b5e67397a2.51548732.jpg'),
(2, '', NULL, '', NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `banner`
--

CREATE TABLE `banner` (
  `id` int(11) NOT NULL,
  `titre` varchar(1000) NOT NULL,
  `description` varchar(1000) NOT NULL,
  `picture` varchar(1000) NOT NULL,
  `lien` varchar(1000) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `banner`
--

INSERT INTO `banner` (`id`, `titre`, `description`, `picture`, `lien`) VALUES
(1, 'Banner title', 'orem ipsum dolor sit amet, consectetur adipisicing elit, sed do ipsum dolor sit amet, consectetur adipisicing elit', 'img/slide/bb2f3ab32c967fcdceee7c0c6cf1d5da57434da6ad47b903dfd15592168c5071.jpg', 'http://localhost/Hijabivoire/index.php');

-- --------------------------------------------------------

--
-- Structure de la table `benefits`
--

CREATE TABLE `benefits` (
  `id` int(11) NOT NULL,
  `icon_class` varchar(100) NOT NULL,
  `title` varchar(100) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `benefits`
--

INSERT INTO `benefits` (`id`, `icon_class`, `title`, `description`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(4, 'fa-truck', 'Fabrication et livraison', 'Production et  livraison en 3 semaines maximum', 1, 1, '2025-04-11 11:56:19', '2025-08-07 11:33:47'),
(5, 'fa-lock', 'Paiement Sécurisé', 'Vos transactions sont 100% protégées', 2, 1, '2025-04-11 11:56:19', '2025-04-11 11:56:19'),
(6, 'fa-headset', 'Service Client', 'Notre équipe en ligne est à votre écoute 6j/7', 3, 1, '2025-04-11 11:56:19', '2025-04-11 12:00:31'),
(7, 'fa-thumbs-up', 'Conception', 'Nos produits sont fabriqués sur mesure et à la main', 4, 0, '2025-04-11 11:56:19', '2025-07-31 21:26:16');

-- --------------------------------------------------------

--
-- Structure de la table `cart_items`
--

CREATE TABLE `cart_items` (
  `id` int(11) NOT NULL,
  `session_id` varchar(255) NOT NULL COMMENT 'Identifiant de session PHP pour invités/tous',
  `user_id` int(11) DEFAULT NULL COMMENT 'ID de l utilisateur connecté (si applicable)',
  `product_id` int(11) NOT NULL COMMENT 'ID de l article (FK vers articles.id)',
  `selected_size` varchar(100) DEFAULT NULL COMMENT 'Taille sélectionnée',
  `selected_color` varchar(100) DEFAULT NULL COMMENT 'Couleur sélectionnée',
  `quantity` int(11) NOT NULL DEFAULT 1,
  `added_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `cart_items`
--

INSERT INTO `cart_items` (`id`, `session_id`, `user_id`, `product_id`, `selected_size`, `selected_color`, `quantity`, `added_at`) VALUES
(36, 'f29922cb7e100c535397817cf62ef3d7', NULL, 69, '41', 'Black', 1, '2025-08-09 11:42:44'),
(37, 'f29922cb7e100c535397817cf62ef3d7', NULL, 85, '42', 'Black', 1, '2025-08-09 11:43:59'),
(38, 'a4b7f058c6689821cbf195e1c83cd7cc', NULL, 66, '42', 'Black', 1, '2025-08-12 09:00:06'),
(39, 'a4b7f058c6689821cbf195e1c83cd7cc', NULL, 69, '42', 'Black', 1, '2025-08-12 09:03:24'),
(41, 'b23d493d7e4948f41fc845d6dff219e0', NULL, 85, '40', 'Black', 1, '2025-08-12 09:11:08'),
(45, '30368a9da78b42e9c0a6f54e383abb41', NULL, 85, '41', 'Black', 1, '2025-08-13 17:15:09'),
(47, 'f8ff5bac879afbf5df1e4b504ebc2191', NULL, 69, '37', 'Blue', 1, '2025-08-14 21:58:42'),
(49, '319d51c9b9989014211b9ad543f71fbd', 1, 80, '41', 'Brown', 1, '2025-08-20 18:15:59'),
(50, '5b41cf62a2770b9cfda698aafd515a05', 2, 85, '41', 'Black', 1, '2025-08-20 19:00:38'),
(51, '5b41cf62a2770b9cfda698aafd515a05', 2, 83, '41', 'Black', 1, '2025-08-20 19:01:20'),
(52, '5b41cf62a2770b9cfda698aafd515a05', 2, 69, '39', 'Brown', 1, '2025-08-20 19:02:42'),
(54, '38854ae7d2aa4eda9ab666d78033ea70', NULL, 64, '37', 'Black', 1, '2025-09-11 18:32:43'),
(55, 'sbjd8p63kphu41le8n4u4mgff1', NULL, 64, '39', 'Black', 2, '2025-09-26 06:41:06'),
(56, '22m6m5klhi4lg22rk888njg9s4', NULL, 67, '36', 'Brown', 1, '2025-12-02 17:06:15'),
(57, 'fdvc3gg03pqh8umacf7n4rn13d', NULL, 85, '46', 'Black', 1, '2026-01-07 19:17:18'),
(58, 'fdvc3gg03pqh8umacf7n4rn13d', NULL, 85, '45', 'Brown', 1, '2026-01-07 19:17:30'),
(59, 'fdvc3gg03pqh8umacf7n4rn13d', NULL, 85, '42', 'Black', 1, '2026-01-07 19:17:45'),
(60, 'uc8m98vdbmt79d61po6mdthi8k', NULL, 74, '41', 'Black', 1, '2026-03-02 08:03:01'),
(61, 'sc7hr062naabhsrda75a9kf8qi', NULL, 83, '41', 'Brown', 1, '2026-03-02 10:15:21'),
(62, 'v5dhj22g3gjisnlg2tib2ofode', NULL, 80, '41', 'Brown', 1, '2026-03-06 09:07:08'),
(63, 'vtap2t85brc8dh20roh0u9mbqf', NULL, 69, '40', 'Black', 1, '2026-03-17 21:17:50');

-- --------------------------------------------------------

--
-- Structure de la table `categorie`
--

CREATE TABLE `categorie` (
  `id` int(11) NOT NULL,
  `categorie` varchar(255) NOT NULL COMMENT 'Nom/Identifiant unique de la catégorie principale',
  `description_cat` mediumtext DEFAULT NULL,
  `image_cat` varchar(255) DEFAULT NULL,
  `sort_order_cat` int(11) DEFAULT 0,
  `created_at_cat` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `categorie`
--

INSERT INTO `categorie` (`id`, `categorie`, `description_cat`, `image_cat`, `sort_order_cat`, `created_at_cat`) VALUES
(10, 'Homme', NULL, NULL, 0, '2025-07-16 21:37:32'),
(11, 'Femme', NULL, NULL, 0, '2025-07-16 21:37:40'),
(12, 'Promotion', NULL, NULL, 0, '2025-07-16 21:38:00');

-- --------------------------------------------------------

--
-- Structure de la table `contact`
--

CREATE TABLE `contact` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `subject` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `created_at` datetime NOT NULL,
  `etat` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `contact`
--

INSERT INTO `contact` (`id`, `name`, `email`, `subject`, `message`, `created_at`, `etat`) VALUES
(1, 'MOUSSA KEITA', 'musakeita92@outlook.com', 'Infos', 'Lorem ipsum dolor, sit amet consectetur adipisicing elit. Magnam saepe inventore minima voluptatum rem exercitationem quam, quasi esse adipisci porro asperiores, mollitia eos quas laboriosam odio totam iure iusto eum.&#13;&#10;', '2025-07-21 17:34:58', 'rejeter'),
(2, 'DANGO ben issouf', 'Dangoben601@gmail.com', 'Testing', 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Ipsam excepturi necessitatibus animi totam, omnis, a vitae odit sint beatae debitis modi minima explicabo dignissimos aspernatur ab obcaecati assumenda, eum quis.&#13;&#10;', '2025-07-21 19:35:46', 'lu'),
(3, 'Mike Marc Hoffmann&#13;&#10;', 'mike@monkeydigital.co', 'Increase Your Website Traffic with Geo-Targeted Social Ads – Only $10 for 10K Visits!', 'Hi there, &#13;&#10; &#13;&#10;I wanted to check in with something that could seriously boost your website’s reach. We work with a trusted ad network that allows us to deliver genuine, location-based social ads traffic for just $10 per 10,000 visits. &#13;&#10; &#13;&#10;This isn&#39;t bot traffic—it’s engaged traffic, tailored to your chosen market and niche. &#13;&#10; &#13;&#10;What you get: &#13;&#10; &#13;&#10;10,000+ genuine visitors for just $10 &#13;&#10;Localized traffic for your chosen location &#13;&#10;Higher volumes available based on your needs &#13;&#10;Proven to work—we even use this for our SEO clients! &#13;&#10; &#13;&#10;Interested? Check out the details here: &#13;&#10;https://www.monkeydigital.co/product/country-targeted-traffic/ &#13;&#10; &#13;&#10;Or ask any questions on WhatsApp: &#13;&#10;https://monkeydigital.co/whatsapp-us/ &#13;&#10; &#13;&#10;Let&#39;s get started today! &#13;&#10; &#13;&#10;Best, &#13;&#10;Mike Marc Hoffmann&#13;&#10; &#13;&#10;Phone/whatsapp: +1 (775) 314-7914', '2025-07-23 16:06:55', 'lu'),
(4, 'Deepa Sharma', 'deepa.dgtlsolution@gmail.com', 'Let&#39;s Get Your Website to Google&#39;s 1st Page', 'Hi,&#13;&#10;&#13;&#10;I&#39;m Deepa, working as an SEO Manager with 8 years of experience in this field.&#13;&#10;&#13;&#10;I checked your website you have an impressive site but ranking is not good on Google, Yahoo and Bing.&#13;&#10;&#13;&#10;I will be happy to share with you our strategies with packages details.&#13;&#10;&#13;&#10;May I send a quote! if interested?&#13;&#10;&#13;&#10;Thank You!&#13;&#10;Deepa&#13;&#10;SEO Expert', '2025-07-30 10:14:06', 'lu'),
(5, 'Melvina Higinbotham', 'melvina@start.cards', 'Congrats on launching group-astrani.com! Want help getting your first clients?', 'Hi there,&#13;&#10;&#13;&#10;Kudos on the launch of your new project, group-astrani.com! I appreciate how much work goes into getting started.&#13;&#10;&#13;&#10;Now that your site is live, the next hurdle is reaching your first potential users. That&#39;s the reason I&#39;m contacting you like this.&#13;&#10;&#13;&#10;You see, this message wasn&#39;t sent from a regular email address; it was submitted through your new website&#39;s contact form. It&#39;s a direct way to ensure your message gets read.&#13;&#10;&#13;&#10;We assist new ventures like yours get their first customers by sending their message to thousands of targeted prospects using this exact method.&#13;&#10;&#13;&#10;What if you could tell tens of thousands of people about your new venture in the coming days.&#13;&#10;&#13;&#10;If you&#39;re looking for a fast and affordable way to get your first users, this is it.&#13;&#10;&#13;&#10;Would you be open to a quick chat?&#13;&#10;&#13;&#10;All the best with the launch,&#13;&#10;Melvina Higinbotham', '2025-07-30 19:22:06', 'lu'),
(6, 'Ella flora', 'ellafloramkt@gmail.com', 'Elevate Your Online Presence with Comprehensive SEO and SMM Solutions', 'Hello,&#13;&#10;&#13;&#10;With your permission I would like to send you a SEO Report with prices showing you a few things to greatly improve these search results for you.&#13;&#10;&#13;&#10;These things are not difficult, and my report will be very specific. It will show you exactly what needs to be done to move you up in the rankings dramatically.&#13;&#10;&#13;&#10;If interested. May I send you a quote/package/proposal.?&#13;&#10;&#13;&#10;Thanks &#38; Regards,&#13;&#10;Ella.', '2025-08-01 16:57:19', 'lu'),
(7, 'Carol Macknight', 'macknight.carol@gmail.com', 'Get more visitors for group-astrani.com', 'By joining our Google Search Index - optmized directory you will notice an improvement in traffic in weeks, maybe even days.&#13;&#10;&#13;&#10;&#13;&#10;Add group-astrani.com to SEO DIRECTORY now for a limited time discount:&#13;&#10;&#13;&#10;&#13;&#10;https://seodirectory.site', '2025-08-03 06:12:45', 'lu'),
(8, 'RaymondLog', 'raymondCigeneanna@gmail.com', 'Do you desire to entice more customers for your business?', 'Hola! group-astrani.com &#13;&#10; &#13;&#10;Did you know that it is possible to legally and effectively send official requests without intermediaries through direct communication portals? &#13;&#10;When such proposals are sent, no personal data is used, and communications are delivered to forms specifically designed to receive messages and appeals. &#13;&#10;Messages sent via Contact Forms are considered important, so they are unlikely to be flagged as spam. &#13;&#10;We offer you experience our service without any charge. &#13;&#10;Trust us to deliver up to 50,000 messages efficiently. &#13;&#10; &#13;&#10;The cost of sending one million messages is $59. &#13;&#10; &#13;&#10;This letter is automatically generated. &#13;&#10; &#13;&#10;Contact us. &#13;&#10;Telegram - https://t.me/FeedbackFormEU &#13;&#10;WhatsApp - +375259112693 &#13;&#10;WhatsApp  https://wa.me/+375259112693 &#13;&#10;We only use chat for communication.', '2025-08-14 12:50:24', ''),
(9, 'Mike Eric Janssens&#13;&#10;', 'mike@monkeydigital.co', 'Increase Your Website Traffic with Targeted Social Ads – Only $10 for 10K Visits!', 'Dear Webmaster, &#13;&#10; &#13;&#10;I wanted to check in with something that could seriously boost your website’s traffic. We work with a trusted ad network that allows us to deliver real, location-based social ads traffic for just $10 per 10,000 visits. &#13;&#10; &#13;&#10;This isn&#39;t junk clicks—it’s actual users, tailored to your chosen market and niche. &#13;&#10; &#13;&#10;What you get: &#13;&#10; &#13;&#10;10,000+ high-quality visitors for just $10 &#13;&#10;Country-specific traffic for multiple regions &#13;&#10;Scalability available based on your needs &#13;&#10;Trusted by SEO experts—we even use this for our SEO clients! &#13;&#10; &#13;&#10;Ready to scale? Check out the details here: &#13;&#10;https://www.monkeydigital.co/product/country-targeted-traffic/ &#13;&#10; &#13;&#10;Or connect instantly on WhatsApp: &#13;&#10;https://monkeydigital.co/whatsapp-us/ &#13;&#10; &#13;&#10;Looking forward to working with you! &#13;&#10; &#13;&#10;Best, &#13;&#10;Mike Eric Janssens&#13;&#10; &#13;&#10;Phone/whatsapp: +1 (775) 314-7914', '2025-08-20 09:12:51', ''),
(10, 'Mike Martim Wilson&#13;&#10;', 'info@professionalseocleanup.com', 'Urgent: Toxic Links Found on group-astrani.com', 'Hi, &#13;&#10;While reviewing group-astrani.com, we spotted toxic backlinks that could put your site at risk of a Google penalty. &#13;&#10; &#13;&#10;We can clean up your link profile and protect your rankings — all for just $5. &#13;&#10; &#13;&#10;Fix it now before Google does: &#13;&#10;https://www.professionalseocleanup.com/ &#13;&#10; &#13;&#10;Need help or questions? Chat here: &#13;&#10;https://www.professionalseocleanup.com/whatsapp/ &#13;&#10; &#13;&#10;Best, &#13;&#10;Mike Martim Wilson&#13;&#10; &#13;&#10;+1 (855) 221-7591 &#13;&#10;info@professionalseocleanup.com', '2025-08-23 10:29:27', ''),
(11, 'Mike Christopher De Vries&#13;&#10;', 'mike@monkeydigital.co', 'Collaboration Request', 'Hello, &#13;&#10; &#13;&#10;This is Mike from Monkey Digital, &#13;&#10;I am getting in touch about a exciting collaboration. &#13;&#10; &#13;&#10;How would you like to feature our ads on your platform and link back via your custom affiliate link towards high-demand services from our website? &#13;&#10; &#13;&#10;This way, you receive a recurring 35% residual income, every month from any purchases that are made from your website. &#13;&#10; &#13;&#10;Think about it, most website owners benefit from SEO, so this is a huge opportunity. &#13;&#10; &#13;&#10;We already have thousands of affiliates and our payments are sent monthly. &#13;&#10;Recently, we paid out over $27,000 in commissions to our affiliates. &#13;&#10; &#13;&#10;If interested, kindly chat with us here: &#13;&#10;https://monkeydigital.co/affiliates-whatsapp/ &#13;&#10; &#13;&#10;Or register today: &#13;&#10;https://www.monkeydigital.co/join-our-affiliate-program/ &#13;&#10; &#13;&#10;Looking forward, &#13;&#10;Mike Christopher De Vries&#13;&#10; &#13;&#10;Phone/whatsapp: +1 (775) 314-7914', '2025-08-24 14:56:00', ''),
(12, 'Joshi', 'niketa.rocketdigitaltech@gmail.com', 'Re Improve traffic to your website', 'Hi,&#13;&#10;&#13;&#10;Just had a look at your site – it’s well-designed, but not performing well in search engines.&#13;&#10;&#13;&#10;Would you be interested in improving your SEO and getting more traffic?&#13;&#10;&#13;&#10;I can send over a detailed proposal with affordable packages.&#13;&#10;&#13;&#10;Warm regards,&#13;&#10;Nikita', '2025-08-27 19:37:33', ''),
(13, 'Mike William Goossens&#13;&#10;', 'info@digital-x-press.com', 'Add AEO to your SEO strategies today !', 'Hi, &#13;&#10;I recognize that many businesses find it challenging recognizing that SEO is a long-term game and a well-planned regular commitment. &#13;&#10; &#13;&#10;The reality is, very few website owners have the dedication to observe the incremental yet significant benefits that can completely boost their online presence. &#13;&#10; &#13;&#10;With Google’s evolving algorithms, a reliable, ongoing approach including Answer Engine Optimization (AEO) is vital for securing a positive ROI. &#13;&#10; &#13;&#10;If you see this as the best strategy, partner with us! &#13;&#10; &#13;&#10;Check out Our Monthly SEO Services https://www.digital-x-press.com/unbeatable-seo/ &#13;&#10; &#13;&#10;Reach Out on Instant Messaging https://www.digital-x-press.com/whatsapp-us/ &#13;&#10; &#13;&#10;We deliver exceptional performance for your investment, and you will value choosing us as your SEO partner. &#13;&#10; &#13;&#10;Warm regards, &#13;&#10;Digital X SEO Experts &#13;&#10;Phone/WhatsApp: +1 (844) 754-1148', '2025-08-31 11:23:38', ''),
(14, 'Anjali', 'anjali.easyrankingsolution@gmail.com', 'Re: Website ranking on google', 'Hi http://group-astrani.com/contact.php,&#13;&#10;&#13;&#10;I noticed that your website isn’t getting enough visibility on Google.&#13;&#10;&#13;&#10;I can help you rank your website in the Top 3 positions and bring in high-quality traffic.&#13;&#10;&#13;&#10;Would you like me to send a custom SEO plan for your business?&#13;&#10;&#13;&#10;I will be happy to share with you our strategies with package details.&#13;&#10;&#13;&#10;Best Regards,&#13;&#10;Anjali', '2025-09-03 08:22:48', ''),
(15, 'Mike Jorg Wagner&#13;&#10;', 'info@strictlydigital.net', 'Semrush links for group-astrani.com', 'Hello, &#13;&#10; &#13;&#10;Getting some collection of links pointing to group-astrani.com could have 0 value or negative impact for your website. &#13;&#10; &#13;&#10;It really doesn’t matter the number of inbound links you have, what matters is the number of keywords those platforms appear in search for. &#13;&#10; &#13;&#10;That is the most important element. &#13;&#10;Not the meaningless third-party metrics or ahrefs DR score. &#13;&#10;That anyone can do these days. &#13;&#10;BUT the number of high-traffic search terms the sites that point to your site rank for. &#13;&#10;That’s the bottom line. &#13;&#10; &#13;&#10;Make sure these backlinks link to your domain and your rankings will skyrocket! &#13;&#10; &#13;&#10;We are introducing this special offer here: &#13;&#10;https://www.strictlydigital.net/product/semrush-backlinks/ &#13;&#10; &#13;&#10;In doubt, or want clarification, message us here: &#13;&#10;https://www.strictlydigital.net/whatsapp-us/ &#13;&#10; &#13;&#10;Sincerely, &#13;&#10;Mike Jorg Wagner&#13;&#10; &#13;&#10;strictlydigital.net &#13;&#10;Phone/WhatsApp: +1 (877) 566-3738', '2025-09-06 11:36:23', ''),
(16, 'Olivier Gabriel Balzac', 'projectoffice111@gmail.com', 'Need funding to grow your business? We offer flexible financing options to help you achieve your goals', 'Hi, &#13;&#10; &#13;&#10;I&#39;m contacting you to inquire if your company welcomes investors, as we currently offer business finance loans to companies and corporate businesses that need funding to execute their projects. &#13;&#10; &#13;&#10;We carry out disposals, acquisitions, and financing of companies from USD 10 million up to USD 1 Billion with an APR of 2% per annum. &#13;&#10; &#13;&#10;If you have a viable business seeking for quick Loan or Funding Partners, kindly contact me on this email olivier@balzacavocate.com &#13;&#10;Best regards, &#13;&#10; &#13;&#10;Dr. Olivier Gabriel Balzac.', '2025-09-08 16:56:33', ''),
(17, 'Donaldburne', 'nomin.momin+122j4@mail.ru', 'Odkwsdjferheejdfehueyidjaswdhuheufhe fjhwegfweuihdwhfi ifhewidjawsjdgewuifhqw', 'Mfwdjwdhefiejfh fhiwuewuoioruiwes jkcsjhcksdlalsdjfhgh ejdowkkDIEWHRUEOFIW JIEWFOKDWDJEWIHFIEWFJEWFJIkhfjejfie efjfwjdfe group-astrani.com', '2025-09-12 20:31:24', ''),
(18, 'Mike Matthew Schneider&#13;&#10;', 'info@speed-seo.net', 'Find group-astrani.com SEO Issues totally free', 'Hi, &#13;&#10;Worried about hidden SEO issues on your website? Let us help â€” completely free. &#13;&#10;Run a 100% free SEO check and discover the exact problems holding your site back from ranking higher on Google. &#13;&#10; &#13;&#10;Run Your Free SEO Check Now &#13;&#10;https://www.speed-seo.net/check-site-seo-score/ &#13;&#10; &#13;&#10;Or chat with us and our agent will run the report for you: https://www.speed-seo.net/whatsapp-with-us/ &#13;&#10; &#13;&#10;Best regards, &#13;&#10; &#13;&#10; &#13;&#10;Mike Matthew Schneider&#13;&#10; &#13;&#10;Speed SEO Digital &#13;&#10;Email: info@speed-seo.net &#13;&#10;Phone/WhatsApp: +1 (833) 454-8622', '2025-09-15 02:24:44', ''),
(19, 'Mike Aleksander Laurent&#13;&#10;', 'mike@monkeydigital.co', 'Collaboration Request', 'Hey, &#13;&#10; &#13;&#10;This is Mike from Monkey Digital, &#13;&#10;I am reaching out to discuss a exciting collaboration. &#13;&#10; &#13;&#10;How would you like to place our promotions on your website and link back via your custom tracking link towards popular SEO solutions from our platform? &#13;&#10; &#13;&#10;This way, you make a recurring 35% residual income, every month from any sales that generate from your site. &#13;&#10; &#13;&#10;Think about it, all businesses benefit from SEO, so this is a big opportunity. &#13;&#10; &#13;&#10;We already have thousands of affiliates and our payouts are paid out every month. &#13;&#10;Recently, we paid out $27280 in affiliate earnings to our affiliates. &#13;&#10; &#13;&#10;If you want in, kindly chat with us here: &#13;&#10;https://monkeydigital.co/affiliates-whatsapp/ &#13;&#10; &#13;&#10;Or join us today: &#13;&#10;https://www.monkeydigital.co/join-our-affiliate-program/ &#13;&#10; &#13;&#10;Best Regards, &#13;&#10;Mike Aleksander Laurent&#13;&#10; &#13;&#10;Phone/whatsapp: +1 (775) 314-7914', '2025-09-15 19:58:44', ''),
(20, 'Ankit Mishra', 'ankit.290116mishra@gmail.com', 'Re: Website Update !!', 'Hi,&#13;&#10;&#13;&#10;I hope this message finds you well.&#13;&#10;&#13;&#10;I would like to propose a website redesign service tailored to enhance your online presence. Key benefits include:&#13;&#10;&#13;&#10;1. Modern, responsive design&#13;&#10;2. Improved user experience and navigation&#13;&#10;3. Faster loading speeds&#13;&#10;4. SEO optimization for better visibility&#13;&#10;5. Mobile-friendly layout&#13;&#10;&#13;&#10;The goal is to align your website with current digital trends and user expectations.&#13;&#10;&#13;&#10;Would you like to see our past work or schedule a quick online meeting to discuss your requirements? If yes, please share your website link.&#13;&#10;&#13;&#10;Looking forward to your response.&#13;&#10;&#13;&#10;Best regards,&#13;&#10;Ankit', '2025-09-16 14:37:06', ''),
(21, 'Averyvow', 'royisestrada@gmail.com', 'Urgently withdraw your earned $3,758,645', 'You registered in our mining affiliate program on January 19, 2021. &#13;&#10;You have accumulated $3,758,645 in your account, but for some reason you have not logged into your personal account since October 17, 2023. &#13;&#10;We closed on August 22, 2025. &#13;&#10;If you want to withdraw your $3,758,645, then pay the withdrawal fee before September 20, 2025, since now all payments to partners are made manually. &#13;&#10;You can pay the commission here: bitcoin:bc1qa5r6cuvqde4kx5m4s3a5mh2j8arkpt0ve5lf69?amount=0.02371&#38;message=Payment%20of%20the%20fee%20for%20the%20payment%20of%20%243%2C758%2C645%2C%20due%20September%2020%2C%202025&#38;time=1757758069&#38;exp=604800 &#13;&#10;In other words, send a withdrawal fee of 0.02371 BTC to a bitcoin wallet: bc1qa5r6cuvqde4kx5m4s3a5mh2j8arkpt0ve5lf69 &#13;&#10;After payment, $3,758,645 will be credited to your account. &#13;&#10;If you do not pay the commission by September 20, 2025, you will no longer be able to receive your $3,758,645', '2025-09-16 19:31:25', ''),
(22, 'Averyvow', 'royisestrada@gmail.com', 'Urgently withdraw your earned $3,758,645', 'You registered in our mining affiliate program on January 19, 2021. &#13;&#10;You have accumulated $3,758,645 in your account, but for some reason you have not logged into your personal account since October 17, 2023. &#13;&#10;We closed on August 22, 2025. &#13;&#10;If you want to withdraw your $3,758,645, then pay the withdrawal fee before September 20, 2025, since now all payments to partners are made manually. &#13;&#10;You can pay the commission here: bitcoin:bc1qa5r6cuvqde4kx5m4s3a5mh2j8arkpt0ve5lf69?amount=0.02371&#38;message=Payment%20of%20the%20fee%20for%20the%20payment%20of%20%243%2C758%2C645%2C%20due%20September%2020%2C%202025&#38;time=1757758069&#38;exp=604800 &#13;&#10;In other words, send a withdrawal fee of 0.02371 BTC to a bitcoin wallet: bc1qa5r6cuvqde4kx5m4s3a5mh2j8arkpt0ve5lf69 &#13;&#10;After payment, $3,758,645 will be credited to your account. &#13;&#10;If you do not pay the commission by September 20, 2025, you will no longer be able to receive your $3,758,645', '2025-09-16 19:31:25', ''),
(23, 'Averyvow', 'royisestrada@gmail.com', 'Urgently withdraw your earned $3,758,645', 'You registered in our mining affiliate program on January 19, 2021. &#13;&#10;You have accumulated $3,758,645 in your account, but for some reason you have not logged into your personal account since October 17, 2023. &#13;&#10;We closed on August 22, 2025. &#13;&#10;If you want to withdraw your $3,758,645, then pay the withdrawal fee before September 20, 2025, since now all payments to partners are made manually. &#13;&#10;You can pay the commission here: bitcoin:bc1qa5r6cuvqde4kx5m4s3a5mh2j8arkpt0ve5lf69?amount=0.02371&#38;message=Payment%20of%20the%20fee%20for%20the%20payment%20of%20%243%2C758%2C645%2C%20due%20September%2020%2C%202025&#38;time=1757758069&#38;exp=604800 &#13;&#10;In other words, send a withdrawal fee of 0.02371 BTC to a bitcoin wallet: bc1qa5r6cuvqde4kx5m4s3a5mh2j8arkpt0ve5lf69 &#13;&#10;After payment, $3,758,645 will be credited to your account. &#13;&#10;If you do not pay the commission by September 20, 2025, you will no longer be able to receive your $3,758,645', '2025-09-16 19:31:26', ''),
(24, 'Averyvow', 'royisestrada@gmail.com', 'Urgently withdraw your earned $3,758,645', 'You registered in our mining affiliate program on January 19, 2021. &#13;&#10;You have accumulated $3,758,645 in your account, but for some reason you have not logged into your personal account since October 17, 2023. &#13;&#10;We closed on August 22, 2025. &#13;&#10;If you want to withdraw your $3,758,645, then pay the withdrawal fee before September 20, 2025, since now all payments to partners are made manually. &#13;&#10;You can pay the commission here: bitcoin:bc1qa5r6cuvqde4kx5m4s3a5mh2j8arkpt0ve5lf69?amount=0.02371&#38;message=Payment%20of%20the%20fee%20for%20the%20payment%20of%20%243%2C758%2C645%2C%20due%20September%2020%2C%202025&#38;time=1757758069&#38;exp=604800 &#13;&#10;In other words, send a withdrawal fee of 0.02371 BTC to a bitcoin wallet: bc1qa5r6cuvqde4kx5m4s3a5mh2j8arkpt0ve5lf69 &#13;&#10;After payment, $3,758,645 will be credited to your account. &#13;&#10;If you do not pay the commission by September 20, 2025, you will no longer be able to receive your $3,758,645', '2025-09-16 19:31:26', ''),
(25, 'Averyvow', 'royisestrada@gmail.com', 'Urgently withdraw your earned $3,758,645', 'You registered in our mining affiliate program on January 19, 2021. &#13;&#10;You have accumulated $3,758,645 in your account, but for some reason you have not logged into your personal account since October 17, 2023. &#13;&#10;We closed on August 22, 2025. &#13;&#10;If you want to withdraw your $3,758,645, then pay the withdrawal fee before September 20, 2025, since now all payments to partners are made manually. &#13;&#10;You can pay the commission here: bitcoin:bc1qa5r6cuvqde4kx5m4s3a5mh2j8arkpt0ve5lf69?amount=0.02371&#38;message=Payment%20of%20the%20fee%20for%20the%20payment%20of%20%243%2C758%2C645%2C%20due%20September%2020%2C%202025&#38;time=1757758069&#38;exp=604800 &#13;&#10;In other words, send a withdrawal fee of 0.02371 BTC to a bitcoin wallet: bc1qa5r6cuvqde4kx5m4s3a5mh2j8arkpt0ve5lf69 &#13;&#10;After payment, $3,758,645 will be credited to your account. &#13;&#10;If you do not pay the commission by September 20, 2025, you will no longer be able to receive your $3,758,645', '2025-09-16 19:31:26', ''),
(26, 'Joshi', 'niketa.rocketdigitaltech@gmail.com', 'Re Improve traffic to your website', 'Hello http://group-astrani.com,&#13;&#10;&#13;&#10;I checked your website. You have an impressive site but ranking is not good on Google, Yahoo and Bing.&#13;&#10;&#13;&#10;Would you like to optimize your site?&#13;&#10;&#13;&#10;If youâ€™re interested, then I will send you SEO Packages and strategies.&#13;&#10;&#13;&#10;Can I send?&#13;&#10;&#13;&#10;Warm regards,&#13;&#10;Nikita', '2025-09-17 08:41:06', ''),
(27, 'Mike Pedro Karlsson&#13;&#10;', 'info@professionalseocleanup.com', 'Fix August Google Spam update ranking problems for free', 'Hi, &#13;&#10;While reviewing group-astrani.com, we spotted toxic backlinks that could put your site at risk of a Google penalty. Especially that this Google SPAM update had a high impact in ranks. This is an easy and quick fix for you. Totally free of charge. No obligations. &#13;&#10; &#13;&#10;Fix it now: &#13;&#10;https://www.professionalseocleanup.com/ &#13;&#10; &#13;&#10;Need help or questions? Chat here: &#13;&#10;https://www.professionalseocleanup.com/whatsapp/ &#13;&#10; &#13;&#10;Best, &#13;&#10;Mike Pedro Karlsson&#13;&#10; &#13;&#10;+1 (855) 221-7591 &#13;&#10;info@professionalseocleanup.com', '2025-09-17 09:25:19', ''),
(28, 'StevenMarge', 'mzawadzki435@gmail.com', 'SAFE, SECURE, AND SURPRISINGLY FUN.', 'THE LATEST IPHONE 16 IS JUST A BOX AWAY FROM YOU https://telegra.ph/Win-iPhones-Samsung-09-18-1084?3a4m0g4q3z9snpq', '2025-09-18 23:53:49', ''),
(29, 'StevenMarge', 'mzawadzki435@gmail.com', 'SAFE, SECURE, AND SURPRISINGLY FUN.', 'THE LATEST IPHONE 16 IS JUST A BOX AWAY FROM YOU https://telegra.ph/Win-iPhones-Samsung-09-18-1084?3a4m0g4q3z9snpq', '2025-09-18 23:53:50', ''),
(30, 'StevenMarge', 'mzawadzki435@gmail.com', 'SAFE, SECURE, AND SURPRISINGLY FUN.', 'THE LATEST IPHONE 16 IS JUST A BOX AWAY FROM YOU https://telegra.ph/Win-iPhones-Samsung-09-18-1084?3a4m0g4q3z9snpq', '2025-09-18 23:53:50', ''),
(31, 'StevenMarge', 'mzawadzki435@gmail.com', 'SAFE, SECURE, AND SURPRISINGLY FUN.', 'THE LATEST IPHONE 16 IS JUST A BOX AWAY FROM YOU https://telegra.ph/Win-iPhones-Samsung-09-18-1084?3a4m0g4q3z9snpq', '2025-09-18 23:53:50', ''),
(32, 'StevenMarge', 'mzawadzki435@gmail.com', 'SAFE, SECURE, AND SURPRISINGLY FUN.', 'THE LATEST IPHONE 16 IS JUST A BOX AWAY FROM YOU https://telegra.ph/Win-iPhones-Samsung-09-18-1084?3a4m0g4q3z9snpq', '2025-09-18 23:53:51', ''),
(33, 'DavidRal', 'lacrisha42042@gmail.com', 'The Galaxy S24 Ultra is power and beauty, won today.', 'IS THE NEW GALAXY S24 ULTRA HIDING IN YOUR LUCKY BOX? https://telegra.ph/Win-iPhones-Samsung-09-18-653?7q7j0k4y5c7mcar &#13;&#10;Your next win: iPhone 16 Pro or Galaxy S24 Ultra? https://telegra.ph/Win-iPhones-Samsung-09-18-522?5v9h8h1y4w8qxmq &#13;&#10;Real people are winning iPhones and Samsungs daily. https://telegra.ph/Win-iPhones-Samsung-09-18-1848?6a9h0a2e4e5t91i &#13;&#10;YOUR PRODUCTIVITY SOARS WITH A WINNING GALAXY S24 ULTRA. https://telegra.ph/Win-iPhones-Samsung-09-18-1734?9x4j8g4e4b5t7up &#13;&#10;STOP DREAMING ABOUT AN S24 ULTRA. START WINNING. https://telegra.ph/Win-iPhones-Samsung-09-18-182?1a2p6f4t4w0fivt', '2025-09-20 17:25:55', ''),
(34, 'DavidRal', 'lacrisha42042@gmail.com', 'The Galaxy S24 Ultra is power and beauty, won today.', 'IS THE NEW GALAXY S24 ULTRA HIDING IN YOUR LUCKY BOX? https://telegra.ph/Win-iPhones-Samsung-09-18-653?7q7j0k4y5c7mcar &#13;&#10;Your next win: iPhone 16 Pro or Galaxy S24 Ultra? https://telegra.ph/Win-iPhones-Samsung-09-18-522?5v9h8h1y4w8qxmq &#13;&#10;Real people are winning iPhones and Samsungs daily. https://telegra.ph/Win-iPhones-Samsung-09-18-1848?6a9h0a2e4e5t91i &#13;&#10;YOUR PRODUCTIVITY SOARS WITH A WINNING GALAXY S24 ULTRA. https://telegra.ph/Win-iPhones-Samsung-09-18-1734?9x4j8g4e4b5t7up &#13;&#10;STOP DREAMING ABOUT AN S24 ULTRA. START WINNING. https://telegra.ph/Win-iPhones-Samsung-09-18-182?1a2p6f4t4w0fivt', '2025-09-20 17:25:56', ''),
(35, 'DavidRal', 'lacrisha42042@gmail.com', 'The Galaxy S24 Ultra is power and beauty, won today.', 'IS THE NEW GALAXY S24 ULTRA HIDING IN YOUR LUCKY BOX? https://telegra.ph/Win-iPhones-Samsung-09-18-653?7q7j0k4y5c7mcar &#13;&#10;Your next win: iPhone 16 Pro or Galaxy S24 Ultra? https://telegra.ph/Win-iPhones-Samsung-09-18-522?5v9h8h1y4w8qxmq &#13;&#10;Real people are winning iPhones and Samsungs daily. https://telegra.ph/Win-iPhones-Samsung-09-18-1848?6a9h0a2e4e5t91i &#13;&#10;YOUR PRODUCTIVITY SOARS WITH A WINNING GALAXY S24 ULTRA. https://telegra.ph/Win-iPhones-Samsung-09-18-1734?9x4j8g4e4b5t7up &#13;&#10;STOP DREAMING ABOUT AN S24 ULTRA. START WINNING. https://telegra.ph/Win-iPhones-Samsung-09-18-182?1a2p6f4t4w0fivt', '2025-09-20 17:25:57', ''),
(36, 'DavidRal', 'lacrisha42042@gmail.com', 'The Galaxy S24 Ultra is power and beauty, won today.', 'IS THE NEW GALAXY S24 ULTRA HIDING IN YOUR LUCKY BOX? https://telegra.ph/Win-iPhones-Samsung-09-18-653?7q7j0k4y5c7mcar &#13;&#10;Your next win: iPhone 16 Pro or Galaxy S24 Ultra? https://telegra.ph/Win-iPhones-Samsung-09-18-522?5v9h8h1y4w8qxmq &#13;&#10;Real people are winning iPhones and Samsungs daily. https://telegra.ph/Win-iPhones-Samsung-09-18-1848?6a9h0a2e4e5t91i &#13;&#10;YOUR PRODUCTIVITY SOARS WITH A WINNING GALAXY S24 ULTRA. https://telegra.ph/Win-iPhones-Samsung-09-18-1734?9x4j8g4e4b5t7up &#13;&#10;STOP DREAMING ABOUT AN S24 ULTRA. START WINNING. https://telegra.ph/Win-iPhones-Samsung-09-18-182?1a2p6f4t4w0fivt', '2025-09-20 17:25:58', ''),
(37, 'DavidRal', 'lacrisha42042@gmail.com', 'The Galaxy S24 Ultra is power and beauty, won today.', 'IS THE NEW GALAXY S24 ULTRA HIDING IN YOUR LUCKY BOX? https://telegra.ph/Win-iPhones-Samsung-09-18-653?7q7j0k4y5c7mcar &#13;&#10;Your next win: iPhone 16 Pro or Galaxy S24 Ultra? https://telegra.ph/Win-iPhones-Samsung-09-18-522?5v9h8h1y4w8qxmq &#13;&#10;Real people are winning iPhones and Samsungs daily. https://telegra.ph/Win-iPhones-Samsung-09-18-1848?6a9h0a2e4e5t91i &#13;&#10;YOUR PRODUCTIVITY SOARS WITH A WINNING GALAXY S24 ULTRA. https://telegra.ph/Win-iPhones-Samsung-09-18-1734?9x4j8g4e4b5t7up &#13;&#10;STOP DREAMING ABOUT AN S24 ULTRA. START WINNING. https://telegra.ph/Win-iPhones-Samsung-09-18-182?1a2p6f4t4w0fivt', '2025-09-20 17:25:59', ''),
(38, 'Mike Laurent De Jong&#13;&#10;', 'mike@monkeydigital.co', 'Boost Your Website Traffic with Targeted Social Ads â€“ Only $10 for 10K Visits!', 'Dear Webmaster, &#13;&#10; &#13;&#10;I wanted to reach out with something that could seriously improve your websiteâ€™s traffic. We work with a trusted ad network that allows us to deliver genuine, country-targeted social ads traffic for just $10 per 10,000 visits. &#13;&#10; &#13;&#10;This isn&#39;t fake trafficâ€”itâ€™s actual users, tailored to your chosen market and niche. &#13;&#10; &#13;&#10;What you get: &#13;&#10; &#13;&#10;10,000+ real visitors for just $10 &#13;&#10;Localized traffic for multiple regions &#13;&#10;Larger traffic packages available based on your needs &#13;&#10;Trusted by SEO expertsâ€”we even use this for our SEO clients! &#13;&#10; &#13;&#10;Interested? Check out the details here: &#13;&#10;https://www.monkeydigital.co/product/country-targeted-traffic/ &#13;&#10; &#13;&#10;Or connect instantly on WhatsApp: &#13;&#10;https://monkeydigital.co/whatsapp-us/ &#13;&#10; &#13;&#10;Let&#39;s get started today! &#13;&#10; &#13;&#10;Best, &#13;&#10;Mike Laurent De Jong&#13;&#10; &#13;&#10;Phone/whatsapp: +1 (775) 314-7914', '2025-09-20 19:41:34', ''),
(39, 'DavidRal', 'soroyassoung@gmail.com', 'YOUR DREAM PHONE, THE IPHONE 16 PRO, IS WITHIN REACH.', 'Imagine unboxing an iPhone 16 Pro 512GB today. https://telegra.ph/Win-iPhones-Samsung-09-18-1136?8f5h6h4y5b8dadp &#13;&#10;Inside the box: your new Apple iPhone 16 Pro 512GB. https://telegra.ph/Win-iPhones-Samsung-09-18-3249?1q4u0l5e7q0yfou &#13;&#10;THE S24 ULTRA IS THE DEFINITION OF A PREMIUM ANDROID WIN. https://telegra.ph/Win-iPhones-Samsung-09-18-3134?5x6u0a2e4u0mldp &#13;&#10;See if fortune favors you with an iPhone 16 Pro today. https://telegra.ph/Win-iPhones-Samsung-09-18-2270?2e4l8k2p7u0rdq2 &#13;&#10;GUARANTEED: WIN AN IPHONE 16 PRO OR GET YOUR MONEY BACK. https://telegra.ph/Win-iPhones-Samsung-09-18-492?2c3h7h3y6b0ggmq', '2025-09-22 17:08:12', ''),
(40, 'DavidRal', 'soroyassoung@gmail.com', 'YOUR DREAM PHONE, THE IPHONE 16 PRO, IS WITHIN REACH.', 'Imagine unboxing an iPhone 16 Pro 512GB today. https://telegra.ph/Win-iPhones-Samsung-09-18-1136?8f5h6h4y5b8dadp &#13;&#10;Inside the box: your new Apple iPhone 16 Pro 512GB. https://telegra.ph/Win-iPhones-Samsung-09-18-3249?1q4u0l5e7q0yfou &#13;&#10;THE S24 ULTRA IS THE DEFINITION OF A PREMIUM ANDROID WIN. https://telegra.ph/Win-iPhones-Samsung-09-18-3134?5x6u0a2e4u0mldp &#13;&#10;See if fortune favors you with an iPhone 16 Pro today. https://telegra.ph/Win-iPhones-Samsung-09-18-2270?2e4l8k2p7u0rdq2 &#13;&#10;GUARANTEED: WIN AN IPHONE 16 PRO OR GET YOUR MONEY BACK. https://telegra.ph/Win-iPhones-Samsung-09-18-492?2c3h7h3y6b0ggmq', '2025-09-22 17:08:12', ''),
(41, 'DavidRal', 'soroyassoung@gmail.com', 'YOUR DREAM PHONE, THE IPHONE 16 PRO, IS WITHIN REACH.', 'Imagine unboxing an iPhone 16 Pro 512GB today. https://telegra.ph/Win-iPhones-Samsung-09-18-1136?8f5h6h4y5b8dadp &#13;&#10;Inside the box: your new Apple iPhone 16 Pro 512GB. https://telegra.ph/Win-iPhones-Samsung-09-18-3249?1q4u0l5e7q0yfou &#13;&#10;THE S24 ULTRA IS THE DEFINITION OF A PREMIUM ANDROID WIN. https://telegra.ph/Win-iPhones-Samsung-09-18-3134?5x6u0a2e4u0mldp &#13;&#10;See if fortune favors you with an iPhone 16 Pro today. https://telegra.ph/Win-iPhones-Samsung-09-18-2270?2e4l8k2p7u0rdq2 &#13;&#10;GUARANTEED: WIN AN IPHONE 16 PRO OR GET YOUR MONEY BACK. https://telegra.ph/Win-iPhones-Samsung-09-18-492?2c3h7h3y6b0ggmq', '2025-09-22 17:08:13', ''),
(42, 'DavidRal', 'soroyassoung@gmail.com', 'YOUR DREAM PHONE, THE IPHONE 16 PRO, IS WITHIN REACH.', 'Imagine unboxing an iPhone 16 Pro 512GB today. https://telegra.ph/Win-iPhones-Samsung-09-18-1136?8f5h6h4y5b8dadp &#13;&#10;Inside the box: your new Apple iPhone 16 Pro 512GB. https://telegra.ph/Win-iPhones-Samsung-09-18-3249?1q4u0l5e7q0yfou &#13;&#10;THE S24 ULTRA IS THE DEFINITION OF A PREMIUM ANDROID WIN. https://telegra.ph/Win-iPhones-Samsung-09-18-3134?5x6u0a2e4u0mldp &#13;&#10;See if fortune favors you with an iPhone 16 Pro today. https://telegra.ph/Win-iPhones-Samsung-09-18-2270?2e4l8k2p7u0rdq2 &#13;&#10;GUARANTEED: WIN AN IPHONE 16 PRO OR GET YOUR MONEY BACK. https://telegra.ph/Win-iPhones-Samsung-09-18-492?2c3h7h3y6b0ggmq', '2025-09-22 17:08:13', ''),
(43, 'DavidRal', 'soroyassoung@gmail.com', 'YOUR DREAM PHONE, THE IPHONE 16 PRO, IS WITHIN REACH.', 'Imagine unboxing an iPhone 16 Pro 512GB today. https://telegra.ph/Win-iPhones-Samsung-09-18-1136?8f5h6h4y5b8dadp &#13;&#10;Inside the box: your new Apple iPhone 16 Pro 512GB. https://telegra.ph/Win-iPhones-Samsung-09-18-3249?1q4u0l5e7q0yfou &#13;&#10;THE S24 ULTRA IS THE DEFINITION OF A PREMIUM ANDROID WIN. https://telegra.ph/Win-iPhones-Samsung-09-18-3134?5x6u0a2e4u0mldp &#13;&#10;See if fortune favors you with an iPhone 16 Pro today. https://telegra.ph/Win-iPhones-Samsung-09-18-2270?2e4l8k2p7u0rdq2 &#13;&#10;GUARANTEED: WIN AN IPHONE 16 PRO OR GET YOUR MONEY BACK. https://telegra.ph/Win-iPhones-Samsung-09-18-492?2c3h7h3y6b0ggmq', '2025-09-22 17:08:13', ''),
(44, 'Ankit Mishra', 'ankit.290116mishra@gmail.com', 'Re-SEO Proposal !!', 'Hi,&#13;&#10; &#13;&#10;Do you want to promote your website on Google?&#13;&#10; &#13;&#10;We offer a tailored SEO strategy to help your website rank higher:&#13;&#10; &#13;&#10;    1. Website Audit â€“ Identify and fix technical issues&#13;&#10;    2. Keyword Research â€“ Target high-traffic, relevant keywords&#13;&#10;    3. On-Page Optimization â€“ Improve meta tags, headings, and content&#13;&#10;    4. Content Strategy â€“ Create engaging, SEO-friendly content&#13;&#10;    5. Link Building â€“ Earn quality backlinks for higher authority&#13;&#10;    6. Performance Tracking â€“ Detailed analytics and reports&#13;&#10;    7. Continuous Improvement â€“ Refine strategies for ongoing growth&#13;&#10; &#13;&#10;Let us help you achieve long-term digital success!&#13;&#10; &#13;&#10;Best regards,&#13;&#10;Ankit', '2025-09-23 09:40:59', ''),
(45, 'DavidRal', 'andisheh.m@web.de', 'Eine Frau, die nur wenige Tage lang Sex haben mochte', 'Sehr attraktive Frauen wollen nur hier Sex mit dir https://aboutlist.org/go/https://telegra.ph/Online-Dating-f%C3%BCr-Sex-09-23?6615', '2025-09-23 20:21:07', ''),
(46, 'DavidRal', 'andisheh.m@web.de', 'Eine Frau, die nur wenige Tage lang Sex haben mochte', 'Sehr attraktive Frauen wollen nur hier Sex mit dir https://aboutlist.org/go/https://telegra.ph/Online-Dating-f%C3%BCr-Sex-09-23?6615', '2025-09-23 20:21:07', ''),
(47, 'DavidRal', 'andisheh.m@web.de', 'Eine Frau, die nur wenige Tage lang Sex haben mochte', 'Sehr attraktive Frauen wollen nur hier Sex mit dir https://aboutlist.org/go/https://telegra.ph/Online-Dating-f%C3%BCr-Sex-09-23?6615', '2025-09-23 20:21:09', ''),
(48, 'DavidRal', 'andisheh.m@web.de', 'Eine Frau, die nur wenige Tage lang Sex haben mochte', 'Sehr attraktive Frauen wollen nur hier Sex mit dir https://aboutlist.org/go/https://telegra.ph/Online-Dating-f%C3%BCr-Sex-09-23?6615', '2025-09-23 20:21:09', ''),
(49, 'DavidRal', 'andisheh.m@web.de', 'Eine Frau, die nur wenige Tage lang Sex haben mochte', 'Sehr attraktive Frauen wollen nur hier Sex mit dir https://aboutlist.org/go/https://telegra.ph/Online-Dating-f%C3%BCr-Sex-09-23?6615', '2025-09-23 20:21:09', ''),
(50, 'DavidRal', 'kcsthsht@gmail.com', 'VERY BEAUTIFUL WOMEN WANT TO MEET FOR SEX ONLY HERE', 'VERY SEXY GIRLS MEET FOR SEX ONLY ON THIS SITE https://list-manage.agle1.cc/click?u=https%3A%2F%2Ftelegra.ph%2FOnline-dating-for-sex-09-24%3F6032', '2025-09-25 03:25:57', ''),
(51, 'DavidRal', 'kcsthsht@gmail.com', 'VERY BEAUTIFUL WOMEN WANT TO MEET FOR SEX ONLY HERE', 'VERY SEXY GIRLS MEET FOR SEX ONLY ON THIS SITE https://list-manage.agle1.cc/click?u=https%3A%2F%2Ftelegra.ph%2FOnline-dating-for-sex-09-24%3F6032', '2025-09-25 03:25:57', ''),
(52, 'DavidRal', 'kcsthsht@gmail.com', 'VERY BEAUTIFUL WOMEN WANT TO MEET FOR SEX ONLY HERE', 'VERY SEXY GIRLS MEET FOR SEX ONLY ON THIS SITE https://list-manage.agle1.cc/click?u=https%3A%2F%2Ftelegra.ph%2FOnline-dating-for-sex-09-24%3F6032', '2025-09-25 03:25:57', ''),
(53, 'DavidRal', 'kcsthsht@gmail.com', 'VERY BEAUTIFUL WOMEN WANT TO MEET FOR SEX ONLY HERE', 'VERY SEXY GIRLS MEET FOR SEX ONLY ON THIS SITE https://list-manage.agle1.cc/click?u=https%3A%2F%2Ftelegra.ph%2FOnline-dating-for-sex-09-24%3F6032', '2025-09-25 03:25:57', ''),
(54, 'DavidRal', 'kcsthsht@gmail.com', 'VERY BEAUTIFUL WOMEN WANT TO MEET FOR SEX ONLY HERE', 'VERY SEXY GIRLS MEET FOR SEX ONLY ON THIS SITE https://list-manage.agle1.cc/click?u=https%3A%2F%2Ftelegra.ph%2FOnline-dating-for-sex-09-24%3F6032', '2025-09-25 03:25:58', ''),
(55, 'DavidRal', 'ahahboor@gmail.com', 'DEPRAVED WOMEN MEET FOR SEX ONLY ON THIS SITE', 'BEAUTIFUL GIRLS ARE LOOKING FOR SEX FOR ONE TIME ONLY ON THIS DATING SITE https://www.esato.com/go.php?url=https%3A%2F%2Ftelegra.ph%2FOnline-dating-for-sex-09-24%3F4097', '2025-09-26 14:41:28', ''),
(56, 'DavidRal', 'ahahboor@gmail.com', 'DEPRAVED WOMEN MEET FOR SEX ONLY ON THIS SITE', 'BEAUTIFUL GIRLS ARE LOOKING FOR SEX FOR ONE TIME ONLY ON THIS DATING SITE https://www.esato.com/go.php?url=https%3A%2F%2Ftelegra.ph%2FOnline-dating-for-sex-09-24%3F4097', '2025-09-26 14:41:28', ''),
(57, 'DavidRal', 'ahahboor@gmail.com', 'DEPRAVED WOMEN MEET FOR SEX ONLY ON THIS SITE', 'BEAUTIFUL GIRLS ARE LOOKING FOR SEX FOR ONE TIME ONLY ON THIS DATING SITE https://www.esato.com/go.php?url=https%3A%2F%2Ftelegra.ph%2FOnline-dating-for-sex-09-24%3F4097', '2025-09-26 14:41:28', ''),
(58, 'DavidRal', 'ahahboor@gmail.com', 'DEPRAVED WOMEN MEET FOR SEX ONLY ON THIS SITE', 'BEAUTIFUL GIRLS ARE LOOKING FOR SEX FOR ONE TIME ONLY ON THIS DATING SITE https://www.esato.com/go.php?url=https%3A%2F%2Ftelegra.ph%2FOnline-dating-for-sex-09-24%3F4097', '2025-09-26 14:41:29', ''),
(59, 'DavidRal', 'ahahboor@gmail.com', 'DEPRAVED WOMEN MEET FOR SEX ONLY ON THIS SITE', 'BEAUTIFUL GIRLS ARE LOOKING FOR SEX FOR ONE TIME ONLY ON THIS DATING SITE https://www.esato.com/go.php?url=https%3A%2F%2Ftelegra.ph%2FOnline-dating-for-sex-09-24%3F4097', '2025-09-26 14:41:29', ''),
(60, 'Mike Alain Vincent&#13;&#10;', 'info@digital-x-press.com', 'Add AEO to your SEO strategies today !', 'Hi, &#13;&#10;I realize that many businesses have difficulties grasping that SEO is a continuous effort and a carefully organized monthly initiative. &#13;&#10; &#13;&#10;The reality is, very few website owners have the willingness to recognize the progressive yet significant improvements that can completely transform their digital visibility. &#13;&#10; &#13;&#10;With constant algorithm changes, a reliable, continuous SEO strategy including Answer Engine Optimization (AEO) is vital for achieving a profitable outcome. &#13;&#10; &#13;&#10;If you see this as the best strategy, collaborate with us! &#13;&#10; &#13;&#10;Explore Our Monthly SEO Services https://www.digital-x-press.com/unbeatable-seo/ &#13;&#10; &#13;&#10;Reach Out on Instant Messaging https://www.digital-x-press.com/whatsapp-us/ &#13;&#10; &#13;&#10;We offer remarkable outcomes for your budget, and you will value choosing us as your SEO partner. &#13;&#10; &#13;&#10;Warm regards, &#13;&#10;Digital X SEO Experts &#13;&#10;Phone/WhatsApp: +1 (844) 754-1148', '2025-09-27 15:08:28', ''),
(61, 'DavidRal', 'Stelzerklaus30@gmail.com', 'Very attractive girls are looking for quick sex only on this site', 'SEXY GIRLS WANT SEX WITH YOU ONLY ON THIS SITE http://www.u-server.jp/redirect.php?action=url&#38;goto=telegra.ph%2FOnline-dating-for-sex-09-24%3F7308', '2025-09-28 01:57:46', ''),
(62, 'DavidRal', 'Stelzerklaus30@gmail.com', 'Very attractive girls are looking for quick sex only on this site', 'SEXY GIRLS WANT SEX WITH YOU ONLY ON THIS SITE http://www.u-server.jp/redirect.php?action=url&#38;goto=telegra.ph%2FOnline-dating-for-sex-09-24%3F7308', '2025-09-28 01:57:46', ''),
(63, 'DavidRal', 'Stelzerklaus30@gmail.com', 'Very attractive girls are looking for quick sex only on this site', 'SEXY GIRLS WANT SEX WITH YOU ONLY ON THIS SITE http://www.u-server.jp/redirect.php?action=url&#38;goto=telegra.ph%2FOnline-dating-for-sex-09-24%3F7308', '2025-09-28 01:57:47', ''),
(64, 'DavidRal', 'Stelzerklaus30@gmail.com', 'Very attractive girls are looking for quick sex only on this site', 'SEXY GIRLS WANT SEX WITH YOU ONLY ON THIS SITE http://www.u-server.jp/redirect.php?action=url&#38;goto=telegra.ph%2FOnline-dating-for-sex-09-24%3F7308', '2025-09-28 01:57:47', ''),
(65, 'DavidRal', 'Stelzerklaus30@gmail.com', 'Very attractive girls are looking for quick sex only on this site', 'SEXY GIRLS WANT SEX WITH YOU ONLY ON THIS SITE http://www.u-server.jp/redirect.php?action=url&#38;goto=telegra.ph%2FOnline-dating-for-sex-09-24%3F7308', '2025-09-28 01:57:47', ''),
(66, 'DavidRal', 'checkoutmymelody102@gmail.com', 'DEPRAVED GIRLS WANT SEX WITH YOU ONLY ON THIS DATING SITE', 'Sex dating with millions of depraved women https://www.moedas.io/goto.php?url=https%3A%2F%2Ftelegra.ph%2FOnline-dating-for-sex-09-24%3F3966', '2025-09-29 15:44:01', ''),
(67, 'DavidRal', 'checkoutmymelody102@gmail.com', 'DEPRAVED GIRLS WANT SEX WITH YOU ONLY ON THIS DATING SITE', 'Sex dating with millions of depraved women https://www.moedas.io/goto.php?url=https%3A%2F%2Ftelegra.ph%2FOnline-dating-for-sex-09-24%3F3966', '2025-09-29 15:44:01', ''),
(68, 'DavidRal', 'checkoutmymelody102@gmail.com', 'DEPRAVED GIRLS WANT SEX WITH YOU ONLY ON THIS DATING SITE', 'Sex dating with millions of depraved women https://www.moedas.io/goto.php?url=https%3A%2F%2Ftelegra.ph%2FOnline-dating-for-sex-09-24%3F3966', '2025-09-29 15:44:03', ''),
(69, 'DavidRal', 'checkoutmymelody102@gmail.com', 'DEPRAVED GIRLS WANT SEX WITH YOU ONLY ON THIS DATING SITE', 'Sex dating with millions of depraved women https://www.moedas.io/goto.php?url=https%3A%2F%2Ftelegra.ph%2FOnline-dating-for-sex-09-24%3F3966', '2025-09-29 15:44:03', ''),
(70, 'DavidRal', 'checkoutmymelody102@gmail.com', 'DEPRAVED GIRLS WANT SEX WITH YOU ONLY ON THIS DATING SITE', 'Sex dating with millions of depraved women https://www.moedas.io/goto.php?url=https%3A%2F%2Ftelegra.ph%2FOnline-dating-for-sex-09-24%3F3966', '2025-09-29 15:44:04', ''),
(71, 'Mike Simon Thomas&#13;&#10;', 'info@strictlydigital.net', 'Semrush links for group-astrani.com', 'Greetings, &#13;&#10; &#13;&#10;Having some collection of links redirecting to group-astrani.com could have 0 value or negative impact for your site. &#13;&#10; &#13;&#10;It really makes no difference the number of inbound links you have, what is key is the total of search terms those websites appear in search for. &#13;&#10; &#13;&#10;That is the most important factor. &#13;&#10;Not the fake third-party metrics or ahrefs DR score. &#13;&#10;Anyone can manipulate those. &#13;&#10;BUT the amount of ranking keywords the sites that send backlinks to you rank for. &#13;&#10;That’s what really matters. &#13;&#10; &#13;&#10;Get these quality links redirect to your site and your rankings will skyrocket! &#13;&#10; &#13;&#10;We are introducing this exclusive SEO package here: &#13;&#10;https://www.strictlydigital.net/product/semrush-backlinks/ &#13;&#10; &#13;&#10;Need more details, or want clarification, chat with us here: &#13;&#10;https://www.strictlydigital.net/whatsapp-us/ &#13;&#10; &#13;&#10;Sincerely, &#13;&#10;Mike Simon Thomas&#13;&#10; &#13;&#10;strictlydigital.net &#13;&#10;Phone/WhatsApp: +1 (877) 566-3738', '2025-10-05 13:57:05', ''),
(72, 'Mike Simon Wagner&#13;&#10;', 'info@speed-seo.net', 'Find group-astrani.com SEO Issues totally free', 'Hi, &#13;&#10;Worried about hidden SEO issues on your website? Let us help — completely free. &#13;&#10;Run a 100% free SEO check and discover the exact problems holding your site back from ranking higher on Google. &#13;&#10; &#13;&#10;Run Your Free SEO Check Now &#13;&#10;https://www.speed-seo.net/check-site-seo-score/ &#13;&#10; &#13;&#10;Or chat with us and our agent will run the report for you: https://www.speed-seo.net/whatsapp-with-us/ &#13;&#10; &#13;&#10;Best regards, &#13;&#10; &#13;&#10; &#13;&#10;Mike Simon Wagner&#13;&#10; &#13;&#10;Speed SEO Digital &#13;&#10;Email: info@speed-seo.net &#13;&#10;Phone/WhatsApp: +1 (833) 454-8622', '2025-10-08 07:40:40', ''),
(73, 'Mike Bjorn Kristiansen&#13;&#10;', 'mike@monkeydigital.co', 'Collaboration Request', 'Hey, &#13;&#10; &#13;&#10;This is Mike from Monkey Digital, &#13;&#10;I am reaching out to discuss a mutual collaboration. &#13;&#10; &#13;&#10;How would you like to show our ads on your site and link back via your unique referral link towards popular products from our business? &#13;&#10; &#13;&#10;This way, you earn a solid 35% commission, continuously from any transactions that generate from your audience. &#13;&#10; &#13;&#10;Think about it, all businesses need SEO, so this is a huge opportunity. &#13;&#10; &#13;&#10;We already have 12k+ affiliates and our commissions are paid out monthly. &#13;&#10;In the past month, we paid out $27280 in commissions to our promoters. &#13;&#10; &#13;&#10;If you want in, kindly message us here: &#13;&#10;https://monkeydigital.co/affiliates-whatsapp/ &#13;&#10; &#13;&#10;Or join us today: &#13;&#10;https://www.monkeydigital.co/join-our-affiliate-program/ &#13;&#10; &#13;&#10;Looking forward, &#13;&#10;Mike Bjorn Kristiansen&#13;&#10; &#13;&#10;Phone/whatsapp: +1 (775) 314-7914', '2025-10-19 00:24:03', ''),
(74, 'Mike Anthonv Gustafsson&#13;&#10;', 'mike@monkeydigital.co', 'Grow Your Website Traffic with Country-Specific Social Ads – Only $10 for 10K Visits!', 'Hello, &#13;&#10; &#13;&#10;I wanted to connect with something that could seriously boost your website’s traffic. We work with a trusted ad network that allows us to deliver genuine, geo-targeted social ads traffic for just $10 per 10,000 visits. &#13;&#10; &#13;&#10;This isn&#39;t bot traffic—it’s actual users, tailored to your chosen market and niche. &#13;&#10; &#13;&#10;What you get: &#13;&#10; &#13;&#10;10,000+ real visitors for just $10 &#13;&#10;Country-specific traffic for any country &#13;&#10;Scalability available based on your needs &#13;&#10;Used by marketers—we even use this for our SEO clients! &#13;&#10; &#13;&#10;Ready to scale? Check out the details here: &#13;&#10;https://www.monkeydigital.co/product/country-targeted-traffic/ &#13;&#10; &#13;&#10;Or ask any questions on WhatsApp: &#13;&#10;https://monkeydigital.co/whatsapp-us/ &#13;&#10; &#13;&#10;Let&#39;s get started today! &#13;&#10; &#13;&#10;Best, &#13;&#10;Mike Anthonv Gustafsson&#13;&#10; &#13;&#10;Phone/whatsapp: +1 (775) 314-7914', '2025-10-20 02:00:41', ''),
(75, 'Mike Ethan Larsen&#13;&#10;', 'info@professionalseocleanup.com', 'Fix August Google Spam update ranking problems for free', 'Hi, &#13;&#10;While reviewing group-astrani.com, we spotted toxic backlinks that could put your site at risk of a Google penalty. Especially that this Google SPAM update had a high impact in ranks. This is an easy and quick fix for you. Totally free of charge. No obligations. &#13;&#10; &#13;&#10;Fix it now: &#13;&#10;https://www.professionalseocleanup.com/ &#13;&#10; &#13;&#10;Need help or questions? Chat here: &#13;&#10;https://www.professionalseocleanup.com/whatsapp/ &#13;&#10; &#13;&#10;Best, &#13;&#10;Mike Ethan Larsen&#13;&#10; &#13;&#10;+1 (855) 221-7591 &#13;&#10;info@professionalseocleanup.com', '2025-10-20 03:29:09', ''),
(76, 'Raymon Mintz', 'mintz.raymon@yahoo.com', 'Seo backlinks for your website', 'Greetings from SeoBests,&#13;&#10;&#13;&#10;Skyrocket your website’s SEO performance, improve your search visibility and build powerful backlinks!&#13;&#10;Buy the top SEO services all on one platform - SeoBests.com&#13;&#10;&#13;&#10;Don’t miss current SEO offers:&#13;&#10;+ 100 FREE test backlinks for everyone&#13;&#10;+ 50% OFF monthly SEO backlinks&#13;&#10;+ Up To 5000 bonus backlinks FOR FREE&#13;&#10;&#13;&#10;http://tiny.cc/SeoBests-50Coupon&#13;&#10;&#13;&#10;Explore many backlink services, 100+ deals online, and top-tier specialists.&#13;&#10;SeoBests.com - your trusted SEO services shop.', '2025-10-20 04:41:38', ''),
(77, 'Mike Christian Vincent&#13;&#10;', 'info@digital-x-press.com', 'Add AEO to your SEO strategies today !', 'Hi, &#13;&#10;I understand that some companies have difficulties recognizing that organic ranking growth is a long-term game and a carefully organized regular commitment. &#13;&#10; &#13;&#10;The reality is, very few businesses have the patience to wait for the progressive yet meaningful improvements that can completely change their search performance. &#13;&#10; &#13;&#10;With Google’s evolving algorithms, a reliable, continuous SEO strategy including Answer Engine Optimization (AEO) is critical for achieving a strong return on investment. &#13;&#10; &#13;&#10;If you recognize this as the ideal method, work with us! &#13;&#10; &#13;&#10;Explore Our Monthly SEO Services https://www.digital-x-press.com/unbeatable-seo/ &#13;&#10; &#13;&#10;Talk to Us on Instant Messaging https://www.digital-x-press.com/whatsapp-us/ &#13;&#10; &#13;&#10;We provide unbeatable results for your resources, and you will value choosing us as your SEO partner. &#13;&#10; &#13;&#10;Warm regards, &#13;&#10;Digital X SEO Experts &#13;&#10;Phone/WhatsApp: +1 (844) 754-1148', '2025-10-20 13:07:45', ''),
(78, 'LucasLib', 'vas.ver.mel.6@gmail.com', 'Win a Prize Worth Up to $100,000.77!', 'iPhone 17, gaming laptops, gift cards, crypto &#38; more! &#13;&#10;Join now: https://telegra.ph/Get-a-gift-worth-up-to-10000077-10-23-8000', '2025-10-23 23:02:08', ''),
(79, 'LucasLib', 'vas.ver.mel.6@gmail.com', 'Win a Prize Worth Up to $100,000.77!', 'iPhone 17, gaming laptops, gift cards, crypto &#38; more! &#13;&#10;Join now: https://telegra.ph/Get-a-gift-worth-up-to-10000077-10-23-8000', '2025-10-23 23:02:08', '');
INSERT INTO `contact` (`id`, `name`, `email`, `subject`, `message`, `created_at`, `etat`) VALUES
(80, 'LucasLib', 'vas.ver.mel.6@gmail.com', 'Win a Prize Worth Up to $100,000.77!', 'iPhone 17, gaming laptops, gift cards, crypto &#38; more! &#13;&#10;Join now: https://telegra.ph/Get-a-gift-worth-up-to-10000077-10-23-8000', '2025-10-23 23:02:08', ''),
(81, 'LucasLib', 'vas.ver.mel.6@gmail.com', 'Win a Prize Worth Up to $100,000.77!', 'iPhone 17, gaming laptops, gift cards, crypto &#38; more! &#13;&#10;Join now: https://telegra.ph/Get-a-gift-worth-up-to-10000077-10-23-8000', '2025-10-23 23:02:08', ''),
(82, 'LucasLib', 'vas.ver.mel.6@gmail.com', 'Win a Prize Worth Up to $100,000.77!', 'iPhone 17, gaming laptops, gift cards, crypto &#38; more! &#13;&#10;Join now: https://telegra.ph/Get-a-gift-worth-up-to-10000077-10-23-8000', '2025-10-23 23:02:09', ''),
(83, 'To the http://group-astrani.com/fekal0911 Webmaster', 'pirduhina96@gmail.com', 'Hi http://group-astrani.com/fekal0911 Webmaster', 'To the http://group-astrani.com/fekal0911 Administrator', '2025-11-01 00:25:35', ''),
(84, 'Olivier Gabriel Balzac', 'projectoffice111@gmail.com', 'I will appreciate your urgent response', 'Good day from France. &#13;&#10;It is my pleasure to communicate with you again via this platform. Your positive response towards this very message is highly anticipated. &#13;&#10;My name is Mr. Olivier Gabriel Balzac, a lawyer practicing here in France. I have previously sent you a latter regarding a transaction of US$13.5 Million left behind by my late client before his tragic death. However, I am reaching out to you once again because after going through your profile, I strongly believe that you will be in a better position to execute this business transaction with me. &#13;&#10;If this interest you, kindly respond to me via my private email info@balzacavocate.com for more detail. I suggest after the transaction, we donate 5% of the money to charity organizations while the remaining 95% is shared equally between us. &#13;&#10;This transaction is 100% risk free and I look forward to your response. &#13;&#10;Yours sincerely &#13;&#10;Olivier Gabriel Balzac, &#13;&#10;Lawyer. &#13;&#10;Phone. +33 756 850 084 &#13;&#10;E-mail: info@balzacavocate.com', '2025-11-04 00:18:04', ''),
(85, 'Mike Giinter Leroy&#13;&#10;', 'info@speed-seo.net', 'Find group-astrani.com SEO Issues totally free', 'Hi, &#13;&#10;Worried about hidden SEO issues on your website? Let us help — completely free. &#13;&#10;Run a 100% free SEO check and discover the exact problems holding your site back from ranking higher on Google. &#13;&#10; &#13;&#10;Run Your Free SEO Check Now &#13;&#10;https://www.speed-seo.net/check-site-seo-score/ &#13;&#10; &#13;&#10;Or chat with us and our agent will run the report for you: https://www.speed-seo.net/whatsapp-with-us/ &#13;&#10; &#13;&#10;Best regards, &#13;&#10; &#13;&#10; &#13;&#10;Mike Giinter Leroy&#13;&#10; &#13;&#10;Speed SEO Digital &#13;&#10;Email: info@speed-seo.net &#13;&#10;Phone/WhatsApp: +1 (833) 454-8622', '2025-11-05 08:40:09', ''),
(86, 'Joshi', 'niketa.rocketdigitaltech@gmail.com', 'Re Improve traffic to your website', 'Hi http://group-astrani.com/contact.php,&#13;&#10;&#13;&#10;Your website is not ranking well on Google.&#13;&#10;&#13;&#10;I can help you in putting your website on the Google&#39;s top-3 Rank and getting more customers Guaranteed.&#13;&#10;&#13;&#10;Would you like to me seo proposal your business site&#13;&#10;&#13;&#10;If you are interested, please share your WhatsApp number so I can send you our past work and pricing details and strategies.&#13;&#10;&#13;&#10;Warm regards,&#13;&#10;Niketa', '2025-11-05 18:21:14', ''),
(87, 'Mike Charles Kristiansen&#13;&#10;', 'mike@monkeydigital.co', 'Grow Your Website Traffic with Country-Specific Social Ads – Only $10 for 10K Visits!', 'Hello, &#13;&#10; &#13;&#10;I wanted to connect with something that could seriously boost your website’s visitor count. We work with a trusted ad network that allows us to deliver genuine, geo-targeted social ads traffic for just $10 per 10,000 visits. &#13;&#10; &#13;&#10;This isn&#39;t fake traffic—it’s engaged traffic, tailored to your target country and niche. &#13;&#10; &#13;&#10;What you get: &#13;&#10; &#13;&#10;10,000+ real visitors for just $10 &#13;&#10;Localized traffic for your chosen location &#13;&#10;Scalability available based on your needs &#13;&#10;Proven to work—we even use this for our SEO clients! &#13;&#10; &#13;&#10;Want to give it a try? Check out the details here: &#13;&#10;https://www.monkeydigital.co/product/country-targeted-traffic/ &#13;&#10; &#13;&#10;Or connect instantly on WhatsApp: &#13;&#10;https://monkeydigital.co/whatsapp-us/ &#13;&#10; &#13;&#10;Looking forward to helping you grow! &#13;&#10; &#13;&#10;Best, &#13;&#10;Mike Charles Kristiansen&#13;&#10; &#13;&#10;Phone/whatsapp: +1 (775) 314-7914', '2025-11-15 05:23:39', ''),
(88, 'Mike Daan Brown&#13;&#10;', 'info@professionalseocleanup.com', 'Fix August Google Spam update ranking problems for free', 'Hi, &#13;&#10;While reviewing group-astrani.com, we spotted toxic backlinks that could put your site at risk of a Google penalty. Especially that this Google SPAM update had a high impact in ranks. This is an easy and quick fix for you. Totally free of charge. No obligations. &#13;&#10; &#13;&#10;Fix it now: &#13;&#10;https://www.professionalseocleanup.com/ &#13;&#10; &#13;&#10;Need help or questions? Chat here: &#13;&#10;https://www.professionalseocleanup.com/whatsapp/ &#13;&#10; &#13;&#10;Best, &#13;&#10;Mike Daan Brown&#13;&#10; &#13;&#10;+1 (855) 221-7591 &#13;&#10;info@professionalseocleanup.com', '2025-11-15 08:47:52', ''),
(89, 'Mike Ole De Vries&#13;&#10;', 'mike@monkeydigital.co', 'Collaboration Request', 'Hey, &#13;&#10; &#13;&#10;This is Mike from Monkey Digital, &#13;&#10;I am getting in touch about a exciting business deal. &#13;&#10; &#13;&#10;How would you like to feature our banners on your platform and redirect via your personalized referral link towards high-demand SEO solutions from our platform? &#13;&#10; &#13;&#10;This way, you make a recurring 35% commission, every month from any transactions that are made from your site. &#13;&#10; &#13;&#10;Think about it, everyone benefit from SEO, so this is a big opportunity. &#13;&#10; &#13;&#10;We already have thousands of affiliates and our payouts are processed monthly. &#13;&#10;Recently, we distributed $27280 in affiliate earnings to our partners. &#13;&#10; &#13;&#10;If this sounds good, kindly message us here: &#13;&#10;https://monkeydigital.co/affiliates-whatsapp/ &#13;&#10; &#13;&#10;Or join us today: &#13;&#10;https://www.monkeydigital.co/join-our-affiliate-program/ &#13;&#10; &#13;&#10;Best Regards, &#13;&#10;Mike Ole De Vries&#13;&#10; &#13;&#10;Phone/whatsapp: +1 (775) 314-7914', '2025-11-15 19:29:49', ''),
(90, 'Yasuhiro Yamada', 'pharmacyrohto@gmail.com', 'Remote Job Opportunity with ROHTO Pharmaceutical', 'Hello Sir/Madam, &#13;&#10; &#13;&#10;With all due respect. We are looking for a Spokesperson/Financial Coordinator whom is based in the &#13;&#10;USA or Canada, for ROHTO &#13;&#10;Pharmaceutical Co., Ltd. This part-time role offers a minimum $5k salary and requires only a few minutes of your time daily. It will not create any conflicts if you work with other companies. If interested, please contact &#13;&#10;info@rohtorepsapplication.com &#13;&#10; &#13;&#10;Best regards, &#13;&#10;Yasuhiro Yamada &#13;&#10;Senior Executive Officer &#13;&#10;https://rohtorepapplication.com', '2025-11-16 04:09:17', ''),
(91, 'DavidRal', 'reuelmenezes24@gmail.com', '$111,394.98 REWARD TIED TO YOUR RECENT ACTIVITY—CLAIM IT FAST', 'LAST CHANCE: $111,394.98 VANISHES AT SYSTEM RESET https://telegra.ph/Youve-earned-11139498-11-25-8487', '2025-11-26 02:02:00', ''),
(92, 'DavidRal', 'reuelmenezes24@gmail.com', '$111,394.98 REWARD TIED TO YOUR RECENT ACTIVITY—CLAIM IT FAST', 'LAST CHANCE: $111,394.98 VANISHES AT SYSTEM RESET https://telegra.ph/Youve-earned-11139498-11-25-8487', '2025-11-26 02:02:00', ''),
(93, 'DavidRal', 'reuelmenezes24@gmail.com', '$111,394.98 REWARD TIED TO YOUR RECENT ACTIVITY—CLAIM IT FAST', 'LAST CHANCE: $111,394.98 VANISHES AT SYSTEM RESET https://telegra.ph/Youve-earned-11139498-11-25-8487', '2025-11-26 02:02:00', ''),
(94, 'DavidRal', 'reuelmenezes24@gmail.com', '$111,394.98 REWARD TIED TO YOUR RECENT ACTIVITY—CLAIM IT FAST', 'LAST CHANCE: $111,394.98 VANISHES AT SYSTEM RESET https://telegra.ph/Youve-earned-11139498-11-25-8487', '2025-11-26 02:02:01', ''),
(95, 'DavidRal', 'reuelmenezes24@gmail.com', '$111,394.98 REWARD TIED TO YOUR RECENT ACTIVITY—CLAIM IT FAST', 'LAST CHANCE: $111,394.98 VANISHES AT SYSTEM RESET https://telegra.ph/Youve-earned-11139498-11-25-8487', '2025-11-26 02:02:01', ''),
(96, 'DavidRal', 'ricrd@live.com.mx', 'THIS THANKSGIVING WE&#39;RE SHARING AN $80000 GIFT', '$80000 Free to Help You Enjoy Thanksgiving More https://refpakrtsb.top/C?tag=d_724931m_43869c_&#38;site=724931&#38;ad=43869&#38;urlred=https%3A%2F%2F90032623.blogspot.com%3F2350', '2025-11-28 03:09:28', ''),
(97, 'DavidRal', 'ricrd@live.com.mx', 'THIS THANKSGIVING WE&#39;RE SHARING AN $80000 GIFT', '$80000 Free to Help You Enjoy Thanksgiving More https://refpakrtsb.top/C?tag=d_724931m_43869c_&#38;site=724931&#38;ad=43869&#38;urlred=https%3A%2F%2F90032623.blogspot.com%3F2350', '2025-11-28 03:09:28', ''),
(98, 'DavidRal', 'ricrd@live.com.mx', 'THIS THANKSGIVING WE&#39;RE SHARING AN $80000 GIFT', '$80000 Free to Help You Enjoy Thanksgiving More https://refpakrtsb.top/C?tag=d_724931m_43869c_&#38;site=724931&#38;ad=43869&#38;urlred=https%3A%2F%2F90032623.blogspot.com%3F2350', '2025-11-28 03:09:29', ''),
(99, 'DavidRal', 'ricrd@live.com.mx', 'THIS THANKSGIVING WE&#39;RE SHARING AN $80000 GIFT', '$80000 Free to Help You Enjoy Thanksgiving More https://refpakrtsb.top/C?tag=d_724931m_43869c_&#38;site=724931&#38;ad=43869&#38;urlred=https%3A%2F%2F90032623.blogspot.com%3F2350', '2025-11-28 03:09:29', ''),
(100, 'DavidRal', 'ricrd@live.com.mx', 'THIS THANKSGIVING WE&#39;RE SHARING AN $80000 GIFT', '$80000 Free to Help You Enjoy Thanksgiving More https://refpakrtsb.top/C?tag=d_724931m_43869c_&#38;site=724931&#38;ad=43869&#38;urlred=https%3A%2F%2F90032623.blogspot.com%3F2350', '2025-11-28 03:09:29', ''),
(101, 'DavidRal', 'premiumdddcourse365@gmail.com', 'Your $118,345.89 Reward Awaits: Collect Today', 'DON&#39;T WAIT ANOTHER MOMENT: COLLECT $118,345.89 NOW https://go.dgdp.net/36TLP7D/TZW7X?url=https%3A%2F%2F54334087665.blogspot.com%3F4398', '2025-11-30 05:00:07', ''),
(102, 'DavidRal', 'premiumdddcourse365@gmail.com', 'Your $118,345.89 Reward Awaits: Collect Today', 'DON&#39;T WAIT ANOTHER MOMENT: COLLECT $118,345.89 NOW https://go.dgdp.net/36TLP7D/TZW7X?url=https%3A%2F%2F54334087665.blogspot.com%3F4398', '2025-11-30 05:00:08', ''),
(103, 'DavidRal', 'premiumdddcourse365@gmail.com', 'Your $118,345.89 Reward Awaits: Collect Today', 'DON&#39;T WAIT ANOTHER MOMENT: COLLECT $118,345.89 NOW https://go.dgdp.net/36TLP7D/TZW7X?url=https%3A%2F%2F54334087665.blogspot.com%3F4398', '2025-11-30 05:00:09', ''),
(104, 'DavidRal', 'premiumdddcourse365@gmail.com', 'Your $118,345.89 Reward Awaits: Collect Today', 'DON&#39;T WAIT ANOTHER MOMENT: COLLECT $118,345.89 NOW https://go.dgdp.net/36TLP7D/TZW7X?url=https%3A%2F%2F54334087665.blogspot.com%3F4398', '2025-11-30 05:00:09', ''),
(105, 'DavidRal', 'premiumdddcourse365@gmail.com', 'Your $118,345.89 Reward Awaits: Collect Today', 'DON&#39;T WAIT ANOTHER MOMENT: COLLECT $118,345.89 NOW https://go.dgdp.net/36TLP7D/TZW7X?url=https%3A%2F%2F54334087665.blogspot.com%3F4398', '2025-11-30 05:00:10', ''),
(106, 'DavidRal', 'builtnkc816@icloud.com', 'It&#39;s Yours: $118,345.89 Winnings Await Collection', 'CLAIM YOUR $118,345.89 PRIZE BEFORE IT&#39;S TOO LATE https://telegra.ph/Claim-your-11834589-cash-prize-12-01-52173?63754583', '2025-12-02 07:01:39', ''),
(107, 'DavidRal', 'builtnkc816@icloud.com', 'It&#39;s Yours: $118,345.89 Winnings Await Collection', 'CLAIM YOUR $118,345.89 PRIZE BEFORE IT&#39;S TOO LATE https://telegra.ph/Claim-your-11834589-cash-prize-12-01-52173?63754583', '2025-12-02 07:01:39', ''),
(108, 'DavidRal', 'builtnkc816@icloud.com', 'It&#39;s Yours: $118,345.89 Winnings Await Collection', 'CLAIM YOUR $118,345.89 PRIZE BEFORE IT&#39;S TOO LATE https://telegra.ph/Claim-your-11834589-cash-prize-12-01-52173?63754583', '2025-12-02 07:01:40', ''),
(109, 'DavidRal', 'builtnkc816@icloud.com', 'It&#39;s Yours: $118,345.89 Winnings Await Collection', 'CLAIM YOUR $118,345.89 PRIZE BEFORE IT&#39;S TOO LATE https://telegra.ph/Claim-your-11834589-cash-prize-12-01-52173?63754583', '2025-12-02 07:01:40', ''),
(110, 'DavidRal', 'builtnkc816@icloud.com', 'It&#39;s Yours: $118,345.89 Winnings Await Collection', 'CLAIM YOUR $118,345.89 PRIZE BEFORE IT&#39;S TOO LATE https://telegra.ph/Claim-your-11834589-cash-prize-12-01-52173?63754583', '2025-12-02 07:01:40', ''),
(111, 'Mike Karl Bonnet&#13;&#10;', 'info@speed-seo.net', 'Find group-astrani.com SEO Issues totally free', 'Hi, &#13;&#10;Worried about hidden SEO issues on your website? Let us help — completely free. &#13;&#10;Run a 100% free SEO check and discover the exact problems holding your site back from ranking higher on Google. &#13;&#10; &#13;&#10;Run Your Free SEO Check Now &#13;&#10;https://www.speed-seo.net/check-site-seo-score/ &#13;&#10; &#13;&#10;Or chat with us and our agent will run the report for you: https://www.speed-seo.net/whatsapp-with-us/ &#13;&#10; &#13;&#10;Best regards, &#13;&#10; &#13;&#10; &#13;&#10;Mike Karl Bonnet&#13;&#10; &#13;&#10;Speed SEO Digital &#13;&#10;Email: info@speed-seo.net &#13;&#10;Phone/WhatsApp: +1 (833) 454-8622', '2025-12-02 23:01:11', ''),
(112, 'Nida', 'nida@nida.bangeshop.com', 'Nida McCaughey', 'Morning, &#13;&#10;&#13;&#10;I hope you&#39;re doing well. I wanted to let you know about our new BANGE backpacks and sling bags that just released.&#13;&#10;&#13;&#10;The bags are waterproof and anti-theft, and have a built-in USB cable that can recharge your phone while you&#39;re on the go.&#13;&#10;&#13;&#10;Both bags are made of durable and high-quality materials, and are perfect for everyday use or travel.&#13;&#10;&#13;&#10;Order yours now at 50% OFF with FREE Shipping: http://bangeshop.com&#13;&#10;&#13;&#10;Best regards,&#13;&#10;&#13;&#10;Nida', '2025-12-06 01:31:07', ''),
(113, 'Ahmetdox', 'morrismi1@outlook.com', 'Introduce', 'I&#39;m Ahmet, a bank staff in a Turkish bank. I&#39;ve been looking for someone who has the same nationality as you. A citizen of your country died in the recent earthquake in Turkey, he had in our bank fixed deposit of $11.5 million. &#13;&#10; &#13;&#10;If my bank executive finds out about his death ,They would use the funds for themselves, I would like to prevent that from happening only if I get your cooperation, I knew about it because I was his account manager. Last week my bank held a meeting for the purpose of a bank audit to note abandoned deposit accounts. that&#39;s why I&#39;m looking for a solution to deal with this situation because if my bank discovers his death, they will divert the funds to the board of directors.  I don&#39;t want that to happen. &#13;&#10; &#13;&#10;I request your cooperation to introduce you as the kin/heir of the account as you are of the same nationality as him.  There is no risk;  the transaction is carried out under a legal agreement that protects you from infringement. I suggest we split the funds, 60/40 and 40 for me. I need this fund for my daughter&#39;s surgery so keep this info confidential. email me so i can provide you with more info  ahmetartk67@outlook.com .', '2025-12-09 10:09:30', ''),
(114, 'HRH Bah Mbi', 'mbimartin2@gmail.com', 'Bulk Supply Inquiry', 'Attention: Director &#13;&#10; &#13;&#10;We are planning to purchase a bulk order of your products for a project in Cameroon. We would like to know if your company can supply and ship to Cameroon. If that is the case, please send us a reply with your product catalog and a price list. &#13;&#10; &#13;&#10;You can reply to us at the following email address: mbahmbi3@aghem-fondom.com &#13;&#10; &#13;&#10;Thank you! &#13;&#10;HRH Bah Mbi', '2025-12-14 08:34:51', ''),
(115, 'Alphonse', 'sales@group-astrani.com', 'Alphonse Boldt', 'Hello, &#13;&#10;&#13;&#10;I hope this email finds you well. I wanted to let you know about our new BANGE backpacks and sling bags that just released.&#13;&#10;&#13;&#10;Bange is perfect for students, professionals and travelers. The backpacks and sling bags feature a built-in USB charging port, making it easy to charge your devices on the go.  Also they are waterproof and anti-theft design, making it ideal for carrying your valuables.&#13;&#10;&#13;&#10;Both bags are made of durable and high-quality materials, and are perfect for everyday use or travel.&#13;&#10;&#13;&#10;Order yours now at 50% OFF with FREE Shipping: http://bangeshop.com&#13;&#10;&#13;&#10;Many Thanks,&#13;&#10;&#13;&#10;Alphonse', '2025-12-31 04:50:56', ''),
(116, 'Saffet Erdogan', 'ceylanturks41@gmail.com', 'Request for Business Cooperation', 'Greetings, &#13;&#10; &#13;&#10;I am writing to present a brief biography about myself and to seek your business cooperation. &#13;&#10; &#13;&#10;I was born on 15 March 1968 in Turkey. I have lived a life defined by vision, resilience, and integrity. I am a devoted husband and a proud father of one son, and I embody the values of family, responsibility, and leadership in both my personal and professional journey. &#13;&#10; &#13;&#10;As the Managing Director of a furniture manufacturing company and a towel and textile manufacturing company, I have built a reputation as a dynamic entrepreneur whose work combines creativity with discipline. My leadership style is marked by fairness, dedication, and a deep sense of responsibility toward my employees and business partners. I am admired for my ability to transform challenges into opportunities, guiding my businesses with wisdom and foresight. &#13;&#10; &#13;&#10;As a Turkish Christian, I hold a strong belief in freedom of worship and advocate for respect, tolerance, and unity among people of different faiths. My spiritual values inspire me to live with compassion, humility, and a commitment to justice. I am known not only for my professional achievements but also for my moral strength and unwavering principles. &#13;&#10; &#13;&#10;My personality reflects qualities that attract admiration: &#13;&#10; &#13;&#10;* Integrity and honesty in all dealings &#13;&#10;* Visionary leadership that inspires growth and innovation &#13;&#10;* Compassion and generosity, always mindful of the needs of others &#13;&#10;* Resilience and determination, never deterred by obstacles &#13;&#10;* Faith and humility, grounding success in values that transcend material wealth &#13;&#10; &#13;&#10;Through my journey, I have become more than a successful businessman—a role model of responsibility, a man of faith, and a beacon of perseverance. My life story continues to inspire those around me, proving that true greatness lies not only in achievements but in the character and values that sustain them. &#13;&#10; &#13;&#10;I am currently experiencing issues with the Turkish government, as the Government of Turkey is planning to confiscate my assets. Therefore, I wish to invest my funds, totaling 85,000,000 euros, with you. &#13;&#10; &#13;&#10;For further information, I would appreciate it if you could write to me with a brief biography about yourself as well. Please write to me directly at this email address, as I have this email application on my phone and can read emails quickly and give a prompt reply: *&#60;&#62;esaffet81@gmail.com ]   (mailto: esaffet81@gmail.com)*. &#13;&#10; &#13;&#10;My regards, &#13;&#10; &#13;&#10;Mr. Saffet Erdogan', '2025-12-31 16:08:26', ''),
(117, 'Mike Mikael Svensson&#13;&#10;', 'info@speed-seo.net', 'Find group-astrani.com SEO Issues totally free', 'Hi, &#13;&#10;Worried about hidden SEO issues on your website? Let us help — completely free. &#13;&#10;Run a 100% free SEO check and discover the exact problems holding your site back from ranking higher on Google. &#13;&#10; &#13;&#10;Run Your Free SEO Check Now &#13;&#10;https://www.speed-seo.net/check-site-seo-score/ &#13;&#10; &#13;&#10;Or chat with us and our agent will run the report for you: https://www.speed-seo.net/whatsapp-with-us/ &#13;&#10; &#13;&#10;Best regards, &#13;&#10; &#13;&#10; &#13;&#10;Mike Mikael Svensson&#13;&#10; &#13;&#10;Speed SEO Digital &#13;&#10;Email: info@speed-seo.net &#13;&#10;Phone/WhatsApp: +1 (833) 454-8622', '2026-01-04 01:48:21', ''),
(118, 'Jenni', 'sales@group-astrani.com', 'Jenni Knapp', 'Hi there &#13;&#10;&#13;&#10;I wanted to reach out and let you know about our new dog harness. It&#39;s really easy to put on and take off - in just 2 seconds - and it&#39;s personalized for each dog. &#13;&#10;Plus, we offer a lifetime warranty so you can be sure your pet is always safe and stylish.&#13;&#10;&#13;&#10;We&#39;ve had a lot of success with it so far and I think your dog would love it. &#13;&#10;&#13;&#10;Get yours today with 50% OFF: https://caredogbest.com&#13;&#10;&#13;&#10;FREE Shipping - TODAY ONLY! &#13;&#10;&#13;&#10;Best, &#13;&#10;&#13;&#10;Jenni', '2026-01-07 06:39:58', ''),
(119, 'Andrewvog', 'no.reply.MaximeSchneider@gmail.com', 'Your emails will always be delivered.', 'Hey! group-astrani.com &#13;&#10; &#13;&#10;Did you know that it is possible to send commercial offer regularly and legitimately? &#13;&#10;When such business offers are sent, no personal data is employed, and messages are dispatched to forms specifically created to securely and safely receive messages and appeals. As Communication Forms are seen as important, messages sent via them are less likely to be considered spam. &#13;&#10;Give it a go – our service is free! &#13;&#10;On your behalf, we can dispatch up to 50,000 messages. &#13;&#10; &#13;&#10;The cost of sending one million messages is $59. &#13;&#10; &#13;&#10;This letter is automatically generated. &#13;&#10; &#13;&#10;Contact us. &#13;&#10;Telegram - https://t.me/FeedbackFormEU &#13;&#10;WhatsApp - +375259112693 &#13;&#10;WhatsApp  https://wa.me/+375259112693 &#13;&#10;We only use chat for communication.', '2026-01-07 07:29:19', ''),
(120, 'Mike Miguel Wilson&#13;&#10;', 'mike@monkeydigital.co', 'Increase Your Website Traffic with Targeted Social Ads – Only $10 for 10K Visits!', 'Dear Webmaster, &#13;&#10; &#13;&#10;I wanted to check in with something that could seriously boost your website’s traffic. We work with a trusted ad network that allows us to deliver genuine, country-targeted social ads traffic for just $10 per 10,000 visits. &#13;&#10; &#13;&#10;This isn&#39;t junk clicks—it’s engaged traffic, tailored to your chosen market and niche. &#13;&#10; &#13;&#10;What you get: &#13;&#10; &#13;&#10;10,000+ high-quality visitors for just $10 &#13;&#10;Localized traffic for multiple regions &#13;&#10;Higher volumes available based on your needs &#13;&#10;Proven to work—we even use this for our SEO clients! &#13;&#10; &#13;&#10;Ready to scale? Check out the details here: &#13;&#10;https://www.monkeydigital.co/product/country-targeted-traffic/ &#13;&#10; &#13;&#10;Or connect instantly on WhatsApp: &#13;&#10;https://monkeydigital.co/whatsapp-us/ &#13;&#10; &#13;&#10;Let&#39;s get started today! &#13;&#10; &#13;&#10;Best, &#13;&#10;Mike Miguel Wilson&#13;&#10; &#13;&#10;Phone/whatsapp: +1 (775) 314-7914', '2026-01-08 04:39:41', ''),
(121, 'Mike Sven Smit&#13;&#10;', 'mike@monkeydigital.co', 'Monkey Digital - helping sites get discovered by AI engines', 'Hi, &#13;&#10; &#13;&#10;Search is changing faster than most businesses realize. &#13;&#10; &#13;&#10;More buyers are now discovering products and services through AI-driven platforms — not only traditional search results. This is why we created the AI Rankings SEO Plan at Monkey Digital. &#13;&#10; &#13;&#10;It’s designed to help websites become clear, trusted, and discoverable by AI systems that increasingly influence how people find and choose businesses. &#13;&#10; &#13;&#10;You can view the plan here: &#13;&#10;https://www.monkeydigital.co/ai-rankings/ &#13;&#10; &#13;&#10;If you’d like to see whether this approach makes sense for your site, feel free to reach out directly — even a quick question is fine. Whatsapp: https://wa.link/b87jor &#13;&#10; &#13;&#10; &#13;&#10; &#13;&#10;Best regards, &#13;&#10;Mike Sven Smit&#13;&#10; &#13;&#10;Monkey Digital &#13;&#10;mike@monkeydigital.co &#13;&#10;Phone/Whatsapp: +1 (775) 314-7914', '2026-01-08 04:48:19', ''),
(122, 'Marta Headlam', 'marta.headlam@msn.com', 'To the group-astrani.com Owner!', 'We improve MOZ  Domain authority 40+ in 25 Days its help to improve google rank, improve your website SEO, and you get traffic from google &#13;&#10;&#13;&#10;DA - 0 to 40 - (Only $29) -&#13;&#10;&#13;&#10;&#13;&#10;&#13;&#10; Yes, Limited time !!&#13;&#10;&#13;&#10;&#62;&#62; 100% Guarantee &#13;&#10;&#62;&#62; Improve Ranking &#13;&#10;&#62;&#62; White Hat Process &#13;&#10;&#62;&#62; Permanent Work&#13;&#10;&#62;&#62; 100% Manual Work &#13;&#10;&#62;&#62; 0% Spam score increase &#13;&#10;&#13;&#10;&#13;&#10;⚡ From our work your website keyword get rank on google and get organic traffic from google through keywords&#13;&#10;&#13;&#10;Contact now: intrug@gmail.com', '2026-01-09 03:53:23', ''),
(123, 'Mike Klaus Leroy&#13;&#10;', 'info@professionalseocleanup.com', 'Fix August Google Spam update ranking problems for free', 'Hi, &#13;&#10;While reviewing group-astrani.com, we spotted toxic backlinks that could put your site at risk of a Google penalty. Especially that this Google SPAM update had a high impact in ranks. This is an easy and quick fix for you. Totally free of charge. No obligations. &#13;&#10; &#13;&#10;Fix it now: &#13;&#10;https://www.professionalseocleanup.com/ &#13;&#10; &#13;&#10;Need help or questions? Chat here: &#13;&#10;https://www.professionalseocleanup.com/whatsapp/ &#13;&#10; &#13;&#10;Best, &#13;&#10;Mike Klaus Leroy&#13;&#10; &#13;&#10;+1 (855) 221-7591 &#13;&#10;info@professionalseocleanup.com', '2026-01-09 12:42:40', ''),
(124, 'Amparo Cowell', 'cowell.amparo@googlemail.com', 'Get Free Google Traffic Fast — Even Without a Website!', 'Why you need this: to have every campaign, affiliate offer, or project start delivering traffic and income today — without spending a dime on ads or tech headaches. Ghost Pages turns you into a stealth engine that Google absolutely trusts: you build invisible pages using a secret Google asset, and they quietly start delivering targeted visitors — while your competition is nowhere the wiser.&#13;&#10;&#13;&#10;It’s easy, it’s fast, it’s genius: no domains, hosting, social media, or technical skills required — if you can click and copy, you can do this. Plus, it really works and scales: launch one Ghost Page and BAM — traffic flows wherever you want: affiliate links, e‑com, leads — you choose. Ready to start in minutes? Discover how and get results that might blow your mind.&#13;&#10;&#13;&#10;See it in action: https://deluna101a.site/GhostPages&#13;&#10;&#13;&#10;&#13;&#10;&#13;&#10;&#13;&#10;&#13;&#10;&#13;&#10;&#13;&#10;&#13;&#10;&#13;&#10;&#13;&#10;&#13;&#10;&#13;&#10;&#13;&#10;&#13;&#10;&#13;&#10;&#13;&#10;&#13;&#10;&#13;&#10;&#13;&#10;&#13;&#10;&#13;&#10;You are receiving this message because we believe our offer may be relevant to you. &#13;&#10;If you do not wish to receive further communications from us, please click here to UNSUBSCRIBE:&#13;&#10;https://deluna101a.site/unsub?domain=group-astrani.com &#13;&#10;Address: Address: 1464 Lewis Street Roselle, IL 60177&#13;&#10;Looking out for you, Michael Turner.&#13;&#10;', '2026-01-15 05:43:16', ''),
(125, 'Mike Peter Kristiansen&#13;&#10;', 'info@digital-x-press.com', 'Add AEO to your SEO strategies today !', 'Hi, &#13;&#10;I recognize that many businesses have difficulties recognizing that SEO is a long-term game and a well-planned ongoing investment. &#13;&#10; &#13;&#10;The reality is, very few website owners have the willingness to wait for the gradual yet significant results that can completely boost their online presence. &#13;&#10; &#13;&#10;With regular search engine updates, a stable, ongoing approach including Answer Engine Optimization (AEO) is essential for achieving a positive ROI. &#13;&#10; &#13;&#10;If you see this as the best approach, work with us! &#13;&#10; &#13;&#10;Discover Our Monthly SEO Services https://www.digital-x-press.com/unbeatable-seo/ &#13;&#10; &#13;&#10;Reach Out on Instant Messaging https://www.digital-x-press.com/whatsapp-us/ &#13;&#10; &#13;&#10;We deliver remarkable outcomes for your resources, and you will appreciate choosing us as your SEO partner. &#13;&#10; &#13;&#10;Kind regards, &#13;&#10;Digital X SEO Experts &#13;&#10;Phone/WhatsApp: +1 (844) 754-1148', '2026-01-18 13:59:18', ''),
(126, 'Wayne Chapdelaine', 'chapdelaine.wayne@outlook.com', 'Never Pay For Traffic Ever Again…', 'World&#39;s First AI Agent Powered By ChatGPT-5…&#13;&#10;That Writes And Ranks Anything We Want… On The First Page Of Google… With ZERO SEO. And Zero Ads… &#13;&#10;&#13;&#10;https://www.youtube.com/@AISolutionsTop', '2026-01-18 22:56:58', ''),
(127, 'Mike Filip Andre&#13;&#10;', 'info@strictlydigital.net', 'Semrush links for group-astrani.com', 'Greetings, &#13;&#10; &#13;&#10;Getting some bunch of links pointing to group-astrani.com may result in zero worth or worse for your site. &#13;&#10; &#13;&#10;It really doesn’t matter the number of backlinks you have, what is key is the total of search terms those websites are optimized for. &#13;&#10; &#13;&#10;That is the most important element. &#13;&#10;Not the fake third-party metrics or Domain Rating. &#13;&#10;Anyone can manipulate those. &#13;&#10;BUT the volume of high-traffic search terms the domains that link to you contain. &#13;&#10;That’s the bottom line. &#13;&#10; &#13;&#10;Make sure these backlinks point to your website and your rankings will skyrocket! &#13;&#10; &#13;&#10;We are providing this powerful offer here: &#13;&#10;https://www.strictlydigital.net/product/semrush-backlinks/ &#13;&#10; &#13;&#10;In doubt, or need more information, chat with us here: &#13;&#10;https://www.strictlydigital.net/whatsapp-us/ &#13;&#10; &#13;&#10;Kind regards, &#13;&#10;Mike Filip Andre&#13;&#10; &#13;&#10;strictlydigital.net &#13;&#10;Phone/WhatsApp: +1 (877) 566-3738', '2026-01-23 10:02:12', ''),
(128, 'Roberttut', 'mariajesusmateo79@gmail.com', 'Even illness cannot stop a good deed', 'Through death, the family is not destroyed, it is transformed; a part of it passes into the unseen. We believe that death is an absence, when in fact it is a discreet presence. &#13;&#10;I am suffering from a serious illness that will lead to my certain death. &#13;&#10;I have €512,000 in my bank account, which I would like to donate. &#13;&#10;Please contact me if you are interested. &#13;&#10; &#13;&#10;Email: mariajesusgarciaa86@gmail.com', '2026-01-25 21:27:42', ''),
(129, 'Bettie Truesdale', 'truesdale.bettie@gmail.com', 'Stop &#34;Inventing&#34; Demand (And Start Selling)', 'Stop acting like a starving artist and wasting hours &#34;inventing demand&#34; for products nobody wants. While you’re stuck in &#34;prompt roulette&#34; and watching your generic listings stay flat for months, there is a $12.96 billion market laughing at your effort. You’re fighting for scraps because you’re starting from zero, while the pros are busy &#34;stealing&#34; an audience that is already obsessed and ready to buy.&#13;&#10;The secret is the 80/20 Rule: 20% of public domain figures drive 80% of the sales. Easy AI Popular Figure Public Domain hands you the keys to this vault with 250 proven prompts and a Custom GPT that does 99% of the work for you. You can either keep screaming into the void with products that don&#39;t sell, or you can use our 2-step multiplier to hijack existing traffic and finally start winning.&#13;&#10;Stop Guessing. Start Scaling: https://playfix.site/EasyAI?domain=group-astrani.com &#13;&#10;&#13;&#10;&#13;&#10;&#13;&#10;&#13;&#10;&#13;&#10;&#13;&#10;&#13;&#10;&#13;&#10;&#13;&#10;&#13;&#10;&#13;&#10;&#13;&#10;&#13;&#10;&#13;&#10;&#13;&#10;&#13;&#10;&#13;&#10;&#13;&#10;&#13;&#10;&#13;&#10;&#13;&#10;&#13;&#10;You are getting this email &#13;&#10;since we think &#13;&#10;this offer &#13;&#10;may interest you.&#13;&#10;&#13;&#10;If you don’t want to receive &#13;&#10;additional emails from us, &#13;&#10;you can &#13;&#10;unsubscribe from these emails:&#13;&#10;&#13;&#10;https://playfix.site/unsub?domain=group-astrani.com &#13;&#10;Address: Address: 8482   39 Rue Michel Ange, CENTRE  97232&#13;&#10;Looking out for you, Bettie Truesdale.', '2026-02-02 21:15:07', ''),
(130, 'Mike Helmut Wouters&#13;&#10;', 'mike@monkeydigital.co', 'Monkey Digital - built for AI-driven search visibility', 'Hi, &#13;&#10; &#13;&#10;Search is changing faster than most businesses realize. &#13;&#10; &#13;&#10;More buyers are now discovering products and services through AI-driven platforms — not only traditional search results. This is why we created the AI Rankings SEO Plan at Monkey Digital. &#13;&#10; &#13;&#10;It’s designed to help websites become clear, trusted, and discoverable by AI systems that increasingly influence how people find and choose businesses. &#13;&#10; &#13;&#10;You can view the plan here: &#13;&#10;https://www.monkeydigital.co/ai-rankings/ &#13;&#10; &#13;&#10;If you’d like to see whether this approach makes sense for your site, feel free to reach out directly — even a quick question is fine. Whatsapp: https://wa.link/b87jor &#13;&#10; &#13;&#10; &#13;&#10; &#13;&#10;Best regards, &#13;&#10;Mike Helmut Wouters&#13;&#10; &#13;&#10;Monkey Digital &#13;&#10;mike@monkeydigital.co &#13;&#10;Phone/Whatsapp: +1 (775) 314-7914', '2026-02-04 22:15:44', ''),
(131, 'Mike Ethan Evans&#13;&#10;', 'info@professionalseocleanup.com', 'Fix August Google Spam update ranking problems for free', 'Hi, &#13;&#10;While reviewing group-astrani.com, we spotted toxic backlinks that could put your site at risk of a Google penalty. Especially that this Google SPAM update had a high impact in ranks. This is an easy and quick fix for you. Totally free of charge. No obligations. &#13;&#10; &#13;&#10;Fix it now: &#13;&#10;https://www.professionalseocleanup.com/ &#13;&#10; &#13;&#10;Need help or questions? Chat here: &#13;&#10;https://www.professionalseocleanup.com/whatsapp/ &#13;&#10; &#13;&#10;Best, &#13;&#10;Mike Ethan Evans&#13;&#10; &#13;&#10;+1 (855) 221-7591 &#13;&#10;info@professionalseocleanup.com', '2026-02-08 17:53:03', ''),
(132, 'Mike Jacob Muller&#13;&#10;', 'info@professionalseocleanup.com', 'Fix August Google Spam update ranking problems for free', 'Hi, &#13;&#10;While reviewing group-astrani.com, we spotted toxic backlinks that could put your site at risk of a Google penalty. Especially that this Google SPAM update had a high impact in ranks. This is an easy and quick fix for you. Totally free of charge. No obligations. &#13;&#10; &#13;&#10;Fix it now: &#13;&#10;https://www.professionalseocleanup.com/ &#13;&#10; &#13;&#10;Need help or questions? Chat here: &#13;&#10;https://www.professionalseocleanup.com/whatsapp/ &#13;&#10; &#13;&#10;Best, &#13;&#10;Mike Jacob Muller&#13;&#10; &#13;&#10;+1 (855) 221-7591 &#13;&#10;info@professionalseocleanup.com', '2026-02-09 02:12:26', ''),
(133, 'Rishabh', 'trumarketers@gmail.com', 'Let’s help your site rank better on Google', 'Hello http://group-astrani.com,&#13;&#10; &#13;&#10;I wanted to reach out to see if you’re open to exploring ways to grow your website traffic and boost online performance.&#13;&#10; &#13;&#10;We offer customized SEO services that deliver measurable improvements.&#13;&#10; &#13;&#10;Once you share your target keywords and target market, I’ll send a full proposal.&#13;&#10; &#13;&#10;Best Regards,&#13;&#10;Rishabh&#13;&#10;', '2026-02-17 20:39:10', ''),
(134, 'Careydup', 'no.reply.OliverWouters@gmail.com', 'Reach your goals with the best advertising for your products and services!', 'Hi there! group-astrani.com &#13;&#10; &#13;&#10;Did you know that it is possible to send requests completely legally? &#13;&#10;When such business proposals are sent, no personal data is used, and messages are sent to forms specifically designed to receive messages and appeals securely. Because of their importance, messages sent via Feedback Forms are not labeled as spam. &#13;&#10;We give you the chance to sample our service without any cost. &#13;&#10;You can benefit from our service of sending up to 50,000 messages. &#13;&#10; &#13;&#10;The cost of sending one million messages is $59. &#13;&#10; &#13;&#10;This message was automatically generated. &#13;&#10; &#13;&#10;Contact us. &#13;&#10;Telegram - https://t.me/FeedbackFormEU &#13;&#10;WhatsApp - +375259112693 &#13;&#10;WhatsApp  https://wa.me/+375259112693 &#13;&#10;We only use chat for communication.', '2026-02-21 08:43:12', ''),
(135, 'Sheree Gritton', 'gritton.sheree58@yahoo.com', 'Let AI Find $50-$500 Flips For You', 'Scale your arbitrage operations instantly with FlipNinja’s AI, which automates the hunt for 50%–500% profit flips across Amazon, Walmart, and AliExpress. Secure an unfair data advantage for a one-time $17 investment and stop guessing where your next high-margin deal is coming from.&#13;&#10;&#13;&#10;https://www.youtube.com/watch?v=FgXeh1S8NXg', '2026-02-27 23:51:08', ''),
(136, 'Sherrie Kiddle', 'sherrie.kiddle42@gmail.com', 'THEY PAY US $3,000 a mONTH FOR POSTING dONE-FOR-YOU CONTENT TO THEIR WEBSITE', 'Automate your income with our AI system that generates all your content for you, delivering up to $3,000 monthly without the need for selling or hiring. Simply post ready-made materials to a unique platform with free lifetime traffic and receive direct payments while the system does all the heavy lifting for you.&#13;&#10;&#13;&#10;https://www.youtube.com/watch?v=yy-jNgaxPbs', '2026-02-28 17:57:12', ''),
(137, 'Jennie Wenger', 'wenger.jennie@outlook.com', 'NO Tech Headaches ▪ NO Product Creation ▪ JUST A Smart System Built for YOU!', 'Launch your own professional, authority-driven digital academy in minutes with a fully built system that eliminates all technical headaches and design work. Start selling immediately with preloaded, high-quality courses and ebooks designed to turn your expertise into a scalable, credible business asset.&#13;&#10;&#13;&#10;https://www.youtube.com/watch?v=q5lJOIAyoa0', '2026-03-01 12:51:27', ''),
(138, 'Rishabh', 'rishabh.trumarketers@gmail.com', 'Let’s help your site rank better on Google', 'Hello http://group-astrani.com/contact.php,&#13;&#10;&#13;&#10;While checking your website, I found 3–4 critical SEO issues (on-page and technical)&#13;&#10;that may be blocking your site from ranking well on Google.&#13;&#10;&#13;&#10;I can explain the errors and fixes in a short WhatsApp chat&#13;&#10;or send you our SEO packages.&#13;&#10;&#13;&#10;Please let me know.&#13;&#10;&#13;&#10;Warm regards,&#13;&#10;Rishabh&#13;&#10;', '2026-03-17 18:24:03', '');

-- --------------------------------------------------------

--
-- Structure de la table `currencies`
--

CREATE TABLE `currencies` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL COMMENT 'Nom complet de la devise (ex: Euro, Dollar US)',
  `code` varchar(3) NOT NULL COMMENT 'Code ISO 4217 (ex: EUR, USD, XOF)',
  `symbol` varchar(5) NOT NULL COMMENT 'Symbole de la devise (ex: €, $, FCFA)',
  `exchange_rate` decimal(15,8) NOT NULL COMMENT 'Taux de change par rapport à la devise de base (XOF)',
  `is_active` tinyint(1) NOT NULL DEFAULT 1 COMMENT '1=Afficher sur le site, 0=Cachée',
  `is_base_currency` tinyint(1) NOT NULL DEFAULT 0 COMMENT '1=Devise de base (XOF), 0=Autre',
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `currencies`
--

INSERT INTO `currencies` (`id`, `name`, `code`, `symbol`, `exchange_rate`, `is_active`, `is_base_currency`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'Franc CFA (UEMOA)', 'XOF', 'FCFA', 1.00000000, 1, 1, 0, '2025-04-28 10:52:14', '2025-04-28 10:52:14'),
(2, 'Euro', 'EUR', '€', 0.00152449, 1, 0, 1, '2025-04-28 10:52:14', '2025-04-28 10:52:14'),
(3, 'Dollar Américain', 'USD', '$', 0.00163934, 1, 0, 2, '2025-04-28 10:52:14', '2025-04-28 10:52:14'),
(4, 'Livre Sterling', 'GBP', '£', 0.00129870, 0, 0, 3, '2025-04-28 10:52:14', '2025-04-28 10:52:14');

-- --------------------------------------------------------

--
-- Structure de la table `currency`
--

CREATE TABLE `currency` (
  `id` int(11) NOT NULL,
  `currency` varchar(1000) NOT NULL,
  `valeur` varchar(1000) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `currency`
--

INSERT INTO `currency` (`id`, `currency`, `valeur`) VALUES
(1, 'USD', '0.0018'),
(2, 'EUR', '0.0015'),
(3, 'XOF', '1');

-- --------------------------------------------------------

--
-- Structure de la table `delivery_points`
--

CREATE TABLE `delivery_points` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL COMMENT 'Nom du point relais ou de la zone (ex: Relais Chronopost - Centre Ville, Livraison Abidjan - Cocody)',
  `address` mediumtext DEFAULT NULL COMMENT 'Adresse complète du point relais (si applicable)',
  `city` varchar(100) DEFAULT NULL COMMENT 'Ville (si pertinent)',
  `details` mediumtext DEFAULT NULL COMMENT 'Instructions supplémentaires (horaires, etc.)',
  `min_weight` decimal(6,3) NOT NULL DEFAULT 0.000 COMMENT 'Poids minimum (kg) pour ce tarif',
  `max_weight` decimal(6,3) NOT NULL DEFAULT 999.999 COMMENT 'Poids maximum (kg) pour ce tarif',
  `shipping_cost` decimal(10,2) NOT NULL COMMENT 'Coût de livraison pour cette tranche de poids',
  `is_active` tinyint(1) NOT NULL DEFAULT 1 COMMENT '1 = Actif, 0 = Inactif',
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `delivery_points`
--

INSERT INTO `delivery_points` (`id`, `name`, `address`, `city`, `details`, `min_weight`, `max_weight`, `shipping_cost`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'Yopougon', 'Terminus 47', 'Abidjan', '', 0.000, 2.000, 2000.00, 0, 0, '2025-04-19 11:06:11', '2025-07-30 20:54:48'),
(2, 'Cocody', '225', 'Abidjan', 'Delivery', 0.000, 10.000, 2500.00, 0, 0, '2025-04-29 22:49:46', '2025-07-30 20:54:55'),
(3, 'FRANCE', '', 'PARIS', '', 1.000, 999.999, 8000.00, 0, 0, '2025-07-30 21:10:53', '2025-07-30 21:11:02'),
(4, 'LIVRAISON OFFERTE', '', '', '', 0.000, 999.999, 0.00, 1, 0, '2025-08-09 11:46:53', '2025-08-09 11:47:42');

-- --------------------------------------------------------

--
-- Structure de la table `description`
--

CREATE TABLE `description` (
  `id` int(11) NOT NULL,
  `title` varchar(1000) NOT NULL,
  `keyword` varchar(1000) NOT NULL,
  `description` varchar(10000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `description`
--

INSERT INTO `description` (`id`, `title`, `keyword`, `description`) VALUES
(1, 'Astrani - Black Excellence, Shoes Style Authentique et Confort Unique', 'Shoes, Cuir, Qualité et haut de gamme, chaussures haut de gamme, chaussures d&#039;excellence, chaussures élégantes, chaussures de qualité, Mode haut de gamme, chaussures en cuir, chaussures artisanales, chaussures pour hommes, chaussures pour femmes, chaussures de créateur, confort et style', 'Découvrez Astrani, la marque de chaussures haut de gamme offrant des créations élégantes et de haute qualité. Nos chaussures artisanales en cuir allient confort et style pour hommes et femmes.');

-- --------------------------------------------------------

--
-- Structure de la table `devis`
--

CREATE TABLE `devis` (
  `id` int(11) NOT NULL,
  `devis` varchar(1000) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `devis`
--

INSERT INTO `devis` (`id`, `devis`) VALUES
(1, ' 650'),
(2, ' 650');

-- --------------------------------------------------------

--
-- Structure de la table `favorites`
--

CREATE TABLE `favorites` (
  `id` int(11) NOT NULL,
  `session_id` varchar(255) NOT NULL COMMENT 'Session du panier (cookie)',
  `article_id` int(11) NOT NULL COMMENT 'ID de l article (FK vers articles.id)',
  `added_at` timestamp NULL DEFAULT current_timestamp() COMMENT 'Date d ajout du favori'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `favorites`
--

INSERT INTO `favorites` (`id`, `session_id`, `article_id`, `added_at`) VALUES
(61, 'fbcdfefb442c569b111909b0be3a2de0', 76, '2025-08-02 12:00:18');

-- --------------------------------------------------------

--
-- Structure de la table `featured_sections`
--

CREATE TABLE `featured_sections` (
  `id` int(11) NOT NULL,
  `section_key` varchar(50) NOT NULL,
  `title` varchar(150) NOT NULL,
  `banner_image_filename` varchar(255) NOT NULL,
  `banner_title` varchar(100) DEFAULT NULL,
  `banner_link_url` varchar(500) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `featured_sections`
--

INSERT INTO `featured_sections` (`id`, `section_key`, `title`, `banner_image_filename`, `banner_title`, `banner_link_url`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'featured_1', 'Best sellers', 'fsection_banner_688d34398e3234.25589943.png', 'Best Shoes', 'shop.php?categorie=all', 1, 1, '2025-04-08 15:13:24', '2025-08-01 21:40:10'),
(2, 'featured_2', 'Accessoires Style', 'fsection_banner_684dd53d6f05e1.75653485.jpg', 'Découvrez plus', 'shop.php?categorie=all-accessoire', 0, 2, '2025-04-08 15:13:24', '2025-07-20 14:03:35');

-- --------------------------------------------------------

--
-- Structure de la table `featured_section_products`
--

CREATE TABLE `featured_section_products` (
  `id` int(11) NOT NULL,
  `section_id` int(11) NOT NULL,
  `article_id` int(11) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `featured_section_products`
--

INSERT INTO `featured_section_products` (`id`, `section_id`, `article_id`, `sort_order`) VALUES
(28, 1, 69, 1),
(29, 1, 74, 2),
(30, 1, 80, 3),
(31, 1, 76, 4),
(32, 1, 85, 5),
(33, 1, 64, 6),
(34, 1, 67, 7);

-- --------------------------------------------------------

--
-- Structure de la table `fonts`
--

CREATE TABLE `fonts` (
  `id` int(11) NOT NULL,
  `font` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `fonts`
--

INSERT INTO `fonts` (`id`, `font`) VALUES
(1, 'Tan Mon Chéri');

-- --------------------------------------------------------

--
-- Structure de la table `home_banners`
--

CREATE TABLE `home_banners` (
  `id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `image_filename` varchar(255) NOT NULL,
  `link_url` varchar(500) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `logo`
--

CREATE TABLE `logo` (
  `id` int(11) NOT NULL,
  `picture` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `logo`
--

INSERT INTO `logo` (`id`, `picture`) VALUES
(1, 'img/logo/c287964cae64e936e4cf2313d637b621.png');

-- --------------------------------------------------------

--
-- Structure de la table `marquee`
--

CREATE TABLE `marquee` (
  `id` int(11) NOT NULL,
  `infos` varchar(10000) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `marquee`
--

INSERT INTO `marquee` (`id`, `infos`) VALUES
(1, 'LE LUXE EST UN ART , NOUS EN SOMMES LES ARTISANS.');

-- --------------------------------------------------------

--
-- Structure de la table `newsletter_subscribers`
--

CREATE TABLE `newsletter_subscribers` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `first_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `subscribed_at` timestamp NULL DEFAULT current_timestamp(),
  `source` varchar(50) DEFAULT NULL,
  `unsubscribed_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `newsletter_subscribers`
--

INSERT INTO `newsletter_subscribers` (`id`, `email`, `first_name`, `last_name`, `is_active`, `subscribed_at`, `source`, `unsubscribed_at`) VALUES
(1, 'Dangoben601@gmail.com', 'DANGO', 'ben issouf', 1, '2025-04-14 10:32:51', 'admin', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `session_id` varchar(255) NOT NULL COMMENT 'ID de session (invités)',
  `user_id` int(11) DEFAULT NULL COMMENT 'ID de l utilisateur (si connecté)',
  `order_date` timestamp NULL DEFAULT current_timestamp() COMMENT 'Date de la commande',
  `billing_name` varchar(255) NOT NULL COMMENT 'Nom',
  `billing_prenom` varchar(255) NOT NULL COMMENT 'Prénom',
  `billing_email` varchar(255) NOT NULL COMMENT 'Email',
  `billing_phone` varchar(20) NOT NULL COMMENT 'Téléphone',
  `shipping_address` mediumtext NOT NULL COMMENT 'Adresse de livraison (encodée JSON)',
  `delivery_point_id` int(11) DEFAULT NULL COMMENT 'Option de livraison sélectionnée (FK vers delivery_points.id)',
  `payment_method` varchar(50) NOT NULL COMMENT 'Méthode de paiement (livraison, mobile, paypal, etc.)',
  `payment_details` varchar(1000) DEFAULT NULL,
  `mobile_number` varchar(20) DEFAULT NULL COMMENT 'Numéro mobile si paiement mobile',
  `order_subtotal` decimal(10,2) NOT NULL COMMENT 'Sous-total de la commande',
  `order_discount` decimal(10,2) NOT NULL DEFAULT 0.00 COMMENT 'Montant de la réduction',
  `shipping_cost` decimal(10,2) NOT NULL DEFAULT 0.00 COMMENT 'Frais de livraison',
  `order_total` decimal(10,2) NOT NULL COMMENT 'Total de la commande (TTC)',
  `promo_code` varchar(50) DEFAULT NULL COMMENT 'Code promo utilisé (si applicable)',
  `order_status` varchar(50) NOT NULL DEFAULT 'pending' COMMENT 'État de la commande (pending, processing, shipped, completed, cancelled)',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL COMMENT 'ID de la commande (FK vers orders.id)',
  `product_id` int(11) NOT NULL COMMENT 'ID de l article (FK vers articles.id)',
  `quantity` int(11) NOT NULL COMMENT 'Quantité commandée',
  `item_price` decimal(10,2) NOT NULL COMMENT 'Prix unitaire de l article au moment de la commande',
  `item_size` varchar(100) DEFAULT NULL COMMENT 'Taille de l article (si applicable)',
  `item_color` varchar(100) DEFAULT NULL COMMENT 'Couleur de l article (si applicable)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `page_settings`
--

CREATE TABLE `page_settings` (
  `id` int(11) NOT NULL,
  `page_title` varchar(255) DEFAULT NULL,
  `page_subtitle` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Déchargement des données de la table `page_settings`
--

INSERT INTO `page_settings` (`id`, `page_title`, `page_subtitle`) VALUES
(1, 'ASTRANI', 'Your Goal, Your Mindset: Shine');

-- --------------------------------------------------------

--
-- Structure de la table `partenaires`
--

CREATE TABLE `partenaires` (
  `id` int(11) NOT NULL,
  `nom` varchar(255) NOT NULL,
  `logo` varchar(255) NOT NULL,
  `lien` varchar(255) DEFAULT NULL,
  `etat` enum('active','neutre') DEFAULT 'neutre'
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `partenaires`
--

INSERT INTO `partenaires` (`id`, `nom`, `logo`, `lien`, `etat`) VALUES
(6, 'ASTRANI', 'partenaire_6895336b336f29.37097492.jpg', 'https://group-astrani.com/index.php', 'neutre'),
(7, 'African Business Club', 'partenaire_689e4ba17029b8.94952627.png', 'https://www.instagram.com/africanbusinessclub_/', 'active');

-- --------------------------------------------------------

--
-- Structure de la table `popup`
--

CREATE TABLE `popup` (
  `id` int(11) NOT NULL,
  `etat` varchar(1000) NOT NULL,
  `infos` varchar(1000) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `popup`
--

INSERT INTO `popup` (`id`, `etat`, `infos`) VALUES
(1, 'desactiver', '      Soyez les premiers a bÃ©nÃ©ficiez de la promo de 30%');

-- --------------------------------------------------------

--
-- Structure de la table `promo_codes`
--

CREATE TABLE `promo_codes` (
  `id` int(11) NOT NULL,
  `code` varchar(50) NOT NULL COMMENT 'Code promo (ex: SUMMER20)',
  `description` mediumtext DEFAULT NULL COMMENT 'Description interne pour l admin',
  `type` enum('percentage','fixed') NOT NULL COMMENT 'Type de réduction',
  `value` decimal(10,2) NOT NULL COMMENT 'Valeur de la réduction (ex: 10 pour 10%, 25 pour 25€)',
  `min_cart_value` decimal(10,2) DEFAULT NULL COMMENT 'Montant minimum du panier pour appliquer le code (optionnel)',
  `expiry_date` date DEFAULT NULL COMMENT 'Date d expiration (optionnelle)',
  `is_active` tinyint(1) NOT NULL DEFAULT 1 COMMENT '1 = Actif, 0 = Inactif',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `promo_codes`
--

INSERT INTO `promo_codes` (`id`, `code`, `description`, `type`, `value`, `min_cart_value`, `expiry_date`, `is_active`, `created_at`, `updated_at`) VALUES
(3, 'ALUMNISABC1', 'ASTRANI ABC', 'percentage', 15.00, NULL, '2027-04-30', 1, '2025-07-30 21:02:18', '2025-07-31 20:52:54'),
(4, 'ACTIFSABC1', 'ABC', 'percentage', 20.00, NULL, '2027-04-30', 1, '2025-07-30 21:07:09', '2025-07-31 20:53:30'),
(5, 'CVO REDSTAR', 'CVO RESTARD ASTRANI', 'fixed', 115.00, NULL, '2027-04-30', 1, '2025-07-30 21:09:20', '2025-07-30 21:09:20'),
(6, 'ADHERENTSABC1', 'ABC ASTRANI', 'percentage', 20.00, NULL, '2027-04-30', 1, '2025-07-31 20:54:39', '2025-07-31 20:54:39');

-- --------------------------------------------------------

--
-- Structure de la table `reduction`
--

CREATE TABLE `reduction` (
  `id` int(11) NOT NULL,
  `article` int(11) NOT NULL,
  `somme` int(11) NOT NULL,
  `nombre_article` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `reference`
--

CREATE TABLE `reference` (
  `id` int(11) NOT NULL,
  `contact` varchar(1000) NOT NULL,
  `email` varchar(1000) NOT NULL,
  `location` varchar(1000) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `reference`
--

INSERT INTO `reference` (`id`, `contact`, `email`, `location`) VALUES
(1, '+2250103068605', 'contact@group-astrani.com', 'Yopougon lokoa, Abidjan, Côte d&#039;ivoire');

-- --------------------------------------------------------

--
-- Structure de la table `rs`
--

CREATE TABLE `rs` (
  `id` int(11) NOT NULL,
  `link` varchar(1000) NOT NULL,
  `icon` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `rs`
--

INSERT INTO `rs` (`id`, `link`, `icon`) VALUES
(4, 'https://www.instagram.com/astranishoes?igsh=MTFlczdpZ2hoeTdzZA==', 'instagram'),
(5, 'https://www.facebook.com/share/1BWuBQXY7y/?mibextid=wwXIfr', 'facebook'),
(6, 'https://www.linkedin.com/company/astranigroup/', 'linkedin');

-- --------------------------------------------------------

--
-- Structure de la table `slider`
--

CREATE TABLE `slider` (
  `id` int(11) NOT NULL,
  `titre` varchar(1000) NOT NULL,
  `description` varchar(1100) NOT NULL,
  `picture` varchar(1000) NOT NULL,
  `etat` varchar(1000) NOT NULL,
  `classement` varchar(1000) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `slider`
--

INSERT INTO `slider` (`id`, `titre`, `description`, `picture`, `etat`, `classement`) VALUES
(21, 'La gracieuse', 'Pour celles qui avancent avec précision', 'slide_688cdc6040b359.01326734.png', 'active', ''),
(20, 'Le corporate', 'Vos plus belles expériences aux pieds', 'slide_688cdcff727587.85253158.jpg', 'active', '');

-- --------------------------------------------------------

--
-- Structure de la table `sous_categorie`
--

CREATE TABLE `sous_categorie` (
  `id` int(11) NOT NULL,
  `sous_categorie` varchar(100) NOT NULL,
  `categorie_parente` varchar(255) NOT NULL COMMENT 'Nom de la catégorie principale parente (référence categorie.categorie)',
  `description_sc` mediumtext DEFAULT NULL,
  `image_sc` varchar(255) DEFAULT NULL,
  `sort_order_sc` int(11) DEFAULT 0,
  `created_at_sc` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `sous_categorie`
--

INSERT INTO `sous_categorie` (`id`, `sous_categorie`, `categorie_parente`, `description_sc`, `image_sc`, `sort_order_sc`, `created_at_sc`) VALUES
(4, 'Mocassin', 'Homme', NULL, NULL, 0, '2025-07-20 14:22:53'),
(5, 'Richelieu', 'Homme', NULL, NULL, 0, '2025-07-20 14:23:10'),
(6, 'Tennis', 'Homme', NULL, NULL, 0, '2025-07-20 14:23:23'),
(7, 'Bottes', 'Homme', NULL, NULL, 0, '2025-07-20 14:23:38'),
(8, 'Mocassins', 'Femme', NULL, NULL, 0, '2025-07-20 14:23:59');

-- --------------------------------------------------------

--
-- Structure de la table `sous_sous_categorie`
--

CREATE TABLE `sous_sous_categorie` (
  `id` int(11) NOT NULL,
  `sous_sous_categorie` varchar(255) NOT NULL COMMENT 'Nom/Identifiant unique de la sous-sous-catégorie',
  `sous_categorie_parente` varchar(255) NOT NULL COMMENT 'Nom de la sous-catégorie parente (référence sous_categorie.sous_categorie)',
  `description_ssc` mediumtext DEFAULT NULL,
  `image_ssc` varchar(255) DEFAULT NULL,
  `sort_order_ssc` int(11) DEFAULT 0,
  `created_at_ssc` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `static_pages`
--

CREATE TABLE `static_pages` (
  `id` int(11) NOT NULL,
  `page_key` varchar(50) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `sort_order` int(11) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `static_pages`
--

INSERT INTO `static_pages` (`id`, `page_key`, `title`, `content`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
(4, 'mla', 'Mentions légales', 'DENOMINATION SOCIALE : ASTRANI\r\nFORME JURIDIQUE : SARL\r\nN° RCCM : CI-ABJ-03-2024-B12-00479\r\nSIEGE SOCIAL : ABIDJAN, YOPOUGON NIANGON LOKOA, 21 BP 1831 ABIDJAN 21\r\nCAPITAL SOCIAL :  5 000 000 F CFA \r\n', 1, 3, '2025-07-20 14:15:14', '2025-07-20 14:15:14'),
(10, 'pdd', 'Politique de confidentialité', 'Politique de protection des données personnelles d’ASTRANI\r\n\r\nASTRANI, établissement de mode & accessoires met tout en œuvre pour une relation forte et durable en assurant le respect de votre vie privée. \r\nA cet effet, l’établissement s’engage à ce que les traitements de données à caractère personnel qu’il met en œuvre soient conformes à la règlementation en matière protection des données notamment la loi Ivoirienne N°2013-450 du 19 Juin 2013 relative à la protection des données à caractère personnel mais aussi le règlement sur la protection des données personnelles (ci-après « RGPD ») du 27 avril 2016, applicable depuis le 25 mai 2018.\r\n\r\nI.	A qui s’adresse cette politique ?\r\nLa présente politique vous est destinée en tant que personne physique concernée par un traitement de données personnelles mis en œuvre par ASTRANI que vous agissiez en tant que particulier ou dans le cadre de votre activité professionnelle.\r\nElle vous concerne notamment si vous êtes : client, ancien client, prospect, partenaire. \r\n\r\nII.	Comment collectons-nous vos données ?\r\nNous collectons vos données personnelles directement auprès de vous. Toutefois, afin de vérifier et d’enrichir notre base de données, nous sommes également susceptibles de collecter des données personnelles auprès :\r\n-	De nos partenaires avec lesquels vous êtes entré en relation ;\r\n-	Des sites internet et pages des réseaux sociaux contenant des informations que vous avez rendu publiques.\r\n\r\nIII.	Quelles sont les finalités du traitement et les fondements juridiques des traitements que nous mettons en œuvre ?\r\n\r\nASTRANI agit en qualité de responsable de traitement au sens de la règlementation sur la protection des données personnelles. \r\nA cet effet, l’établissement s’engage à respecter toutes les obligations lui incombant résultant de la règlementation applicable au traitement des données personnelles.\r\nNous utilisons vos informations personnelles aux fins décrites ci-dessous\r\nSur le fondement de l’intérêt légitime : La gestion de la relation client et commerciale\r\no	Nous collectons et utilisons vos données personnelles pour la gestion de vos commandes et vos demandes de renseignements concernant un/des produit(s) et/ou une réclamation auprès du service client.\r\no	Nous utilisons également vos données personnelles afin d’améliorer notre connaissance de vos besoins et vos attentes, d’analyser les performances des produits proposés à la vente, des campagnes et des évènements publiés sur le site.\r\n\r\nSur le fondement du consentement : La prospection commerciale par voie électronique.\r\no	Nous collectons vos données personnelles pour vous adresser des communications commerciales.\r\n\r\nIV.	Durée de conservation/ Pendant combien de temps conservons nous vos données ?\r\nUne fois les finalités atteintes, nous ne conservons vos données à caractère personnel qu’uniquement en application des durées légales et pour la durée la plus courte possible.\r\n\r\nType de traitement Durée de conservation \r\nGestion de la relation client et commerciale: 3 ans à compter de la fin de la    relation client\r\nProspection commerciale par voie électronique à destination d’un client: 3 ans à compter de la fin de la relation commerciale\r\nProspection commerciale par voie électronique à destination d’un prospect: 3 ans à compter de la fin de la relation commerciale\r\n\r\nV.	Les destinataires de données personnelles collectées et traitées\r\nPour réaliser les finalités listées ci-dessus, ASTRANI sera amené à communiquer certaines données notamment à certains partenaires commerciaux.\r\n\r\nVI.	Transfert de données \r\nNous n’effectuons pas de transfert de vos données personnelles. \r\n\r\nVII.	Sécurité de vos données\r\nASTRANI attache une grande importance à la protection de vos données à caractère personnel et de votre vie privée. À cet effet, nous prenons toutes les mesures nécessaires afin de renforcer la protection de vos données personnelles.\r\n\r\nVIII.	Droits des personnes concernées\r\nConformément à la règlementation en vigueur, les personnes concernées par les traitements que nous mettons en œuvre disposent d’un droit d’accès, de rectification, d’effacement, de limitation du traitement de leurs données personnelles.\r\n\r\nLes personnes dont nous traitons les données personnelles peuvent à tout moment s’opposer sans motif à la prospection commerciale.\r\nLorsque le traitement a pour fondement juridique « le consentement », elles peuvent à tout moment retirer leur consentement.\r\nLes personnes peuvent s’informer et exercer leurs droits en écrivant à l’adresse suivante : contact@ group-astrani.com \r\n\r\nIX.	Réclamation (plainte) auprès de l’ARTCI\r\nSi vous estimez, après nous avoir contactés, que vos droits sur vos données ne sont pas respectés, vous pouvez adresser une réclamation (plainte) à l’ARTCI.\r\nAdresse Géographique : Abidjan – Marcory Anoumanbo — Adresse Postale :  18 BP 2203 Abidjan 18 – Côte d’Ivoire.\r\nTéléphone : +225 20 34 43 73 / +225 20 34 43 74 –  Fax : +225 20 34 43 75 –  Email: courrier@artci.ci –  Site web : www.artci.ci\r\n\r\nX.	Information relative à la mise à jour de la politique\r\nNous pouvons être amenés à réviser la présente politique pour nous conformer à des évolutions législatives, réglementaires, techniques, commerciales.\r\n\r\nCette politique peut faire l’objet de modifications dans les intérêts légaux et communs, ainsi nous vous recommandons de la consulter régulièrement.\r\n', 1, 2, '2025-08-07 10:10:24', '2025-08-07 10:10:24'),
(11, 'ck', 'Cookies', 'POLITIQUE DE COOKIES\r\n\r\n\r\nUtilisation des cookies et autres traceurs lors de votre visite sur notre site\r\n\r\nPour permettre aux utilisateurs du site de bénéficier des services proposés par le site tels que la consultation de produits, l\'inscription à certains services (newsletters, création de compte personnel, etc.), de l’optimisation de son utilisation et de sa personnalisation (notamment personnalisation des offres) en fonction de l’utilisateur, le site utilise des cookies et autres traceurs.\r\nVous pouvez à tout moment désactiver les cookies auxquels vous avez consenti, et ce gratuitement, à partir des possibilités de désactivation qui vous sont offertes et rappelées ci-après.\r\n\r\n\r\nQu’est-ce qu’un cookie ?\r\n\r\nLe terme « cookie » recouvre différents traceurs pouvant être déposés ou lus sur votre ordinateur, tablette ou smartphone lors de la consultation d\'un site internet, d’une publicité ou de l\'utilisation d\'un logiciel par exemple. \r\nLes cookies vont être utilisés pour reconnaître votre navigateur pendant la durée de validité du cookie concerné et renvoyer au site certaines informations (par exemple un identifiant de session ou le choix d’une langue).\r\nSeul l\'émetteur du cookie concerné est susceptible de lire ou de modifier les informations qui y sont contenues.\r\nIl existe différents types de cookies :\r\n•	des cookies de session qui disparaissent dès que vous quittez le site ;\r\n•	des cookies permanents qui demeurent sur votre équipement terminal jusqu’à expiration de leur durée de vie ou jusqu’à ce que vous les supprimiez à l’aide des fonctionnalités de votre navigateur.\r\nVous êtes informé que, lors de vos visites sur ce site, des cookies peuvent être installés sur votre équipement terminal.\r\nLes catégories de données collectées par l’intermédiaire de ces cookies sont les suivantes :\r\n•	 Identifiant unique associé à la session de navigation sur notre Site,\r\n•	Adresse IP et identifiant de l’Espace Client.\r\n\r\n\r\nFinalités des cookies\r\n\r\nCertains cookies sont indispensables à l’utilisation du site, d’autres permettent d’optimiser l’utilisation du site et de personnaliser les contenus affichés, ainsi les cookies permettent :\r\n•	de mesurer et d’analyser la fréquentation et l\'utilisation du site, de ses rubriques et services proposés, nous permettant de réaliser des études et d\'améliorer l\'intérêt et l\'ergonomie du site et de nos services ;\r\n•	de mémoriser les préférences d\'affichage de votre navigateur (langue utilisée, paramètres d\'affichage, système d’exploitation utilisé, etc.) et d’adapter la présentation du site lors de vos visites, selon les matériels et logiciels de visualisation ou de lecture que comporte votre équipement terminal et qui sont utilisés pour la navigation sur notre site ;\r\n•	de mémoriser les informations relatives, par exemple, à un formulaire que vous avez rempli ou à un service (inscription, accès à votre compte) ou une information que vous avez choisie (services souscrits, contenu de votre panier) ;\r\n•	de vous permettre d\'accéder à des espaces réservés et personnels du site ou de nos services, tels que votre compte personnel, grâce à des identifiants ou des données personnelles vous concernant antérieurement communiquées ;\r\n•	de mettre en œuvre des mesures de sécurité ;\r\n•	d\'adapter et vous adresser des publicités personnalisées qui vous sont spécifiquement destinées par voie de prospection électronique que nous émettons ; ceci grâce aux données à caractère personnel que vous nous communiquez notamment lors de votre inscription ou de l’accès à l’un de nos services et de son utilisation, auxquelles nous associons les cookies que nous émettons.\r\n\r\nComment exercer ou modifier mes choix quant à l’utilisation des cookies ?\r\n\r\nLors de votre première visite sur notre site, il vous est proposé d’accepter ou de refuser l’utilisation de certains cookies.\r\nVous pouvez aussi modifier vos préférences à tout moment, notamment retirer votre consentement, depuis notre bandeau cookies. ASTRANI vous rappelle qu’en cas de refus exprimé pour le dépôt de certains cookies, ASTRANI peut ne pas être en mesure de vous proposer des services personnalisés ou des offres promotionnelles ciblées pour vous.\r\nSachez que si vous acceptez l’utilisation des cookies, cette acceptation sera déposé sur votre équipement.\r\nSi vous ne souhaitez pas que des cookies soient installés ou lus sur votre équipement terminal, un cookie de refus sera déposé sur votre équipement, afin que ASTRANI enregistre l’information selon laquelle vous vous êtes opposé à l’utilisation de cookies. Si vous supprimez ce cookie de refus, il ne sera plus possible de vous identifier comme ayant refusé l’utilisation de cookies. Nous vous demanderons alors d’exprimer à nouveau vos préférences en matière de cookies\r\nDe même, lorsque vous acceptez le dépôt de cookies, un cookie de consentement est installé.\r\nVos choix en matière de cookies sont enregistrés pendant 1 mois à compter du dépôt de cookie considéré sur votre terminal. Passé ce délai, ASTRANI sollicitera de nouveau votre accord pour le dépôt de cookies.\r\n\r\nPartage de l’utilisation de votre terminal avec d’autres personnes\r\n\r\nSi votre terminal est utilisé par plusieurs personnes et lorsqu\'un même terminal dispose de plusieurs logiciels de navigation, nous ne pouvons pas nous assurer de manière certaine que les services et éventuellement publicités destinées à votre équipement terminal correspondent bien à votre propre utilisation de cet équipement terminal et non à celle d\'un autre utilisateur de cet équipement terminal.\r\nLe partage avec d\'autres personnes de l\'utilisation de votre équipement terminal et la configuration des paramètres de votre navigateur à l\'égard des cookies et autres traceurs, relèvent de votre libre choix et de votre responsabilité.\r\n\r\n', 1, 4, '2025-08-20 19:48:52', '2025-08-20 19:48:52');
INSERT INTO `static_pages` (`id`, `page_key`, `title`, `content`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
(9, 'cgv', 'Conditions générales de vente', 'Conditions générales de ventes - ASTRANI\r\nLes présentes Conditions Générales de Vente régissent l\'ensemble des relations entre\r\n•	le vendeur sélectionné sur le site https:// group-astrani.com/ ou sur l’application mobile iOS & Android « Whatsapp Business». Le vendeur est sélectionné en fonction de la zone de livraison ou du lieu de retrait choisi par le client.\r\n(Ci-après dénommé le « Vendeur ») et\r\n•	la personne qui commande un ou des produit(s) sur le site Internet astrani-group.com ou sur l’application « Whatsapp Business ».\r\n(Ci-après dénommée le « Client » ou « Vous »)\r\nPréalablement à toute transaction, le Client reconnaît en avoir pris connaissance et déclare expressément les accepter dès lors qu\'il clique sur le bouton \" Valider et payer ma commande \".\r\nPRÉAMBULE\r\nLe Client peut acheter à distance, via le Site Internet https:// group-astrani.com/ (ci-après désigné le « Site ») ou via l’application mobile iOS & Android « WhatsApp Business » (ci-après désigné l’« Application »), des produits. Le Site ou l’Application est accessible par le Client 24 heures sur 24, 7 jours sur 7 et toute l\'année sauf en cas d\'opérations de maintenance.\r\nIl est précisé que le Site et l’Application sont édités par la société ASTRANI, SARL au capital de 5,000,000 F CFA dont le siège social se situe à Abidjan, dans la commune de Yopougon Niangon Lokoa, immatriculée au registre du commerce et du crédit mobilier et aux fichiers des administrations compétentes en CÔTE D’IVOIRE sous le numéro CI-2024-0069738 N (ci-après désignée « ASTRANI »).\r\nLe Site ou l’Application permet au Client d\'avoir accès à des informations relatives à ASTRANI, et d\'effectuer directement leurs achats auprès d’ASTRANI.\r\nDe la même manière que lorsqu\'un client effectue ses achats dans un magasin physique, les achats qui sont réalisés par le Client via le Site ou l’Application seront conclus directement entre le Vendeur et le Client.\r\n\r\n1. OBJET\r\nLes Conditions Générales de Vente visent à décrire les modalités de vente à distance de biens et services entre le Vendeur et le Client. Elles expriment l\'intégralité des obligations et des droits des Parties. Le Client dispose de la faculté de les imprimer.\r\n\r\n2. GÉNÉRALITÉS\r\n2.1 Pleine capacité juridique du Client\r\nEst Client, au titre des Conditions Générales de Vente, toute personne physique, âgée d\'au moins 18 ans ou disposant de l\'autorisation de la personne habilitée à la date de la validation de sa commande. Le Client est un consommateur, c\'est à dire qu\'il agit à des fins qui n\'entrent pas dans le cadre de son activité commerciale, industrielle, artisanale ou libérale. Ce dernier reconnaît avoir la pleine capacité juridique pour s\'engager au titre des Conditions Générales de Vente.\r\n2.2 Identification du client \r\nToute commande doit faire l’objet d’une identification du client.\r\nAinsi, lors de la première commande et afin de personnaliser son environnement, une adresse électronique et un mot de passe peuvent être saisis par le Client. Un contrôle d\'unicité et d\'identifiant est alors effectué par le système. En cas de perte du mot de passe, le Client peut cliquer sur le lien \" mot de passe oublié ? \" et saisir son adresse électronique. Le Client reçoit par courrier électronique un lien permettant d\'initialiser son mot de passe. Ce mot de passe ne sert en aucun cas à effectuer un quelconque paiement. Ce mot de passe, strictement confidentiel, sera demandé au Client non authentifié avant chaque transaction. Pour chaque commande, le Client aura la possibilité se connecter en entrant son identifiant et son mot de passe dans l’espace dédié à cet effet.\r\n2.3 Champ d\'application, opposabilité et durée des Conditions Générales de Vente\r\nLe Client reconnaît avoir pris connaissance des Conditions Générales de Vente et déclare expressément les accepter. Cette acceptation sera donnée à chaque commande dès lors que le Client a cliqué sur le bouton \"Valider et payer ma commande \". En ce sens, le Client accepte sans réserve l\'intégralité des stipulations prévues dans lesdites conditions, à l\'exclusion de toutes autres. Les Conditions Générales de Vente sont celles en vigueur à la date de la validation de la commande par le Client. Les Conditions Générales de Vente sont valables pour la durée nécessaire à la fourniture des biens et services souscrits, jusqu\'à l\'extinction de leurs garanties. Le fait que le Vendeur ne se prévale pas à un moment donné d\'une quelconque des clauses des Conditions Générales de Vente ne peut être interprété comme valant renonciation à se prévaloir ultérieurement d\'une quelconque desdites clauses. \r\n2.4 Preuve\r\nSauf preuve contraire apportée par le Client, les systèmes d\'enregistrement automatique du Site ou de l’Application sont considérés comme valant preuve de la nature, du contenu et de la date du contrat de vente.\r\n2.5 Modification des Conditions Générales de Vente\r\nLe Vendeur se réserve la possibilité d\'adapter ou de modifier à tout moment les Conditions Générales de Vente. En cas de modification, il sera appliqué à chaque commande les Conditions Générales de Vente en vigueur au jour de la commande. Aussi, le Client est invité à les consulter régulièrement afin de se tenir informé des évolutions les plus récentes.\r\n\r\n3. CARACTÉRISTIQUES DES PRODUITS ET PRIX\r\n3.1 Consultation des caractéristiques des produits et services\r\nLe Vendeur présente les produits et services ainsi que leurs descriptifs détaillés permettant au Client de connaître, avant la prise de commande définitive, leurs caractéristiques essentielles.  \r\nLe Client reconnaît avoir pris connaissance, au moment de la passation de commande, des conditions particulières de vente énoncées sur la fiche du produit (dénomination, prix, composants, quantité, couleur, particularités des produits, coût des prestations et limitation de certaines catégories de produits) et déclare expressément les accepter sans réserve. \r\nToutefois, eu égard au mode de présentation numérique des Produits sur le réseau Internet, notamment en raison des limitations techniques des rendus de couleur d\'un équipement informatique, il est possible que la perception par le Client de la représentation photographique des Produits et notamment de la couleur des teintes de cuir ne corresponde pas exactement.\r\n3.2 Disponibilité des produits / validité de l\'offre\r\nLes offres des produits et les prix sont valables tant qu\'ils sont visibles et disponibles (= présence de la mention « En stock »). Un produit devenu indisponible est indiqué par la mention « En rupture de stock ». Il est néanmoins précisé que le simple fait d\'ajouter un produit dans le panier ne vaut pas validation de la commande. Autrement dit, le produit peut devenir indisponible entre le moment de l\'ajout dans le panier et la validation de la commande par le Client. \r\nLe Vendeur mettra en œuvre tous ses efforts pour que les produits proposés au moment de la commande soient disponibles. Toutefois, si lors de la préparation de la commande, un ou plusieurs produits commandés deviennent indisponibles, le Vendeur informera le client de cette indisponibilité. \r\n3.3 Prix\r\nLes prix indiqués dépendent du lieu de livraison ou du lieu de retrait choisi par le Client et ne peuvent en aucun cas s\'appliquer sur les autres pages du Site ou de l’Application. Les prix et la disponibilité des produits peuvent donc varier en fonction de la zone géographique.\r\nLe Vendeur peut proposer des prix et promotions différents en fonction du support utilisé (Site ou Application), ceci afin de promouvoir l’un ou l’autre.\r\nLes prix des produits peuvent évoluer entre le moment de la passation de la commande et le jour du retrait ou de la livraison des produits. En cas de modification de prix (à la hausse ou à la baisse), il sera appliqué à chaque commande les prix en vigueur au jour de la commande (et non au jour du retrait ou de livraison des produits). \r\nLes prix des produits et services présentés sont indiqués en Euros, Dollars, FCFA en fonction du choix du client. Les prix des produits ne comprennent pas les frais de communication liés à l\'utilisation du Site ou de l’Application. \r\nSauf stipulation expresse, le Vendeur ne rembourse en aucun cas la différence de prix entre les prix qu’il pratique et ceux pratiqués par ses concurrents (site Internet ou magasin).\r\nEn cas d\'erreur de saisie, d\'impression ou de calcul laissant apparaître un prix nettement inférieur au prix normalement pratiqué, la commande, même si elle a fait l\'objet d\'une confirmation automatique par le Vendeur, sera annulée. Le Client sera informé dans les meilleurs délais afin qu\'il puisse, s\'il le souhaite, repasser une commande au prix normalement pratiqué. \r\n3.4 Promotions et Avantages (Fidélité et Partenaires)\r\nLes promotions (vente avec réduction de prix, ...) ainsi que les Avantages Fidélité et Partenaires (remises octroyées aux membres de la communauté ASTRANI ainsi qu’aux partenaires de ASTRANI) proposés peuvent être limités selon les disponibilités décidées par ASTRANI. Le Vendeur peut également indiquer une limite différente à celle susmentionnée sur le Site ou sur l’Application. Au-delà de ces limites, le Client devra payer le prix des produits sans bénéficier des avantages liés à ces produits. Seules les offres figurant sur le Site ou l’Application sont valables. \r\n\r\n4. COMMANDE\r\n4.1 Rubrique \" Mon compte \"\r\n4.1.1 Création du compte\r\nLa création d’un compte doit être effectuer exclusivement à partir du Site. En cas de problème, le Client a la possibilité de se reporter à la page d\'aide (FAQ). Pour créer son compte, le Client doit renseigner, d\'une part son nom, prénom, son adresse électronique et un mot de passe. Ces éléments sont confidentiels. Le Client sera seul responsable des conséquences de l\'utilisation de son compte, et ce jusqu\'à la désactivation de celui-ci. Le Client s\'engage à fournir des informations véritables et sincères et à renseigner tout changement le concernant via la rubrique \" mon compte \". Ces informations sont nécessaires à la gestion des commandes et à la relation commerciale entre le Vendeur et le Client. En conséquence, le défaut de fourniture des informations sollicitées équivaut à renoncer à la création d\'un compte. \r\n4.1.2 Désactivation du compte \r\nEn cas de non-respect des Conditions Générales de Vente par le Client, le Site se réserve la faculté de désactiver, de plein droit et sans indemnité, le compte du Client sans avoir à respecter de préavis, après l\'envoi d\'un courrier électronique resté sans effet pendant plus de 30 jours. \r\nNéanmoins, il est précisé que dans le cas d\'un manquement ou d\'une fraude manifeste et significatif(ve) de la part d\'un Client, la désactivation du compte se fera de plein droit, sans préavis, sans formalité et sans indemnité.\r\nLe Client qui souhaite désactiver son compte le fera par courrier électronique. La désactivation du compte sera réalisée dans un délai maximum de 10 jours à compter de la réception de ce courrier. \r\n4.2. Validation de la commande par le Client \r\nChaque article doit être ajouté au panier. Un récapitulatif qui reprend tous les éléments du panier s’affiche en cliquant sur l’icône « panier ». Le Client peut à ce stade, vérifier, modifier et supprimer les produits sélectionnés. Le Client valide ensuite son panier par un \" clic \" sur le bouton \" Passer à la caisse \". Toute commande non validée ne pourra être honorée. Ainsi, le simple fait d\'ajouter un produit dans le panier ne vaut pas validation de la commande. Après avoir validé sa commande, le Client confirme ensuite son mode de réception des produits, en fonction des options proposées par le Vendeur, et rentre les données correspondantes à son moyen de paiement puis reconnaît son obligation de paiement selon les modalités décrites à l’article 5.\r\nLe Vendeur recommande au Client de conserver une trace des données relatives à sa commande sur support papier ou sur un support informatique fiable. Il est précisé que pour pouvoir valider sa commande, le montant total du panier du Client doit être supérieur ou égal au montant qui est précisé sur la page du Vendeur. \r\n4.3. Confirmation de la commande par le Vendeur \r\nLe Vendeur confirme la prise en compte de la commande du Client par l\'envoi d\'un courrier électronique automatique reprenant :\r\n•	Les caractéristiques essentielles des produits commandés,\r\n•	L\'indication du prix,\r\n•	Le cas échéant, les difficultés ou réserves relatives à la commande passée.\r\n\r\nLe Vendeur pourra demander au Client des justificatifs d\'identité. Dans ce cas, la commande ne sera confirmée qu\'à compter de la réception et validation de ces pièces. Le délai de préparation de la commande peut être influencé par tout retard dans la transmission de ces informations. En cas de non-fourniture des pièces avant le jour de retrait de la commande, le Vendeur se réserve le droit d\'annuler la commande. En outre, le Vendeur se réserve la possibilité de ne pas confirmer la commande, notamment en cas de refus d\'autorisation de paiement de la part des organismes officiellement accrédités ou en cas de non-paiement d\'une commande précédente ou de litige de paiement en cours d\'administration, en cas de problème concernant la commande reçue, en cas de commande incomplète, de problème prévisible concernant la fourniture du produit, ou en présence d\'une procédure de retrait ou de rappel engagée concernant un ou plusieurs des produits commandés. Le Vendeur en informera le Client par courrier électronique. Le défaut de confirmation par le Vendeur ne saurait s\'analyser comme valant confirmation et acceptation de la commande.\r\n4.4. Modification de créneau de livraison ou annulation de la commande \r\nSi le Client souhaite modifier le créneau de sa commande ou annuler sa commande, il est invité à contacter par téléphone ou courrier électronique le service client du Vendeur (cf. article 10.1).\r\nLe Client dispose dans ce cas d’un délai de 2 jours avant le jour de la livraison (avant 21h30) pour reporter le créneau horaire, la date de livraison de sa commande. Si le délai n’est pas respecté, la commande sera expédiée, facturée et livrée au créneau que le Client a choisi lors de la validation de sa commande. \r\nIl est précisé que si la commande est déjà en cours de préparation ou est déjà préparée, le Client ne pourra pas modifier ou annuler sa commande.\r\nLe Client n’a pas la possibilité d’avancer le créneau ou la date de livraison de la commande. \r\n4.5. Précommandes\r\nCertains produits ne sont pas encore disponibles à la vente et peuvent être éligibles à la précommande sur le site https:// group-astrani.com/.\r\nLa précommande permet de réserver certains produits avant la date de leur sortie officielle. Une fois que le Vendeur reçoit le stock, le Client sera livré selon les modalités choisies.\r\nLe Client sera débité au moment de sa confirmation de commande. En cas d\'annulation par le Client, la commande sera remboursée dans un délai de quatorze (14) jours.\r\nIl est entendu que le Vendeur pouvant pratiquer des livraisons en quantités limitées, la date de réception de la commande du Client pourra être différente de la date de sortie officielle du produit. Le Client est donc informé et accepte que les dates de sorties des produits précommandés puissent être modifiées par le Vendeur. Dans ce cas, le Client sera informé de ce changement de date par courriel.\r\nAutrement dit, la date d\'arrivée en stock communiquée par le Vendeur n’est donnée qu’à titre indicatif, la responsabilité du Vendeur ne pourrait donc être engagée en cas de retard par rapport à la date initialement communiquée au Client.\r\nLe prix annoncé pour les produits en précommande peut augmenter ou diminuer avant la date de sortie officielle du produit. Toutefois, le Client sera débité du prix pratiqué au moment où il passera sa précommande.\r\n\r\n5. PAIEMENT\r\nLe Client reconnaît explicitement son obligation de paiement à l\'occasion de la validation de la commande\r\nAutrement dit, le Client reconnaît que la passation d\'une commande entraîne le paiement de celle-ci :\r\n•	En cliquant sur le bouton \" payer ma commande \" si le Client paie en ligne  \r\nEn cas de paiement en ligne, il est précisé que le montant de la commande sera débité dans un délai de 48h suivant la validation de la commande.\r\n \r\n5.1. Description des moyens de paiement acceptés par le Vendeur\r\n5.1.1 Carte bancaire\r\nLes cartes bancaires acceptées sont les cartes ouvertes dans les établissements bancaires ou de paiements. Le Client doit renseigner les références de sa carte bancaire N° de la carte, date d\'expiration, cryptogramme).\r\n\r\n5.1.2. Paiement par mobile money\r\nEn choisissant le paiement via mobile money, le Client sera automatiquement dirigé sur son compte mobile money. Le Client doit alors entrer les informations de connexion liée à son compte Orange money. \r\n \r\n5.2 Défaut de paiement\r\nLe Client garantit au Vendeur que le moyen de paiement utilisé est en cours de validité et n\'est pas issu d\'une opération frauduleuse. Dans le cas d\'une commande qui n\'aurait pas été réglée totalement ou partiellement par le Client, le Vendeur s\'engage à en informer le Client par courrier électronique et à lui demander d\'y remédier. A défaut de réponse ou de solution avant la date de retrait de la commande, le Vendeur se réserve le droit notamment de refuser d\'honorer une commande, d\'annuler toutes les commandes en cours ou de suspendre le compte du Client. De plus, le Vendeur s\'autorise à suspendre toute commande en cas de refus d\'autorisation de paiement de la part des organismes financiers.\r\n5.3 Sécurisation des moyens de paiement\r\nToutes les transactions bancaires s\'effectuent d\'une manière sécurisée. En effet, le Vendeur utilise le protocole https://cinetpay.com/ de son prestataire CINETPAY qui crypte l\'information afin de protéger toutes les données liées aux informations personnelles et aux moyens de paiement. Les informations communiquées lors de la passation de la commande (numéro de carte et date de validité) ne seront pas stockées sur les serveurs du Site ou de l’Application. Pour accroître la sécurité, le Client devra communiquer ces informations à chaque nouvelle commande. Par exception, si le Client y a préalablement consenti ses données bancaires seront enregistrées. Ainsi, pour ses prochaines commandes le Client devra uniquement renseigner le cryptogramme visuel se trouvant sur sa carte bancaire.\r\n5.4 Facture \r\nLe Client a la possibilité de télécharger sa facture et /ou de l\'imprimer dans la rubrique \" Mes commandes \".\r\n\r\n6. RETRAIT / LIVRAISON\r\nLe Vendeur peut proposer différentes options au Client concernant la réception de sa commande :\r\n•	Soit la mettre à sa disposition au point retrait du Vendeur,\r\n•	Soit livrer à l’adresse indiquée par le Client.\r\n\r\nDès lors que le Vendeur propose l’une ou l’autre des options, le Vendeur le spécifie.\r\n6.1. Livraison\r\nSi le Vendeur propose la livraison à domicile, les produits sont livrés à l\'adresse de livraison indiquée par le Client lors du processus de commande, dès lors que cette adresse fait partie de la zone de livraison du Vendeur. Le Client s\'engage donc à réceptionner les produits à l\'adresse indiquée sur le bon de commande. La livraison s\'entend du transfert au Client de la possession physique ou du contrôle du bien.\r\nIl appartient au Client de vérifier l\'exactitude des informations saisies avant la validation de la commande (adresse, ville, code, postal, numéro de Bâtiment, étage). En cas d\'erreur dans le libellé des coordonnées du Client destinataire (notamment nom, prénom, numéro et nom de rue, code postal, nom de ville, numéro de téléphone ou adresse électronique), ni le Vendeur, ni le livreur ne sauraient être tenus responsables de l\'impossibilité dans laquelle ils pourraient être de remettre la commande.\r\nLa commande est livrée en une seule fois. Le Vendeur se réserve néanmoins la possibilité de fractionner la commande du Client en plusieurs expéditions sans coût supplémentaire pour le Client. Si le fractionnement est demandé par le Client, les frais de port de chaque expédition seront à sa charge.\r\nRappel : Le Vendeur se réserve le droit de refuser d\'effectuer une livraison ou d\'honorer une commande émanant d\'un consommateur qui n\'aurait pas réglé totalement ou partiellement une commande antérieure ou avec lequel un litige de paiement subsisterait.\r\n \r\n6.1.1 Conditions de livraison\r\nLa livraison s’entend au pas de la porte de l’adresse indiquée par le Client et en présence de celui-ci ou de toute personne habilitée à réceptionner la marchandise. Les livreurs ne sont pas tenus d’entrer dans le domicile du Client sauf autorisation du client. Le Vendeur se réserve le droit de ne pas donner suite à une commande venant d\'un Client qui ne pourrait pas justifier de son adresse de livraison sur simple demande du Service Clients ou du livreur.\r\nLe Client accepte de faire la preuve de son identité, en cas de demande du livreur, par une pièce officielle en vigueur et en communiquant si nécessaire, le numéro de commande qui a été attribué par le système à sa commande et qui lui a été communiqué dans le courrier électronique de confirmation de la réception de la commande.\r\nSi le Client est dans l\'impossibilité de réceptionner lui-même la commande, il devra mandater, pour le représenter, un tiers muni d\'un pouvoir et de la photocopie de la carte d\'identité dudit Client.\r\nAucune demande de remise des produits commandés ne pourra être honorée si les conditions indiquées ci-dessus ne sont pas respectées par le Client.\r\nEn cas de livraison sur le lieu de travail du Client, le Client devra prendre toutes les précautions nécessaires afin que le livreur puisse lui remettre la commande et que le Client puisse la réceptionner.\r\nLe Vendeur ne peut être tenu responsable de la remise de la commande à un tiers présent à l’adresse de livraison déclarée par le Client lors de la validation de la commande.\r\nLa livraison de deux commandes ou plus au domicile d\'un même client (personnes vivant sous le même toit) le même jour, sur le même créneau ou sur un créneau de livraison différent que celui choisi pour la première commande donnera lieu à la facturation d\'autant de forfaits livraison à domicile, sauf accord exprès contraire du Service Clients du Vendeur.\r\nDès la livraison de la commande au Client à l\'adresse indiquée et après la transmission au livreur des informations d’identification du client, l’obligation de livraison sera effectuée. Le Vendeur décline ainsi toute responsabilité en cas de perte ou de vol ultérieurs.\r\n \r\n6.1.2. Frais de livraison\r\nDes frais de livraison peuvent être exigés en fonction de l’adresse de livraison indiquée par le client. Le cas échéant, le montant des frais de livraison est variable en fonction de l’adresse de livraison indiquée par le client. Les frais de livraison sont calculés automatiquement et indiqués au moment du choix de la validation de la commande.\r\nAutrement dit, le Client peut connaître le montant des frais de livraison en cliquant sur le lien \"Modifier\" ou en consultant la page \"Panier\". \r\n6.2.3. Réception des produits\r\nLe Client s’engage à être présent à l’adresse de livraison indiquée, le jour et pendant toute la durée du créneau horaire choisi. Le Client s\'engage à vérifier les produits livrés. Le Client devra particulièrement compter le nombre de produits / colis qui lui sont remis.\r\nEn cas d’absence du Client lors de la livraison, le Service Clients du Vendeur contactera le Client afin d’arrêter une nouvelle date de livraison. Des nouveaux frais de livraisons seront alors à la charge du Client. Le Vendeur recommande donc au Client de prévenir le Service Clients du Vendeur en cas d’empêchement, et ce au moins 24 heures avant.\r\n6.1.4. Gestion des litiges\r\nEn cas de litige, les emballages d\'origine devront être conservés jusqu\'à résolution de ce dernier. Le Vendeur conseille au Client d\'en informer le Service Clients dans un délai maximum de 24 heures à compter de la livraison.\r\nEn cas d\'incident lors de la livraison, le Client doit contacter le Service Clients du Vendeur en présence du livreur afin d\'indiquer les dégâts survenus lors de la livraison. Le Client devra ensuite, dans les plus brefs délais, confirmer l\'incident par courrier électronique à l\'adresse du Service Clients. Une personne du Service Clients du Vendeur prendra alors contact avec le Client afin d\'établir les éventuelles modalités de réparation des dégâts.\r\nLe Vendeur est susceptible de faire passer un expert au domicile du Client pour valider ou non la conformité de la livraison.\r\nLe Vendeur s\'engage à apporter une réponse à toutes demandes ou réclamations dans un délai maximum de 10 jours à partir de la date de réception de celles-ci.\r\nIl est précisé que le litige éventuel pourra être géré directement par le livreur qui prendra dans ce cas directement contact avec le Client.\r\n \r\n6.1.5. Délai de livraison\r\n6.1.5.1 Généralités\r\nPour toute commande sur le site ou l’application, les délais et frais de livraison varient en fonction du service de livraison choisi par le client et de la localisation du client. L’ensemble des modalités de livraison seront précisées au Client lors de la validation de la commande. \r\nLe Vendeur mettra alors en œuvre ses meilleurs efforts afin de respecter les délais de livraison des produits commandés. Dans l\'hypothèse où ces délais ne pourraient pas être tenus, le Client en sera informé par tous moyens tels que notamment courrier électronique, SMS ou téléphone.\r\nEn cas de retard de livraison, le Vendeur suggère au Client de lui signaler ce retard en contactant le Service Clients afin de convenir ensemble d’une meilleure solution.\r\n\r\n7. RESERVE DE PROPRIETE ET TRANSFERT DES RISQUES\r\nIl est convenu que les produits qui seront livrés ou remis et facturés au Client resteront la propriété du Vendeur jusqu\'au paiement intégral de leur prix. Le défaut de paiement pourra entraîner la revendication des produits par le Vendeur. Les dispositions ci-dessus ne font pas obstacle, à compter de la remise, au transfert au profit du Client des risques de perte ou de détérioration des produits ainsi que des dommages qu\'ils pourraient occasionner.\r\n\r\n8. DROIT DE RETRACTATION\r\n8.1 Le droit de rétractation \r\nLe client dispose d\'un délai de dix (10) jours pour exercer son droit de rétractation du contrat conclu à distance sans avoir à motiver sa décision.\r\nLe Client doit notifier au Vendeur sa décision de rétractation en lui adressant, avant l\'expiration du délai susvisé, une déclaration dénuée d\'ambiguïté, exprimant sa volonté de se rétracter.\r\nLe délai d\'exercice du droit de rétractation expire dix (10) jours après le jour où le Client, ou un tiers désigné par le Client, prend physiquement possession des produits. \r\n\r\n8.2 Conditions de retour des Produits\r\n8.2.1. Généralités\r\nLe Client devra restituer le ou les produit(s) faisant l\'objet de la rétractation au Vendeur, sans retard excessif et, en tout état de cause, au plus tard dix (10) jours suivant la date de communication de sa décision de se rétracter. Ce délai est réputé respecté si le Client restitue le ou les produit(s) avant l\'expiration du délai de dix (10) jours. \r\nLe retour du ou des produits s\'effectue dans leur emballage d\'origine, et en bon état, accompagnés de tous les accessoires éventuels et de la documentation. Le ou les produit(s) doit/doivent être en parfait état de revente. Autrement dit, tout produit incomplet ou endommagé par le Client suite à des manipulations autres que celles nécessaires pour établir sa nature, ses caractéristiques et son bon fonctionnement ne sera pas remboursé. \r\n \r\n8.2.2. Modalités de retour \r\nDans le cas d’une livraison, le Client est invité à renvoyer le ou les produit(s) à l’adresse indiquée par le vendeur. Le Vendeur conseille au Client de contacter le Service Clients afin d’obtenir l’adresse à laquelle renvoyer le colis. \r\nDans le cas où le client renvoie le produit par voie postale, Les frais postaux sont à la charge du Client. \r\nDans le cas d’un retrait, le Client devra se présenter dans le point de retrait du Vendeur où il a retiré sa commande avec le ou les produit(s) concerné(s) et la facture d\'achat qu\'il aura préalablement imprimé depuis la rubrique \" mon compte \". Il pourra également être demandé de présenter la carte bancaire ayant servi au paiement. \r\nDans le cas du choix d’un transporteur spécialisé mandaté par le Vendeur, le transporteur conviendra directement avec le Client d’un rendez-vous. Après acceptation du devis par le Client, le Vendeur déduira le montant forfaitaire visé ci-dessus de la somme à rembourser. \r\n\r\n8.3 Le remboursement\r\nEn cas d\'exercice du droit de rétractation par le Client, le Vendeur est tenu de rembourser la totalité des sommes versées par le Client y compris les frais de livraison, sans retard injustifié et au plus tard dans les dix (10) jours à compter de la date à laquelle il est informé de la décision du Client de se rétracter. Néanmoins, le Vendeur peut différer le remboursement jusqu\'à récupération des biens ou jusqu\'à ce que le Client ait fourni une preuve de l\'expédition de ces biens, la date retenue étant celle du premier de ces faits.\r\nLe Vendeur procédera au remboursement en utilisant le même moyen de paiement que celui que le Client aura utilisé pour la transaction initiale, sauf si le Client consent expressément d\'un moyen différent proposé par le Vendeur. \r\nIl est précisé qu\'un produit ayant bénéficié d\'un avantage promotionnel sera remboursé au prix réellement payé par le Client ou qui aurait dû être payé s\'il ne répond plus aux conditions pour en bénéficier. De même, en cas de demande de remboursement d\'un produit ayant bénéficié d\'un Avantage octroyé à un partenaire du vendeur, le montant des réductions octroyées sera automatiquement déduit du montant à rembourser si l’Avantage a déjà été utilisé. \r\nLe Client prend connaissance et accepte le fait qu\'il supporte l\'intégralité des coûts de renvoi en cas d\'exercice de son droit de rétractation. \r\n8.4 Les exclusions\r\nTout droit de rétractation est notamment exclu :\r\n•	pour la fourniture de produits pleinement exécutés avant la fin du délai de rétractation et dont l\'exécution a commencé après accord préalable exprès du Client et renoncement exprès à son droit de rétractation ;\r\n•	pour la fourniture de produits confectionnés selon les spécifications du Client ou nettement personnalisés ;\r\n•	pour la fourniture de produits qui, après avoir été livrés et de par leur nature, sont mélangés de manière indissociable avec d\'autres articles.\r\n\r\n9. GARANTIES\r\nLe Vendeur est seul responsable vis-à-vis de son Client des garanties de conformité légale ou contractuelle ou des vices cachés.\r\n\r\n9.1 Garanties légales dues par le Vendeur\r\n9.1.1 Rappel des textes législatifs\r\nLe Vendeur s\'engage à remettre au Client un bien ou un service conforme à sa demande.  \r\n9.1.2 Mise en œuvre de la garantie légale de conformité\r\nPour faire jouer la garantie légale de conformité, le Vendeur indiquera au Client les modalités pratiques de renvoi du bien si sa mise en conformité ne peut intervenir sur le lieu où le bien se trouve.\r\nSi le bien peut faire l\'objet d\'un renvoi par voie postale, sans entraîner pour le Client d\'inconvénient majeur ou des frais disproportionnés au regard de sa valeur, le Client expédie ce bien au Vendeur par cette voie. Les produits retournés par voie postale doivent l\'être dans un emballage permettant un transport dans de bonnes conditions. Dans ce cas, les frais de renvoi du produit seront remboursés au Client sur la base du tarif facturé et sur présentation des justificatifs.\r\nLe client dispose d’un délai de 14 jours à compter de la délivrance du bien pour obtenir la mise en œuvre de la garantie légale de conformité en cas d’apparition d’un défaut de conformité. Durant ce délai, le client n’est tenu d’établir que l’existence du défaut de conformité et non la date d’apparition de celui-ci. \r\nLa garantie légale de conformité donne au consommateur droit à la réparation ou au remplacement du bien dans un délai de trente jours suivant sa demande, sans frais et sans inconvénient majeur pour lui.\r\n\r\n10. RELATION CLIENT\r\n10.1. Service Clients\r\nPour toute question, information ou réclamation, une rubrique « Contacts » est disponible en ligne : https:// group-astrani.com/contact.php \r\nVous pouvez également vous adresser au Service Client :\r\n•	Par téléphone au +2250103068605\r\n•	Par courriel : contact@ group-astrani.com\r\n\r\n10.2. Données à caractère personnel\r\nConformément à la Réglementation relative à la protection des données à caractère personnel, le Client est informé que ASTRANI, en tant que responsable du traitement, met en œuvre un traitement de données à caractère personnel.\r\nPour en savoir plus sur ce traitement de données à caractère personnel et sur l’étendue de leurs droits, les Clients sont invités à se reporter à la Politique de protection des données personnelles, accessible à l’adresse : Politique de confidentialité - Astrani  \r\n\r\n11. PROPRIETE INTELLECTUELLE\r\nLes textes et les éléments graphiques, leur assemblage dans le Site ou dans l’Application, et le Site lui-même sont la propriété exclusive de ASTRANI et sont protégés au titre de la législation applicable en matière de droit d\'auteur. Les logos, signes distinctifs de ASTRANI sont protégés au titre du droit des marques. Toute détérioration des éléments présents sur le Site ou sur l’Application ou du Site ainsi que, en l\'absence d\'autorisation expresse, toute reproduction, téléchargement, copie, modification, utilisation commerciale, totale ou partielle, des différents éléments du Site ou de l’Application sont interdits et exposent son ou ses auteurs à des poursuites. Les Conditions Générales de Vente n\'autorisent en aucun cas la reproduction, la modification ou l\'utilisation commerciale des différents éléments du Site ou de l’Application.\r\nEn accédant au Site ou à l’Application, l’éditeur du Site ou de l’Application Vous accorde une licence d\'utilisation aux conditions suivantes :\r\n•	un droit d\'usage privé, personnel et non transmissible sur le contenu du Site ou de l’Application ou l\'un des éléments qui le composent,\r\n•	un droit de reproduction pour stockage aux fins de reproduction sur un écran monoposte, en un exemplaire, pour copie de sauvegarde ou tirage papier, \r\n•	toute utilisation de documents issus du Site ou de l’Application doit mentionner sa source. Toute autre utilisation est interdite, notamment les utilisations à des fins commerciales, une utilisation en réseau, l\'extraction répétée et systématique d\'éléments du Site ou de l’Application réalisés en contravention des dispositions concernant la protection juridique des bases de données. \r\nToute utilisation du Site ou de l’Application en contradiction avec les dispositions du présent article est constitutive d\'un délit de contrefaçon, dont il pourra être demandé à la personne ayant commis un tel délit («Contrefacteur »), d\'en répondre. Des sanctions civiles et pénales peuvent être prononcées à l\'encontre de tout Contrefacteur.\r\n\r\n12. RESPONSABILITE\r\n12.1 Généralité\r\nLa fiche détaillée du produit est la seule source contractuelle. Les produits étant en constante évolution, le vendeur peut modifier sans préavis les emballages des produits, la composition technique et les caractéristiques des références produits. \r\nLe Vendeur peut s\'exonérer de tout ou partie de sa responsabilité en apportant la preuve que l\'inexécution ou la mauvaise exécution du contrat est imputable soit au Client, soit au fait, imprévisible et insurmontable, d\'un tiers au contrat, soit à un cas de force majeure (telle que définie par la réglementation).\r\n12.2 Fonctionnement et utilisation du Site ou de l’Application\r\nASTRANI n’est tenu que d\'une obligation de moyens en ce qui concerne le fonctionnement et la continuité du Site ou de l’Application. ASTRANI ne peut en aucun cas être tenus responsables :\r\n•	des vitesses d\'accès au Site ou à l’Application, des vitesses d\'ouverture et de consultation des pages du Site ou de l’Application, de ralentissements externes, de la suspension ou de l\'inaccessibilité du service, de l\'utilisation frauduleuse par des tiers de toutes les informations mises à disposition sur le Site ou l’Application ;\r\n•	pour des faits dus à un cas de force majeure, des pannes et des problèmes d\'ordre technique concernant le matériel, des programmes, des logiciels de réseau Internet pouvant, le cas échéant, entraîner la suspension ou la cessation du service ;\r\n•	si le service proposé par le Site ou l’Application s\'avère incompatible ou présente des dysfonctionnements avec certains logiciels, configurations, systèmes d\'exploitation ou équipements utilisés par le Client.\r\nIl incombe au Client de protéger ses équipements techniques notamment contre toute forme de contamination par des virus et/ou de tentative d\'intrusion et d’effectuer toutes sauvegarde de ses données, ASTRANI ne peut en être tenu pour responsable.\r\nLe Client est seul responsable de l\'utilisation qu’il peut faire des services proposés et ne saurait tenir responsable ASTRANI pour toute réclamation et/ou procédure faite à son encontre.\r\nPar ailleurs, le Client s\'engage à faire son affaire personnelle de toute réclamation et/ou procédure formée contre ASTRANI et qui se rattacherait à son utilisation du service.\r\nASTRANI se réserve le droit d\'apporter à ses services toutes les modifications et améliorations qu\'il jugera nécessaires ou utiles et ne sera pas responsable des dommages de toute nature pouvant survenir de ce fait. Par ailleurs, ASTRANI se réserve le droit, sans préavis ni indemnité, d\'arrêter temporairement ou définitivement un service ou l\'ensemble des services proposés sur le Site. ASTRANI ne sera pas responsable des dommages de toute nature pouvant survenir de ce fait.\r\n\r\n13. LIEN EXTERNE\r\nLe Site ou l’Application peut contenir des liens hypertextes allant vers d\'autres sites Internet, lesquels sont soumis à leurs propres règles d\'utilisation et notamment concernant l\'utilisation de vos données personnelles. Il est conseillé au Client de prendre connaissance des règles d\'utilisation de ces sites et notamment de celles applicables à leurs données personnelles. Le ASTRANI ne prend aucun engagement concernant ces autres sites Internet auquel le Client pourrait avoir accès via le Site ou l’Application, notamment en ce qui concerne leur contenu, fonctionnement, ou accès, et quant à l\'utilisation des données personnelles du Client par ces derniers.\r\n\r\n14. CONTENU ILLICITE/BONNES MŒURS\r\nToute action du Client qui aurait pour but de restreindre ou empêcher un autre client d\'utiliser ou de profiter du Site ou de l’Application est strictement interdite. Le Vendeur rappelle que le Client ne pourra utiliser le Site ou l’Application qu\'à des fins légales et qu\'il lui est interdit de publier ou de transmettre par le Site ou l’Application tout élément illicite, préjudiciable, diffamatoire, pornographique, haineux, raciste ou autrement attentatoire à la dignité humaine. Au cas où ASTRANI serait informé de la présence de contenus illicites sur le Site ou l’Application, il serait en droit d\'en supprimer immédiatement le contenu. ASTRANI se réserve par ailleurs la possibilité de prendre toutes les mesures nécessaires pour faire respecter ses droits. Le Site ou l’Application est en droit d\'effectuer une surveillance électronique des documents affichés et des zones publiques pour vérifier leur conformité aux exigences ci-dessus. Il est également interdit de recueillir ou de stocker des informations personnelles sur d\'autres clients. Le Vendeur se réserve le droit de ne pas honorer les commandes contrevenant à l\'ordre public ou aux bonnes mœurs.\r\n\r\n15. DROIT APPLICABLE / RECLAMATIONS ET LITIGES\r\nLes Conditions Générales de Vente sont soumises au droit Ivoirien. \r\nEn cas de litiges, le Client peut tout d\'abord contacter le Service Clients du Vendeur afin de rechercher une solution amiable. A défaut d\'accord amiable entre les Parties via l\'une de ces procédures volontaires, le litige sera soumis aux tribunaux territorialement compétents en côte d’ivoire, celui du siège social de ASTRANI.\r\n', 1, 1, '2025-08-07 10:04:22', '2025-08-07 10:04:22');

-- --------------------------------------------------------

--
-- Structure de la table `tags`
--

CREATE TABLE `tags` (
  `id` int(11) NOT NULL,
  `nom` varchar(1000) NOT NULL,
  `tags` longtext NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `tracking_tags`
--

CREATE TABLE `tracking_tags` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL COMMENT 'Nom descriptif du tag (ex: Google Analytics UA, Pixel Facebook - Base)',
  `code_snippet` text NOT NULL COMMENT 'Le morceau de code HTML/JavaScript à injecter',
  `placement` enum('head','body_start','body_end') NOT NULL COMMENT 'Où injecter le code (head, début body, fin body)',
  `description` text DEFAULT NULL COMMENT 'Notes pour l''administrateur',
  `is_active` tinyint(1) NOT NULL DEFAULT 1 COMMENT '1 = Actif (injecté), 0 = Inactif',
  `sort_order` int(11) NOT NULL DEFAULT 0 COMMENT 'Ordre d''injection (si plusieurs tags au même endroit)',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `firstname` varchar(100) NOT NULL,
  `lastname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` varchar(100) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `country` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `profile_picture` varchar(100) DEFAULT NULL,
  `remember_token` varchar(100) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `firstname`, `lastname`, `email`, `password`, `phone`, `address`, `city`, `country`, `created_at`, `profile_picture`, `remember_token`) VALUES
(1, 'ben issouf', 'Dango', 'Dangoben601@gmail.com', '$2y$10$c6OD4QcekHi5FsDShK2D6On5U6Gv6J.mizT.ZhdLBMOwucFioXY2G', NULL, NULL, NULL, NULL, '2025-05-25 18:00:36', NULL, ''),
(2, 'Kouakou Paul', 'AMANI', 'amanipaul773@gmail.com', '$2y$12$2YkqWFjPwb3OESW9PUPlGOrlP7ju6A69E53Wft60Ox.TJ4lx.slMi', NULL, NULL, NULL, NULL, '2025-07-20 14:52:24', NULL, '2b80f6d6d1d9d0faa557f7f3de1696c2ef40b9f40371341eac06c12dbbd279b4');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `about_valeurs`
--
ALTER TABLE `about_valeurs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `a_propos_id` (`a_propos_id`);

--
-- Index pour la table `address_delivery_customers`
--
ALTER TABLE `address_delivery_customers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Index pour la table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Index pour la table `articles`
--
ALTER TABLE `articles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_categorie_nom` (`categorie_nom`),
  ADD KEY `idx_prix` (`prix`);

--
-- Index pour la table `articles_pictures`
--
ALTER TABLE `articles_pictures`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `filename` (`filename`),
  ADD KEY `idx_article_id_order` (`article_id`,`sort_order`);

--
-- Index pour la table `article_banners`
--
ALTER TABLE `article_banners`
  ADD PRIMARY KEY (`id`),
  ADD KEY `article_id` (`article_id`);

--
-- Index pour la table `a_propos`
--
ALTER TABLE `a_propos`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `banner`
--
ALTER TABLE `banner`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `benefits`
--
ALTER TABLE `benefits`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_session_id` (`session_id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_product_id` (`product_id`);

--
-- Index pour la table `categorie`
--
ALTER TABLE `categorie`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categorie` (`categorie`);

--
-- Index pour la table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `currencies`
--
ALTER TABLE `currencies`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`),
  ADD KEY `idx_currency_code` (`code`),
  ADD KEY `idx_currency_active` (`is_active`,`sort_order`);

--
-- Index pour la table `currency`
--
ALTER TABLE `currency`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `delivery_points`
--
ALTER TABLE `delivery_points`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_dp_active_weight` (`is_active`,`min_weight`,`max_weight`),
  ADD KEY `idx_dp_order` (`sort_order`);

--
-- Index pour la table `description`
--
ALTER TABLE `description`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `devis`
--
ALTER TABLE `devis`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `favorites`
--
ALTER TABLE `favorites`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_fav_session_article` (`session_id`,`article_id`),
  ADD KEY `fk_favorite_article` (`article_id`);

--
-- Index pour la table `featured_sections`
--
ALTER TABLE `featured_sections`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `section_key` (`section_key`);

--
-- Index pour la table `featured_section_products`
--
ALTER TABLE `featured_section_products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_section_article` (`section_id`,`article_id`),
  ADD KEY `fk_featured_article` (`article_id`);

--
-- Index pour la table `fonts`
--
ALTER TABLE `fonts`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `home_banners`
--
ALTER TABLE `home_banners`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `logo`
--
ALTER TABLE `logo`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `marquee`
--
ALTER TABLE `marquee`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `newsletter_subscribers`
--
ALTER TABLE `newsletter_subscribers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_is_active` (`is_active`);

--
-- Index pour la table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_order_id` (`order_id`),
  ADD KEY `idx_product_id` (`product_id`),
  ADD KEY `idx_item_prix` (`item_price`);

--
-- Index pour la table `page_settings`
--
ALTER TABLE `page_settings`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `partenaires`
--
ALTER TABLE `partenaires`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `popup`
--
ALTER TABLE `popup`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `promo_codes`
--
ALTER TABLE `promo_codes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`),
  ADD KEY `idx_promo_code` (`code`),
  ADD KEY `idx_promo_expiry` (`expiry_date`);

--
-- Index pour la table `reduction`
--
ALTER TABLE `reduction`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `reference`
--
ALTER TABLE `reference`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `rs`
--
ALTER TABLE `rs`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `slider`
--
ALTER TABLE `slider`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `sous_categorie`
--
ALTER TABLE `sous_categorie`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_sc_parent` (`categorie_parente`);

--
-- Index pour la table `sous_sous_categorie`
--
ALTER TABLE `sous_sous_categorie`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sous_sous_categorie` (`sous_sous_categorie`),
  ADD KEY `idx_ssc_parent` (`sous_categorie_parente`);

--
-- Index pour la table `static_pages`
--
ALTER TABLE `static_pages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `page_key` (`page_key`);

--
-- Index pour la table `tags`
--
ALTER TABLE `tags`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `tracking_tags`
--
ALTER TABLE `tracking_tags`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_tag_placement_active` (`placement`,`is_active`,`sort_order`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `about_valeurs`
--
ALTER TABLE `about_valeurs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT pour la table `address_delivery_customers`
--
ALTER TABLE `address_delivery_customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `articles`
--
ALTER TABLE `articles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=88;

--
-- AUTO_INCREMENT pour la table `articles_pictures`
--
ALTER TABLE `articles_pictures`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=370;

--
-- AUTO_INCREMENT pour la table `article_banners`
--
ALTER TABLE `article_banners`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `a_propos`
--
ALTER TABLE `a_propos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `banner`
--
ALTER TABLE `banner`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `benefits`
--
ALTER TABLE `benefits`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

--
-- AUTO_INCREMENT pour la table `categorie`
--
ALTER TABLE `categorie`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT pour la table `contact`
--
ALTER TABLE `contact`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=139;

--
-- AUTO_INCREMENT pour la table `currencies`
--
ALTER TABLE `currencies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `currency`
--
ALTER TABLE `currency`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `delivery_points`
--
ALTER TABLE `delivery_points`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `description`
--
ALTER TABLE `description`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `devis`
--
ALTER TABLE `devis`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `favorites`
--
ALTER TABLE `favorites`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT pour la table `featured_sections`
--
ALTER TABLE `featured_sections`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `featured_section_products`
--
ALTER TABLE `featured_section_products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT pour la table `fonts`
--
ALTER TABLE `fonts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `home_banners`
--
ALTER TABLE `home_banners`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `logo`
--
ALTER TABLE `logo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `marquee`
--
ALTER TABLE `marquee`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `newsletter_subscribers`
--
ALTER TABLE `newsletter_subscribers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=71;

--
-- AUTO_INCREMENT pour la table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT pour la table `page_settings`
--
ALTER TABLE `page_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `partenaires`
--
ALTER TABLE `partenaires`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `popup`
--
ALTER TABLE `popup`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `promo_codes`
--
ALTER TABLE `promo_codes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `reduction`
--
ALTER TABLE `reduction`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT pour la table `reference`
--
ALTER TABLE `reference`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `rs`
--
ALTER TABLE `rs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `slider`
--
ALTER TABLE `slider`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT pour la table `sous_categorie`
--
ALTER TABLE `sous_categorie`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT pour la table `sous_sous_categorie`
--
ALTER TABLE `sous_sous_categorie`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `static_pages`
--
ALTER TABLE `static_pages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT pour la table `tags`
--
ALTER TABLE `tags`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `tracking_tags`
--
ALTER TABLE `tracking_tags`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `articles_pictures`
--
ALTER TABLE `articles_pictures`
  ADD CONSTRAINT `fk_article_picture` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `article_banners`
--
ALTER TABLE `article_banners`
  ADD CONSTRAINT `article_banners_ibfk_1` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `cart_items`
--
ALTER TABLE `cart_items`
  ADD CONSTRAINT `fk_cart_product` FOREIGN KEY (`product_id`) REFERENCES `articles` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `favorites`
--
ALTER TABLE `favorites`
  ADD CONSTRAINT `fk_favorite_article` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `featured_section_products`
--
ALTER TABLE `featured_section_products`
  ADD CONSTRAINT `fk_featured_article` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_featured_section` FOREIGN KEY (`section_id`) REFERENCES `featured_sections` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `fk_order_item_article` FOREIGN KEY (`product_id`) REFERENCES `articles` (`id`),
  ADD CONSTRAINT `fk_order_item_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
