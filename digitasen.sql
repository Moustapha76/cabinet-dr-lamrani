-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : localhost
-- Généré le : sam. 25 oct. 2025 à 09:31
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
-- Base de données : `digitasen`
--

-- --------------------------------------------------------

--
-- Structure de la table `articles`
--

CREATE TABLE `articles` (
  `ida` int(100) NOT NULL,
  `titre` varchar(100) NOT NULL,
  `pub` date NOT NULL DEFAULT current_timestamp(),
  `contenu` text NOT NULL DEFAULT 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Incidunt deserunt veniam maxime mollitia, sunt beatae nesciunt ut repudiandae totam, in laudantium unde esse corporis temporibus quisquam! Iste nam beatae quae.',
  `auteur` varchar(100) NOT NULL DEFAULT 'Admin',
  `sujet_id` varchar(100) NOT NULL DEFAULT '1',
  `file` varchar(100) NOT NULL DEFAULT '/images/actu/actu-1.webp'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `articles`
--

INSERT INTO `articles` (`ida`, `titre`, `pub`, `contenu`, `auteur`, `sujet_id`, `file`) VALUES
(30, 'Lancement officiel de Digitasen à Dakar', '2025-10-02', '<p data-start=\"338\" data-end=\"396\"><strong data-start=\"338\" data-end=\"394\">Digitasen, votre nouvelle agence digitale au S&eacute;n&eacute;gal</strong></p>\r\n<p data-start=\"398\" data-end=\"641\">C&rsquo;est officiel : Digitasen vient de voir le jour &agrave; Dakar !<br data-start=\"456\" data-end=\"459\">Notre ambition est simple : accompagner les entreprises s&eacute;n&eacute;galaises dans leur transformation digitale en proposant des solutions modernes, accessibles et adapt&eacute;es au march&eacute; local.</p>\r\n<h3 data-start=\"643\" data-end=\"677\">Pourquoi choisir Digitasen ?</h3>\r\n<ul data-start=\"678\" data-end=\"1009\">\r\n<li data-start=\"678\" data-end=\"741\">\r\n<p data-start=\"680\" data-end=\"741\"><strong data-start=\"680\" data-end=\"705\">Cr&eacute;ation de sites web</strong> sur mesure, rapides et responsive</p>\r\n</li>\r\n<li data-start=\"742\" data-end=\"833\">\r\n<p data-start=\"744\" data-end=\"833\"><strong data-start=\"744\" data-end=\"774\">Refonte de sites existants</strong> pour un design plus moderne et une meilleure performance</p>\r\n</li>\r\n<li data-start=\"834\" data-end=\"922\">\r\n<p data-start=\"836\" data-end=\"922\"><strong data-start=\"836\" data-end=\"857\">Marketing digital</strong> pour am&eacute;liorer votre visibilit&eacute; et attirer de nouveaux clients</p>\r\n</li>\r\n<li data-start=\"923\" data-end=\"1009\">\r\n<p data-start=\"925\" data-end=\"1009\"><strong data-start=\"925\" data-end=\"956\">R&eacute;f&eacute;rencement naturel (SEO)</strong> pour mieux positionner votre entreprise sur Google</p>\r\n</li>\r\n</ul>\r\n<p data-start=\"1011\" data-end=\"1216\">Nous croyons que chaque entreprise, quelle que soit sa taille, m&eacute;rite une pr&eacute;sence en ligne efficace. Digitasen s&rsquo;engage &agrave; fournir un accompagnement personnalis&eacute;, &agrave; l&rsquo;&eacute;coute des besoins de chaque client.</p>\r\n<p data-start=\"1218\" data-end=\"1305\"><a href=\"contact.php\" aria-invalid=\"true\">Contactez-nous</a> d&egrave;s aujourd&rsquo;hui et faites vos premiers pas vers le succ&egrave;s digital !</p>', 'Admin', '10', '../../images/actu/ad25ab2aab76fdcd29ce1b9638017fbb71dc5a93.png'),
(31, 'Offre spéciale de lancement', '2025-10-02', '<p data-start=\"1363\" data-end=\"1431\"><strong data-start=\"1363\" data-end=\"1429\">Profitez de -20% sur la cr&eacute;ation ou refonte de site internet !</strong></p>\n<p data-start=\"1433\" data-end=\"1699\">&Agrave; l&rsquo;occasion de notre lancement, Digitasen vous propose une <strong data-start=\"1493\" data-end=\"1517\">offre exceptionnelle</strong> valable jusqu&rsquo;au 30 novembre 2025.<br data-start=\"1552\" data-end=\"1555\">Que vous souhaitiez cr&eacute;er votre premier site web ou donner un nouveau souffle &agrave; votre site existant, c&rsquo;est le moment id&eacute;al de franchir le pas.</p>\n<h3 data-start=\"1701\" data-end=\"1732\">Ce que comprend l&rsquo;offre :</h3>\n<ul data-start=\"1733\" data-end=\"1943\">\n<li data-start=\"1733\" data-end=\"1788\">\n<p data-start=\"1735\" data-end=\"1788\">Cr&eacute;ation d&rsquo;un site vitrine professionnel et moderne</p>\n</li>\n<li data-start=\"1789\" data-end=\"1848\">\n<p data-start=\"1791\" data-end=\"1848\">H&eacute;bergement et nom de domaine offerts la premi&egrave;re ann&eacute;e</p>\n</li>\n<li data-start=\"1849\" data-end=\"1906\">\n<p data-start=\"1851\" data-end=\"1906\">Design responsive adapt&eacute; aux smartphones et tablettes</p>\n</li>\n<li data-start=\"1907\" data-end=\"1943\">\n<p data-start=\"1909\" data-end=\"1943\">Optimisation SEO de base incluse</p>\n</li>\n</ul>\n<p data-start=\"1945\" data-end=\"2066\">Notre objectif est clair : permettre aux entreprises s&eacute;n&eacute;galaises de renforcer leur visibilit&eacute; en ligne sans se ruiner.</p>\n<p data-start=\"2068\" data-end=\"2128\"><a href=\"contact.php\" aria-invalid=\"true\">R&eacute;servez</a> vite votre projet : les places sont limit&eacute;es !</p>', 'Admin', '10', '../../images/actu/fb8d51e7418052d810c0af6e080289e1cad02ebe.jpg'),
(32, 'Première mission réussie', '2025-10-02', '<p data-start=\"2183\" data-end=\"2242\"><strong data-start=\"2183\" data-end=\"2240\">Un premier site web r&eacute;alis&eacute; avec succ&egrave;s par Digitasen</strong></p>\r\n<p data-start=\"2244\" data-end=\"2388\">Nous sommes heureux d&rsquo;annoncer la r&eacute;ussite de notre <strong data-start=\"2296\" data-end=\"2323\">premier projet officiel</strong> : la cr&eacute;ation du site internet d&rsquo;une PME locale bas&eacute;e &agrave; Dakar.</p>\r\n<h3 data-start=\"2390\" data-end=\"2426\">Un site moderne et fonctionnel</h3>\r\n<p data-start=\"2427\" data-end=\"2663\">Le projet a consist&eacute; &agrave; d&eacute;velopper un site vitrine &eacute;l&eacute;gant, simple &agrave; naviguer et optimis&eacute; pour le r&eacute;f&eacute;rencement naturel. L&rsquo;objectif &eacute;tait de renforcer la cr&eacute;dibilit&eacute; de l&rsquo;entreprise et de faciliter la prise de contact avec ses clients.</p>\r\n<h3 data-start=\"2665\" data-end=\"2697\">La satisfaction avant tout</h3>\r\n<p data-start=\"2698\" data-end=\"2932\">Chez Digitasen, nous pla&ccedil;ons la satisfaction client au c&oelig;ur de nos priorit&eacute;s. Ce premier projet marque le d&eacute;but d&rsquo;une belle aventure et confirme notre volont&eacute; d&rsquo;accompagner les entreprises s&eacute;n&eacute;galaises dans leur croissance digitale.</p>\r\n<p data-start=\"2934\" data-end=\"3009\">Le site sera bient&ocirc;t pr&eacute;sent&eacute; dans notre portfolio, restez connect&eacute;s !</p>', 'Admin', '10', '../../images/actu/26df41bdfacbababd13ce5a2ed7e751b3c19643a.png'),
(33, 'Un site web visible, c’est un site qui réussit !', '2025-10-02', '<p data-start=\"3145\" data-end=\"3317\">Chez Digitasen, nous ne nous contentons pas de cr&eacute;er des sites beaux et modernes. Nous travaillons aussi sur leur <strong data-start=\"3259\" data-end=\"3273\">visibilit&eacute;</strong> gr&acirc;ce au <strong data-start=\"3283\" data-end=\"3314\">r&eacute;f&eacute;rencement naturel (SEO)</strong>.</p>\n<h3 data-start=\"3319\" data-end=\"3356\">Pourquoi le SEO est important ?</h3>\n<ul data-start=\"3357\" data-end=\"3581\">\n<li data-start=\"3357\" data-end=\"3424\">\n<p data-start=\"3359\" data-end=\"3424\">75% des internautes ne d&eacute;passent pas la premi&egrave;re page de Google</p>\n</li>\n<li data-start=\"3425\" data-end=\"3510\">\n<p data-start=\"3427\" data-end=\"3510\">&Ecirc;tre bien positionn&eacute; permet d&rsquo;attirer de nouveaux clients sans payer de publicit&eacute;</p>\n</li>\n<li data-start=\"3511\" data-end=\"3581\">\n<p data-start=\"3513\" data-end=\"3581\">Le SEO am&eacute;liore la cr&eacute;dibilit&eacute; et la notori&eacute;t&eacute; de votre entreprise</p>\n</li>\n</ul>\n<p data-start=\"3583\" data-end=\"3837\">Nous proposons aux PME et entrepreneurs du S&eacute;n&eacute;gal des strat&eacute;gies SEO sur mesure, adapt&eacute;es &agrave; leur secteur d&rsquo;activit&eacute;. Gr&acirc;ce &agrave; des mots-cl&eacute;s cibl&eacute;s, une optimisation technique et du contenu pertinent, nous aidons nos clients &agrave; se d&eacute;marquer sur Internet.</p>\n<p data-start=\"3839\" data-end=\"3914\">Faites de votre site un v&eacute;ritable levier de croissance avec Digitasen.</p>', 'Admin', '10', '../../images/actu/34c5019efb50412e5cde83c6ad03c7968c429489.jpg'),
(34, 'Atelier découverte du digital à Dakar', '2025-10-02', '<p data-start=\"3982\" data-end=\"4047\"><strong data-start=\"3982\" data-end=\"4045\">Participez &agrave; notre premier atelier gratuit sur le digital !</strong></p>\n<p data-start=\"4049\" data-end=\"4286\">Digitasen organise son <strong data-start=\"4072\" data-end=\"4102\">premier atelier d&eacute;couverte</strong> &agrave; Dakar en novembre 2025. Cet &eacute;v&eacute;nement gratuit est destin&eacute; aux entrepreneurs, commer&ccedil;ants et dirigeants qui souhaitent comprendre comment le digital peut transformer leur activit&eacute;.</p>\n<h3 data-start=\"4288\" data-end=\"4308\">Au programme :</h3>\n<ul data-start=\"4309\" data-end=\"4535\">\n<li data-start=\"4309\" data-end=\"4360\">\n<p data-start=\"4311\" data-end=\"4360\">Les bases de la cr&eacute;ation d&rsquo;un site web efficace</p>\n</li>\n<li data-start=\"4361\" data-end=\"4409\">\n<p data-start=\"4363\" data-end=\"4409\">Comment am&eacute;liorer sa visibilit&eacute; gr&acirc;ce au SEO</p>\n</li>\n<li data-start=\"4410\" data-end=\"4455\">\n<p data-start=\"4412\" data-end=\"4455\">Les bonnes pratiques du marketing digital</p>\n</li>\n<li data-start=\"4456\" data-end=\"4535\">\n<p data-start=\"4458\" data-end=\"4535\">Cas pratiques d&rsquo;entreprises s&eacute;n&eacute;galaises qui r&eacute;ussissent gr&acirc;ce au num&eacute;rique</p>\n</li>\n</ul>\n<p data-start=\"4537\" data-end=\"4689\">Cet atelier sera aussi l&rsquo;occasion d&rsquo;&eacute;changer directement avec notre &eacute;quipe et de poser toutes vos questions sur la digitalisation de votre entreprise.</p>\n<p data-start=\"4691\" data-end=\"4805\">Les inscriptions ouvriront bient&ocirc;t. Ne manquez pas cette opportunit&eacute; de booster vos connaissances digitales !</p>', 'Admin', '10', '../../images/actu/1a183bd483c24a33e72d3bf2fa064bb0bb554119.png');

-- --------------------------------------------------------

--
-- Structure de la table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `nom` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `image` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `clients`
--

CREATE TABLE `clients` (
  `id` int(11) NOT NULL,
  `nom` varchar(255) NOT NULL,
  `telephone` varchar(15) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `adresse` text DEFAULT NULL,
  `username` varchar(100) NOT NULL,
  `pwd` varchar(100) NOT NULL,
  `date_inscription` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `clients`
--

INSERT INTO `clients` (`id`, `nom`, `telephone`, `email`, `adresse`, `username`, `pwd`, `date_inscription`) VALUES
(1, 'Ali Ndiaye', '771234567', 'ali@mail.com', 'Dakar, Sénégal', 'ali', '1234', '2025-06-18'),
(2, 'Fatou Diop', '778765432', 'fatou@mail.com', 'Pikine, Sénégal', 'fatou', '1234', '2025-06-18'),
(3, 'Mamadou Sy', '765432189', 'mamadou@mail.com', 'Rufisque, Sénégal', 'mamadou', '1234', '2025-06-18'),
(4, 'Awa Ba', '770987654', 'awa@mail.com', 'Guédiawaye, Sénégal', 'awa', '1234', '2025-06-18'),
(5, 'Ibrahima Sow', '764321098', 'ibrahima@mail.com', 'Thiès, Sénégal', 'ibou', '1234', '2025-06-18');

-- --------------------------------------------------------

--
-- Structure de la table `commandes`
--

CREATE TABLE `commandes` (
  `id` int(11) NOT NULL,
  `client_id` int(11) DEFAULT NULL,
  `date_commande` datetime DEFAULT current_timestamp(),
  `total` decimal(10,2) NOT NULL,
  `statut` tinyint(10) DEFAULT 0,
  `mode_livraison_id` int(11) DEFAULT NULL,
  `facture` text NOT NULL,
  `archive` int(10) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `commandes`
--

INSERT INTO `commandes` (`id`, `client_id`, `date_commande`, `total`, `statut`, `mode_livraison_id`, `facture`, `archive`) VALUES
(14, 1, '2025-06-22 02:04:12', 89680.00, 1, NULL, './factures/FAC-2025-0652.pdf', 0),
(15, 1, '2025-06-22 02:06:16', 133340.00, 1, NULL, './factures/FAC-2025-0776.pdf', 0),
(16, 1, '2025-06-22 02:06:53', 1180.00, 1, NULL, './factures/FAC-2025-0813.pdf', 0),
(17, 1, '2025-06-22 02:08:15', 2360.00, 1, NULL, './factures/FAC-2025-0895.pdf', 0),
(18, 2, '2025-06-22 02:09:43', 3540.00, 0, NULL, './factures/FAC-2025-0983.pdf', 0),
(19, 2, '2025-06-22 02:10:05', 1180.00, 1, NULL, './factures/FAC-2025-1005.pdf', 0),
(20, 2, '2025-06-22 02:10:53', 4130.00, 1, NULL, './factures/FAC-2025-1053.pdf', 0),
(21, 4, '2025-06-22 02:12:34', 4130.00, 1, NULL, './factures/FAC-2025-1154.pdf', 0),
(22, 1, '2025-07-05 18:45:29', 1023097.76, 0, NULL, './factures/FAC-2025-3929.pdf', 0),
(23, 1, '2025-07-08 14:39:52', 2490.98, 0, NULL, './factures/FAC-2025-8392.pdf', 0);

-- --------------------------------------------------------

--
-- Structure de la table `commande_details`
--

CREATE TABLE `commande_details` (
  `id` int(11) NOT NULL,
  `commande_id` int(11) NOT NULL,
  `produit_id` int(11) NOT NULL,
  `nom` varchar(255) NOT NULL,
  `quantite` int(11) NOT NULL,
  `prix` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `commande_details`
--

INSERT INTO `commande_details` (`id`, `commande_id`, `produit_id`, `nom`, `quantite`, `prix`) VALUES
(69, 14, 222, 'POSTE A SOUDER MAEKIDA 250 A', 1, 75000.00),
(70, 14, 231, 'PERCEUSE - VISSEUSE MEAKIDA 88 V', 1, 1000.00),
(71, 15, 659, 'BATTERIE SOLAIRE JARRETT 220 A', 1, 1000.00),
(72, 15, 666, 'ONDULEUR SOLAIRE HY-BRIDE 2000 W', 111, 1000.00),
(73, 15, 661, 'PANNEAU SOLAIRE JARRETT 280W POLI', 1, 1000.00),
(74, 16, 231, 'PERCEUSE - VISSEUSE MEAKIDA 88 V', 1, 1000.00),
(75, 17, 428, 'ROBINET VANNE BILLE Ø 1/2', 1, 1000.00),
(76, 17, 535, 'RIDEAU TOILETTE AB 026 PM 90 X 180', 1, 1000.00),
(77, 18, 225, 'POSTE A SOUDER MAEKIDA 500 A', 1, 1000.00),
(78, 18, 539, 'PAUMELLE ALU EUROPENN BLACK', 1, 1000.00),
(79, 18, 540, 'PAUMELLE ALU EUROPENN WHITE', 1, 1000.00),
(80, 19, 229, 'VISSEUSE MAKITA 21 V', 1, 1000.00),
(81, 20, 224, 'POSTE A SOUDER MAEKIDA 400 A', 1, 1000.00),
(82, 20, 543, 'PAUMELLE ALU DUBAI BLACK 60MM', 1, 2500.00),
(83, 21, 553, 'POIGNET ALU MILIEU A CLE WHITE', 1, 1000.00),
(84, 21, 544, 'PAUMELLE ALU DUBAI WHITE 60MM', 1, 2500.00),
(85, 22, 221, 'POSTE A SOUDER MAEKIDA 200 A', 712, 1111.00),
(86, 22, 222, 'POSTE A SOUDER MAEKIDA 250 A', 1, 75000.00),
(87, 22, 223, 'POSTE A SOUDER MAEKIDA 300 A', 1, 1000.00),
(88, 23, 221, 'POSTE A SOUDER MAEKIDA 200 A', 1, 1111.00),
(89, 23, 223, 'POSTE A SOUDER MAEKIDA 300 A', 1, 1000.00);

-- --------------------------------------------------------

--
-- Structure de la table `entreprises`
--

CREATE TABLE `entreprises` (
  `id` int(11) NOT NULL,
  `identifiant` varchar(100) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `telephone` varchar(20) DEFAULT NULL,
  `email` varchar(150) NOT NULL,
  `adresse` varchar(255) DEFAULT NULL,
  `ville` varchar(100) DEFAULT NULL,
  `code_postal` varchar(20) DEFAULT NULL,
  `pays` varchar(100) DEFAULT NULL,
  `activite_principale` varchar(255) DEFAULT NULL,
  `raison_sociale` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `entreprises`
--

INSERT INTO `entreprises` (`id`, `identifiant`, `mot_de_passe`, `telephone`, `email`, `adresse`, `ville`, `code_postal`, `pays`, `activite_principale`, `raison_sociale`) VALUES
(1, 'root', '$2y$10$tYxGd80ymctir/6vEL2/PeCiAUu0F3zdSarp6KJljvkx9IwrCrbNe', '33 290 12 13', 'digitasen.dev@google.com', '120 Keur Mbaye Fall', 'Dakar', '20000', 'Sénégal', 'Agence digitale', 'Digitasen');

-- --------------------------------------------------------

--
-- Structure de la table `galerie`
--

CREATE TABLE `galerie` (
  `id` int(11) NOT NULL,
  `file_name` varchar(100) NOT NULL,
  `filepath` varchar(100) NOT NULL,
  `lastupdate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `leads`
--

CREATE TABLE `leads` (
  `id` int(100) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `tel` bigint(250) NOT NULL,
  `email` varchar(100) NOT NULL,
  `sujet` varchar(100) NOT NULL,
  `msg` text NOT NULL,
  `jour` date NOT NULL,
  `vu` tinyint(1) NOT NULL DEFAULT 0,
  `archive` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `leads`
--

INSERT INTO `leads` (`id`, `nom`, `tel`, `email`, `sujet`, `msg`, `jour`, `vu`, `archive`) VALUES
(1, 'ss', 113, 'zs@ff.com', 'ss', 'sss', '2025-10-05', 1, 0),
(2, 'Digitasen', 787897043, 'digitasen@gmail.com', 'Test du formulaire', 'Bonjour ceci est un test de Digitasen. Merci de ne pas répondre. Bonjour ceci est un test de Digitasen. Merci de ne pas répondre. Bonjour ceci est un test de Digitasen. Merci de ne pas répondre. Bonjour ceci est un test de Digitasen. Merci de ne pas répondre. Bonjour ceci est un test de Digitasen. Merci de ne pas répondre. Bonjour ceci est un test de Digitasen. Merci de ne pas répondre. Bonjour ceci est un test de Digitasen. Merci de ne pas répondre. Bonjour ceci est un test de Digitasen. Merci de ne pas répondre. Bonjour ceci est un test de Digitasen. Merci de ne pas répondre. Bonjour ceci est un test de Digitasen. Merci de ne pas répondre. Bonjour ceci est un test de Digitasen. Merci de ne pas répondre. Bonjour ceci est un test de Digitasen. Merci de ne pas répondre. Bonjour ceci est un test de Digitasen. Merci de ne pas répondre. Bonjour ceci est un test de Digitasen. Merci de ne pas répondre. Bonjour ceci est un test de Digitasen. Merci de ne pas répondre. Bonjour ceci est un test de Digitasen. Merci de ne pas répondre. Bonjour ceci est un test de Digitasen. Merci de ne pas répondre. Bonjour ceci est un test de Digitasen. Merci de ne pas répondre. Bonjour ceci est un test de Digitasen. Merci de ne pas répondre. Bonjour ceci est un test de Digitasen. Merci de ne pas répondre. Bonjour ceci est un test de Digitasen. Merci de ne pas répondre. Bonjour ceci est un test de Digitasen. Merci de ne pas répondre. ', '2025-10-05', 1, 0),
(3, 'test', 233, 'aa@gg.com', 'df', 'test', '2025-10-06', 0, 0),
(4, 'aa', 122, 'aa@gg.com', 'ssdd', 're', '2025-10-06', 0, 0),
(5, 'aa', 12, 'aa@gg.com', 'gf', 'bgnhtg', '2025-10-06', 0, 0),
(6, 'aa', 1122, 'aa@aa.aa', 'aa', 'aa', '2025-10-07', 0, 0);

-- --------------------------------------------------------

--
-- Structure de la table `modules`
--

CREATE TABLE `modules` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `enable` int(2) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `modules`
--

INSERT INTO `modules` (`id`, `nom`, `enable`) VALUES
(1, 'Actualité', 1),
(2, 'Catalogue', 0),
(3, 'Service', 1),
(4, 'Témoignage', 0),
(5, 'Galerie', 1);

-- --------------------------------------------------------

--
-- Structure de la table `paiements`
--

CREATE TABLE `paiements` (
  `id` int(11) NOT NULL,
  `commande_id` int(11) DEFAULT NULL,
  `montant` decimal(10,2) NOT NULL,
  `statut` enum('En attente','Payé','Échoué') DEFAULT 'En attente',
  `methode` enum('Mobile Money','Carte Bancaire','Espèces') DEFAULT NULL,
  `date_paiement` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `produits`
--

CREATE TABLE `produits` (
  `id` int(11) NOT NULL,
  `nom` varchar(255) NOT NULL,
  `categorie_id` int(11) DEFAULT NULL,
  `image_url` varchar(255) DEFAULT './images/articles/default.jpg',
  `promo` int(10) NOT NULL DEFAULT 0,
  `nouveaute` int(10) NOT NULL DEFAULT 0,
  `type_matiere` text NOT NULL,
  `dimension` text NOT NULL,
  `angle` text NOT NULL,
  `filetage` text NOT NULL,
  `taille` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `nom` varchar(150) NOT NULL,
  `description` text NOT NULL,
  `date_creation` timestamp NOT NULL DEFAULT current_timestamp(),
  `image` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `services`
--

INSERT INTO `services` (`id`, `nom`, `description`, `date_creation`, `image`) VALUES
(1, 'Refonte Site Web', '<p>Votre position face au web a probablement &eacute;volu&eacute; m&ecirc;me si ce n\'est pas le cas, ca doit l\'&ecirc;tre pour plus de productivit&eacute;, ainsi que votre strat&eacute;gie d&rsquo;entreprise et de communication face aux outils en ligne. Le web est d&eacute;sormais un &eacute;l&eacute;ment essentiel, incontournable et doit &ecirc;tre repr&eacute;sentatif de votre entreprise. Il est donc primordial de commencer par bien d&eacute;finir votre strat&eacute;gie web afin qu&rsquo;elle s&rsquo;aligne avec votre strat&eacute;gie d&rsquo;entreprise.</p>\r\n<p>Le web est un environnement en constante &eacute;volution qui repousse les limites chaque jour, chaque heure et chaque seconde. Pour rester &laquo; au rendez-vous &raquo;, vous devez constamment suivre ces &eacute;volutions et les appliquer &agrave; votre site. Malheureusement, il n&rsquo;est pas toujours &eacute;vident de se tenir inform&eacute; sur tout ce qu&rsquo;il se passe, et encore moins facile d&rsquo;obtenir les budgets n&eacute;cessaires pour constamment r&eacute;viser son site web.</p>\r\n<p>N&rsquo;oublions pas non plus qu&rsquo;encore quelques ann&eacute;es en arri&egrave;re, le web &eacute;tait consid&eacute;r&eacute; comme une d&eacute;pense et non pas un investissement. Beaucoup de sites ont donc &eacute;t&eacute; laiss&eacute;s &agrave; l&rsquo;abandon, et ne r&eacute;pondaient pas aux exigences des nouveaux navigateurs, aux nouvelles performances des r&eacute;seaux internet et aux besoins de satisfaire aux diff&eacute;rentes tailles d&rsquo;&eacute;cran.</p>\r\n<h3>Pourquoi faire une refonte de son site web ?</h3>\r\n<p>Votre position face au web a probablement &eacute;volu&eacute; m&ecirc;me si ce n\'est pas le cas, ca doit l\'&ecirc;tre pour plus de productivit&eacute;, ainsi que votre strat&eacute;gie d&rsquo;entreprise et de communication face aux outils en ligne. Le web est d&eacute;sormais un &eacute;l&eacute;ment essentiel, incontournable et doit &ecirc;tre repr&eacute;sentatif de votre entreprise. Il est donc primordial de commencer par bien d&eacute;finir votre strat&eacute;gie web afin qu&rsquo;elle s&rsquo;aligne avec votre strat&eacute;gie d&rsquo;entreprise.</p>\r\n<p>Une refonte de site internet, qui consiste &agrave; changer son apparence visuelle et d&rsquo;y ajouter des fonctionnalit&eacute;s est une prestation sp&eacute;cifique dans le domaine de la cr&eacute;ation web, elle r&eacute;clame des comp&eacute;tences dans diff&eacute;rents domaines (Web design, gestion de projet, int&eacute;gration, SEO, coding, etc) pour un r&eacute;sultat optimal. Une refonte de site web parfaitement r&eacute;ussie d&eacute;bute toujours par une r&eacute;flexion sur ses objectifs. Il peut y en avoir plusieurs, mais l&rsquo;essentiel est de le confier &agrave; des sp&eacute;cialistes comme ceux de&nbsp;<strong>Digitasen</strong>.</p>\r\n<p>La premi&egrave;re question &agrave; se poser avant m&ecirc;me de se lancer dans la refonte d&rsquo;un site est de savoir le but de r&eacute;viser au complet son site web.</p>\r\n<p>Plusieurs raisons peuvent vous pousser &agrave; r&eacute;viser votre site :</p>\r\n<ol>\r\n<li>Un site Internet au design dat&eacute; ou peu valorisant pour votre entreprise</li>\r\n<li>Si votre entreprise d&eacute;veloppe une nouvelle activit&eacute; ou strat&eacute;gie et que votre site est non &eacute;volutif</li>\r\n<li>Si vous souhaitez &ecirc;tre visible sur les Smartphones, les Tablettes alors que votre site actuel n&rsquo;est pas responsive</li>\r\n<li>Doubler le trafic de votre site.</li>\r\n<li>Prendre votre part de la marche des mobinautes</li>\r\n<li>Am&eacute;liorer votre r&eacute;f&eacute;rencement pour accroitre votre pr&eacute;sence sur le web</li>\r\n<li>Marquer votre pr&eacute;sence sur les r&eacute;seaux sociaux avec l\'ajout de fonctionnalit&eacute;s de partage, de newsletter, etc...</li>\r\n</ol>\r\n<p>Cette liste est non exhaustive, chaque situation est unique et m&eacute;rite un traitement particulier, l&rsquo;objectif premier d&rsquo;une refonte est d&rsquo;apporter une plus value pour la rel&egrave;ve de votre site Internet. La value sera de se mesurer en terme d&rsquo;image, de r&eacute;f&eacute;rencement, de nouveaut&eacute;, et d&rsquo;interactivit&eacute;.</p>\r\n<h3>Qui va maintenir et faire &eacute;voluer mon site web apr&egrave;s la refonte ?</h3>\r\n<p>Enfin, il faut que la responsabilit&eacute; de la maintenance de votre nouveau site web soit clairement &eacute;tablie. Avez-vous quelqu&rsquo;un &agrave; l&rsquo;int&eacute;rieur de votre entreprise qui s&rsquo;occupera de maintenir votre site en cas de probl&egrave;me ou pour une &eacute;volution? Si oui, quelles sont ses disponibilit&eacute;s et ses comp&eacute;tences (si le serveur plante et que le site ne fonctionne plus, peut-il s&rsquo;en occuper? si le site est attaqu&eacute; par des pirates, a-t-il la capacit&eacute; de restaurer le site internet et d\'&eacute;voluer les failles du syst&egrave;me?). Voila autant de questions &agrave; prendre au s&eacute;rieux et confiez votre site web &agrave; une agence web sp&eacute;cialis&eacute;e.</p>\r\n<p>Si vous n&rsquo;avez personne &agrave; l&rsquo;interne, nous pourrons n&eacute;gocier un contrat de maintenance comprenant une banque d&rsquo;heures annuelles, vous permettant de faire appel &agrave; eux en cas de probl&egrave;me. Plus votre site web est critique pour vous, plus ce point devient primordial pour votre bonne survie !</p>', '2025-10-04 09:57:37', '../../images/services/6ecb36e7813f4cfd5f901f77410e20501e6ecc66.jpg'),
(3, 'Référencement naturel', '<p>Le r&eacute;f&eacute;rencement est le croisement d\'une politique &eacute;ditoriale adapt&eacute;e et d\'une structure technique optimis&eacute;e qui se r&eacute;sulte au nom de SEO.</p>\r\n<p>Dans cette logique, l\'exp&eacute;rience de notre consultant SEO sera &agrave; votre service avec une approche sur mesure de conseil et d\'optimisation adapt&eacute;.</p>\r\n<p>De la d&eacute;finition d\'une strat&eacute;gie de r&eacute;f&eacute;rencement selon vos acquis et votre potentiel, &agrave; l\'identification des mots cl&eacute;s, l\'audit de votre site, l\'optimisation et le backlinking, nos sp&eacute;cialistes vous accompagnent sur tout le processus du r&eacute;f&eacute;rencement jusqu&rsquo; &agrave; l&rsquo;obtention de r&eacute;sultat.</p>\r\n<p>Certaines erreurs peuvent p&eacute;naliser le r&eacute;f&eacute;rencement d\'un site:</p>\r\n<ul>\r\n<li>Liens bris&eacute;s</li>\r\n<li>Mauvaises redirections</li>\r\n<li>Chargements trop lents</li>\r\n<li>Balises Title trop longues</li>\r\n<li>Contenus dupliqu&eacute;s</li>\r\n</ul>\r\n<h3>Pourquoi r&eacute;aliser un audit SEO ?</h3>\r\n<p>Votre site n&rsquo;a pas &eacute;t&eacute; con&ccedil;u peut &ecirc;tre avec la prise en compte de la visibilit&eacute; naturelle dans son ensemble.</p>\r\n<p>Notre exp&eacute;rience nous permet d\'identifier l\'ensemble des points qui emp&ecirc;chent la pr&eacute;sence de votre site sur les moteurs de recherche comme Google, Yahoo et Bing.</p>\r\n<p>Un audit de r&eacute;f&eacute;rencement complet vous r&eacute;v&egrave;lera les lacunes que vous pourrez corriger afin d\'atteindre vos objectifs.</p>\r\n<h3>Qu\'analysons-nous lors d\'un audit de r&eacute;f&eacute;rencement ?</h3>\r\n<dl>\r\n<dt>Les crit&egrave;res techniques internes</dt>\r\n<dd>Facteurs bloquants ou p&eacute;nalisants tels qu\'un mauvais balisage ou une architecture d\'information d&eacute;faillante. Utilisez-vous un corpus de mots adapt&eacute; &agrave; vos objectifs de positionnement ? Poss&eacute;dez-vous les contenus ad&eacute;quats ?</dd>\r\n<dt>Les crit&egrave;res externes</dt>\r\n<dd>Quel est l\'&eacute;tat de votre netlinking ? Vos liens entrants sont-ils sains et suffisants ? Faudrait-il nettoyer certains liens ?</dd>\r\n<dt>Analyse de la concurrence</dt>\r\n<dd>Quel est le travail de vos concurrents sur chacune des expressions-cl&eacute;s que vous visez ?</dd>\r\n<dt>&Eacute;tudes d\'opportunit&eacute;s</dt>\r\n<dd>Avez-vous mis en &oelig;uvre les outils et leviers qui permettent de fournir &agrave; Google et &agrave; vos visiteurs un contenu pertinent ?</dd>\r\n</dl>\r\n<h3>Qu&rsquo;est ce nous recommandons ?</h3>\r\n<dl>\r\n<dt>Architecture et codage</dt>\r\n<dd>Vous saurez adapter votre site aux sp&eacute;cificit&eacute;s des robots de Google pour faciliter le crawl et l\'indexation.</dd>\r\n<dt>Travail sur les contenus</dt>\r\n<dd>Chaque balise Title est analys&eacute;e, chaque contenu existant est d&eacute;cortiqu&eacute;. Nous vous fournissons des exemples r&eacute;dig&eacute;s exclusivement pour votre site.</dd>\r\n<dt>Construire ou modifier votre backlinking</dt>\r\n<dd>La liste d&eacute;taill&eacute;e des liens pouvant nuire &agrave; votre popularit&eacute; vous sera fournie avec une pr&eacute;conisation sp&eacute;cifique pour chacun d\'entre eux. Nous vous conseillons en parall&egrave;le sur une strat&eacute;gie durable d\'acquisition de liens.</dd>\r\n<dt>Webmarketing</dt>\r\n<dd>Recommandations sur l\'ergonomie. Conseils sur votre pr&eacute;sence sur les r&eacute;seaux sociaux, et plus...</dd>\r\n</dl>\r\n<h3>&Ecirc;tre bien r&eacute;f&eacute;renc&eacute; sur Google</h3>\r\n<p>Votre site web est la vitrine de votre entreprise, disponible 24/24h, 7/7j et par cons&eacute;quent sa pr&eacute;sence sur le web atteste votre image professionnelle.</p>\r\n<p>Internet est un vaste espace immat&eacute;riel pourtant ses retomb&eacute;es &eacute;conomiques sont bien concr&egrave;tes. Gr&acirc;ce &agrave; notre offre, placez votre entreprise au c&oelig;ur m&ecirc;me de ce haut lieu de synergie entre l&rsquo;offre et la demande, dynamisez votre image et renouvelez l&rsquo;adh&eacute;sion de votre client&egrave;le.</p>\r\n<p>Notre strat&eacute;gie vise &agrave; vous positionner durablement, sans chercher &agrave; tromper Google.</p>\r\n<p>Au del&agrave; des sp&eacute;cifications techniques indispensables que nous mettons en &oelig;uvre, nous vous accompagnons dans une strat&eacute;gie de visibilit&eacute; au long terme.</p>\r\n<h3>Notre m&eacute;thodologie de r&eacute;f&eacute;rencement durable</h3>\r\n<ul>\r\n<li>&Ecirc;tre bien accompagn&eacute; par un expert SEO avec exp&eacute;rience.</li>\r\n<li>Un site parfaitement structure respectant les principes du SEO, cod&eacute; et optimis&eacute;.</li>\r\n<li>La gestion optimis&eacute;e d\'un contenu pertinent.</li>\r\n<li>Une publication r&eacute;guli&egrave;re et planifi&eacute;e du contenu du site.</li>\r\n<li>Un backlinking de qualit&eacute; bien utile.</li>\r\n<li>Synchroniser le site et les r&eacute;seaux sociaux.</li>\r\n</ul>\r\n<p>Notre &eacute;quipe avec la comp&eacute;tence de ses diff&eacute;rents sp&eacute;cialistes a le devoir de rendre visible votre site web et de fid&eacute;liser vos internautes.</p>', '2025-10-04 14:33:03', '../../images/services/34c5019efb50412e5cde83c6ad03c7968c429489.jpg'),
(4, 'Création de site Web', '<p>Les sp&eacute;cifications techniques n\'ont plus de secret pour nous, ce qui nous permet de mettre l\'accent sur la qualit&eacute; de conception de site internet allant du simple site web de base jusqu&rsquo;au site e-commerce et d\'ex&eacute;cution. Besoin d\'une agence web efficace pour b&acirc;tir votre site internet? Digitasen est une &eacute;quipe sp&eacute;cialis&eacute;e en conception de sites web et mobiles, solutions de commerce &eacute;lectronique, design graphique, r&eacute;f&eacute;rencement et d&eacute;veloppement d&rsquo;applications Web. Nous avons l&rsquo;exp&eacute;rience et la solution pour r&eacute;pondre &agrave; vos besoins. Ne laissez pas votre site web entre les mains de n\'importe qui, confiez-le en toute tranquillit&eacute; aux professionnels de Digitasen. Notre agence poss&egrave;de des sp&eacute;cialistes diff&eacute;rents ayant chacun son r&ocirc;le &agrave; jouer dans la cr&eacute;ation de sites Internet, ce qui nous permet d\'offrir un service encore plus sp&eacute;cialis&eacute; quelques soient vos besoins.</p>\r\n<h3>Notre concept pour la cr&eacute;ation d&rsquo;un site</h3>\r\n<ol>\r\n<li>Analyse de vos besoins et de votre projet.</li>\r\n<li>S&eacute;lection du style de site web et de son Design</li>\r\n<li>D&eacute;termination de l&rsquo;arborescence, du contenu, et des fonctionnalit&eacute;s du site Internet.</li>\r\n<li>Signature du contrat et enclenchement du processus de conception web</li>\r\n<li>Cr&eacute;ation du site web en ligne sur une adresse temporaire prot&eacute;g&eacute;e o&ugrave; vous aurez l&rsquo;acc&egrave;s.</li>\r\n<li>Modifications et correction du site web bas&eacute;s sur votre feedback</li>\r\n<li>Polissage final et mise en ligne sur le url officiel</li>\r\n<li>Conseil et Support pour tout probl&egrave;me technique relatif au site web</li>\r\n</ol>\r\n<p>Notre force pour la Conception de sites web r&eacute;side dans notre capacit&eacute; &agrave; modeler les sites &agrave; l\'image souhait&eacute;e par nos clients.</p>\r\n<p>Cet avantage, de pouvoir cr&eacute;er enti&egrave;rement un site internet &agrave; partir de maquettes ultras personnalis&eacute;es et uniques, est garantie par notre &eacute;quipe d\'infographistes et de programmeurs chevronn&eacute;s dans le domaine de la Conception.</p>', '2025-10-04 14:34:57', '../../images/services/6d63268fbf529d904d3bd89e92a8521460e99c56.jpg');

-- --------------------------------------------------------

--
-- Structure de la table `sujet`
--

CREATE TABLE `sujet` (
  `id` int(100) NOT NULL,
  `nom` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `sujet`
--

INSERT INTO `sujet` (`id`, `nom`) VALUES
(10, 'Digital');

-- --------------------------------------------------------

--
-- Structure de la table `textcontent`
--

CREATE TABLE `textcontent` (
  `id` int(100) NOT NULL,
  `page` varchar(100) NOT NULL,
  `title` varchar(100) NOT NULL,
  `subtitle` varchar(100) NOT NULL,
  `contenu` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` int(100) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `adress` varchar(100) NOT NULL,
  `tel` varchar(100) NOT NULL,
  `pwd` varchar(100) NOT NULL,
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `adress`, `tel`, `pwd`, `status`) VALUES
(1, 'admin', 'moustapha.md26@gmail.com', '12 boulevard Anfa, Casablanca', '01 10 12 99 45', '123', 1);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `articles`
--
ALTER TABLE `articles`
  ADD PRIMARY KEY (`ida`);

--
-- Index pour la table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nom` (`nom`);

--
-- Index pour la table `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `telephone` (`telephone`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Index pour la table `commandes`
--
ALTER TABLE `commandes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `client_id` (`client_id`),
  ADD KEY `mode_livraison_id` (`mode_livraison_id`);

--
-- Index pour la table `commande_details`
--
ALTER TABLE `commande_details`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `entreprises`
--
ALTER TABLE `entreprises`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `identifiant` (`identifiant`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Index pour la table `galerie`
--
ALTER TABLE `galerie`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `leads`
--
ALTER TABLE `leads`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `modules`
--
ALTER TABLE `modules`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `paiements`
--
ALTER TABLE `paiements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `commande_id` (`commande_id`);

--
-- Index pour la table `produits`
--
ALTER TABLE `produits`
  ADD PRIMARY KEY (`id`),
  ADD KEY `categorie_id` (`categorie_id`);

--
-- Index pour la table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `sujet`
--
ALTER TABLE `sujet`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `textcontent`
--
ALTER TABLE `textcontent`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `articles`
--
ALTER TABLE `articles`
  MODIFY `ida` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT pour la table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT pour la table `clients`
--
ALTER TABLE `clients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `commandes`
--
ALTER TABLE `commandes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT pour la table `commande_details`
--
ALTER TABLE `commande_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=90;

--
-- AUTO_INCREMENT pour la table `entreprises`
--
ALTER TABLE `entreprises`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `galerie`
--
ALTER TABLE `galerie`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=123;

--
-- AUTO_INCREMENT pour la table `leads`
--
ALTER TABLE `leads`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `modules`
--
ALTER TABLE `modules`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `paiements`
--
ALTER TABLE `paiements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `produits`
--
ALTER TABLE `produits`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3600;

--
-- AUTO_INCREMENT pour la table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `sujet`
--
ALTER TABLE `sujet`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT pour la table `textcontent`
--
ALTER TABLE `textcontent`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `commandes`
--
ALTER TABLE `commandes`
  ADD CONSTRAINT `commandes_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `commandes_ibfk_2` FOREIGN KEY (`mode_livraison_id`) REFERENCES `modules` (`id`) ON DELETE SET NULL;

--
-- Contraintes pour la table `paiements`
--
ALTER TABLE `paiements`
  ADD CONSTRAINT `paiements_ibfk_1` FOREIGN KEY (`commande_id`) REFERENCES `commandes` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `produits`
--
ALTER TABLE `produits`
  ADD CONSTRAINT `produits_ibfk_1` FOREIGN KEY (`categorie_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
