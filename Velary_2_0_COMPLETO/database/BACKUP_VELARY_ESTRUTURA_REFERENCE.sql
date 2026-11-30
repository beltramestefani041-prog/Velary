-- MySQL dump 10.13  Distrib 8.0.46, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: velary
-- ------------------------------------------------------
-- Server version	8.0.46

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
-- Current Database: `velary`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `velary` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;

USE `velary`;

--
-- Table structure for table `acompanha`
--

DROP TABLE IF EXISTS `acompanha`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `acompanha` (
  `id_ciclo` int NOT NULL,
  `id_endometriose` int NOT NULL,
  `id_S_O_P` int NOT NULL,
  `id_menopausa` int NOT NULL,
  `id_diario` int NOT NULL,
  `id_consulta` int NOT NULL,
  PRIMARY KEY (`id_ciclo`,`id_endometriose`,`id_S_O_P`,`id_menopausa`,`id_diario`,`id_consulta`),
  KEY `fk_acomp_endometrio` (`id_endometriose`),
  KEY `fk_acomp_sop` (`id_S_O_P`),
  KEY `fk_acomp_menopausa` (`id_menopausa`),
  KEY `fk_acomp_diario` (`id_diario`),
  KEY `fk_acomp_consulta` (`id_consulta`),
  CONSTRAINT `fk_acomp_ciclo` FOREIGN KEY (`id_ciclo`) REFERENCES `ciclo_menstrual` (`id_ciclo`) ON DELETE CASCADE,
  CONSTRAINT `fk_acomp_consulta` FOREIGN KEY (`id_consulta`) REFERENCES `consulta` (`id_consulta`) ON DELETE CASCADE,
  CONSTRAINT `fk_acomp_diario` FOREIGN KEY (`id_diario`) REFERENCES `diario_emocional` (`id_diario`) ON DELETE CASCADE,
  CONSTRAINT `fk_acomp_endometrio` FOREIGN KEY (`id_endometriose`) REFERENCES `endometriose` (`id_endometriose`) ON DELETE CASCADE,
  CONSTRAINT `fk_acomp_menopausa` FOREIGN KEY (`id_menopausa`) REFERENCES `menopausa` (`id_menopausa`) ON DELETE CASCADE,
  CONSTRAINT `fk_acomp_sop` FOREIGN KEY (`id_S_O_P`) REFERENCES `s_o_p` (`id_S_O_P`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `anotacao`
--

DROP TABLE IF EXISTS `anotacao`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `anotacao` (
  `id_anotacao` int NOT NULL AUTO_INCREMENT,
  `nome_protocolo` varchar(100) DEFAULT NULL,
  `descricao` text,
  PRIMARY KEY (`id_anotacao`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `ciclo_menstrual`
--

DROP TABLE IF EXISTS `ciclo_menstrual`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ciclo_menstrual` (
  `id_ciclo` int NOT NULL AUTO_INCREMENT,
  `data_inicio` date NOT NULL,
  `data_fim` date DEFAULT NULL,
  `duracao_ciclo` int DEFAULT NULL,
  `fluxo` varchar(50) DEFAULT NULL,
  `observacaoes` text,
  PRIMARY KEY (`id_ciclo`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `coito_programado`
--

DROP TABLE IF EXISTS `coito_programado`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `coito_programado` (
  `id_coito` int NOT NULL AUTO_INCREMENT,
  `idtentante` int DEFAULT NULL,
  `data_coito` date DEFAULT NULL,
  `data_ciclo` date DEFAULT NULL,
  PRIMARY KEY (`id_coito`),
  KEY `fk_coito_tentante` (`idtentante`),
  CONSTRAINT `fk_coito_tentante` FOREIGN KEY (`idtentante`) REFERENCES `tentante` (`id_tentante`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `consulta`
--

DROP TABLE IF EXISTS `consulta`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `consulta` (
  `id_consulta` int NOT NULL AUTO_INCREMENT,
  `data_consulta` date DEFAULT NULL,
  `id_profissional` int DEFAULT NULL,
  `especialidade` varchar(100) DEFAULT NULL,
  `observacoes` text,
  PRIMARY KEY (`id_consulta`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `diario_emocional`
--

DROP TABLE IF EXISTS `diario_emocional`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `diario_emocional` (
  `id_diario` int NOT NULL AUTO_INCREMENT,
  `humor` varchar(50) DEFAULT NULL,
  `desabafo` text,
  `data_registro` date DEFAULT NULL,
  `gratidao` text,
  `energia` int DEFAULT NULL,
  `observacao` text,
  PRIMARY KEY (`id_diario`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `endometriose`
--

DROP TABLE IF EXISTS `endometriose`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `endometriose` (
  `id_endometriose` int NOT NULL AUTO_INCREMENT,
  `data_diagnostico` date DEFAULT NULL,
  `tratamento` text,
  `status` varchar(50) DEFAULT NULL,
  `grau_diagnostico` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id_endometriose`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `exame_tentante`
--

DROP TABLE IF EXISTS `exame_tentante`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `exame_tentante` (
  `id_exame` int NOT NULL AUTO_INCREMENT,
  `idtentante` int DEFAULT NULL,
  `titulo` varchar(100) DEFAULT NULL,
  `descricao` text,
  `resultado` text,
  `observacoes` text,
  PRIMARY KEY (`id_exame`),
  KEY `fk_exame_tentante` (`idtentante`),
  CONSTRAINT `fk_exame_tentante` FOREIGN KEY (`idtentante`) REFERENCES `tentante` (`id_tentante`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `fertilidade`
--

DROP TABLE IF EXISTS `fertilidade`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `fertilidade` (
  `id_fertilidade` int NOT NULL AUTO_INCREMENT,
  `idtentante` int DEFAULT NULL,
  `muco_cervical` varchar(100) DEFAULT NULL,
  `temperatura` decimal(4,2) DEFAULT NULL,
  `teste_ovulacao` varchar(50) DEFAULT NULL,
  `resultado_teste` varchar(50) DEFAULT NULL,
  `data_registro` date DEFAULT NULL,
  PRIMARY KEY (`id_fertilidade`),
  KEY `fk_fertilidade_tentante` (`idtentante`),
  CONSTRAINT `fk_fertilidade_tentante` FOREIGN KEY (`idtentante`) REFERENCES `tentante` (`id_tentante`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `gravidez`
--

DROP TABLE IF EXISTS `gravidez`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `gravidez` (
  `id_gravidez` int NOT NULL AUTO_INCREMENT,
  `data_inicio` date DEFAULT NULL,
  `data_provavel_parto` date DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `observacao` text,
  PRIMARY KEY (`id_gravidez`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `humor`
--

DROP TABLE IF EXISTS `humor`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `humor` (
  `id_humor` int NOT NULL AUTO_INCREMENT,
  `tipo_humor` varchar(100) DEFAULT NULL,
  `nivel_humor` int DEFAULT NULL,
  `data_registro` date DEFAULT NULL,
  PRIMARY KEY (`id_humor`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `menarca`
--

DROP TABLE IF EXISTS `menarca`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `menarca` (
  `id_menarca` int NOT NULL AUTO_INCREMENT,
  `data_menarca` date DEFAULT NULL,
  `observacaoes` text,
  `sintoma` varchar(100) DEFAULT NULL,
  `idade` int DEFAULT NULL,
  PRIMARY KEY (`id_menarca`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `menopausa`
--

DROP TABLE IF EXISTS `menopausa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `menopausa` (
  `id_menopausa` int NOT NULL AUTO_INCREMENT,
  `data_diagnostico` date DEFAULT NULL,
  `tratamento` text,
  `fase` varchar(50) DEFAULT NULL,
  `grau_diagnostico` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id_menopausa`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `metodo_contraceptivo`
--

DROP TABLE IF EXISTS `metodo_contraceptivo`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `metodo_contraceptivo` (
  `id_metodo` int NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) DEFAULT NULL,
  `data_inicio` date DEFAULT NULL,
  `data_fim` date DEFAULT NULL,
  `observacaoes` text,
  PRIMARY KEY (`id_metodo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `ovulacao`
--

DROP TABLE IF EXISTS `ovulacao`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ovulacao` (
  `id_ovulacao` int NOT NULL AUTO_INCREMENT,
  `idtentante` int DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `observacao` text,
  `data_fim` date DEFAULT NULL,
  PRIMARY KEY (`id_ovulacao`),
  KEY `fk_ovulacao_tentante` (`idtentante`),
  CONSTRAINT `fk_ovulacao_tentante` FOREIGN KEY (`idtentante`) REFERENCES `tentante` (`id_tentante`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `perfil_saude`
--

DROP TABLE IF EXISTS `perfil_saude`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `perfil_saude` (
  `id_perfil` int NOT NULL AUTO_INCREMENT,
  `altura` decimal(5,2) DEFAULT NULL,
  `peso` decimal(5,2) DEFAULT NULL,
  `observacao` text,
  `IMC` decimal(5,2) DEFAULT NULL,
  `Data_atualizacao` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_perfil`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `protocolo`
--

DROP TABLE IF EXISTS `protocolo`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `protocolo` (
  `id_protocolo` int NOT NULL AUTO_INCREMENT,
  `idtentante` int DEFAULT NULL,
  `nome_protocolo` varchar(100) DEFAULT NULL,
  `descricao` text,
  `data_inicio` date DEFAULT NULL,
  `data_fim` date DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `observacao` text,
  PRIMARY KEY (`id_protocolo`),
  KEY `fk_protocolo_tentante` (`idtentante`),
  CONSTRAINT `fk_protocolo_tentante` FOREIGN KEY (`idtentante`) REFERENCES `tentante` (`id_tentante`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `receita`
--

DROP TABLE IF EXISTS `receita`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `receita` (
  `id_receita` int NOT NULL AUTO_INCREMENT,
  `idconsulta` int DEFAULT NULL,
  `duracao` varchar(50) DEFAULT NULL,
  `dosagem` varchar(100) DEFAULT NULL,
  `medicamento` varchar(150) DEFAULT NULL,
  `observacoes` text,
  PRIMARY KEY (`id_receita`),
  KEY `fk_receita_consulta` (`idconsulta`),
  CONSTRAINT `fk_receita_consulta` FOREIGN KEY (`idconsulta`) REFERENCES `consulta` (`id_consulta`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `registra`
--

DROP TABLE IF EXISTS `registra`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `registra` (
  `id_perfil` int NOT NULL,
  `id_ciclo` int NOT NULL,
  `id_gravidez` int NOT NULL,
  `id_tentante` int NOT NULL,
  `Chave` int NOT NULL,
  `id_menarca` int NOT NULL,
  PRIMARY KEY (`id_perfil`,`id_ciclo`,`id_gravidez`,`id_tentante`,`Chave`,`id_menarca`),
  KEY `fk_reg_ciclo` (`id_ciclo`),
  KEY `fk_reg_gravidez` (`id_gravidez`),
  KEY `fk_reg_tentante` (`id_tentante`),
  KEY `fk_reg_usuario` (`Chave`),
  KEY `fk_reg_menarca` (`id_menarca`),
  CONSTRAINT `fk_reg_ciclo` FOREIGN KEY (`id_ciclo`) REFERENCES `ciclo_menstrual` (`id_ciclo`) ON DELETE CASCADE,
  CONSTRAINT `fk_reg_gravidez` FOREIGN KEY (`id_gravidez`) REFERENCES `gravidez` (`id_gravidez`) ON DELETE CASCADE,
  CONSTRAINT `fk_reg_menarca` FOREIGN KEY (`id_menarca`) REFERENCES `menarca` (`id_menarca`) ON DELETE CASCADE,
  CONSTRAINT `fk_reg_perfil` FOREIGN KEY (`id_perfil`) REFERENCES `perfil_saude` (`id_perfil`) ON DELETE CASCADE,
  CONSTRAINT `fk_reg_tentante` FOREIGN KEY (`id_tentante`) REFERENCES `tentante` (`id_tentante`) ON DELETE CASCADE,
  CONSTRAINT `fk_reg_usuario` FOREIGN KEY (`Chave`) REFERENCES `usuario` (`Chave`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `rel`
--

DROP TABLE IF EXISTS `rel`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `rel` (
  `Chave` int NOT NULL,
  `id_sintoma` int NOT NULL,
  `id_humor` int NOT NULL,
  `id_anotacao` int NOT NULL,
  PRIMARY KEY (`Chave`,`id_sintoma`,`id_humor`,`id_anotacao`),
  KEY `fk_rel_sintoma` (`id_sintoma`),
  KEY `fk_rel_humor` (`id_humor`),
  KEY `fk_rel_anotacao` (`id_anotacao`),
  CONSTRAINT `fk_rel_anotacao` FOREIGN KEY (`id_anotacao`) REFERENCES `anotacao` (`id_anotacao`) ON DELETE CASCADE,
  CONSTRAINT `fk_rel_humor` FOREIGN KEY (`id_humor`) REFERENCES `humor` (`id_humor`) ON DELETE CASCADE,
  CONSTRAINT `fk_rel_sintoma` FOREIGN KEY (`id_sintoma`) REFERENCES `sintomas` (`id_sintoma`) ON DELETE CASCADE,
  CONSTRAINT `fk_rel_usuario` FOREIGN KEY (`Chave`) REFERENCES `usuario` (`Chave`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `s_o_p`
--

DROP TABLE IF EXISTS `s_o_p`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `s_o_p` (
  `id_S_O_P` int NOT NULL AUTO_INCREMENT,
  `data_diagnostico` date DEFAULT NULL,
  `tratamento` text,
  `status` varchar(50) DEFAULT NULL,
  `grau_diagnostico` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id_S_O_P`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `sintoma_tentante`
--

DROP TABLE IF EXISTS `sintoma_tentante`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sintoma_tentante` (
  `id_sintoma_t` int NOT NULL AUTO_INCREMENT,
  `idtentante` int DEFAULT NULL,
  `intensidade` varchar(50) DEFAULT NULL,
  `data_iregistro` date DEFAULT NULL,
  `observacoes` text,
  PRIMARY KEY (`id_sintoma_t`),
  KEY `fk_sintoma_tentante` (`idtentante`),
  CONSTRAINT `fk_sintoma_tentante` FOREIGN KEY (`idtentante`) REFERENCES `tentante` (`id_tentante`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `sintomas`
--

DROP TABLE IF EXISTS `sintomas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sintomas` (
  `id_sintoma` int NOT NULL AUTO_INCREMENT,
  `tipo_sintoma` varchar(100) DEFAULT NULL,
  `intensidade` varchar(50) DEFAULT NULL,
  `data_registro` date DEFAULT NULL,
  PRIMARY KEY (`id_sintoma`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `suplemento`
--

DROP TABLE IF EXISTS `suplemento`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `suplemento` (
  `id_suplemento` int NOT NULL AUTO_INCREMENT,
  `idtentante` int DEFAULT NULL,
  `nome_suplemento` varchar(100) DEFAULT NULL,
  `dosagem` varchar(50) DEFAULT NULL,
  `data_inicio` date DEFAULT NULL,
  `data_fim` date DEFAULT NULL,
  `observacoes` text,
  PRIMARY KEY (`id_suplemento`),
  KEY `fk_suplemento_tentante` (`idtentante`),
  CONSTRAINT `fk_suplemento_tentante` FOREIGN KEY (`idtentante`) REFERENCES `tentante` (`id_tentante`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `tem`
--

DROP TABLE IF EXISTS `tem`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tem` (
  `id_sintoma` int NOT NULL,
  `id_ciclo` int NOT NULL,
  PRIMARY KEY (`id_sintoma`,`id_ciclo`),
  KEY `fk_tem_ciclo` (`id_ciclo`),
  CONSTRAINT `fk_tem_ciclo` FOREIGN KEY (`id_ciclo`) REFERENCES `ciclo_menstrual` (`id_ciclo`) ON DELETE CASCADE,
  CONSTRAINT `fk_tem_sintoma` FOREIGN KEY (`id_sintoma`) REFERENCES `sintomas` (`id_sintoma`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `tem1`
--

DROP TABLE IF EXISTS `tem1`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tem1` (
  `id_humor` int NOT NULL,
  `id_ciclo` int NOT NULL,
  PRIMARY KEY (`id_humor`,`id_ciclo`),
  KEY `fk_tem1_ciclo` (`id_ciclo`),
  CONSTRAINT `fk_tem1_ciclo` FOREIGN KEY (`id_ciclo`) REFERENCES `ciclo_menstrual` (`id_ciclo`) ON DELETE CASCADE,
  CONSTRAINT `fk_tem1_humor` FOREIGN KEY (`id_humor`) REFERENCES `humor` (`id_humor`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `tentante`
--

DROP TABLE IF EXISTS `tentante`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tentante` (
  `id_tentante` int NOT NULL AUTO_INCREMENT,
  `data_inicio` date DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `observacao` text,
  PRIMARY KEY (`id_tentante`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `usa`
--

DROP TABLE IF EXISTS `usa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `usa` (
  `id_metodo` int NOT NULL,
  `id_ciclo` int NOT NULL,
  PRIMARY KEY (`id_metodo`,`id_ciclo`),
  KEY `fk_usa_ciclo` (`id_ciclo`),
  CONSTRAINT `fk_usa_ciclo` FOREIGN KEY (`id_ciclo`) REFERENCES `ciclo_menstrual` (`id_ciclo`) ON DELETE CASCADE,
  CONSTRAINT `fk_usa_metodo` FOREIGN KEY (`id_metodo`) REFERENCES `metodo_contraceptivo` (`id_metodo`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `usuario`
--

DROP TABLE IF EXISTS `usuario`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `usuario` (
  `Chave` int NOT NULL AUTO_INCREMENT,
  `idperfil_saude` int DEFAULT NULL,
  `Nome` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `Data_nascimento` date DEFAULT NULL,
  `Data_cadastro` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `foto_perfil` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`Chave`),
  UNIQUE KEY `email` (`email`),
  KEY `fk_usuario_perfil` (`idperfil_saude`),
  CONSTRAINT `fk_usuario_perfil` FOREIGN KEY (`idperfil_saude`) REFERENCES `perfil_saude` (`id_perfil`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping events for database 'velary'
--

--
-- Dumping routines for database 'velary'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-11-20 19:47:06
