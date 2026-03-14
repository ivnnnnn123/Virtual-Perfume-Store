SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

CREATE DATABASE IF NOT EXISTS `parfumuri` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `parfumuri`;

CREATE TABLE `produse` (
  `codp` int(4) NOT NULL,
  `nume` varchar(50) NOT NULL,
  `descriere` text,
  `imagine` varchar(100) DEFAULT NULL,
  `tip` varchar(30) DEFAULT NULL,
  `brand` varchar(30) DEFAULT NULL,
  `concentratie` varchar(20) DEFAULT NULL,
  `culoare` varchar(20) DEFAULT NULL,
  `note_de_baza` text,
  `note_de_mijloc` text,
  `note_de_varf` text,
  `durata` varchar(30) DEFAULT NULL,
  `sezon` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `gramaje` (
  `id_gramaj` int(4) NOT NULL,
  `codp` int(4) NOT NULL,
  `gramaj` varchar(10) NOT NULL,
  `pret` decimal(8,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `produse` (`codp`, `nume`, `descriere`, `imagine`, `tip`, `brand`, `concentratie`, `culoare`, `note_de_baza`, `note_de_mijloc`, `note_de_varf`, `durata`, `sezon`) VALUES
-- PARFUMURI FLORALE (4 produse)
(1, 'Sauvage', 'Parfumul Dior Sauvage este o expresie a libertății și a puterii masculine.', 'sauvage.jpeg', 'FLORAL', 'Dior', 'EDT', 'albastru', 'Ambră, Cedru', 'Patchouli, Lavandă', 'Bergamotă, Piper', '6-8 ore', 'Toate anotimpurile'),
(5, 'Coco Mademoiselle', 'Un clasic modern care exprimă eleganța și rafinamentul.', 'coco_mademoiselle.jpeg', 'FLORAL', 'Chanel', 'EDP', 'roz', 'Vanilie, Tonka', 'Trandafir turcesc, Jasmin', 'Portocală, Grapefruit', '10-12 ore', 'Toate anotimpurile'),
(6, 'J\'adore', 'O celebrare a feminității în toată splendoarea ei.', 'jadore.jpeg', 'FLORAL', 'Dior', 'EDP', 'auriu', 'Vanilie, Muschi', 'Trandafir, Ylang-Ylang', 'Bergamotă, Peră', '8-10 ore', 'Primăvara/Vara'),
(15, 'Flowerbomb', 'O explozie florală care transformă fiecare moment într-o sărbătoare.', 'flowerbomb.jpeg', 'FLORAL', 'Viktor & Rolf', 'EDP', 'roz', 'Patchouli, Vanilie', 'Trandafir, Orhidee', 'Ceai, Bergamotă', '8-10 ore', 'Primăvara/Vara'),

-- PARFUMURI ORIENTALE (4 produse)
(4, 'Black Opium', 'Parfumul care a revoluționat percepția despre parfumurile feminine.', 'black_opium.jpeg', 'ORIENTAL', 'Yves Saint Laurent', 'EDP', 'negru', 'Cafea, Vanilie', 'Portocală, Flori de portocal', 'Mere, Flori de portocal', '8-10 ore', 'Toamna/Iarna'),
(9, 'Angel', 'Primul parfum gourmand din lume.', 'angel.jpeg', 'ORIENTAL', 'Mugler', 'EDP', 'albastru-inchis', 'Ciocolată, Caramel', 'Miere, Căpșuni', 'Bergamotă, Mango', '10-12 ore', 'Toamna/Iarna'),
(11, 'La Vie Est Belle', 'Un parfum care celebrează fericirea și optimismul.', 'la_vie_est_belle.jpeg', 'ORIENTAL', 'Lancôme', 'EDP', 'mov', 'Iris, Patchouli', 'Căpșuni, Portocală', 'Peră, Portocală', '8-10 ore', 'Toate anotimpurile'),
(13, 'Good Girl', 'Designul iconic al pantofilor Louboutin inspiră această creație senzuală.', 'good_girl.jpeg', 'ORIENTAL', 'Carolina Herrera', 'EDP', 'negru', 'Cacao, Tonka', 'Tuberoză, Trandafir', 'Mandarină, Portocală', '10-12 ore', 'Seara/Noaptea'),

-- PARFUMURI CITRICE/FRESH (3 produse)
(3, 'Acqua di Gio', 'Inspirat din insula siciliană Pantelleria, acest parfum capturează esența mării Mediteraneane.', 'acqua_gio.jpeg', 'CITRIC', 'Armani', 'EDT', 'albastru-deschis', 'Muschi, Cedru', 'Jasmin, Narcis', 'Marin, Citrice', '4-6 ore', 'Vară'),
(7, 'Light Blue', 'Aroma perfectă pentru zilele senine de vară.', 'light_blue.jpeg', 'CITRIC', 'Dolce & Gabbana', 'EDT', 'albastru-cer', 'Cedru, Mosc', 'Mar, Trandafir', 'Măr verde, Citrice', '4-6 ore', 'Vară'),
(12, 'Terre d\'Hermès', 'Inspirat din pământ și elemente naturale.', 'terre_hermes.jpeg', 'CITRIC', 'Hermès', 'EDP', 'portocaliu', 'Vetiver, Cedru', 'Pepper, Flacără', 'Grapefruit, Portocală', '8-10 ore', 'Toamna/Iarna'),

-- PARFUMURI SPORT/ENERGIZANTE (4 produse)
(2, 'Bleu de Chanel', 'O reinterpretare contemporană a eleganței masculine.', 'bleu_chanel.jpeg', 'SPORT', 'Chanel', 'EDP', 'albastru-inchis', 'Sandel, Înțărcat', 'Zmeură, Portocală', 'Portocală, Grapefruit', '8-10 ore', 'Toate anotimpurile'),
(8, 'One Million', 'Un parfum care strigă lux și succes.', 'one_million.jpeg', 'SPORT', 'Paco Rabanne', 'EDT', 'auriu', 'Piele, Muschi', 'Scorțișoară, Trandafir', 'Grapefruit, Mentă', '6-8 ore', 'Toamna/Iarna'),
(10, 'Aventus', 'Parfumul care a redefinit luxul în industria parfumurilor.', 'aventus.jpeg', 'SPORT', 'Creed', 'EDP', 'verde', 'Muschi de stejar, Ambră', 'Mesteacăn, Jasmin', 'Ananas, Măr', '12+ ore', 'Toate anotimpurile'),
(14, 'Le Male', 'Designul iconic al mateloțului francez.', 'le_male.jpeg', 'SPORT', 'Jean Paul Gaultier', 'EDT', 'albastru-alb', 'Vanilie, Tonka', 'Scorțișoară, Anason', 'Mentă, Lavandă', '6-8 ore', 'Toate anotimpurile');

INSERT INTO `gramaje` (`id_gramaj`, `codp`, `gramaj`, `pret`) VALUES
(1, 1, '50ml', 320.00),
(2, 1, '100ml', 450.00),
(3, 1, '150ml', 580.00),
(4, 2, '50ml', 380.00),
(5, 2, '100ml', 520.00),
(6, 2, '150ml', 650.00),
(7, 3, '50ml', 250.00),
(8, 3, '100ml', 380.00),
(9, 3, '150ml', 480.00),
(10, 4, '50ml', 350.00),
(11, 4, '100ml', 490.00),
(12, 4, '150ml', 620.00),
(13, 5, '50ml', 420.00),
(14, 5, '100ml', 550.00),
(15, 5, '150ml', 680.00),
(16, 6, '50ml', 360.00),
(17, 6, '100ml', 480.00),
(18, 6, '150ml', 590.00),
(19, 7, '50ml', 220.00),
(20, 7, '100ml', 320.00),
(21, 7, '150ml', 400.00),
(22, 8, '50ml', 300.00),
(23, 8, '100ml', 420.00),
(24, 8, '150ml', 520.00),
(25, 9, '50ml', 380.00),
(26, 9, '100ml', 510.00),
(27, 9, '150ml', 630.00),
(28, 10, '50ml', 580.00),
(29, 10, '100ml', 680.00),
(30, 10, '200ml', 850.00),
(31, 11, '50ml', 330.00),
(32, 11, '100ml', 460.00),
(33, 11, '150ml', 570.00),
(34, 12, '50ml', 400.00),
(35, 12, '100ml', 530.00),
(36, 12, '150ml', 650.00),
(37, 13, '50ml', 410.00),
(38, 13, '100ml', 540.00),
(39, 13, '150ml', 660.00),
(40, 14, '50ml', 280.00),
(41, 14, '100ml', 400.00),
(42, 14, '125ml', 480.00),
(43, 15, '50ml', 390.00),
(44, 15, '100ml', 520.00),
(45, 15, '150ml', 640.00);

ALTER TABLE `produse`
  ADD PRIMARY KEY (`codp`);

ALTER TABLE `gramaje`
  ADD PRIMARY KEY (`id_gramaj`),
  ADD KEY `codp` (`codp`);

ALTER TABLE `produse`
  MODIFY `codp` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

ALTER TABLE `gramaje`
  MODIFY `id_gramaj` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

ALTER TABLE `gramaje`
  ADD CONSTRAINT `gramaje_ibfk_1` FOREIGN KEY (`codp`) REFERENCES `produse` (`codp`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;