-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : sam. 17 jan. 2026 à 15:16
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
-- Base de données : `gestion_etudiants`
--

-- --------------------------------------------------------

--
-- Structure de la table `emprunt`
--

CREATE TABLE `emprunt` (
  `Id` int(11) NOT NULL,
  `EtudiantId` int(11) NOT NULL,
  `LivreId` int(11) NOT NULL,
  `DateEmprunt` date NOT NULL,
  `DateRetour` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `etudiant`
--

CREATE TABLE `etudiant` (
  `Id` int(11) NOT NULL,
  `Nom` varchar(50) NOT NULL,
  `Prenom` varchar(50) NOT NULL,
  `Email` varchar(120) DEFAULT NULL,
  `DateInscription` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `etudiants`
--

CREATE TABLE `etudiants` (
  `id_etudiant` int(11) NOT NULL,
  `cin_etudiant` varchar(10) NOT NULL,
  `nom_etudiant` varchar(500) NOT NULL,
  `prenom_etudiant` varchar(500) NOT NULL,
  `filiere` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `etudiants`
--

INSERT INTO `etudiants` (`id_etudiant`, `cin_etudiant`, `nom_etudiant`, `prenom_etudiant`, `filiere`) VALUES
(1, 'R123456', 'ighir', 'M', 'Développement Digital'),
(3, 'EF345678', 'EL IDRISSI', 'Sara', 'Digital Design'),
(4, 'GH456789', 'AMRANI', 'Omar', 'Développement Digital'),
(5, 'IJ567890', 'TAZI', 'Imane', 'Digital Design'),
(6, 'KL678901', 'BERRADA', 'Ayoub', 'Développement Digital'),
(7, 'MN789012', 'EL FASSI', 'Hajar', 'Digital Design'),
(8, 'OP890123', 'CHERKAOUI', 'Anas', 'Développement Digital'),
(9, 'QR901234', 'SLAOUI', 'Salma', 'Digital Design'),
(10, 'ST012345', 'EL KHAYAT', 'Rachid', 'Développement Digital'),
(11, 'UV123457', 'LAHCENI', 'Khadija', 'Digital Design'),
(12, 'WX234568', 'OUAZZANI', 'Hamza', 'Développement Digital'),
(13, 'YZ345679', 'EL MAHDI', 'Nour', 'Digital Design'),
(14, 'AA456780', 'MOKHTARI', 'Zakaria', 'Développement Digital'),
(15, 'BB567891', 'RAHMANI', 'Asmaa', 'Digital Design'),
(16, '123654', 'EL MANSOURI', 'mamamam', 'Réseaux & Sécurité'),
(17, 'DD789013', 'HADDADI', 'Meryem', 'Digital Design'),
(18, 'EE890124', 'ZOUHIRI', 'Mehdi', 'Développement Digital'),
(19, 'FF901235', 'EL OTHMANI', 'Fatima Zahra', 'Digital Design'),
(20, 'GG012346', 'AIT LAHCEN', 'Ismail', 'Développement Digital'),
(21, 'WA205', 'TEST DEV', 'DEV 2', 'Développement Digital'),
(23, 'BH0001', 'Semlali', 'Rachid', 'Réseaux & Sécurité');

-- --------------------------------------------------------

--
-- Structure de la table `livre`
--

CREATE TABLE `livre` (
  `Id` int(11) NOT NULL,
  `Titre` varchar(120) NOT NULL,
  `Auteur` varchar(80) NOT NULL,
  `Annee` int(11) DEFAULT NULL,
  `Disponible` bit(1) NOT NULL DEFAULT b'1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `user`
--

CREATE TABLE `user` (
  `id_user` int(11) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `user`
--

INSERT INTO `user` (`id_user`, `email`, `password`) VALUES
(1, 'ighir@example.com', '$2y$10$kj1WgP5bOGZau9svWAPH/ue.CGSTstzfLUU5DalyY05Vr/jLIn2ZS'),
(2, 'sara.elidrissi@example.com', '$2y$10$mxPu1SXFjh2AZ5gtmfR7EuIF4T26VlnmltFaaixj5V6OHNj1AlUZm'),
(3, 'omar.amrani@example.com', '$2y$10$O.SEtfOijM3j5ltQkQVOv.dBNDJpYiR/2bDZ7BkD9IQfzBWuHNYBe'),
(4, 'imane.tazi@example.com', '$2y$10$.vJUj/PPY2/C84L46mtJJ.RQ0p/so7iomuibzZOqCMTOi2Ae3917e'),
(5, 'ayoub.berrada@example.com', '$2y$10$DcY0ycJRspG1.gc0h7QJLOTOlNRTSzt5CRnOkpcTRuSXuOi6zWST6'),
(6, 'hajar.elfassi@example.com', '$2y$10$ppC1lxF19Cov79ssGDINQ.c1CEpfGFmUVstOKTxfWzCn2Ry1PFwMW'),
(7, 'anas.cherkaoui@example.com', '$2y$10$gipLDH7zdESzmMWla61Zku2wNkxt5TYmfEfS7P8vI6xkzJLmRo8bi'),
(8, 'salma.slaoui@example.com', '$2y$10$UsI3xzvbjlkeNt4msudxmeLbN4vKcO77KSQYBFTi80v/BPXOtAFgi'),
(9, 'rachid.elkhayat@example.com', '$2y$10$GW1SuShkgDoxN7pjGe3DR.A04QZ.bRHB7/wO78ZwWyNTIdPJ7GMvm'),
(10, 'khadija.lahceni@example.com', '$2y$10$Tv8TdOxDSuGOO/dqhvWCHO4jupSh2mP4O78WhRj5Rt5YdCQg9XnWq'),
(11, 'hamza.ouazzani@example.com', '$2y$10$YvhgPYsmPQIT5MJO6lQ6ZuGf49/pcjaZ86EEW3CAbi8dTG8QeWk/K'),
(12, 'nour.elmahdi@example.com', '$2y$10$Idcubj65HEgL9YDFVe93M.euJ1J7/epNqgTpmtADvb9rOcQprWBki'),
(13, 'zakaria.mokhtari@example.com', '$2y$10$qJ18EBrmhL8jQ5KvG.JPouZlb7al2dUoRmZYhD5S2FloWB/djeBwW'),
(14, 'asmaa.rahmani@example.com', '$2y$10$K56o2OOxT6gihBih7hO18O.ntUIIh5ItVxtdl6DhQlJ3SEXeDkPMu'),
(15, 'soufiane.elmansouri@example.com', '$2y$10$/ef2txs6GG8sqqIQAhAt9ebu2WWK0ONQISK7M8OxssEjs6PiJa3Z.'),
(16, 'meryem.haddadi@example.com', '$2y$10$EKhzCVwzY6UueJE2koAYi.VKXJejg6XRMiSw2JTfnb6kZlNZQ6z0.'),
(17, 'mehdi.zouhiri@example.com', '$2y$10$JCESsrqPe2nTYaVlR/KycOI9N8vjf62EricZPP/XztfHfKbeqWCym'),
(18, 'fatima.elothmani@example.com', '$2y$10$eF8bhY0PCVPif7o9RAsuce1E5MolSWjNPLHtqqOsPkhanbuu3s2SW'),
(19, 'ismail.aitlahcen@example.com', '$2y$10$ol/W65t/i4yDRyPd1t1o4.8t1/eoIYxujKKdwEXEogPGwzKtVD/gu'),
(20, 'dev2@example.com', '$2y$10$riPklJAsrH9oaOj6NGkQg.806Bs78iHUSsuFt27rvtHF7NSG8oR.O'),
(21, 'rachid.semlali@example.com', '$2y$10$JdQdtYUqzVjT68zleJmcseUSNgMuKUsj6hk87nxxpd9jqmgXkxYla'),
(22, 'messaoudinouhaila02@gmail.com', '$2y$10$lk7dbkyCj7s4ii6Agzy/eODkfTTTdd5E2jHy7HasJXlkuwStaHjNm');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `emprunt`
--
ALTER TABLE `emprunt`
  ADD PRIMARY KEY (`Id`),
  ADD KEY `FK_Emprunt_Etudiant` (`EtudiantId`),
  ADD KEY `FK_Emprunt_Livre` (`LivreId`);

--
-- Index pour la table `etudiant`
--
ALTER TABLE `etudiant`
  ADD PRIMARY KEY (`Id`),
  ADD UNIQUE KEY `Email` (`Email`);

--
-- Index pour la table `etudiants`
--
ALTER TABLE `etudiants`
  ADD PRIMARY KEY (`id_etudiant`);

--
-- Index pour la table `livre`
--
ALTER TABLE `livre`
  ADD PRIMARY KEY (`Id`);

--
-- Index pour la table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `etudiants`
--
ALTER TABLE `etudiants`
  MODIFY `id_etudiant` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT pour la table `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `emprunt`
--
ALTER TABLE `emprunt`
  ADD CONSTRAINT `FK_Emprunt_Etudiant` FOREIGN KEY (`EtudiantId`) REFERENCES `etudiant` (`Id`),
  ADD CONSTRAINT `FK_Emprunt_Livre` FOREIGN KEY (`LivreId`) REFERENCES `livre` (`Id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
