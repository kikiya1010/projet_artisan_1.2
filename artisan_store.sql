-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : localhost:8889
-- Généré le : mar. 10 déc. 2024 à 05:21
-- Version du serveur : 5.7.44
-- Version de PHP : 8.2.20

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `artisan_store`
--

-- --------------------------------------------------------

--
-- Structure de la table `Administrateur`
--

CREATE TABLE `Administrateur` (
  `id` int(11) NOT NULL,
  `statistiqueVente` varchar(255) DEFAULT NULL,
  `suiviConnexions` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Structure de la table `Artisan`
--

CREATE TABLE `Artisan` (
  `id` int(11) NOT NULL,
  `boutique_id` int(11) DEFAULT NULL,
  `nom` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `Artisan`
--

INSERT INTO `Artisan` (`id`, `boutique_id`, `nom`) VALUES
(3, 1, 'Nom_Artisan_1'),
(4, 2, 'Nom_Artisan_2'),
(13, NULL, 'Nike'),
(15, NULL, 'Mr ADIDAS');

-- --------------------------------------------------------

--
-- Structure de la table `Boutique`
--

CREATE TABLE `Boutique` (
  `id` int(11) NOT NULL,
  `nom` varchar(255) NOT NULL,
  `description` text,
  `adresse` text,
  `image` varchar(255) DEFAULT 'assets/imgs/default_shop_image.jpg',
  `artisan_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `Boutique`
--

INSERT INTO `Boutique` (`id`, `nom`, `description`, `adresse`, `image`, `artisan_id`) VALUES
(1, 'Rubino', NULL, NULL, 'assets/imgs/Rubino.png', 3),
(2, 'Mama', NULL, NULL, 'assets/imgs/shopImgs/shop_2_Mama_logo.jpg.avif', 4),
(10, 'Nike', NULL, NULL, 'assets/imgs/shopImgs/shop_10_Nike.png', 13),
(12, 'ADIDAS', NULL, NULL, 'assets/imgs/shopImgs/shop_12_Adidas-logo.png', 15);

-- --------------------------------------------------------

--
-- Structure de la table `Client`
--

CREATE TABLE `Client` (
  `id` int(11) NOT NULL,
  `panier_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `Client`
--

INSERT INTO `Client` (`id`, `panier_id`) VALUES
(6, NULL),
(18, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `Commande`
--

CREATE TABLE `Commande` (
  `id` int(11) NOT NULL,
  `date` date NOT NULL,
  `statut` varchar(50) NOT NULL,
  `client_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Structure de la table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `order_cost` decimal(10,2) NOT NULL,
  `order_status` varchar(50) NOT NULL,
  `user_id` int(11) NOT NULL,
  `user_phone` varchar(20) DEFAULT NULL,
  `user_city` varchar(50) DEFAULT NULL,
  `user_address` varchar(255) DEFAULT NULL,
  `order_date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `orders`
--

INSERT INTO `orders` (`id`, `order_cost`, `order_status`, `user_id`, `user_phone`, `user_city`, `user_address`, `order_date`) VALUES
(1, 40700.00, 'on_hold', 6, '5145813319', 'montreal', '1340 rue du fort ', '2024-11-25 05:46:22'),
(2, 50.00, 'on_hold', 18, '4384772213', 'Montreal', '1234 rue hochelagua ', '2024-12-01 21:09:50'),
(3, 270.00, 'on_hold', 18, '5145453312', 'Montreal', '1234 rue la fontaine', '2024-12-08 23:36:17'),
(4, 50.00, 'on_hold', 6, '1545617717', 'brossard', '1230 rue ana', '2024-12-10 04:27:42');

-- --------------------------------------------------------

--
-- Structure de la table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_name` varchar(100) NOT NULL,
  `product_image` varchar(255) NOT NULL,
  `product_price` decimal(10,2) NOT NULL,
  `product_quantity` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `order_date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `product_image`, `product_price`, `product_quantity`, `user_id`, `order_date`) VALUES
(1, 1, 7, 'NIKE AIR LV ', 'uploads/images/90.jpeg', 3700.00, 11, 6, '2024-11-25 05:46:22'),
(2, 2, 9, 'Mama Shirt ', 'uploads/images/Mama.jpg.avif', 50.00, 1, 18, '2024-12-01 21:09:50'),
(3, 3, 10, 'ADIDAS SHOES LOW BLANC ', 'uploads/images/Chaussure_Forum_Low_blanc_FY7978_01_standard.jpg.avif', 90.00, 3, 18, '2024-12-08 23:36:17'),
(4, 4, 9, 'Mama Shirt ', 'uploads/images/Mama.jpg.avif', 50.00, 1, 6, '2024-12-10 04:27:42');

-- --------------------------------------------------------

--
-- Structure de la table `Paiement`
--

CREATE TABLE `Paiement` (
  `id` int(11) NOT NULL,
  `montant` float NOT NULL,
  `date` date NOT NULL,
  `methode` varchar(50) NOT NULL,
  `commande_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Structure de la table `Panier`
--

CREATE TABLE `Panier` (
  `id` int(11) NOT NULL,
  `total` float NOT NULL,
  `produits` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Structure de la table `Produit`
--

CREATE TABLE `Produit` (
  `id` int(11) NOT NULL,
  `nom` varchar(255) NOT NULL,
  `description` text,
  `prix` float NOT NULL,
  `stock` int(11) NOT NULL DEFAULT '0',
  `boutique_id` int(11) DEFAULT NULL,
  `artisan_id` int(11) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `video` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `Produit`
--

INSERT INTO `Produit` (`id`, `nom`, `description`, `prix`, `stock`, `boutique_id`, `artisan_id`, `image`, `video`) VALUES
(2, 'bag2', 'bag2', 90, 0, NULL, 5, 'uploads/images/1.jpeg', NULL),
(3, 'Lacoste shoes', 'DESCRIPTION\r\nPRODUCT REF. 41CMA0063\r\n\r\nWith its slim style constructed from tonal leather and synthetic materials, a stripped-back aesthetic is the central appeal of the Chaymon sneaker. A versatile colourway ensures the design is easy to wear, while hallmark platinum-tone branding, including the metallic crocodile on the quarter panel and a sleek lace jewel, inject a luxurious feel. A streamlined rubber outsole completes the minimalist look.\r\nSynthetic and leather uppers\r\nRubber outsole\r\nSynthetic and textile linings\r\nPlatinum-toned crocodile on the quarter\r\nA tonal colour palette offers maximum versatility\r\nUpper: 41% Leather 59% Polyurethane; Lining: 62% Polyurethane 38% Polyester; Insole: 100% Polyester; Outsole: 100% Rubber', 120, 0, NULL, 3, 'uploads/images/lacoste.png', NULL),
(4, 'Men\'s Men’s Chaymon Sneakers', 'DESCRIPTION\r\nPRODUCT REF. 41CMA0063\r\n\r\nWith its slim style constructed from tonal leather and synthetic materials, a stripped-back aesthetic is the central appeal of the Chaymon sneaker. A versatile colourway ensures the design is easy to wear, while hallmark platinum-tone branding, including the metallic crocodile on the quarter panel and a sleek lace jewel, inject a luxurious feel. A streamlined rubber outsole completes the minimalist look.\r\nSynthetic and leather uppers\r\nRubber outsole\r\nSynthetic and textile linings\r\nPlatinum-toned crocodile on the quarter\r\nA tonal colour palette offers maximum versatility\r\nUpper: 41% Leather 59% Polyurethane; Lining: 62% Polyurethane 38% Polyester; Insole: 100% Polyester; Outsole: 100% Rubber', 190, 0, NULL, 3, 'uploads/images/lacoste.png', NULL),
(5, 'NIKE AIR ZOOM', 'Chaussure de course ', 390, 0, NULL, 13, 'uploads/images/NIKE+AIR+ZOOM.png', NULL),
(6, 'NIKE AIR ZOOM ', 'SHOES ', 390, 0, 10, 13, 'uploads/images/NIKE+AIR+ZOOM.png', NULL),
(7, 'NIKE AIR LV ', 'NIKE LOUIS VUITTON COLLAB', 3700, 0, 10, 13, 'uploads/images/90.jpeg', NULL),
(9, 'Mama Shirt ', 'Mama brand offers you a Good quality shirt\r\nBuy your Mama your favorite Mama shirt !', 50, 0, 2, 4, 'uploads/images/Mama.jpg.avif', NULL),
(10, 'ADIDAS SHOES LOW BLANC ', 'ADIDAS SHOES Blue Color', 90, 0, 12, 15, 'uploads/images/Chaussure_Forum_Low_blanc_FY7978_01_standard.jpg.avif', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `Utilisateur`
--

CREATE TABLE `Utilisateur` (
  `id` int(11) NOT NULL,
  `nom` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `motDePasse` varchar(255) NOT NULL,
  `role` enum('admin','artisan','client') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `Utilisateur`
--

INSERT INTO `Utilisateur` (`id`, `nom`, `email`, `motDePasse`, `role`) VALUES
(1, 'Admin', 'admin@gmail.com', '$2y$10$bFbq06/3h4JBVHwh/PsN9OABWL02EbL7AZKA/7iae2QL46EemCKd.', 'admin'),
(3, 'anasslhc', 'anasslhc@gmail.com', '$2y$10$Gd5Pqko4f0m73BXKIOY.G.gJdJ5kzHsaXnCcKoE.D4LfAHH2n/1Vy', 'artisan'),
(4, 'mama', 'mama@gmail.com', '$2y$10$1UWM/8a.iN27wRnUA1mWO.H0fyCQ8dIKYJjmunxpXgyuD6/PpYTra', 'artisan'),
(6, 'ana', 'ana@gmail.com', '$2y$10$gILkBVMZzrkFjWNZZsSPaeg80vMYOsRZInjSXc5O/v6bGLaEjED5q', 'client'),
(13, 'Nike', 'nike@gmail.com', '$2y$10$YkbyNqU.bqqcznnk66/bBOh/8eFNlnOg/J5n45iPnUjHMHPfAGLiS', 'artisan'),
(15, 'Mr ADIDAS', 'adidas@gmail.com', '$2y$10$5/5lgHQaQoMogyuLA.J4C.dtmhjdjC58dbuY6S3MoTpbybcc9BBN.', 'artisan'),
(16, 'hote', 'hote@gmail.com', '$2y$10$qedefZjS3o0IbqW/FSai6.07mn/Wc56ULYyN9RuXlYvDVCU38M0MS', 'admin'),
(18, 'Client1', 'Client1@gmail.com', '$2y$10$Isap6o6pWAEDYkBAwjMi4eeGexntxFUhXH/pojw4AtGzwQEwOi04W', 'client');

--
-- Déclencheurs `Utilisateur`
--
DELIMITER $$
CREATE TRIGGER `after_user_insert` AFTER INSERT ON `Utilisateur` FOR EACH ROW BEGIN
    IF NEW.role = 'client' THEN
        INSERT INTO Client (id) VALUES (NEW.id);
    END IF;
END
$$
DELIMITER ;

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `Administrateur`
--
ALTER TABLE `Administrateur`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `admin_email` (`statistiqueVente`);

--
-- Index pour la table `Artisan`
--
ALTER TABLE `Artisan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `boutique_id` (`boutique_id`);

--
-- Index pour la table `Boutique`
--
ALTER TABLE `Boutique`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_artisan_boutique` (`artisan_id`);

--
-- Index pour la table `Client`
--
ALTER TABLE `Client`
  ADD PRIMARY KEY (`id`),
  ADD KEY `panier_id` (`panier_id`);

--
-- Index pour la table `Commande`
--
ALTER TABLE `Commande`
  ADD PRIMARY KEY (`id`),
  ADD KEY `client_id` (`client_id`);

--
-- Index pour la table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Index pour la table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Index pour la table `Paiement`
--
ALTER TABLE `Paiement`
  ADD PRIMARY KEY (`id`),
  ADD KEY `commande_id` (`commande_id`);

--
-- Index pour la table `Panier`
--
ALTER TABLE `Panier`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `Produit`
--
ALTER TABLE `Produit`
  ADD PRIMARY KEY (`id`),
  ADD KEY `boutique_id` (`boutique_id`);

--
-- Index pour la table `Utilisateur`
--
ALTER TABLE `Utilisateur`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `Boutique`
--
ALTER TABLE `Boutique`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT pour la table `Commande`
--
ALTER TABLE `Commande`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `Paiement`
--
ALTER TABLE `Paiement`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `Panier`
--
ALTER TABLE `Panier`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `Produit`
--
ALTER TABLE `Produit`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT pour la table `Utilisateur`
--
ALTER TABLE `Utilisateur`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `Administrateur`
--
ALTER TABLE `Administrateur`
  ADD CONSTRAINT `administrateur_ibfk_1` FOREIGN KEY (`id`) REFERENCES `Utilisateur` (`id`);

--
-- Contraintes pour la table `Artisan`
--
ALTER TABLE `Artisan`
  ADD CONSTRAINT `artisan_ibfk_1` FOREIGN KEY (`id`) REFERENCES `Utilisateur` (`id`);

--
-- Contraintes pour la table `Boutique`
--
ALTER TABLE `Boutique`
  ADD CONSTRAINT `fk_artisan_boutique` FOREIGN KEY (`artisan_id`) REFERENCES `Artisan` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `Client`
--
ALTER TABLE `Client`
  ADD CONSTRAINT `client_ibfk_1` FOREIGN KEY (`id`) REFERENCES `Utilisateur` (`id`),
  ADD CONSTRAINT `client_ibfk_2` FOREIGN KEY (`panier_id`) REFERENCES `Panier` (`id`),
  ADD CONSTRAINT `fk_client_utilisateur` FOREIGN KEY (`id`) REFERENCES `Utilisateur` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `Commande`
--
ALTER TABLE `Commande`
  ADD CONSTRAINT `commande_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `Client` (`id`);

--
-- Contraintes pour la table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `Utilisateur` (`id`);

--
-- Contraintes pour la table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`),
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `Utilisateur` (`id`);

--
-- Contraintes pour la table `Paiement`
--
ALTER TABLE `Paiement`
  ADD CONSTRAINT `paiement_ibfk_1` FOREIGN KEY (`commande_id`) REFERENCES `Commande` (`id`);

--
-- Contraintes pour la table `Produit`
--
ALTER TABLE `Produit`
  ADD CONSTRAINT `produit_ibfk_1` FOREIGN KEY (`boutique_id`) REFERENCES `Boutique` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
