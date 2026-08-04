-- MySQL dump 10.13  Distrib 8.0.30, for Win64 (x86_64)
--
-- Host: localhost    Database: cashclass_20250909
-- ------------------------------------------------------
-- Server version	8.0.30

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `anneescolaire`
--

DROP TABLE IF EXISTS `anneescolaire`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `anneescolaire` (
  `IdAnneeScolaire` int NOT NULL AUTO_INCREMENT,
  `libelle` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `DateDebut` date DEFAULT NULL,
  `DateFin` date DEFAULT NULL,
  `Observation` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`IdAnneeScolaire`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `anneescolaire`
--

LOCK TABLES `anneescolaire` WRITE;
/*!40000 ALTER TABLE `anneescolaire` DISABLE KEYS */;
INSERT INTO `anneescolaire` VALUES (1,'2024-2025','2024-08-14','2025-06-30',NULL);
/*!40000 ALTER TABLE `anneescolaire` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `apprenants`
--

DROP TABLE IF EXISTS `apprenants`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `apprenants` (
  `IdApprenant` int NOT NULL AUTO_INCREMENT,
  `NomApprenant` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `PrenomApprenant` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `SexeApprenant` char(1) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `DateNaisApprenant` date DEFAULT NULL,
  `IdParent` int DEFAULT NULL,
  PRIMARY KEY (`IdApprenant`),
  KEY `IdParent` (`IdParent`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `apprenants`
--

LOCK TABLES `apprenants` WRITE;
/*!40000 ALTER TABLE `apprenants` DISABLE KEYS */;
INSERT INTO `apprenants` VALUES (1,'MOSSI','MOUFID','M','2020-01-01',NULL),(2,'AMADOU','FADOUL','M','2020-01-01',NULL),(3,'ISSIAKA','SOUHAïBOU','M','2020-01-01',NULL),(4,'LAFIA','SéRO FAYAD','M','2020-01-01',NULL),(5,'CHIKE','LENNY','M','2020-01-01',NULL),(6,'SINA TOKO','K. FARID','M','2020-01-01',NULL),(7,'MOUSSA','HAMDATH','F','2020-01-01',NULL),(8,'MOUSSA','HAMIDATH','F','2020-01-01',NULL);
/*!40000 ALTER TABLE `apprenants` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bulletin`
--

DROP TABLE IF EXISTS `bulletin`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `bulletin` (
  `id_bulletin` int NOT NULL AUTO_INCREMENT,
  `id_inscription` int NOT NULL,
  `id_evaluation` int NOT NULL,
  `appreciation_enseignant` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `appreciation_directeur` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `avis_parent` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  PRIMARY KEY (`id_bulletin`),
  KEY `id_inscription` (`id_inscription`),
  KEY `id_evaluation` (`id_evaluation`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bulletin`
--

LOCK TABLES `bulletin` WRITE;
/*!40000 ALTER TABLE `bulletin` DISABLE KEYS */;
/*!40000 ALTER TABLE `bulletin` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `classes`
--

DROP TABLE IF EXISTS `classes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `classes` (
  `IdClasse` int NOT NULL AUTO_INCREMENT,
  `LibelleClasse` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `IdNiveau` int DEFAULT NULL,
  PRIMARY KEY (`IdClasse`),
  KEY `IdNiveau` (`IdNiveau`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `classes`
--

LOCK TABLES `classes` WRITE;
/*!40000 ALTER TABLE `classes` DISABLE KEYS */;
INSERT INTO `classes` VALUES (1,'CI-A',1),(2,'CP-A',2),(3,'CE1-A',3),(4,'CE2-A',4),(5,'CM1-A',5),(6,'CM2-A',6),(7,'EM1-A',7),(8,'EM2-A',8);
/*!40000 ALTER TABLE `classes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cours`
--

DROP TABLE IF EXISTS `cours`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cours` (
  `idcours` int NOT NULL AUTO_INCREMENT,
  `libellecours` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`idcours`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cours`
--

LOCK TABLES `cours` WRITE;
/*!40000 ALTER TABLE `cours` DISABLE KEYS */;
INSERT INTO `cours` VALUES (1,'EST'),(2,'ES'),(3,'MATHS'),(4,'EPS'),(5,'EA CHANT');
/*!40000 ALTER TABLE `cours` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `currents`
--

DROP TABLE IF EXISTS `currents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `currents` (
  `IdAnneeScolaire` int NOT NULL,
  `niveaux` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `classes` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `currents`
--

LOCK TABLES `currents` WRITE;
/*!40000 ALTER TABLE `currents` DISABLE KEYS */;
/*!40000 ALTER TABLE `currents` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cycle`
--

DROP TABLE IF EXISTS `cycle`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cycle` (
  `idcycle` int NOT NULL AUTO_INCREMENT,
  `cycle` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`idcycle`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cycle`
--

LOCK TABLES `cycle` WRITE;
/*!40000 ALTER TABLE `cycle` DISABLE KEYS */;
INSERT INTO `cycle` VALUES (1,'PRIMAIRE'),(2,'EM');
/*!40000 ALTER TABLE `cycle` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `depenses`
--

DROP TABLE IF EXISTS `depenses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `depenses` (
  `iddepense` int NOT NULL AUTO_INCREMENT,
  `iddirection` int NOT NULL,
  `idtypedepense` int NOT NULL,
  `libelledepense` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `montant` int NOT NULL,
  `AnneeScolaire` int NOT NULL,
  `concerne` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`iddepense`),
  KEY `fkdepense` (`idtypedepense`),
  KEY `fkdepensedirection` (`iddirection`),
  KEY `fkye` (`AnneeScolaire`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `depenses`
--

LOCK TABLES `depenses` WRITE;
/*!40000 ALTER TABLE `depenses` DISABLE KEYS */;
/*!40000 ALTER TABLE `depenses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `direction`
--

DROP TABLE IF EXISTS `direction`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `direction` (
  `iddirection` int NOT NULL AUTO_INCREMENT,
  `libelledirection` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`iddirection`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `direction`
--

LOCK TABLES `direction` WRITE;
/*!40000 ALTER TABLE `direction` DISABLE KEYS */;
/*!40000 ALTER TABLE `direction` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `typesemploye`
--

DROP TABLE IF EXISTS `typesemploye`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `typesemploye` (
  `idtypesemploye` int NOT NULL AUTO_INCREMENT,
  `libelletypesemploye` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`idtypesemploye`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `typesemploye`
--

LOCK TABLES `typesemploye` WRITE;
/*!40000 ALTER TABLE `typesemploye` DISABLE KEYS */;
/*!40000 ALTER TABLE `typesemploye` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `employes`
--

DROP TABLE IF EXISTS `employes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `employes` (
  `idemploye` int NOT NULL AUTO_INCREMENT,
  `idtypesemploye` int NOT NULL,
  `nom` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `prenom` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `tel` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `sexe` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `adresse` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `photo` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`idemploye`),
  KEY `fk_employe` (`idtypesemploye`),
  CONSTRAINT `fk_employe` FOREIGN KEY (`idtypesemploye`) REFERENCES `typesemploye` (`idtypesemploye`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `employes`
--

LOCK TABLES `employes` WRITE;
/*!40000 ALTER TABLE `employes` DISABLE KEYS */;
/*!40000 ALTER TABLE `employes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `famille`
--

DROP TABLE IF EXISTS `famille`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `famille` (
  `id` int NOT NULL AUTO_INCREMENT,
  `IdApprenant` int DEFAULT NULL,
  `IdParent` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `IdParent` (`IdParent`),
  KEY `IdApprenant` (`IdApprenant`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `famille`
--

LOCK TABLES `famille` WRITE;
/*!40000 ALTER TABLE `famille` DISABLE KEYS */;
/*!40000 ALTER TABLE `famille` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `infos`
--

DROP TABLE IF EXISTS `infos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `infos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `indicatif` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `tel1` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `tel2` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `nameggla` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `telggla` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `adresse` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `num_auto` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `logo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `site` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `devise` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `infos`
--

LOCK TABLES `infos` WRITE;
/*!40000 ALTER TABLE `infos` DISABLE KEYS */;
INSERT INTO `infos` VALUES (1,'CSP ANAGO TALONON','+229','97725407','44323252','Groupe Génie Logiciel Afrique','97 72 54 07','CSPANASIR@GMAIL.COM','','','','','L\'EXCELLENCE DANS LE SILENCE');
/*!40000 ALTER TABLE `infos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `inscription`
--

DROP TABLE IF EXISTS `inscription`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `inscription` (
  `IdInscription` int NOT NULL AUTO_INCREMENT,
  `IdApprenant` int DEFAULT NULL,
  `IdClasse` int DEFAULT NULL,
  `AnneeScolaire` int DEFAULT NULL,
  `Etat` char(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `DateAbandon` date DEFAULT NULL,
  `Statut` char(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `TotalPayeInscription` decimal(10,2) DEFAULT NULL,
  `ResteAPayerInscription` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`IdInscription`),
  KEY `IdApprenant` (`IdApprenant`),
  KEY `IdClasse` (`IdClasse`),
  KEY `AnneeScolaire` (`AnneeScolaire`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inscription`
--

LOCK TABLES `inscription` WRITE;
/*!40000 ALTER TABLE `inscription` DISABLE KEYS */;
INSERT INTO `inscription` VALUES (1,1,7,1,'actif',NULL,NULL,NULL,NULL),(2,2,5,1,'actif',NULL,NULL,NULL,NULL),(3,3,4,1,'actif',NULL,NULL,NULL,NULL),(4,4,1,1,'actif',NULL,NULL,NULL,NULL),(5,5,8,1,'actif',NULL,NULL,NULL,NULL),(6,6,3,1,'actif',NULL,NULL,NULL,NULL),(7,7,5,1,'actif',NULL,NULL,NULL,NULL),(8,8,5,1,'actif',NULL,NULL,NULL,NULL);
/*!40000 ALTER TABLE `inscription` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lecon`
--

DROP TABLE IF EXISTS `lecon`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lecon` (
  `id_lecon` int NOT NULL AUTO_INCREMENT,
  `id_niveau` int NOT NULL,
  `idcours` int NOT NULL,
  `coef` int NOT NULL,
  PRIMARY KEY (`id_lecon`),
  UNIQUE KEY `id_niveau` (`id_niveau`,`idcours`),
  KEY `fk_idcours` (`idcours`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lecon`
--

LOCK TABLES `lecon` WRITE;
/*!40000 ALTER TABLE `lecon` DISABLE KEYS */;
INSERT INTO `lecon` VALUES (1,6,1,1),(2,6,2,1),(3,6,3,1),(4,6,4,1),(5,6,5,1),(6,5,1,1),(7,5,2,1),(8,5,3,1),(9,5,4,1),(10,5,5,1);
/*!40000 ALTER TABLE `lecon` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `menus`
--

DROP TABLE IF EXISTS `menus`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `menus` (
  `idmenu` int NOT NULL AUTO_INCREMENT,
  `libellemenu` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `ordreMenu` int NOT NULL,
  PRIMARY KEY (`idmenu`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `menus`
--

LOCK TABLES `menus` WRITE;
/*!40000 ALTER TABLE `menus` DISABLE KEYS */;
INSERT INTO `menus` VALUES (1,'APPRENANTS',100),(2,'ADMINISTRATION',200),(10,'STOCK',540),(11,'DEVIS',600),(13,'PARAMETRES SYSTEME',1020),(14,'PARAMETRES GESTION',1010);
/*!40000 ALTER TABLE `menus` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `moratoire`
--

DROP TABLE IF EXISTS `moratoire`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `moratoire` (
  `IdMoratoire` int NOT NULL AUTO_INCREMENT,
  `IdInscription` int DEFAULT NULL,
  `DateLimiteMoratoire` date DEFAULT NULL,
  `DateSaisieMoratoire` date DEFAULT NULL,
  `DetailMoratoire` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`IdMoratoire`),
  KEY `IdInscription` (`IdInscription`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `moratoire`
--

LOCK TABLES `moratoire` WRITE;
/*!40000 ALTER TABLE `moratoire` DISABLE KEYS */;
/*!40000 ALTER TABLE `moratoire` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `niveaux`
--

DROP TABLE IF EXISTS `niveaux`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `niveaux` (
  `IdNiveau` int NOT NULL AUTO_INCREMENT,
  `Code` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Libelle` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `idcycle` int NOT NULL,
  `Ordre` int DEFAULT NULL,
  `actif` int NOT NULL,
  PRIMARY KEY (`IdNiveau`),
  KEY `fk_idcycle` (`idcycle`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `niveaux`
--

LOCK TABLES `niveaux` WRITE;
/*!40000 ALTER TABLE `niveaux` DISABLE KEYS */;
INSERT INTO `niveaux` VALUES (1,'CI','COURS D\'INITIATION',1,NULL,0),(2,'CP','COURS PREPARATOIRES',1,NULL,0),(3,'CE1','COURS ELEMENTAIRE 1ERE ANNEE',1,NULL,0),(4,'CE2','COURS ELEMENTAIRE 2EME ANNEE',1,NULL,0),(5,'CM1','COURS MOYEN 1ERE ANNEE',1,NULL,0),(6,'CM2','COURS MOYEN 2EME ANNEE',1,NULL,0),(7,'EM1','MATERNELLE 1',2,NULL,0),(8,'EM2','MATERNELLE 2',2,NULL,0);
/*!40000 ALTER TABLE `niveaux` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notes`
--

DROP TABLE IF EXISTS `notes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notes` (
  `id_note` int NOT NULL AUTO_INCREMENT,
  `id_type_evaluation` int NOT NULL,
  `id_inscription` int NOT NULL,
  `id_classe` int NOT NULL,
  `id_lecon` int NOT NULL,
  `note` decimal(5,2) NOT NULL,
  `date_note` date NOT NULL,
  `idtempdetail` int NOT NULL,
  PRIMARY KEY (`id_note`),
  KEY `id_type_evaluation` (`id_type_evaluation`),
  KEY `id_inscription` (`id_inscription`),
  KEY `id_lecon` (`id_lecon`),
  KEY `fkNote` (`id_classe`),
  KEY `fktempnote` (`idtempdetail`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notes`
--

LOCK TABLES `notes` WRITE;
/*!40000 ALTER TABLE `notes` DISABLE KEYS */;
INSERT INTO `notes` VALUES (1,1,2,5,6,14.00,'2025-09-07',0),(2,1,7,5,6,15.00,'2025-09-07',0),(3,1,8,5,6,12.00,'2025-09-07',0),(4,1,2,5,7,15.00,'2025-09-07',0),(5,1,7,5,7,16.00,'2025-09-07',0),(6,1,8,5,7,12.00,'2025-09-07',0),(7,1,2,5,8,15.00,'2025-09-07',0),(8,1,7,5,8,14.00,'2025-09-07',0),(9,1,8,5,8,15.00,'2025-09-07',0),(10,1,2,5,9,15.00,'2025-09-07',0),(11,1,7,5,9,12.00,'2025-09-07',0),(12,1,8,5,9,10.00,'2025-09-07',0),(13,1,2,5,10,16.00,'2025-09-07',0),(14,1,7,5,10,6.00,'2025-09-07',0),(15,1,8,5,10,8.00,'2025-09-07',0),(16,5,2,5,6,5.00,'2025-09-07',0),(17,5,7,5,6,15.00,'2025-09-07',0),(18,5,8,5,6,12.00,'2025-09-07',0),(19,5,2,5,7,10.00,'2025-09-07',0),(20,5,7,5,7,15.00,'2025-09-07',0),(21,5,8,5,7,12.00,'2025-09-07',0),(22,5,2,5,8,17.00,'2025-09-07',0),(23,5,7,5,8,18.00,'2025-09-07',0),(24,5,8,5,8,19.00,'2025-09-07',0),(25,5,2,5,9,15.00,'2025-09-07',0),(26,5,7,5,9,16.00,'2025-09-07',0),(27,5,8,5,9,15.00,'2025-09-07',0),(28,5,2,5,10,4.00,'2025-09-07',0),(29,5,7,5,10,14.00,'2025-09-07',0),(30,5,8,5,10,16.00,'2025-09-07',0);
/*!40000 ALTER TABLE `notes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `parents`
--

DROP TABLE IF EXISTS `parents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `parents` (
  `IdParent` int NOT NULL AUTO_INCREMENT,
  `NomParent` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `PrenomParent` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `SexeParent` char(1) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `TelephoneParent` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `ProfessionParent` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `AdresseParent` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `MaisonParent` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Quartier` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Ville` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `RevenuMensuel` decimal(10,2) DEFAULT NULL,
  `Etat` char(1) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`IdParent`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `parents`
--

LOCK TABLES `parents` WRITE;
/*!40000 ALTER TABLE `parents` DISABLE KEYS */;
/*!40000 ALTER TABLE `parents` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `paiement`
--

DROP TABLE IF EXISTS `paiement`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `paiement` (
  `IdPaiement` int NOT NULL AUTO_INCREMENT,
  `IdInscription` int DEFAULT NULL,
  `DatePaiement` date DEFAULT NULL,
  `DateSaisie` date NOT NULL,
  `MontantPaye` decimal(10,2) DEFAULT NULL,
  `EstAnnule` int NOT NULL,
  `Observation` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `IdTranche` int DEFAULT NULL,
  `IdTypePaiement` int DEFAULT NULL,
  `AnneeScolaire` int NOT NULL,
  PRIMARY KEY (`IdPaiement`),
  KEY `IdInscription` (`IdInscription`),
  KEY `fk_tranche` (`IdTranche`),
  KEY `fk_typepaiement` (`IdTypePaiement`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `paiement`
--

LOCK TABLES `paiement` WRITE;
/*!40000 ALTER TABLE `paiement` DISABLE KEYS */;
INSERT INTO `paiement` VALUES (1,1,'2024-01-13','2024-01-13',5000.00,0,NULL,0,1,1),(2,2,'2024-02-04','2024-02-04',25000.00,0,NULL,0,1,1),(3,3,'2024-02-12','2024-02-12',5000.00,0,NULL,0,1,1),(4,4,'2024-03-11','2024-03-11',5000.00,0,NULL,0,1,1),(5,4,'2024-03-11','2024-03-11',20250.00,0,NULL,0,5,1),(6,5,'2024-03-18','2024-03-18',10000.00,0,NULL,0,1,1),(7,6,'2024-04-07','2024-04-07',7000.00,0,NULL,0,1,1);
/*!40000 ALTER TABLE `paiement` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `presences`
--

DROP TABLE IF EXISTS `presences`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `presences` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_inscription` int NOT NULL,
  `date` date NOT NULL,
  `matin` tinyint(1) DEFAULT NULL,
  `soir` tinyint(1) DEFAULT NULL,
  `motif_matin` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `motif_soir` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `id_inscription` (`id_inscription`,`date`),
  UNIQUE KEY `unique_presence` (`id_inscription`,`date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `presences`
--

LOCK TABLES `presences` WRITE;
/*!40000 ALTER TABLE `presences` DISABLE KEYS */;
/*!40000 ALTER TABLE `presences` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `salaire`
--

DROP TABLE IF EXISTS `salaire`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `salaire` (
  `id` int NOT NULL AUTO_INCREMENT,
  `idemploye` int NOT NULL,
  `montant` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fksalaire` (`idemploye`),
  CONSTRAINT `fksalaire` FOREIGN KEY (`idemploye`) REFERENCES `employes` (`idemploye`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `salaire`
--

LOCK TABLES `salaire` WRITE;
/*!40000 ALTER TABLE `salaire` DISABLE KEYS */;
/*!40000 ALTER TABLE `salaire` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `scolarite`
--

DROP TABLE IF EXISTS `scolarite`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `scolarite` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `ANNEE_SCOLAIRE_ID` int NOT NULL,
  `NIVEAU_ID` int NOT NULL,
  `FRAIS_INSCRIPTION` decimal(10,2) NOT NULL,
  `FRAIS_SCOLARITE` decimal(10,2) NOT NULL,
  `TD` int NOT NULL,
  `MOYENNE_PASSAGE` decimal(5,2) NOT NULL,
  PRIMARY KEY (`ID`),
  UNIQUE KEY `NIVEAU_ID` (`NIVEAU_ID`),
  KEY `ANNEE_SCOLAIRE_ID` (`ANNEE_SCOLAIRE_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `scolarite`
--

LOCK TABLES `scolarite` WRITE;
/*!40000 ALTER TABLE `scolarite` DISABLE KEYS */;
INSERT INTO `scolarite` VALUES (1,1,1,3000.00,40500.00,0,0.00),(2,1,2,3000.00,40500.00,0,0.00),(3,1,3,3000.00,45500.00,0,0.00),(4,1,4,3000.00,45500.00,0,0.00),(5,1,5,3000.00,50500.00,0,0.00),(6,1,6,3000.00,50500.00,0,0.00),(7,1,7,3000.00,40500.00,0,0.00),(8,1,8,3000.00,40500.00,0,0.00);
/*!40000 ALTER TABLE `scolarite` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `settings` (
  `id` int NOT NULL AUTO_INCREMENT,
  `currentY` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settings`
--

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES (1,1);
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `submenus`
--

DROP TABLE IF EXISTS `submenus`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `submenus` (
  `idsubmenu` int NOT NULL AUTO_INCREMENT,
  `submenu` varchar(580) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `idmenu` int NOT NULL,
  `refer` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `ordre` int NOT NULL,
  PRIMARY KEY (`idsubmenu`),
  KEY `idmenu_fk` (`idmenu`)
) ENGINE=InnoDB AUTO_INCREMENT=50 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `submenus`
--

LOCK TABLES `submenus` WRITE;
/*!40000 ALTER TABLE `submenus` DISABLE KEYS */;
INSERT INTO `submenus` VALUES (1,'Inscription',1,'creerApprenant.php',10),(10,'Présence',1,'presence.php',30),(13,'Paiement',1,'paie.php',20),(18,'Note',1,'note.php',60),(19,'Bulletin',1,'bulletin.php',70),(20,'Dépense',2,'depenses.php',80),(21,'Salaire',2,'salaire.php',90),(22,'Présence',2,'',100),(23,'Devis',11,'',110),(24,'Commande',11,'',120),(25,'Livraison',11,'',130),(26,'Materiel',10,'',140),(27,'Entrée en stock',10,'',150),(28,'Etat Materiel',10,'',160),(29,'Affectation',10,'',170),(31,'Configurations',13,'settings.php',190),(34,'Scolarité',13,'definirScolarite.php',220),(35,'Session',13,'',240),(36,'Historique',13,'',250),(37,'Type Evaluation',13,'typeEv.php',230),(38,'Tenir Classe',14,'',0),(39,'Affectation',14,'',0),(40,'Materiel',14,'',0),(41,'Employés',14,'employes.php',0),(42,'Leçons',14,'lessons.php',0),(47,'Stat Paye',1,'statPay.php',25),(48,'Impayés',1,'impaye.php',27),(49,'Personaliser',13,'perso.php',50);
/*!40000 ALTER TABLE `submenus` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tranche`
--

DROP TABLE IF EXISTS `tranche`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tranche` (
  `IdTranche` int NOT NULL AUTO_INCREMENT,
  `IdNiveau` int DEFAULT NULL,
  `IdAnneeScolaire` int DEFAULT NULL,
  `DateLimitePaiement` date DEFAULT NULL,
  `MontantTranche` decimal(10,2) DEFAULT NULL,
  `Etat` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`IdTranche`),
  KEY `IdNiveau` (`IdNiveau`),
  KEY `IdAnneeScolaire` (`IdAnneeScolaire`)
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tranche`
--

LOCK TABLES `tranche` WRITE;
/*!40000 ALTER TABLE `tranche` DISABLE KEYS */;
INSERT INTO `tranche` VALUES (1,1,1,'2024-09-07',15000.00,''),(2,1,1,'2024-12-10',15000.00,''),(3,1,1,'2025-02-10',10500.00,''),(4,2,1,'2024-09-07',15000.00,''),(5,2,1,'2024-12-10',15000.00,''),(6,2,1,'2025-02-10',10500.00,''),(7,6,1,'2024-09-07',25000.00,''),(8,6,1,'2024-12-10',15000.00,''),(9,6,1,'2025-02-10',10500.00,''),(10,7,1,'2024-09-07',15000.00,''),(11,7,1,'2024-12-10',15000.00,''),(12,7,1,'2025-02-10',10500.00,''),(13,3,1,'2024-09-07',20000.00,''),(14,3,1,'2024-12-10',15000.00,''),(15,3,1,'2025-02-10',10500.00,''),(16,4,1,'2024-09-07',20000.00,''),(17,4,1,'2024-12-10',15000.00,''),(18,4,1,'2025-02-10',10500.00,''),(19,5,1,'2024-09-07',25000.00,''),(20,5,1,'2024-12-10',15000.00,''),(21,5,1,'2025-02-10',10500.00,''),(22,8,1,'2024-09-07',15000.00,''),(23,8,1,'2024-12-10',15000.00,''),(24,8,1,'2025-02-10',10500.00,'');
/*!40000 ALTER TABLE `tranche` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `type_evaluation`
--

DROP TABLE IF EXISTS `type_evaluation`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `type_evaluation` (
  `id_type_evaluation` int NOT NULL AUTO_INCREMENT,
  `libelle_type_evaluation` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `cycles` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `type` int NOT NULL,
  PRIMARY KEY (`id_type_evaluation`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `type_evaluation`
--

LOCK TABLES `type_evaluation` WRITE;
/*!40000 ALTER TABLE `type_evaluation` DISABLE KEYS */;
INSERT INTO `type_evaluation` VALUES (1,'SOMMATIVE','1',0),(4,'COMPOSITION 1','1',0),(5,'DIAGNOSTIQUE','2-1',0);
/*!40000 ALTER TABLE `type_evaluation` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `typepaiement`
--

DROP TABLE IF EXISTS `typepaiement`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `typepaiement` (
  `IdTypePaiement` int NOT NULL AUTO_INCREMENT,
  `LibelleTypePaiement` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Montant` int NOT NULL,
  `IdNiveau` int NOT NULL,
  PRIMARY KEY (`IdTypePaiement`),
  UNIQUE KEY `LibelleTypePaiement` (`LibelleTypePaiement`),
  KEY `fk_idNiveau` (`IdNiveau`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `typepaiement`
--

LOCK TABLES `typepaiement` WRITE;
/*!40000 ALTER TABLE `typepaiement` DISABLE KEYS */;
INSERT INTO `typepaiement` VALUES (1,'SCOLARITE',0,0),(2,'INSCRIPTION',0,0),(3,'FRAIS DIVERS',0,0),(4,'TD',0,0),(5,'REDUCTION',0,0);
/*!40000 ALTER TABLE `typepaiement` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `typepaievalue`
--

DROP TABLE IF EXISTS `typepaievalue`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `typepaievalue` (
  `id` int NOT NULL AUTO_INCREMENT,
  `IdNiveau` int NOT NULL,
  `IdTypePaiement` int NOT NULL,
  `Montant` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `typepaievalue`
--

LOCK TABLES `typepaievalue` WRITE;
/*!40000 ALTER TABLE `typepaievalue` DISABLE KEYS */;
INSERT INTO `typepaievalue` VALUES (1,1,3,2000),(2,1,4,3000),(3,2,3,2000),(4,2,4,3000),(5,3,3,2000),(6,3,4,3000),(7,4,3,2000),(8,4,4,3000),(9,5,3,2000),(10,5,4,3000),(11,6,3,2000),(12,6,4,10000),(13,7,3,2000),(14,7,4,3000),(15,8,3,2000),(16,8,4,3000);
/*!40000 ALTER TABLE `typepaievalue` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `typesdepense`
--

DROP TABLE IF EXISTS `typesdepense`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `typesdepense` (
  `idtypedepense` int NOT NULL AUTO_INCREMENT,
  `libelletypedepense` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`idtypedepense`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `typesdepense`
--

LOCK TABLES `typesdepense` WRITE;
/*!40000 ALTER TABLE `typesdepense` DISABLE KEYS */;
/*!40000 ALTER TABLE `typesdepense` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-11-24 11:46:02
