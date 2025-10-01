-- phpMyAdmin SQL Dump
-- version 5.1.2
-- https://www.phpmyadmin.net/
--
-- Hôte : localhost:3306
-- Généré le : mar. 29 avr. 2025 à 08:18
-- Version du serveur : 5.7.24
-- Version de PHP : 8.3.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `insea_quizz`
--

-- --------------------------------------------------------

--
-- Structure de la table `etudiants`
--

CREATE TABLE `etudiants` (
  `Id` int(11) NOT NULL,
  `Matricule` varchar(10) NOT NULL,
  `Photo` varchar(300) NOT NULL,
  `Nom` varchar(250) NOT NULL,
  `Prénoms` varchar(260) NOT NULL,
  `Sexe` varchar(15) NOT NULL,
  `Email` varchar(250) NOT NULL,
  `Username` varchar(250) NOT NULL,
  `Mot_de_passe` varchar(250) NOT NULL,
  `Id_fil` varchar(10) NOT NULL,
  `Id_niveau` varchar(10) NOT NULL,
  `Id_as` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `etudiants`
--

INSERT INTO `etudiants` (`Id`, `Matricule`, `Photo`, `Nom`, `Prénoms`, `Sexe`, `Email`, `Username`, `Mot_de_passe`, `Id_fil`, `Id_niveau`, `Id_as`) VALUES
(2, 'B-126', 'uploads/B-126_61055353014ff999a9f484f057f8ffb0.jpg', 'Lavoine', 'Gina', 'Féminin', 'student@gmail.com', 'student1234', '$2y$10$EYVBpv1nD3gyuSMhgKYgUeoCgZbehA77rX2UNoMXhBKj4oqCDMyNe', 'DS', '1A', '1'),
(3, 'E-145', 'uploads/E-145_Omniscient Reader’s Viewpoint.jpg', 'Kossi', 'Manuel', 'Masculin', 'manuelk@gmail.com', 'manuelk', '$2y$10$h6U32qgrkhZC4tWb.F.Tge3UBLSY9Reu2IiWkQh1Q.1hXgCSvoExe', 'AF', '3A', '1'),
(4, 'R-547', 'uploads/R-547_art by blackbox (official art).jpg', 'Lamina', 'Lamine', 'F', 'laminal@gmail.com', 'lamine1069', '$2y$10$sPbR8ZLdLRfqgoojoKI7JOTaWv3OjHy.Q43hjLEbmQTeQ/SsSteCq', 'BSBD', '1A', '1');

-- --------------------------------------------------------

--
-- Structure de la table `qcms`
--

CREATE TABLE `qcms` (
  `Id_qcms` int(11) NOT NULL,
  `Titre` varchar(255) NOT NULL,
  `Description` text NOT NULL,
  `Date_creation` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `qcms`
--

INSERT INTO `qcms` (`Id_qcms`, `Titre`, `Description`, `Date_creation`) VALUES
(8, 'Géographie sur l\'Afrique', 'Test de Géographie basique sur l\'Afrique', '2025-04-28 20:17:42');

-- --------------------------------------------------------

--
-- Structure de la table `questions`
--

CREATE TABLE `questions` (
  `Id_question` int(11) NOT NULL,
  `Id_qcms` int(11) NOT NULL,
  `Question` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `questions`
--

INSERT INTO `questions` (`Id_question`, `Id_qcms`, `Question`) VALUES
(1, 1, 'Definition du système circulatoire'),
(20, 8, 'Quelle est le plus grand pays d\'Afrique par sa superficie?'),
(21, 8, 'Quel est le fleuve le plus long d\'Afrique?'),
(22, 8, 'Quel est le désert le plus vaste d\'Afrique?'),
(23, 8, 'Quel est le plus haut sommet d\'Afrique?'),
(24, 8, 'Quel pays africain est une île?');

-- --------------------------------------------------------

--
-- Structure de la table `reponses`
--

CREATE TABLE `reponses` (
  `Id_reponse` int(11) NOT NULL,
  `Id_question` int(11) NOT NULL,
  `Reponse` text NOT NULL,
  `EstCorrect` tinyint(1) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `reponses`
--

INSERT INTO `reponses` (`Id_reponse`, `Id_question`, `Reponse`, `EstCorrect`) VALUES
(1, 1, 'A-SSS', 0),
(2, 1, 'A-SSS', 0),
(3, 1, 'B- AAA', 1),
(37, 0, 'Twelve', 0),
(38, 0, 'Three', 0),
(39, 0, 'Three', 0),
(40, 0, 'Three', 0),
(50, 20, 'Algérie', 1),
(51, 20, 'Nigeria', 0),
(52, 20, 'Egypte', 0),
(53, 20, 'Afrique du Sud', 0),
(54, 21, 'Le Congo', 0),
(55, 21, 'Le Niger', 0),
(56, 21, 'Le Zambèze', 0),
(57, 21, 'Le Nil', 1),
(58, 22, 'Kalahari', 0),
(59, 22, 'Sahara', 1),
(60, 23, 'Kilimandjaro', 1),
(61, 23, 'Mont Cameroun', 0),
(62, 23, 'Mont Kenya', 0),
(63, 23, 'Atlas', 0),
(64, 24, 'Congo', 0),
(65, 24, 'Mali', 0),
(66, 24, 'Madagascar', 1),
(67, 24, 'Soudan', 0);

-- --------------------------------------------------------

--
-- Structure de la table `resultats`
--

CREATE TABLE `resultats` (
  `id` int(11) NOT NULL,
  `Id_etudiant` int(11) DEFAULT NULL,
  `Id_qcms` int(11) DEFAULT NULL,
  `Id_question` int(11) DEFAULT NULL,
  `Id_reponse` int(11) DEFAULT NULL,
  `est_correct` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Structure de la table `usersenseignants`
--

CREATE TABLE `usersenseignants` (
  `Id` int(11) NOT NULL,
  `Email` varchar(250) NOT NULL,
  `Username` varchar(50) NOT NULL,
  `Mp` varchar(250) NOT NULL,
  `Date_inscription` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `usersenseignants`
--

INSERT INTO `usersenseignants` (`Id`, `Email`, `Username`, `Mp`, `Date_inscription`) VALUES
(1, 'firstuser@gmail.com', 'Mignanou11', '$2y$10$LnbePUvlxLQKC28A99P1Iuja6YlzqtKQsRjaNBqPcX8EXcEyktTOm', '2025-03-08 13:23:45'),
(2, 'teacher@gmail.com', 'teacher1234', '$2y$10$ni6e/E70lUt69GKc6p2mxOvTEyJLyb/GRWB1UJkgmdGKzbQvXOFP6', '2025-03-23 14:09:43');

-- --------------------------------------------------------

--
-- Structure de la table `usersetudiants`
--

CREATE TABLE `usersetudiants` (
  `Id` int(11) NOT NULL,
  `Email` varchar(250) NOT NULL,
  `Username` varchar(50) NOT NULL,
  `Mp` varchar(250) NOT NULL,
  `Date_inscription` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `usersetudiants`
--

INSERT INTO `usersetudiants` (`Id`, `Email`, `Username`, `Mp`, `Date_inscription`) VALUES
(1, 'testuser@gmail.com', 'root', '$2y$10$ZKAsFbeH3rMwJBbp.7vtK.we1hroM7bb3fleBdGOgbbcHSAUyAtye', '2025-03-07 17:35:53'),
(2, 'student@gmail.com', 'student1234', '$2y$10$81n8wfUKUOzdkd9UIKv7hevSJ7xI7cLNVmy8Bw9Z2yG/dkfjQF0mq', '2025-03-23 14:15:41'),
(3, 'manuelk@gmail.com', 'manuelk', '$2y$10$ZOsLCLQMNSBlIyMxYZ1i5OIaH.r6QIIS.1W0RYUuT0.TaVtInMMaa', '2025-04-27 12:13:20');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `etudiants`
--
ALTER TABLE `etudiants`
  ADD PRIMARY KEY (`Id`),
  ADD KEY `FOREIGN` (`Id_fil`,`Id_niveau`,`Id_as`) USING BTREE;

--
-- Index pour la table `qcms`
--
ALTER TABLE `qcms`
  ADD PRIMARY KEY (`Id_qcms`);

--
-- Index pour la table `questions`
--
ALTER TABLE `questions`
  ADD PRIMARY KEY (`Id_question`),
  ADD KEY `FOREIGN` (`Id_qcms`) USING BTREE;

--
-- Index pour la table `reponses`
--
ALTER TABLE `reponses`
  ADD PRIMARY KEY (`Id_reponse`),
  ADD KEY `FOREIGN` (`Id_question`) USING BTREE;

--
-- Index pour la table `resultats`
--
ALTER TABLE `resultats`
  ADD PRIMARY KEY (`id`),
  ADD KEY `Id_etudiant` (`Id_etudiant`),
  ADD KEY `Id_qcms` (`Id_qcms`),
  ADD KEY `Id_question` (`Id_question`),
  ADD KEY `Id_reponse` (`Id_reponse`);

--
-- Index pour la table `usersenseignants`
--
ALTER TABLE `usersenseignants`
  ADD PRIMARY KEY (`Id`),
  ADD UNIQUE KEY `UNIQUE` (`Email`);

--
-- Index pour la table `usersetudiants`
--
ALTER TABLE `usersetudiants`
  ADD PRIMARY KEY (`Id`),
  ADD UNIQUE KEY `UNIQUE` (`Email`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `etudiants`
--
ALTER TABLE `etudiants`
  MODIFY `Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `qcms`
--
ALTER TABLE `qcms`
  MODIFY `Id_qcms` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT pour la table `questions`
--
ALTER TABLE `questions`
  MODIFY `Id_question` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT pour la table `reponses`
--
ALTER TABLE `reponses`
  MODIFY `Id_reponse` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=68;

--
-- AUTO_INCREMENT pour la table `resultats`
--
ALTER TABLE `resultats`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `usersenseignants`
--
ALTER TABLE `usersenseignants`
  MODIFY `Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `usersetudiants`
--
ALTER TABLE `usersetudiants`
  MODIFY `Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `resultats`
--
ALTER TABLE `resultats`
  ADD CONSTRAINT `resultats_ibfk_1` FOREIGN KEY (`Id_etudiant`) REFERENCES `usersetudiants` (`Id`) ON DELETE CASCADE,
  ADD CONSTRAINT `resultats_ibfk_2` FOREIGN KEY (`Id_qcms`) REFERENCES `qcms` (`Id_qcms`) ON DELETE CASCADE,
  ADD CONSTRAINT `resultats_ibfk_3` FOREIGN KEY (`Id_question`) REFERENCES `questions` (`Id_question`) ON DELETE CASCADE,
  ADD CONSTRAINT `resultats_ibfk_4` FOREIGN KEY (`Id_reponse`) REFERENCES `reponses` (`Id_reponse`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
