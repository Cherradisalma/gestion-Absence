-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : jeu. 04 juin 2026 à 23:56
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `minieservices`
--

-- --------------------------------------------------------

--
-- Structure de la table `absences`
--

CREATE TABLE `absences` (
  `idAbs` int(11) NOT NULL,
  `nom_pren_Etd` varchar(100) NOT NULL,
  `nom_module` varchar(200) NOT NULL,
  `dateAbs` date NOT NULL,
  `heureDeb` time NOT NULL,
  `heureFin` time NOT NULL,
  `justification` varchar(20) NOT NULL,
  `motif` text NOT NULL,
  `niveau` varchar(10) DEFAULT NULL,
  `avertissement` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `absences`
--

INSERT INTO `absences` (`idAbs`, `nom_pren_Etd`, `nom_module`, `dateAbs`, `heureDeb`, `heureFin`, `justification`, `motif`, `niveau`, `avertissement`) VALUES
(1, 'cherradi salma', 'Architecture des ordinateurs', '2026-05-25', '08:30:00', '10:31:00', 'Non', '.....', 'GI1', 'Absence répétée sans justification'),
(3, 'hachimi houda', 'Architecture des ordinateurs', '2026-05-25', '08:30:00', '10:31:00', 'Non', '', 'GI1', NULL),
(5, 'cherradi salma', 'Systèmes d’Information et Bases de Données Relationnelles', '2026-05-27', '16:30:00', '18:30:00', 'Non', '', 'GI1', NULL);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `absences`
--
ALTER TABLE `absences`
  ADD PRIMARY KEY (`idAbs`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `absences`
--
ALTER TABLE `absences`
  MODIFY `idAbs` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
