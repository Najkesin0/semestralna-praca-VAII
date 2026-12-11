-- SmartRecipe Hub – dump databázy vaiicko_db (mariadb-dump)
-- Obsahuje štruktúru aj dáta vrátane testovacích používateľov (heslá sú uložené ako bcrypt hash).
-- Testovacie účty: admin / admin123 (admin), martina / martina123 (user), jakub / jakub123 (user),
--                  smartrecipe / smartrecipe-team (user)
-- Ukážkový plán jedál používateľky martina je na týždeň 7. – 13. 12. 2026.

/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19  Distrib 10.11.14-MariaDB, for debian-linux-gnu (x86_64)
--
-- Host: localhost    Database: vaiicko_db
-- ------------------------------------------------------
-- Server version	10.11.14-MariaDB-0ubuntu0.24.04.1

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `position` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_categories_name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'Raňajky',1,'2026-12-11 11:33:52');
INSERT INTO `categories` VALUES (2,'Obed',2,'2026-12-11 11:33:52');
INSERT INTO `categories` VALUES (3,'Večera',3,'2026-12-11 11:33:52');
INSERT INTO `categories` VALUES (4,'Dezert',4,'2026-12-11 11:33:52');
INSERT INTO `categories` VALUES (5,'Občerstvenie',5,'2026-12-11 11:33:52');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `favorites`
--

DROP TABLE IF EXISTS `favorites`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `favorites` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `recipe_id` int(11) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_favorites_user_recipe` (`user_id`,`recipe_id`),
  KEY `fk_favorites_recipe` (`recipe_id`),
  CONSTRAINT `fk_favorites_recipe` FOREIGN KEY (`recipe_id`) REFERENCES `recipes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_favorites_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `favorites`
--

LOCK TABLES `favorites` WRITE;
/*!40000 ALTER TABLE `favorites` DISABLE KEYS */;
INSERT INTO `favorites` VALUES (1,2,1,'2026-12-01 20:44:56');
INSERT INTO `favorites` VALUES (2,2,3,'2026-12-01 20:44:56');
INSERT INTO `favorites` VALUES (3,2,5,'2026-12-01 20:44:56');
INSERT INTO `favorites` VALUES (4,2,9,'2026-12-01 20:44:56');
INSERT INTO `favorites` VALUES (5,2,11,'2026-12-01 20:44:56');
INSERT INTO `favorites` VALUES (6,4,2,'2026-12-01 20:44:56');
INSERT INTO `favorites` VALUES (7,4,8,'2026-12-01 20:44:56');
/*!40000 ALTER TABLE `favorites` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ingredients`
--

DROP TABLE IF EXISTS `ingredients`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `ingredients` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `recipe_id` int(11) NOT NULL,
  `position` int(11) NOT NULL DEFAULT 0,
  `amount` decimal(8,2) DEFAULT NULL,
  `unit` varchar(20) NOT NULL DEFAULT '',
  `name` varchar(120) NOT NULL,
  `shop_category` varchar(20) NOT NULL DEFAULT 'ine',
  PRIMARY KEY (`id`),
  KEY `fk_ingredients_recipe` (`recipe_id`),
  CONSTRAINT `fk_ingredients_recipe` FOREIGN KEY (`recipe_id`) REFERENCES `recipes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=87 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ingredients`
--

LOCK TABLES `ingredients` WRITE;
/*!40000 ALTER TABLE `ingredients` DISABLE KEYS */;
INSERT INTO `ingredients` VALUES (1,1,1,200.00,'g','cestoviny rigatoni','spajza');
INSERT INTO `ingredients` VALUES (2,1,2,250.00,'g','cherry paradajky','zelenina');
INSERT INTO `ingredients` VALUES (3,1,3,100.00,'g','baby špenát','zelenina');
INSERT INTO `ingredients` VALUES (4,1,4,125.00,'g','mozzarella','chladene');
INSERT INTO `ingredients` VALUES (5,1,5,2.00,'strúčiky','cesnak','zelenina');
INSERT INTO `ingredients` VALUES (6,1,6,1.00,'PL','olivový olej','spajza');
INSERT INTO `ingredients` VALUES (7,1,7,NULL,'podľa chuti','soľ a čierne korenie','spajza');
INSERT INTO `ingredients` VALUES (8,2,1,80.00,'g','ovsené vločky','spajza');
INSERT INTO `ingredients` VALUES (9,2,2,400.00,'ml','mlieko','chladene');
INSERT INTO `ingredients` VALUES (10,2,3,125.00,'g','čučoriedky','ovocie');
INSERT INTO `ingredients` VALUES (11,2,4,1.00,'ks','banán','ovocie');
INSERT INTO `ingredients` VALUES (12,2,5,150.00,'g','grécky jogurt','chladene');
INSERT INTO `ingredients` VALUES (13,2,6,1.00,'PL','med','spajza');
INSERT INTO `ingredients` VALUES (14,3,1,300.00,'g','filet z lososa','chladene');
INSERT INTO `ingredients` VALUES (15,3,2,400.00,'g','zemiaky','zelenina');
INSERT INTO `ingredients` VALUES (16,3,3,1.00,'ks','citrón','zelenina');
INSERT INTO `ingredients` VALUES (17,3,4,2.00,'strúčiky','cesnak','zelenina');
INSERT INTO `ingredients` VALUES (18,3,5,1.00,'zväzok','čerstvé bylinky','zelenina');
INSERT INTO `ingredients` VALUES (19,3,6,2.00,'PL','olivový olej','spajza');
INSERT INTO `ingredients` VALUES (20,3,7,NULL,'podľa chuti','soľ a čierne korenie','spajza');
INSERT INTO `ingredients` VALUES (21,4,1,400.00,'g','cícer (sterilizovaný)','spajza');
INSERT INTO `ingredients` VALUES (22,4,2,1.00,'ks','uhorka','zelenina');
INSERT INTO `ingredients` VALUES (23,4,3,200.00,'g','cherry paradajky','zelenina');
INSERT INTO `ingredients` VALUES (24,4,4,100.00,'g','feta','chladene');
INSERT INTO `ingredients` VALUES (25,4,5,0.50,'ks','citrón','zelenina');
INSERT INTO `ingredients` VALUES (26,4,6,2.00,'PL','olivový olej','spajza');
INSERT INTO `ingredients` VALUES (27,4,7,0.50,'zväzok','čerstvé bylinky','zelenina');
INSERT INTO `ingredients` VALUES (28,5,1,600.00,'g','tekvica hokkaido','zelenina');
INSERT INTO `ingredients` VALUES (29,5,2,1.00,'ks','cibuľa','zelenina');
INSERT INTO `ingredients` VALUES (30,5,3,1.00,'strúčik','cesnak','zelenina');
INSERT INTO `ingredients` VALUES (31,5,4,500.00,'ml','zeleninový vývar','spajza');
INSERT INTO `ingredients` VALUES (32,5,5,100.00,'ml','smotana na varenie','chladene');
INSERT INTO `ingredients` VALUES (33,5,6,1.00,'PL','maslo','chladene');
INSERT INTO `ingredients` VALUES (34,5,7,NULL,'podľa chuti','soľ a muškátový oriešok','spajza');
INSERT INTO `ingredients` VALUES (35,6,1,4.00,'plátky','kváskový chlieb','spajza');
INSERT INTO `ingredients` VALUES (36,6,2,2.00,'ks','avokádo','zelenina');
INSERT INTO `ingredients` VALUES (37,6,3,2.00,'ks','vajcia','chladene');
INSERT INTO `ingredients` VALUES (38,6,4,0.50,'ks','citrón','zelenina');
INSERT INTO `ingredients` VALUES (39,6,5,1.00,'štipka','čili vločky','spajza');
INSERT INTO `ingredients` VALUES (40,7,1,160.00,'g','ryža arborio','spajza');
INSERT INTO `ingredients` VALUES (41,7,2,250.00,'g','šampiňóny','zelenina');
INSERT INTO `ingredients` VALUES (42,7,3,1.00,'ks','cibuľa','zelenina');
INSERT INTO `ingredients` VALUES (43,7,4,700.00,'ml','zeleninový vývar','spajza');
INSERT INTO `ingredients` VALUES (44,7,5,40.00,'g','parmezán','chladene');
INSERT INTO `ingredients` VALUES (45,7,6,2.00,'PL','maslo','chladene');
INSERT INTO `ingredients` VALUES (46,8,1,500.00,'g','zemiaky','zelenina');
INSERT INTO `ingredients` VALUES (47,8,2,200.00,'g','hladká múka','spajza');
INSERT INTO `ingredients` VALUES (48,8,3,1.00,'ks','vajcia','chladene');
INSERT INTO `ingredients` VALUES (49,8,4,200.00,'g','bryndza','chladene');
INSERT INTO `ingredients` VALUES (50,8,5,100.00,'g','slanina','chladene');
INSERT INTO `ingredients` VALUES (51,8,6,1.00,'zväzok','pažítka','zelenina');
INSERT INTO `ingredients` VALUES (52,9,1,3.00,'ks','paradajky','zelenina');
INSERT INTO `ingredients` VALUES (53,9,2,1.00,'ks','uhorka','zelenina');
INSERT INTO `ingredients` VALUES (54,9,3,1.00,'ks','paprika','zelenina');
INSERT INTO `ingredients` VALUES (55,9,4,0.50,'ks','červená cibuľa','zelenina');
INSERT INTO `ingredients` VALUES (56,9,5,60.00,'g','olivy kalamata','spajza');
INSERT INTO `ingredients` VALUES (57,9,6,150.00,'g','feta','chladene');
INSERT INTO `ingredients` VALUES (58,9,7,2.00,'PL','olivový olej','spajza');
INSERT INTO `ingredients` VALUES (59,9,8,1.00,'ČL','oregano','spajza');
INSERT INTO `ingredients` VALUES (60,10,1,150.00,'g','hladká múka','spajza');
INSERT INTO `ingredients` VALUES (61,10,2,200.00,'ml','mlieko','chladene');
INSERT INTO `ingredients` VALUES (62,10,3,1.00,'ks','vajcia','chladene');
INSERT INTO `ingredients` VALUES (63,10,4,1.00,'ČL','prášok do pečiva','spajza');
INSERT INTO `ingredients` VALUES (64,10,5,1.00,'PL','maslo','chladene');
INSERT INTO `ingredients` VALUES (65,10,6,3.00,'PL','javorový sirup','spajza');
INSERT INTO `ingredients` VALUES (66,10,7,100.00,'g','čučoriedky','ovocie');
INSERT INTO `ingredients` VALUES (67,11,1,100.00,'g','horká čokoláda','spajza');
INSERT INTO `ingredients` VALUES (68,11,2,60.00,'g','maslo','chladene');
INSERT INTO `ingredients` VALUES (69,11,3,2.00,'ks','vajcia','chladene');
INSERT INTO `ingredients` VALUES (70,11,4,40.00,'g','cukor','spajza');
INSERT INTO `ingredients` VALUES (71,11,5,20.00,'g','hladká múka','spajza');
INSERT INTO `ingredients` VALUES (72,12,1,4.00,'ks','jablká','ovocie');
INSERT INTO `ingredients` VALUES (73,12,2,40.00,'g','vlašské orechy','spajza');
INSERT INTO `ingredients` VALUES (74,12,3,2.00,'PL','med','spajza');
INSERT INTO `ingredients` VALUES (75,12,4,1.00,'ČL','škorica','spajza');
INSERT INTO `ingredients` VALUES (76,13,1,400.00,'g','cícer (sterilizovaný)','spajza');
INSERT INTO `ingredients` VALUES (77,13,2,2.00,'PL','tahini','spajza');
INSERT INTO `ingredients` VALUES (78,13,3,1.00,'ks','citrón','zelenina');
INSERT INTO `ingredients` VALUES (79,13,4,1.00,'strúčik','cesnak','zelenina');
INSERT INTO `ingredients` VALUES (80,13,5,3.00,'PL','olivový olej','spajza');
INSERT INTO `ingredients` VALUES (81,13,6,2.00,'ks','mrkva','zelenina');
INSERT INTO `ingredients` VALUES (82,13,7,1.00,'ks','paprika','zelenina');
INSERT INTO `ingredients` VALUES (83,14,1,150.00,'g','grécky jogurt','chladene');
INSERT INTO `ingredients` VALUES (84,14,2,40.00,'g','granola','spajza');
INSERT INTO `ingredients` VALUES (85,14,3,0.50,'ks','jablká','ovocie');
INSERT INTO `ingredients` VALUES (86,14,4,1.00,'ČL','med','spajza');
/*!40000 ALTER TABLE `ingredients` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `meal_plans`
--

DROP TABLE IF EXISTS `meal_plans`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `meal_plans` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `recipe_id` int(11) NOT NULL,
  `plan_date` date NOT NULL,
  `meal_type` varchar(10) NOT NULL,
  `servings` tinyint(4) NOT NULL DEFAULT 2,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_meal_plans_slot` (`user_id`,`plan_date`,`meal_type`),
  KEY `fk_meal_plans_recipe` (`recipe_id`),
  CONSTRAINT `fk_meal_plans_recipe` FOREIGN KEY (`recipe_id`) REFERENCES `recipes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_meal_plans_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `chk_meal_plans_type` CHECK (`meal_type` in ('ranajky','obed','vecera'))
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `meal_plans`
--

LOCK TABLES `meal_plans` WRITE;
/*!40000 ALTER TABLE `meal_plans` DISABLE KEYS */;
INSERT INTO `meal_plans` VALUES (1,2,2,'2026-12-07','ranajky',2,'2026-12-01 20:44:56');
INSERT INTO `meal_plans` VALUES (2,2,5,'2026-12-07','obed',2,'2026-12-01 20:44:56');
INSERT INTO `meal_plans` VALUES (3,2,4,'2026-12-07','vecera',2,'2026-12-01 20:44:56');
INSERT INTO `meal_plans` VALUES (4,2,6,'2026-12-08','ranajky',2,'2026-12-01 20:44:56');
INSERT INTO `meal_plans` VALUES (5,2,1,'2026-12-08','obed',2,'2026-12-01 20:44:56');
INSERT INTO `meal_plans` VALUES (6,2,3,'2026-12-08','vecera',2,'2026-12-01 20:44:56');
INSERT INTO `meal_plans` VALUES (7,2,2,'2026-12-09','ranajky',2,'2026-12-01 20:44:56');
INSERT INTO `meal_plans` VALUES (8,2,1,'2026-12-10','obed',2,'2026-12-01 20:44:56');
INSERT INTO `meal_plans` VALUES (9,2,2,'2026-12-11','ranajky',2,'2026-12-01 20:44:56');
/*!40000 ALTER TABLE `meal_plans` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `recipes`
--

DROP TABLE IF EXISTS `recipes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `recipes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `summary` varchar(160) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `prep_time` int(11) NOT NULL DEFAULT 0,
  `cook_time` int(11) NOT NULL DEFAULT 0,
  `difficulty` varchar(20) NOT NULL DEFAULT 'Jednoduché',
  `servings` tinyint(4) NOT NULL DEFAULT 2,
  `calories` int(11) NOT NULL,
  `protein` int(11) NOT NULL DEFAULT 0,
  `carbs` int(11) NOT NULL DEFAULT 0,
  `fat` int(11) NOT NULL DEFAULT 0,
  `is_vegetarian` tinyint(1) NOT NULL DEFAULT 0,
  `is_vegan` tinyint(1) NOT NULL DEFAULT 0,
  `is_gluten_free` tinyint(1) NOT NULL DEFAULT 0,
  `is_lactose_free` tinyint(1) NOT NULL DEFAULT 0,
  `tip` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_recipes_user` (`user_id`),
  KEY `fk_recipes_category` (`category_id`),
  CONSTRAINT `fk_recipes_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_recipes_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `recipes`
--

LOCK TABLES `recipes` WRITE;
/*!40000 ALTER TABLE `recipes` DISABLE KEYS */;
INSERT INTO `recipes` VALUES (1,1,2,'Cestoviny s paradajkami a špenátom','Ľahký obed plný farieb, hotový za pár minút.','Šťavnaté paradajky, jemná mozzarella a čerstvý špenát. Rýchly obed z jednej panvice, ku ktorému sa budeš rád vracať.',NULL,10,15,'Jednoduché',2,485,21,62,17,1,0,0,0,'Zvyšný špenát pridaj zajtra do šalátu. Cestoviny uchovaj v uzavretej nádobe v chladničke a spotrebuj do 2 dní.','2026-11-30 20:44:56');
INSERT INTO `recipes` VALUES (2,1,1,'Ovsená kaša s čučoriedkami','Krémový štart dňa s ovocím a jogurtom.','Jemné ovsené vločky uvarené v mlieku, čučoriedky a lyžica gréckeho jogurtu. Raňajky, ktoré zasýtia až do obeda.',NULL,5,5,'Jednoduché',2,340,13,52,9,1,0,0,0,'Prezretý banán nevyhadzuj – roztlač ho priamo do kaše a ušetríš med.','2026-11-29 20:44:56');
INSERT INTO `recipes` VALUES (3,1,3,'Pečený losos s citrónom','Šťavnatý losos s voňavými bylinkami.','Filet z lososa pečený na plechu s citrónom, cesnakom a bylinkami, podávaný s chrumkavými pečenými zemiakmi.',NULL,10,20,'Jednoduché',2,520,34,28,29,0,0,1,1,'Zvyšok lososa rozdrv vidličkou do šalátu alebo na toast – v chladničke vydrží do druhého dňa.','2026-11-28 20:44:56');
INSERT INTO `recipes` VALUES (4,1,3,'Cícerový šalát s fetou','Svieža miska, ktorá príjemne zasýti.','Cícer, chrumkavá uhorka, cherry paradajky a slaná feta s citrónovým dresingom. Hotové bez varenia.',NULL,15,0,'Jednoduché',2,390,17,38,19,1,0,1,0,'Šalát vydrží v chladničke do druhého dňa – fetu pridaj až tesne pred jedlom.','2026-11-27 20:44:56');
INSERT INTO `recipes` VALUES (5,1,2,'Krémová tekvicová polievka','Hrejivá klasika z pár jednoduchých surovín.','Zamatová polievka z tekvice hokkaido so smotanou a štipkou muškátového orieška. Presne to pravé na jesenné dni.',NULL,10,25,'Jednoduché',2,280,6,30,15,1,0,1,0,'Semienka z tekvice nevyhadzuj – opraž ich nasucho na panvici a posyp nimi polievku.','2026-11-26 20:44:56');
INSERT INTO `recipes` VALUES (6,1,1,'Avokádový toast','Chrumkavý chlieb a dokonale zrelé avokádo.','Kváskový chlieb, roztlačené avokádo s citrónom a čili vločkami, navrch vajíčko namäkko.',NULL,5,5,'Jednoduché',2,360,14,32,20,1,0,0,1,'Ak ti zostane polovica avokáda, nechaj v nej kôstku a zabaľ ju – nezhnedne tak rýchlo.','2026-11-25 20:44:56');
INSERT INTO `recipes` VALUES (7,1,2,'Krémové hubové rizoto','Poctivé rizoto so šampiňónmi a parmezánom.','Krémové rizoto z ryže arborio so šampiňónmi, maslom a parmezánom. Trochu trpezlivosti pri miešaní sa oplatí.',NULL,10,25,'Stredné',2,450,14,66,14,1,0,1,0,'Zvyšné rizoto vyformuj na placky a opeč – vzniknú chrumkavé arancini bez námahy.','2026-11-23 20:44:56');
INSERT INTO `recipes` VALUES (8,1,2,'Tradičné bryndzové halušky','Slovenská klasika s bryndzou a slaninkou.','Mäkké zemiakové halušky premiešané s bryndzou, navrch chrumkavá slaninka a čerstvá pažítka.',NULL,20,20,'Stredné',2,680,24,78,30,0,0,0,0,'Zvyšnú bryndzu zmiešaj s maslom a cibuľkou – máš hotovú nátierku na raňajky.','2026-11-21 20:44:56');
INSERT INTO `recipes` VALUES (9,1,3,'Grécky šalát s fetou a olivami','Ľahká večera plná stredomorských chutí.','Paradajky, uhorka, paprika, červená cibuľa, olivy a feta s oreganom a olivovým olejom.',NULL,15,0,'Jednoduché',2,290,10,14,22,1,0,1,0,'Šťavu, ktorá zostane na dne misky, vytri kúskom chleba – je najlepšia.','2026-11-19 20:44:56');
INSERT INTO `recipes` VALUES (10,1,1,'Lievance s javorovým sirupom','Nadýchané lievance na víkendové ráno.','Husté cesto z mlieka a vajec, lievance opečené na masle a podávané s javorovým sirupom a čučoriedkami.',NULL,10,10,'Jednoduché',2,360,11,52,12,1,0,0,0,'Nadbytočné lievance zamraz – v hriankovači ich za minútku ohreješ.','2026-11-17 20:44:56');
INSERT INTO `recipes` VALUES (11,1,4,'Čokoládové lávové koláčiky','Tekuté čokoládové jadro, ktoré poteší.','Malé koláčiky z horkej čokolády s tekutým stredom. Ideálne s guľkou vanilkovej zmrzliny.',NULL,15,12,'Stredné',2,390,7,34,26,1,0,0,0,'Cesto môžeš pripraviť deň vopred a nechať ho vo formičkách v chladničke.','2026-11-15 20:44:56');
INSERT INTO `recipes` VALUES (12,2,4,'Pečené jablká so škoricou','Voňavý jesenný dezert, ktorý prevonia celý byt.','Celé jablká plnené orechmi, medom a škoricou, pečené do mäkka. Recept od mojej babky, ktorý robím každú jeseň.',NULL,10,25,'Jednoduché',2,220,3,38,8,1,0,1,1,'Na pečenie sú ideálne aj mierne zvráskavené jablká, ktoré by inak skončili v koši.','2026-11-24 20:44:56');
INSERT INTO `recipes` VALUES (13,2,5,'Domáci hummus so zeleninou','Krémový dip na rýchle zahryznutie.','Hummus z cíceru, tahini a citróna, podávaný s chrumkavými zeleninovými tyčinkami.',NULL,10,0,'Jednoduché',4,240,9,22,13,1,1,1,1,'Nálev z cíceru (aquafaba) nevylievaj – dá sa vyšľahať ako náhrada bielkov.','2026-11-22 20:44:56');
INSERT INTO `recipes` VALUES (14,4,5,'Jogurtová miska s granolou','Chrumkavá desiata do práce či školy.','Grécky jogurt s domácou granolou, kúskami jablka a medom. Pripravená za päť minút.',NULL,5,0,'Jednoduché',1,310,15,36,11,1,0,0,0,'Granolu si priprav do zásoby – v uzavretej dóze vydrží aj dva týždne.','2026-11-20 20:44:56');
/*!40000 ALTER TABLE `recipes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reviews`
--

DROP TABLE IF EXISTS `reviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `reviews` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `recipe_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `author` varchar(100) DEFAULT NULL COMMENT 'meno len pri hodnotení bez účtu (user_id IS NULL)',
  `rating` tinyint(4) NOT NULL,
  `comment` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_reviews_user_recipe` (`user_id`,`recipe_id`),
  KEY `idx_reviews_recipe_id` (`recipe_id`),
  CONSTRAINT `fk_reviews_recipe` FOREIGN KEY (`recipe_id`) REFERENCES `recipes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_reviews_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `chk_reviews_rating` CHECK (`rating` between 1 and 5)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reviews`
--

LOCK TABLES `reviews` WRITE;
/*!40000 ALTER TABLE `reviews` DISABLE KEYS */;
INSERT INTO `reviews` VALUES (1,1,NULL,'Jana',5,'Rýchle, chutné a z jednej panvice. Robím každý týždeň.','2026-12-01 20:44:56');
INSERT INTO `reviews` VALUES (2,1,NULL,'Peter',5,'Pridal som trochu čili, výborné.','2026-12-01 20:44:56');
INSERT INTO `reviews` VALUES (3,1,NULL,'Lucia',5,'Mozzarella na konci je skvelý nápad.','2026-12-01 20:44:56');
INSERT INTO `reviews` VALUES (4,1,NULL,'Tomáš',4,'Dobré, nabudúce dám viac špenátu.','2026-12-01 20:44:56');
INSERT INTO `reviews` VALUES (5,2,NULL,'Eva',5,'Konečne kaša, ktorá nie je mdlá.','2026-12-01 20:44:56');
INSERT INTO `reviews` VALUES (6,2,NULL,'Michal',4,'S jogurtom je to super kombinácia.','2026-12-01 20:44:56');
INSERT INTO `reviews` VALUES (7,3,NULL,'Zuzana',5,'Losos bol šťavnatý presne podľa času v recepte.','2026-12-01 20:44:56');
INSERT INTO `reviews` VALUES (8,3,NULL,'Jozef',5,'Zemiaky na plechu spolu s rybou – geniálne a rýchle.','2026-12-01 20:44:56');
INSERT INTO `reviews` VALUES (9,4,NULL,'Martin',4,'Svieže a sýte, ideálne do krabičky.','2026-12-01 20:44:56');
INSERT INTO `reviews` VALUES (10,5,NULL,'Katarína',5,'Najlepšia tekvicová polievka, akú som varila.','2026-12-01 20:44:56');
INSERT INTO `reviews` VALUES (11,5,NULL,'Juraj',5,'Opražené semienka navrch sú bodka.','2026-12-01 20:44:56');
INSERT INTO `reviews` VALUES (12,6,NULL,'Lenka',4,'Jednoduché, ale chutí ako z kaviarne.','2026-12-01 20:44:56');
INSERT INTO `reviews` VALUES (13,7,NULL,'Peter',4,'Pridal som viac parmezánu, odporúčam.','2026-12-01 20:44:56');
INSERT INTO `reviews` VALUES (14,8,NULL,'Eva',5,'Ako od babky!','2026-12-01 20:44:56');
INSERT INTO `reviews` VALUES (15,8,NULL,'Tomáš',3,'Halušky dobré, bryndze mohlo byť viac.','2026-12-01 20:44:56');
INSERT INTO `reviews` VALUES (16,11,NULL,'Zuzana',5,'Lávové jadro sa podarilo na prvý pokus.','2026-12-01 20:44:56');
INSERT INTO `reviews` VALUES (17,12,NULL,'Jana',5,'Celý byt voňal Vianocami.','2026-12-01 20:44:56');
INSERT INTO `reviews` VALUES (18,13,NULL,'Michal',4,'Hummus lepší ako kupovaný.','2026-12-01 20:44:56');
INSERT INTO `reviews` VALUES (19,3,2,NULL,5,'Robím ho každý týždeň, citrón tomu dáva šmrnc.','2026-12-01 20:44:56');
INSERT INTO `reviews` VALUES (20,9,2,NULL,4,'Osviežujúce, nabudúce pridám viac olív.','2026-12-01 20:44:56');
INSERT INTO `reviews` VALUES (21,1,4,NULL,4,'Rýchly obed po tréningu, len by som dal viac mozzarelly.','2026-12-01 20:44:56');
/*!40000 ALTER TABLE `reviews` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `steps`
--

DROP TABLE IF EXISTS `steps`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `steps` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `recipe_id` int(11) NOT NULL,
  `position` int(11) NOT NULL DEFAULT 0,
  `title` varchar(120) NOT NULL,
  `description` text NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_steps_recipe` (`recipe_id`),
  CONSTRAINT `fk_steps_recipe` FOREIGN KEY (`recipe_id`) REFERENCES `recipes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=50 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `steps`
--

LOCK TABLES `steps` WRITE;
/*!40000 ALTER TABLE `steps` DISABLE KEYS */;
INSERT INTO `steps` VALUES (1,1,1,'Uvar cestoviny','Vo veľkom hrnci priveď osolenú vodu do varu. Pridaj cestoviny a var ich podľa návodu na obale, aby zostali al dente. Pred scedením si odlož 100 ml vody z varenia.');
INSERT INTO `steps` VALUES (2,1,2,'Opeč paradajky a cesnak','Na panvici rozohrej olivový olej. Pridaj nasekaný cesnak a krátko ho opeč. Prisyp prekrojené cherry paradajky a restuj 5–7 minút, kým zmäknú a pustia šťavu.');
INSERT INTO `steps` VALUES (3,1,3,'Pridaj špenát a všetko spoj','Do panvice vlož umytý baby špenát a nechaj ho zvädnúť. Pridaj cestoviny a trochu odloženej vody. Premiešaj, osoľ a okoreň podľa chuti.');
INSERT INTO `steps` VALUES (4,1,4,'Dokonči a podávaj','Panvicu odstav a vmiešaj mozzarellu natrhanú na malé kúsky. Rozdeľ na dva taniere a podávaj ešte teplé. Dobrú chuť!');
INSERT INTO `steps` VALUES (5,2,1,'Uvar vločky','V hrnci zohrej mlieko, pridaj ovsené vločky a za stáleho miešania var 4–5 minút, kým kaša nezhustne.');
INSERT INTO `steps` VALUES (6,2,2,'Priprav ovocie','Banán nakrájaj na kolieska a čučoriedky opláchni studenou vodou.');
INSERT INTO `steps` VALUES (7,2,3,'Dokonči misku','Kašu rozdeľ do misiek, navrch pridaj grécky jogurt, ovocie a pokvapkaj medom.');
INSERT INTO `steps` VALUES (8,3,1,'Priprav zemiaky','Rúru predhrej na 200 °C. Zemiaky nakrájaj na mesiačiky, premiešaj s polovicou oleja a soľou a peč 8 minút.');
INSERT INTO `steps` VALUES (9,3,2,'Ochuť lososa','Filet osoľ, okoreň, potri prelisovaným cesnakom a zvyšným olejom. Oblož ho plátkami citróna.');
INSERT INTO `steps` VALUES (10,3,3,'Peč spolu','Lososa polož na plech k zemiakom a peč ďalších 12 minút, kým sa mäso nezačne lúpať.');
INSERT INTO `steps` VALUES (11,3,4,'Podávaj','Posyp nasekanými bylinkami a pokvapkaj šťavou z pečeného citróna.');
INSERT INTO `steps` VALUES (12,4,1,'Priprav cícer','Cícer sceď, prepláchni studenou vodou a nechaj odkvapkať.');
INSERT INTO `steps` VALUES (13,4,2,'Nakrájaj zeleninu','Uhorku nakrájaj na kocky a cherry paradajky rozpoľ.');
INSERT INTO `steps` VALUES (14,4,3,'Zmiešaj dresing','Olivový olej vymiešaj so šťavou z citróna, soľou a čiernym korením.');
INSERT INTO `steps` VALUES (15,4,4,'Spoj a podávaj','Všetko premiešaj s dresingom, navrch rozdrob fetu a posyp nasekanými bylinkami.');
INSERT INTO `steps` VALUES (16,5,1,'Opraž základ','Na masle opraž nadrobno nakrájanú cibuľu a cesnak, kým nezmäknú.');
INSERT INTO `steps` VALUES (17,5,2,'Pridaj tekvicu','Tekvicu nakrájaj na kocky (hokkaido netreba lúpať), pridaj k cibuľke a zalej vývarom.');
INSERT INTO `steps` VALUES (18,5,3,'Var a rozmixuj','Var asi 20 minút do mäkka, potom polievku rozmixuj ponorným mixérom dohladka.');
INSERT INTO `steps` VALUES (19,5,4,'Dochuť','Vmiešaj smotanu, osoľ a dochuť štipkou muškátového orieška.');
INSERT INTO `steps` VALUES (20,6,1,'Opeč chlieb','Plátky chleba opeč na suchej panvici alebo v hriankovači dochrumkava.');
INSERT INTO `steps` VALUES (21,6,2,'Priprav avokádo','Avokádo roztlač vidličkou so šťavou z citróna a štipkou soli.');
INSERT INTO `steps` VALUES (22,6,3,'Uvar vajíčka','Vajíčka var 6 minút, potom ich schlaď studenou vodou a ošúp.');
INSERT INTO `steps` VALUES (23,6,4,'Poskladaj toast','Avokádo natri na chlieb, pridaj rozpolené vajíčko a posyp čili vločkami.');
INSERT INTO `steps` VALUES (24,7,1,'Opraž huby','Šampiňóny nakrájaj a opraž na polovici masla dozlatista. Odlož ich bokom.');
INSERT INTO `steps` VALUES (25,7,2,'Orestuj ryžu','Na zvyšnom masle speň nadrobno nakrájanú cibuľu, pridaj ryžu a minútu ju restuj.');
INSERT INTO `steps` VALUES (26,7,3,'Postupne podlievaj','Prilievaj horúci vývar po naberačkách a miešaj, kým ryža nezmäkne – asi 18 minút.');
INSERT INTO `steps` VALUES (27,7,4,'Dokonči','Vmiešaj huby a strúhaný parmezán a nechaj rizoto pod pokrievkou 2 minúty odpočinúť.');
INSERT INTO `steps` VALUES (28,8,1,'Priprav cesto','Zemiaky ošúp a nastrúhaj najemno. Pridaj vajce, múku a soľ a vymiešaj husté cesto.');
INSERT INTO `steps` VALUES (29,8,2,'Uvar halušky','Cesto pretláčaj cez haluškár do vriacej osolenej vody a var, kým halušky nevyplávu.');
INSERT INTO `steps` VALUES (30,8,3,'Opeč slaninu','Slaninu nakrájaj na kocky a na panvici vypraž dochrumkava.');
INSERT INTO `steps` VALUES (31,8,4,'Spoj s bryndzou','Scedené halušky premiešaj s bryndzou, navrch daj slaninu s výpekom a pažítku.');
INSERT INTO `steps` VALUES (32,9,1,'Nakrájaj zeleninu','Paradajky, uhorku a papriku nakrájaj na väčšie kúsky, cibuľu na tenké krúžky.');
INSERT INTO `steps` VALUES (33,9,2,'Pridaj olivy','Zeleninu premiešaj v miske s olivami a jemne osoľ.');
INSERT INTO `steps` VALUES (34,9,3,'Dochuť a podávaj','Navrch polož plátok fety, pokvapkaj olivovým olejom a posyp oreganom.');
INSERT INTO `steps` VALUES (35,10,1,'Vymiešaj cesto','Múku zmiešaj s práškom do pečiva, pridaj mlieko a vajce a vymiešaj husté hladké cesto.');
INSERT INTO `steps` VALUES (36,10,2,'Opeč lievance','Na rozpálenej panvici s troškou masla opekaj malé lievance z oboch strán dozlatista.');
INSERT INTO `steps` VALUES (37,10,3,'Podávaj','Lievance polej javorovým sirupom a ozdob čučoriedkami.');
INSERT INTO `steps` VALUES (38,11,1,'Roztop čokoládu','Čokoládu s maslom roztop nad parou a nechaj mierne vychladnúť.');
INSERT INTO `steps` VALUES (39,11,2,'Vyšľahaj vajcia','Vajcia vyšľahaj s cukrom do peny, vmiešaj čokoládu a nakoniec preosiatu múku.');
INSERT INTO `steps` VALUES (40,11,3,'Upeč','Cesto rozdeľ do vymastených formičiek a peč pri 200 °C 10–12 minút. Stred musí zostať mäkký.');
INSERT INTO `steps` VALUES (41,11,4,'Vyklop a podávaj','Koláčiky nechaj minútu postáť, vyklop na tanierik a podávaj hneď.');
INSERT INTO `steps` VALUES (42,12,1,'Vykroj jadrovníky','Jablká umy a vykrajovačom alebo nožíkom z nich vyber jadrovníky.');
INSERT INTO `steps` VALUES (43,12,2,'Naplň jablká','Nasekané orechy zmiešaj s medom a škoricou a naplň nimi jablká.');
INSERT INTO `steps` VALUES (44,12,3,'Upeč','Jablká polož do zapekacej misy a peč pri 180 °C asi 25 minút do mäkka.');
INSERT INTO `steps` VALUES (45,13,1,'Rozmixuj základ','Scedený cícer rozmixuj s tahini, cesnakom a šťavou z citróna.');
INSERT INTO `steps` VALUES (46,13,2,'Dochuť','Za stáleho mixovania prilievaj olivový olej a trochu studenej vody, kým nie je hummus krémový. Osoľ.');
INSERT INTO `steps` VALUES (47,13,3,'Priprav zeleninu','Mrkvu a papriku nakrájaj na tyčinky a podávaj s hummusom.');
INSERT INTO `steps` VALUES (48,14,1,'Nakrájaj jablko','Jablko nakrájaj na malé kocky.');
INSERT INTO `steps` VALUES (49,14,2,'Poskladaj misku','Do misky daj jogurt, navrch granolu a jablko a pokvapkaj medom.');
/*!40000 ALTER TABLE `steps` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `name` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` varchar(10) NOT NULL DEFAULT 'user',
  `plan_servings` tinyint(4) NOT NULL DEFAULT 2,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_username` (`username`),
  CONSTRAINT `chk_users_role` CHECK (`role` in ('user','admin'))
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'smartrecipe','Tím SmartRecipe','$2y$10$5CbfEZojifggUScD4/wp9ODGYy2FfVQmkR3Fk1FjZasFgM28cJWpy','user',2,'2026-12-01 20:44:56');
INSERT INTO `users` VALUES (2,'martina','Martina Kováčová','$2y$10$lGF5vTOK5vj0dqXyRg2w2uf/wVKCozR6RUA7LxV4DfPfbJ3VOh.CW','user',2,'2026-12-01 20:44:56');
INSERT INTO `users` VALUES (3,'admin','Admin','$2y$10$CT6H6XKDIYAhsC2NfJQnvu6iZdAxrIUdIy7gUPTkZm0UwebCtKtOK','admin',2,'2026-12-01 20:44:56');
INSERT INTO `users` VALUES (4,'jakub','Jakub Horváth','$2y$10$aEVaAG.v4REPmpD8lDGir.THSHFLsfniWhr.I8q8NsbRRBhi9bkeu','user',2,'2026-12-01 20:44:56');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed
