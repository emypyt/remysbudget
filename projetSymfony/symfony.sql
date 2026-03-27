-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Hôte : localhost:8889
-- Généré le : ven. 27 mars 2026 à 06:59
-- Version du serveur : 8.0.44
-- Version de PHP : 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `symfony`
--

-- --------------------------------------------------------

--
-- Structure de la table `article`
--

CREATE TABLE `article` (
  `id` int NOT NULL,
  `nom` varchar(50) NOT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `article`
--

INSERT INTO `article` (`id`, `nom`, `image`) VALUES
(9, 'Fruit de la passion', 'images-69c594f8aad7f.jpg'),
(10, 'Citron jaune', 'images-2-69c59520a64fd.jpg'),
(11, 'Kiwi', 'images-3-69c595434450e.jpg'),
(12, 'Orange', 'images-4-69c59560353fa.jpg'),
(14, 'Courgette', 'images-5-69c598a3d53f4.jpg'),
(15, 'Poivron', 'poivron-jaune-69c59908362cc.jpg'),
(16, 'Tomate', 'images-6-69c599a95d2fa.jpg'),
(17, 'Aubergine', 'aliment-aubergine-69c59a199b1f6.jpg'),
(18, 'Filet de poulet', '3270000000047-69c59ae23cbcd.png'),
(19, 'Côte de boeuf', '914Wx914H-null-69c59b45dcc98.jpg'),
(20, 'Cabillaud', '36356-filets-de-cabillaud-69c59bff8edac.jpg'),
(21, 'Crevette', 'temps-de-cuisson-crevettes-roses-et-grises-69c59c3a6219f.jpg'),
(22, 'Crème entière', '500x500-69c59d758a7c2.jpg'),
(23, 'Yaourt', '225151-jpg-69c59d6674760.png'),
(24, 'Chocolat noir', 'images-7-69c59de191366.jpg'),
(25, 'Confiture fraise', 'confiture-fraises-370g1065724-69c59e78aa29b.jpg'),
(26, 'Café', 'cafe-100-arabica-250g-les-cafes-de-melodie-69c59ec11c144.jpg'),
(27, 'Coca-cola', 'b6c7763666f3905362a5c48386855e8b-69c5a045c4d24.jpg'),
(28, 'Capri Sun', 'images-8-69c5a0ed6bc83.jpg');

-- --------------------------------------------------------

--
-- Structure de la table `article_categorie`
--

CREATE TABLE `article_categorie` (
  `article_id` int NOT NULL,
  `categorie_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `article_categorie`
--

INSERT INTO `article_categorie` (`article_id`, `categorie_id`) VALUES
(9, 4),
(10, 4),
(11, 4),
(12, 4),
(14, 5),
(15, 5),
(16, 5),
(17, 5),
(18, 6),
(19, 6),
(20, 7),
(21, 7),
(22, 8),
(23, 8),
(24, 11),
(25, 11),
(26, 11),
(27, 12),
(28, 12);

-- --------------------------------------------------------

--
-- Structure de la table `article_liste`
--

CREATE TABLE `article_liste` (
  `id` int NOT NULL,
  `quantite` int NOT NULL,
  `achete` tinyint NOT NULL,
  `article_id` int NOT NULL,
  `liste_id` int NOT NULL,
  `prix_unitaire` double DEFAULT NULL,
  `magasin_id` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `article_liste`
--

INSERT INTO `article_liste` (`id`, `quantite`, `achete`, `article_id`, `liste_id`, `prix_unitaire`, `magasin_id`) VALUES
(12, 1, 1, 26, 10, 5.2, NULL),
(13, 1, 1, 28, 10, 1.8, NULL),
(14, 2, 0, 27, 11, NULL, NULL),
(15, 1, 0, 28, 11, NULL, NULL),
(16, 2, 0, 24, 11, NULL, NULL),
(17, 1, 0, 16, 11, NULL, NULL),
(18, 1, 0, 12, 11, NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `article_magasin`
--

CREATE TABLE `article_magasin` (
  `id` int NOT NULL,
  `prix` double NOT NULL,
  `magasin_id` int NOT NULL,
  `article_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `article_magasin`
--

INSERT INTO `article_magasin` (`id`, `prix`, `magasin_id`, `article_id`) VALUES
(182, 3.5, 3, 9),
(183, 1.5, 3, 10),
(184, 2.8, 3, 11),
(185, 1.9, 3, 12),
(186, 2.4, 3, 14),
(187, 2, 3, 15),
(188, 2.6, 3, 16),
(189, 2.1, 3, 17),
(190, 8.5, 3, 18),
(191, 13, 3, 19),
(192, 11, 3, 20),
(193, 10.5, 3, 21),
(194, 2.5, 3, 22),
(195, 1.5, 3, 23),
(196, 3.2, 3, 24),
(197, 4.5, 3, 25),
(198, 5.2, 3, 26),
(199, 2, 3, 27),
(200, 1.8, 3, 28),
(202, 3.6, 4, 9),
(203, 1.6, 4, 10),
(204, 2.9, 4, 11),
(205, 2, 4, 12),
(206, 2.5, 4, 14),
(207, 2.1, 4, 15),
(208, 2.7, 4, 16),
(209, 2.2, 4, 17),
(210, 8.6, 4, 18),
(211, 13.5, 4, 19),
(212, 11.5, 4, 20),
(213, 10.8, 4, 21),
(214, 2.6, 4, 22),
(215, 1.6, 4, 23),
(216, 3.3, 4, 24),
(217, 4.6, 4, 25),
(218, 5.4, 4, 26),
(219, 2.1, 4, 27),
(220, 1.9, 4, 28),
(222, 3.4, 5, 9),
(223, 1.4, 5, 10),
(224, 2.7, 5, 11),
(225, 1.8, 5, 12),
(226, 2.2, 5, 14),
(227, 1.9, 5, 15),
(228, 2.4, 5, 16),
(229, 2, 5, 17),
(230, 8, 5, 18),
(231, 12.5, 5, 19),
(232, 10.8, 5, 20),
(233, 10.2, 5, 21),
(234, 2.4, 5, 22),
(235, 1.4, 5, 23),
(236, 3, 5, 24),
(237, 4.2, 5, 25),
(238, 5, 5, 26),
(239, 1.9, 5, 27),
(240, 1.7, 5, 28),
(242, 3.8, 6, 9),
(243, 1.7, 6, 10),
(244, 3, 6, 11),
(245, 2.1, 6, 12),
(246, 2.6, 6, 14),
(247, 2.2, 6, 15),
(248, 2.8, 6, 16),
(249, 2.3, 6, 17),
(250, 9, 6, 18),
(251, 14, 6, 19),
(252, 12, 6, 20),
(253, 11, 6, 21),
(254, 2.7, 6, 22),
(255, 1.7, 6, 23),
(256, 3.5, 6, 24),
(257, 4.8, 6, 25),
(258, 5.6, 6, 26),
(259, 2.2, 6, 27),
(260, 2, 6, 28),
(262, 3.9, 7, 9),
(263, 1.8, 7, 10),
(264, 3.1, 7, 11),
(265, 2.2, 7, 12),
(266, 2.7, 7, 14),
(267, 2.3, 7, 15),
(268, 2.9, 7, 16),
(269, 2.4, 7, 17),
(270, 9.2, 7, 18),
(271, 14.5, 7, 19),
(272, 12.5, 7, 20),
(273, 11.5, 7, 21),
(274, 2.8, 7, 22),
(275, 1.8, 7, 23),
(276, 3.6, 7, 24),
(277, 5, 7, 25),
(278, 5.8, 7, 26),
(279, 2.3, 7, 27),
(280, 2.1, 7, 28),
(282, 4, 8, 9),
(283, 1.9, 8, 10),
(284, 3.2, 8, 11),
(285, 2.3, 8, 12),
(286, 2.8, 8, 14),
(287, 2.4, 8, 15),
(288, 3, 8, 16),
(289, 2.5, 8, 17),
(290, 9.5, 8, 18),
(291, 15, 8, 19),
(292, 13, 8, 20),
(293, 12, 8, 21),
(294, 3, 8, 22),
(295, 2, 8, 23),
(296, 3.8, 8, 24),
(297, 5.2, 8, 25),
(298, 6, 8, 26),
(299, 2.5, 8, 27),
(300, 2.2, 8, 28),
(302, 4.1, 9, 9),
(303, 2, 9, 10),
(304, 3.3, 9, 11),
(305, 2.4, 9, 12),
(306, 2.9, 9, 14),
(307, 2.5, 9, 15),
(308, 3.1, 9, 16),
(309, 2.6, 9, 17),
(310, 10, 9, 18),
(311, 15.5, 9, 19),
(312, 13.5, 9, 20),
(313, 12.5, 9, 21),
(314, 3.1, 9, 22),
(315, 2.1, 9, 23),
(316, 4, 9, 24),
(317, 5.5, 9, 25),
(318, 6.2, 9, 26),
(319, 2.6, 9, 27),
(320, 2.3, 9, 28);

-- --------------------------------------------------------

--
-- Structure de la table `categorie`
--

CREATE TABLE `categorie` (
  `id` int NOT NULL,
  `nom` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `categorie`
--

INSERT INTO `categorie` (`id`, `nom`) VALUES
(4, 'Fruit'),
(5, 'Légume'),
(6, 'Viande'),
(7, 'Poisson'),
(8, 'Produit laitier'),
(9, 'Charcuterie'),
(10, 'Surgelé'),
(11, 'Épicerie sucrée'),
(12, 'Boisson'),
(13, 'Épicerie salée'),
(14, 'Pain & patisserie');

-- --------------------------------------------------------

--
-- Structure de la table `doctrine_migration_versions`
--

CREATE TABLE `doctrine_migration_versions` (
  `version` varchar(191) NOT NULL,
  `executed_at` datetime DEFAULT NULL,
  `execution_time` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `listecourses`
--

CREATE TABLE `listecourses` (
  `id` int NOT NULL,
  `nom` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `listecourses`
--

INSERT INTO `listecourses` (`id`, `nom`) VALUES
(10, 'sdfgh'),
(11, 'ghjk');

-- --------------------------------------------------------

--
-- Structure de la table `magasin`
--

CREATE TABLE `magasin` (
  `id` int NOT NULL,
  `nom` varchar(50) NOT NULL,
  `adresse` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `magasin`
--

INSERT INTO `magasin` (`id`, `nom`, `adresse`) VALUES
(3, 'Carrefour', 'Avenue Roger Salengro'),
(4, 'Auchan', 'Saint Priest'),
(5, 'Lidl', '12 Rue des Fleurs, Lyon'),
(6, 'Monoprix', '5 Avenue du Marché, Paris'),
(7, 'Grand Frais', '8 Boulevard Vert, Saint-Priest'),
(8, 'Biocoop', '22 Rue du Centre, Marseille'),
(9, 'Vival', '15 Rue de la République, Lille');

-- --------------------------------------------------------

--
-- Structure de la table `messenger_messages`
--

CREATE TABLE `messenger_messages` (
  `id` bigint NOT NULL,
  `body` longtext NOT NULL,
  `headers` longtext NOT NULL,
  `queue_name` varchar(190) NOT NULL,
  `created_at` datetime NOT NULL,
  `available_at` datetime NOT NULL,
  `delivered_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `user`
--

CREATE TABLE `user` (
  `id` int NOT NULL,
  `pseudo` varchar(180) DEFAULT NULL,
  `roles` json NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(180) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `user`
--

INSERT INTO `user` (`id`, `pseudo`, `roles`, `password`, `email`) VALUES
(4, 'Admin', '[\"ROLE_ADMIN\"]', '$2y$13$Wmr5xzBDosFOuK5f16EQ0OfC19AN/B7Y2PKYjjULwKgIp2VAp7GFi', 'minh@ad.fr'),
(5, 'Leia', '[\"ROLE_USER\"]', '$2y$13$.jmlu5RBJn6s1Bt4I/h.H.cJRUh7wJL.S4FMfYy2SBh39bb9Fm9Cu', 'leia@mail.fr');

-- --------------------------------------------------------

--
-- Structure de la table `user_listecourses`
--

CREATE TABLE `user_listecourses` (
  `user_id` int NOT NULL,
  `listecourses_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `user_listecourses`
--

INSERT INTO `user_listecourses` (`user_id`, `listecourses_id`) VALUES
(5, 10),
(5, 11);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `article`
--
ALTER TABLE `article`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `article_categorie`
--
ALTER TABLE `article_categorie`
  ADD PRIMARY KEY (`article_id`,`categorie_id`),
  ADD KEY `IDX_934886107294869C` (`article_id`),
  ADD KEY `IDX_93488610BCF5E72D` (`categorie_id`);

--
-- Index pour la table `article_liste`
--
ALTER TABLE `article_liste`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_8B4558E57294869C` (`article_id`),
  ADD KEY `IDX_8B4558E5E85441D8` (`liste_id`),
  ADD KEY `IDX_8B4558E520096AE3` (`magasin_id`);

--
-- Index pour la table `article_magasin`
--
ALTER TABLE `article_magasin`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_B97D1B9020096AE3` (`magasin_id`),
  ADD KEY `IDX_B97D1B907294869C` (`article_id`);

--
-- Index pour la table `categorie`
--
ALTER TABLE `categorie`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `doctrine_migration_versions`
--
ALTER TABLE `doctrine_migration_versions`
  ADD PRIMARY KEY (`version`);

--
-- Index pour la table `listecourses`
--
ALTER TABLE `listecourses`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `magasin`
--
ALTER TABLE `magasin`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `messenger_messages`
--
ALTER TABLE `messenger_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750` (`queue_name`,`available_at`,`delivered_at`,`id`);

--
-- Index pour la table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `UNIQ_8D93D649E7927C74` (`email`);

--
-- Index pour la table `user_listecourses`
--
ALTER TABLE `user_listecourses`
  ADD PRIMARY KEY (`user_id`,`listecourses_id`),
  ADD KEY `IDX_E12BB4F6A76ED395` (`user_id`),
  ADD KEY `IDX_E12BB4F6E9C134C0` (`listecourses_id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `article`
--
ALTER TABLE `article`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT pour la table `article_liste`
--
ALTER TABLE `article_liste`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT pour la table `article_magasin`
--
ALTER TABLE `article_magasin`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=322;

--
-- AUTO_INCREMENT pour la table `categorie`
--
ALTER TABLE `categorie`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT pour la table `listecourses`
--
ALTER TABLE `listecourses`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT pour la table `magasin`
--
ALTER TABLE `magasin`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT pour la table `messenger_messages`
--
ALTER TABLE `messenger_messages`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `user`
--
ALTER TABLE `user`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `article_categorie`
--
ALTER TABLE `article_categorie`
  ADD CONSTRAINT `FK_934886107294869C` FOREIGN KEY (`article_id`) REFERENCES `article` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `FK_93488610BCF5E72D` FOREIGN KEY (`categorie_id`) REFERENCES `categorie` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `article_liste`
--
ALTER TABLE `article_liste`
  ADD CONSTRAINT `FK_8B4558E520096AE3` FOREIGN KEY (`magasin_id`) REFERENCES `magasin` (`id`),
  ADD CONSTRAINT `FK_8B4558E57294869C` FOREIGN KEY (`article_id`) REFERENCES `article` (`id`),
  ADD CONSTRAINT `FK_8B4558E5E85441D8` FOREIGN KEY (`liste_id`) REFERENCES `listecourses` (`id`);

--
-- Contraintes pour la table `article_magasin`
--
ALTER TABLE `article_magasin`
  ADD CONSTRAINT `FK_B97D1B9020096AE3` FOREIGN KEY (`magasin_id`) REFERENCES `magasin` (`id`),
  ADD CONSTRAINT `FK_B97D1B907294869C` FOREIGN KEY (`article_id`) REFERENCES `article` (`id`);

--
-- Contraintes pour la table `user_listecourses`
--
ALTER TABLE `user_listecourses`
  ADD CONSTRAINT `FK_E12BB4F6A76ED395` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `FK_E12BB4F6E9C134C0` FOREIGN KEY (`listecourses_id`) REFERENCES `listecourses` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
