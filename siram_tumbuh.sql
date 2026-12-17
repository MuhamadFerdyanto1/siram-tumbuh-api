-- MySQL dump 10.13  Distrib 8.4.3, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: siram_tumbuh
-- ------------------------------------------------------
-- Server version	8.4.3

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
-- Table structure for table `assignments`
--

DROP TABLE IF EXISTS `assignments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `assignments` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `worker_id` int unsigned DEFAULT NULL,
  `project_id` int unsigned NOT NULL,
  `nama_proyek` varchar(150) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `assigned_date` date DEFAULT NULL,
  `tugas` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `tim` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `status` varchar(50) COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Belum Mulai',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `assignments_worker_id_foreign` (`worker_id`),
  KEY `assignments_project_id_foreign` (`project_id`),
  CONSTRAINT `assignments_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE,
  CONSTRAINT `assignments_worker_id_foreign` FOREIGN KEY (`worker_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `assignments`
--

LOCK TABLES `assignments` WRITE;
/*!40000 ALTER TABLE `assignments` DISABLE KEYS */;
INSERT INTO `assignments` VALUES (1,NULL,1,'Bpk. H. Syarif Abdullah (Demo)','2026-11-30','Pemasangan Batu Andesit Kolam Koi & Penanaman Rumput Gajah Mini','Tim Mandor A','Berjalan','2026-11-29 11:33:13','2026-11-29 11:33:13');
/*!40000 ALTER TABLE `assignments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `attendance`
--

DROP TABLE IF EXISTS `attendance`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `attendance` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `worker_id` int unsigned NOT NULL,
  `clock_in_time` datetime NOT NULL,
  `clock_in_location` json DEFAULT NULL COMMENT 'JSON: {latitude, longitude, address}',
  `clock_in_photo` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'File path/URL to selfie photo',
  `clock_out_time` datetime DEFAULT NULL,
  `clock_out_location` json DEFAULT NULL COMMENT 'JSON: {latitude, longitude, address}',
  `clock_out_photo` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'File path/URL to selfie photo',
  `status` enum('clock_in','clocked_out') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'clock_in',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `attendance_worker_id_foreign` (`worker_id`),
  KEY `clock_in_time` (`clock_in_time`),
  CONSTRAINT `attendance_worker_id_foreign` FOREIGN KEY (`worker_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `attendance`
--

LOCK TABLES `attendance` WRITE;
/*!40000 ALTER TABLE `attendance` DISABLE KEYS */;
/*!40000 ALTER TABLE `attendance` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `audit_logs`
--

DROP TABLE IF EXISTS `audit_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `audit_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned DEFAULT NULL,
  `actor_email` varchar(150) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `actor_role` varchar(40) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `action` varchar(80) COLLATE utf8mb4_general_ci NOT NULL,
  `entity_type` varchar(60) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `entity_id` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `user_agent` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `metadata` text COLLATE utf8mb4_general_ci,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `action_created_at` (`action`,`created_at`),
  KEY `entity_type_entity_id` (`entity_type`,`entity_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `audit_logs`
--

LOCK TABLES `audit_logs` WRITE;
/*!40000 ALTER TABLE `audit_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `audit_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `booking_surveys`
--

DROP TABLE IF EXISTS `booking_surveys`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `booking_surveys` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `project_id` int unsigned NOT NULL,
  `booking_status` enum('pending','confirmed','survey_scheduled','survey_completed','converted','cancelled') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'pending',
  `survey_date` datetime DEFAULT NULL,
  `surveyor_id` int unsigned DEFAULT NULL,
  `surveyor_name` varchar(120) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `survey_notes` text COLLATE utf8mb4_general_ci,
  `documentation_photos` longtext COLLATE utf8mb4_general_ci,
  `confirmed_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `project_id` (`project_id`),
  KEY `booking_surveys_surveyor_id_foreign` (`surveyor_id`),
  KEY `booking_status` (`booking_status`),
  CONSTRAINT `booking_surveys_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `booking_surveys_surveyor_id_foreign` FOREIGN KEY (`surveyor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `booking_surveys`
--

LOCK TABLES `booking_surveys` WRITE;
/*!40000 ALTER TABLE `booking_surveys` DISABLE KEYS */;
/*!40000 ALTER TABLE `booking_surveys` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `catalogs`
--

DROP TABLE IF EXISTS `catalogs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `catalogs` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `kategori` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `sub_kategori` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `satuan` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `harga` decimal(15,2) NOT NULL DEFAULT '0.00',
  `cahaya` varchar(50) COLLATE utf8mb4_general_ci DEFAULT 'Semua',
  `lokasi` varchar(50) COLLATE utf8mb4_general_ci DEFAULT 'Semua',
  `perawatan` varchar(50) COLLATE utf8mb4_general_ci DEFAULT 'Semua',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_catalogs_kategori` (`kategori`)
) ENGINE=InnoDB AUTO_INCREMENT=58 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `catalogs`
--

LOCK TABLES `catalogs` WRITE;
/*!40000 ALTER TABLE `catalogs` DISABLE KEYS */;
INSERT INTO `catalogs` VALUES (1,'Rumput Gajah Mini','Tanaman & Rumput','Hijau, Tebal, Siap Tanam','m2',30000.00,'Panas Terik','Outdoor','Sering','2026-07-10 13:09:21','2026-11-29 11:33:12'),(2,'Rumput Jepang','Tanaman & Rumput','Halus, Rapat, Siap Tanam','m2',35000.00,'Panas Terik','Outdoor','Sering','2026-07-10 13:09:21','2026-11-29 11:33:12'),(3,'Pohon Kamboja Fosil','Tanaman & Rumput','Tinggi 2-3m, Batang Besar Landscape','pohon',1800000.00,'Panas Terik','Outdoor','Jarang','2026-07-10 13:09:21','2026-11-29 11:33:12'),(4,'Tanaman Hias Pucuk Merah','Tanaman & Rumput','Tinggi 40-50cm, Polybag','polybag',15000.00,'Panas Terik','Outdoor','Sering','2026-07-10 13:09:21','2026-07-10 13:09:21'),(5,'Batu Kali Belah','Material (Hardscape)','Batu Pondasi & Konstruksi Dinding Kolam/Relief','m3',230000.00,'Semua','Outdoor','Semua','2026-07-10 13:09:21','2026-11-29 11:33:12'),(6,'Pasir Pasang','Material (Hardscape)','Pasir Halus untuk Plesteran','m3',240000.00,'Semua','Semua','Semua','2026-07-10 13:09:21','2026-07-10 13:09:21'),(7,'Semen Gresik 50kg','Material (Hardscape)','Semen Portland PCC','sak',75000.00,'Semua','Semua','Semua','2026-07-10 13:09:21','2026-07-10 13:09:21'),(8,'Batu Alam Andesit Bintik','Material (Hardscape)','Ukuran 30x30cm, Tebal 1.5cm','m2',165000.00,'Semua','Semua','Semua','2026-07-10 13:09:21','2026-07-10 13:09:21'),(9,'Jasa Gali & Perataan','Jasa & Operasional','Pemindahan tanah & level tanah','m2',25000.00,'Semua','Semua','Semua','2026-07-10 13:09:21','2026-07-10 13:09:21'),(10,'Jasa Tanam Rumput','Jasa & Operasional','Penanaman + Perataan media tanam','m2',15000.00,'Semua','Outdoor','Semua','2026-07-10 13:09:21','2026-07-10 13:09:21'),(11,'Jasa Pembuatan Kolam Koi','Jasa & Operasional','Penggalian, Pembesian, Pengecoran (Excl. Finish)','m2',450000.00,'Semua','Outdoor','Semua','2026-07-10 13:09:21','2026-07-10 13:09:21'),(12,'Bibit Bunga Mawar','Tanaman & Rumput','Tanaman hias bunga mawar merah/merah muda','bibit',20000.00,'Panas Terik','Outdoor','Sering','2026-07-10 13:09:21','2026-07-10 13:09:21'),(13,'Bibit Pohon Mangga Harumanis','Tanaman & Rumput','Bibit pohon mangga okulasi','bibit',65000.00,'Panas Terik','Outdoor','Jarang','2026-07-10 13:09:21','2026-07-10 13:09:21'),(14,'Pupuk Kompos Organik','Material (Hardscape)','Pupuk kandang halus penyubur tanah','Kg',15000.00,'Semua','Semua','Semua','2026-07-10 13:09:21','2026-07-10 13:09:21'),(15,'Pupuk NPK Mutiara','Material (Hardscape)','Pupuk kimia penyubur daun/bunga','Kg',22000.00,'Semua','Semua','Semua','2026-07-10 13:09:21','2026-07-10 13:09:21'),(16,'Batu Koral Putih','Material (Hardscape)','Batu Koral Sikat/Hias Putih Kemasan Karung','karung',100000.00,'Semua','Semua','Semua','2026-07-10 13:09:21','2026-11-29 11:33:12'),(17,'Batu Koral Hitam','Material (Hardscape)','Batu Koral Hias Hitam Alor Kemasan Karung','karung',110000.00,'Semua','Semua','Semua','2026-07-10 13:09:21','2026-11-29 11:33:12'),(18,'Kaktus Mini','Tanaman & Rumput','Kaktus & Sukulen Hias Taman Kering Indoor','pot',25000.00,'Teduh','Indoor','Jarang','2026-07-10 13:09:21','2026-11-29 11:33:12'),(19,'Sansevieria','Tanaman & Rumput','Lidah Mertua Hias Penyerap Polutan Indoor/Outdoor','pot',35000.00,'Teduh','Semua','Jarang','2026-07-10 13:09:21','2026-11-29 11:33:12'),(20,'Pot Tanah Liat','Material (Hardscape)','Pot terakota diameter 20cm','pcs',45000.00,'Semua','Semua','Semua','2026-07-10 13:09:21','2026-11-29 11:33:12'),(21,'Monstera','Tanaman & Rumput','Monstera Deliciosa Indoor/Semi-Outdoor (3-5 Daun)','pohon',85000.00,'Teduh','Semua','Sering','2026-07-10 13:09:21','2026-11-29 11:33:12'),(22,'Pakis Haji','Tanaman & Rumput','Siklok / Pakis Haji Hias Taman Tropis','pohon',120000.00,'Teduh','Outdoor','Sering','2026-07-10 13:09:21','2026-11-29 11:33:12'),(23,'Tanah Merah','Material (Hardscape)','Tanah subur untuk media taman','m3',220000.00,'Semua','Semua','Semua','2026-07-10 13:09:21','2026-11-29 11:33:12'),(24,'Pupuk Kompos','Material (Hardscape)','Pupuk Organik Kompos Penyubur Tanah Kemasan Karung','karung',25000.00,'Semua','Semua','Semua','2026-07-10 13:09:21','2026-11-29 11:33:12'),(25,'Agave','Tanaman & Rumput','Tanaman Hias Sukulen Agave Taman Kering','pohon',75000.00,'Panas Terik','Outdoor','Jarang','2026-07-10 13:09:21','2026-11-29 11:33:12'),(26,'Pucuk Merah','Tanaman & Rumput','Tinggi 40-60cm, Rimbun Siap Tanam','polybag',25000.00,'Panas Terik','Outdoor','Sering','2026-07-10 13:09:21','2026-11-29 11:33:12'),(27,'Pupuk Urea','Material (Hardscape)','Pupuk Penyubur & Penghijau Rumput Taman','Kg',15000.00,'Semua','Semua','Semua','2026-07-10 13:09:21','2026-11-29 11:33:12'),(28,'Jasa Pengerjaan','Jasa & Operasional','Biaya dasar pengerjaan taman & mobilisasi tim','ls',250000.00,'Semua','Semua','Semua','2026-07-10 13:09:21','2026-11-29 11:33:12'),(29,'Kamboja Fosil','Tanaman & Rumput','Pohon Kamboja Fosil Tinggi 2-3m Batang Karakter','pohon',1800000.00,'Panas Terik','Outdoor','Jarang','2026-11-29 11:33:12','2026-11-29 11:33:12'),(30,'Calathea','Tanaman & Rumput','Calathea Hias Daun Corak Tropis & Vertical Garden','pot',35000.00,'Teduh','Semua','Sering','2026-11-29 11:33:12','2026-11-29 11:33:12'),(31,'Philodendron','Tanaman & Rumput','Philodendron Daun Hijau Tropis & Vertical Garden','pot',30000.00,'Teduh','Semua','Sering','2026-11-29 11:33:12','2026-11-29 11:33:12'),(32,'Bromelia','Tanaman & Rumput','Bromelia Warna Eksotis Taman Kering & Landscape','pot',45000.00,'Semua','Semua','Jarang','2026-11-29 11:33:12','2026-11-29 11:33:12'),(33,'Mangga Harumanis','Tanaman & Rumput','Bibit Buah Mangga Harumanis Okulasi Unggul','bibit',65000.00,'Panas Terik','Outdoor','Jarang','2026-11-29 11:33:12','2026-11-29 11:33:12'),(34,'Durian Musang King','Tanaman & Rumput','Bibit Buah Durian Musang King Okulasi Siap Tanam','bibit',135000.00,'Panas Terik','Outdoor','Sering','2026-11-29 11:33:12','2026-11-29 11:33:12'),(35,'Durian Montong','Tanaman & Rumput','Bibit Buah Durian Montong Unggul','bibit',110000.00,'Panas Terik','Outdoor','Sering','2026-11-29 11:33:12','2026-11-29 11:33:12'),(36,'Kelengkeng Itoh','Tanaman & Rumput','Bibit Buah Kelengkeng Itoh Super Daging Tebal','bibit',85000.00,'Panas Terik','Outdoor','Jarang','2026-11-29 11:33:12','2026-11-29 11:33:12'),(37,'Jambu Kristal','Tanaman & Rumput','Bibit Buah Jambu Kristal Tanpa Biji Cepat Berbuah','bibit',55000.00,'Panas Terik','Outdoor','Jarang','2026-11-29 11:33:12','2026-11-29 11:33:12'),(38,'Alpukat Mentega','Tanaman & Rumput','Bibit Buah Alpukat Mentega Pulen Okulasi','bibit',75000.00,'Panas Terik','Outdoor','Jarang','2026-11-29 11:33:12','2026-11-29 11:33:12'),(39,'Jeruk Sambal/Pontianak','Tanaman & Rumput','Bibit Jeruk Sambal / Jeruk Siam Khas Pontianak','bibit',45000.00,'Panas Terik','Outdoor','Sering','2026-11-29 11:33:12','2026-11-29 11:33:12'),(40,'Rumput Sintetis Landscape','Tanaman & Rumput','Rumput Sintetis Swiss/Jepang Tebal 3cm Indoor & Outdoor','m2',145000.00,'Semua','Semua','Jarang','2026-11-29 11:33:12','2026-11-29 11:33:12'),(41,'Batu Alam Andesit','Material (Hardscape)','Batu Alam Andesit Bintik Bakar 30x30cm Kolam/Dinding','m2',165000.00,'Semua','Semua','Semua','2026-11-29 11:33:12','2026-11-29 11:33:12'),(42,'Stepping Stone','Material (Hardscape)','Batu Pijakan Taman Alam / Cetak Minimalis','pcs',45000.00,'Semua','Outdoor','Semua','2026-11-29 11:33:12','2026-11-29 11:33:12'),(43,'Tanah Merah Subur','Material (Hardscape)','Media Tanam Tanah Merah / Top Soil Subur','m3',220000.00,'Semua','Semua','Semua','2026-11-29 11:33:12','2026-11-29 11:33:12'),(44,'Pupuk NPK','Material (Hardscape)','Pupuk NPK Mutiara 16-16-16 Penyubur Daun & Buah','Kg',22000.00,'Semua','Semua','Semua','2026-11-29 11:33:12','2026-11-29 11:33:12'),(45,'Pot Terakota','Material (Hardscape)','Pot Tanah Liat / Terakota Estetik Diameter 25-30cm','pcs',45000.00,'Semua','Semua','Semua','2026-11-29 11:33:12','2026-11-29 11:33:12'),(46,'Pot Minimalis','Material (Hardscape)','Pot Semen / Fiber Minimalis Indoor & Rental Kantor','pcs',65000.00,'Semua','Semua','Semua','2026-11-29 11:33:12','2026-11-29 11:33:12'),(47,'Karpet Geotextile Vertical Garden','Material (Hardscape)','Karpet Kantong Tanam Non-Woven Geotextile Tebal','m2',185000.00,'Semua','Semua','Semua','2026-11-29 11:33:12','2026-11-29 11:33:12'),(48,'Modul Frame Vertical Garden','Material (Hardscape)','Rangka Baja Ringan/Hollow Anti Karat & Polycarbonate','m2',220000.00,'Semua','Semua','Semua','2026-11-29 11:33:12','2026-11-29 11:33:12'),(49,'Pompa Kolam','Material (Hardscape)','Pompa Submersible Sirkulasi Air Terjun & Kolam Koi','unit',650000.00,'Semua','Semua','Semua','2026-11-29 11:33:12','2026-11-29 11:33:12'),(50,'Sistem Filter Kolam','Material (Hardscape)','Media Filter Chamber Kolam Koi (Jaring, Bioball, Karang Jahe, UV)','set',1250000.00,'Semua','Semua','Semua','2026-11-29 11:33:12','2026-11-29 11:33:12'),(51,'Lampu Sorot Taman/Kolam Waterproof','Material (Hardscape)','Lampu Spotlight LED Warm White IP68 Tahan Air','pcs',185000.00,'Semua','Semua','Semua','2026-11-29 11:33:12','2026-11-29 11:33:12'),(52,'Jasa Pembuatan Taman','Jasa & Operasional','Pengolahan Lahan, Penanaman & Penataan Landscape','m2',75000.00,'Semua','Semua','Semua','2026-11-29 11:33:12','2026-11-29 11:33:12'),(53,'Jasa Perawatan Taman','Jasa & Operasional','Pemangkasan, Pembersihan Gulma & Pemupukan Berkala','kunjungan/m2',25000.00,'Semua','Semua','Semua','2026-11-29 11:33:12','2026-11-29 11:33:12'),(54,'Jasa Instalasi Vertical Garden','Jasa & Operasional','Pemasangan Rangka, Geotextile, Penyiraman & Tanam','m2',250000.00,'Semua','Semua','Semua','2026-11-29 11:33:12','2026-11-29 11:33:12'),(55,'Jasa Pembuatan Kolam','Jasa & Operasional','Konstruksi Kolam Koi / Minimalis / Relief & Pemipaan','m2',650000.00,'Semua','Semua','Semua','2026-11-29 11:33:12','2026-11-29 11:33:12'),(56,'Jasa Dekorasi Panggung Taman','Jasa & Operasional','Instalasi & Bongkar Pasang Mini Garden Event/Panggung','paket',2500000.00,'Semua','Semua','Semua','2026-11-29 11:33:12','2026-11-29 11:33:12'),(57,'Jasa Rental Tanaman Hias','Jasa & Operasional','Sewa & Perawatan Rutin Tanaman Hias Kantor/Indoor','pot/bulan',85000.00,'Semua','Semua','Semua','2026-11-29 11:33:12','2026-11-29 11:33:12');
/*!40000 ALTER TABLE `catalogs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `design_revisions`
--

DROP TABLE IF EXISTS `design_revisions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `design_revisions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `project_id` int unsigned NOT NULL,
  `version` int unsigned NOT NULL DEFAULT '1',
  `design_url` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `status` enum('uploaded','revision_requested','approved') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'uploaded',
  `customer_notes` text COLLATE utf8mb4_general_ci,
  `admin_notes` text COLLATE utf8mb4_general_ci,
  `created_by` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `project_id_version` (`project_id`,`version`),
  CONSTRAINT `design_revisions_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `design_revisions`
--

LOCK TABLES `design_revisions` WRITE;
/*!40000 ALTER TABLE `design_revisions` DISABLE KEYS */;
/*!40000 ALTER TABLE `design_revisions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `inventory`
--

DROP TABLE IF EXISTS `inventory`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `inventory` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `kategori` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `jumlah` int NOT NULL DEFAULT '0',
  `harga` int DEFAULT '0',
  `satuan` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `kondisi` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `lokasi` text COLLATE utf8mb4_general_ci,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inventory`
--

LOCK TABLES `inventory` WRITE;
/*!40000 ALTER TABLE `inventory` DISABLE KEYS */;
INSERT INTO `inventory` VALUES (1,'Mesin Potong Rumput Gendong','Alat Kerja',4,1850000,'unit','Bagus','Gudang Utama','2026-11-29 11:33:13','2026-11-29 11:33:13'),(2,'Gunting Pangkas Tanaman & Dahan','Alat Kerja',10,120000,'pcs','Bagus','Gudang Utama','2026-11-29 11:33:13','2026-11-29 11:33:13'),(3,'Cangkul & Sekop Taman','Alat Kerja',12,95000,'pcs','Bagus','Gudang Utama','2026-11-29 11:33:13','2026-11-29 11:33:13'),(4,'Gerobak Sorong (Artco)','Alat Kerja',3,550000,'unit','Bagus','Gudang Utama','2026-11-29 11:33:13','2026-11-29 11:33:13'),(5,'Pupuk Kompos Organik (Karung)','Material BHP',45,25000,'karung','Bagus','Gudang Utama','2026-11-29 11:33:13','2026-11-29 12:03:12'),(6,'Pupuk NPK Mutiara (Kg)','Material BHP',30,22000,'Kg','Bagus','Gudang Utama','2026-11-29 11:33:13','2026-11-29 11:33:13'),(7,'Batu Koral Putih Hias (Karung)','Material BHP',25,100000,'karung','Bagus','Gudang Utama','2026-11-29 11:33:13','2026-11-29 11:33:13'),(8,'Karpet Geotextile Vertical Garden (m2)','Material BHP',40,185000,'m2','Bagus','Gudang Utama','2026-11-29 11:33:13','2026-11-29 11:33:13'),(9,'Pot Terakota & Minimalis','Material BHP',50,55000,'pcs','Bagus','Gudang Utama','2026-11-29 11:33:13','2026-11-29 11:33:13');
/*!40000 ALTER TABLE `inventory` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `inventory_movements`
--

DROP TABLE IF EXISTS `inventory_movements`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `inventory_movements` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `inventory_id` int unsigned NOT NULL,
  `project_id` int unsigned DEFAULT NULL,
  `progress_update_id` int unsigned DEFAULT NULL,
  `type` enum('in','out','adjustment') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'out',
  `qty` int NOT NULL,
  `stock_before` int NOT NULL,
  `stock_after` int NOT NULL,
  `notes` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `inventory_id` (`inventory_id`),
  KEY `progress_update_id` (`progress_update_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inventory_movements`
--

LOCK TABLES `inventory_movements` WRITE;
/*!40000 ALTER TABLE `inventory_movements` DISABLE KEYS */;
INSERT INTO `inventory_movements` VALUES (1,5,3,1,'out',2,45,43,'Pemakaian BHP Laporan Proyek #3 (Bpk. Agus Pontianak Barat)','2026-11-29 12:03:10');
/*!40000 ALTER TABLE `inventory_movements` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `material_requests`
--

DROP TABLE IF EXISTS `material_requests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `material_requests` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `worker_id` int unsigned NOT NULL,
  `assignment_id` int unsigned DEFAULT NULL,
  `items` json NOT NULL COMMENT 'Array: [{catalog_id, quantity_used, reason}, ...]',
  `requested_date` date NOT NULL,
  `status` enum('pending','approved','rejected') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'pending',
  `approved_by` int unsigned DEFAULT NULL COMMENT 'User ID of approver (admin/supervisor)',
  `notes` text COLLATE utf8mb4_general_ci,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `material_requests_worker_id_foreign` (`worker_id`),
  KEY `material_requests_assignment_id_foreign` (`assignment_id`),
  CONSTRAINT `material_requests_assignment_id_foreign` FOREIGN KEY (`assignment_id`) REFERENCES `assignments` (`id`) ON DELETE SET NULL,
  CONSTRAINT `material_requests_worker_id_foreign` FOREIGN KEY (`worker_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `material_requests`
--

LOCK TABLES `material_requests` WRITE;
/*!40000 ALTER TABLE `material_requests` DISABLE KEYS */;
/*!40000 ALTER TABLE `material_requests` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `messages`
--

DROP TABLE IF EXISTS `messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `messages` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `project_id` int unsigned DEFAULT NULL,
  `customer_name` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `sender_role` enum('customer','admin','bot') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'customer',
  `message` text COLLATE utf8mb4_general_ci NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_messages_project_id` (`project_id`),
  KEY `idx_messages_customer_name` (`customer_name`)
) ENGINE=InnoDB AUTO_INCREMENT=80 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `messages`
--

LOCK TABLES `messages` WRITE;
/*!40000 ALTER TABLE `messages` DISABLE KEYS */;
INSERT INTO `messages` VALUES (1,NULL,'User Test','bot','Halo! Saya SiramBot 🤖. Mari kita cari rekomendasi tema taman terbaik dengan sistem SPK SAW kami, atau ketik langsung pesan Anda untuk admin.',0,'2026-11-29 12:25:32','2026-11-29 12:25:32'),(2,NULL,'User Test','customer','Mulai Ulang Kalkulator RAB 🤖',1,'2026-11-29 12:25:33','2026-12-02 11:27:41'),(3,NULL,'User Test','bot','Halo! Saya SiramBot 🤖. Mari kita cari rekomendasi tema taman terbaik dengan sistem SPK SAW kami, atau ketik langsung pesan Anda untuk admin.',0,'2026-11-29 12:25:33','2026-11-29 12:25:33'),(4,NULL,'User Test','bot','Pertanyaan 1: Cahaya (1:Teduh - 5:Panas)',0,'2026-11-29 12:25:34','2026-11-29 12:25:34'),(5,NULL,'User Test','bot','Pertanyaan 1: Cahaya (1:Teduh - 5:Panas)',0,'2026-11-29 12:25:35','2026-11-29 12:25:35'),(6,NULL,'User Test','customer','Nilai: 1',1,'2026-11-29 12:25:39','2026-12-02 11:27:41'),(7,NULL,'User Test','bot','Pertanyaan 2: Waktu Perawatan (1:Jarang - 5:Sering)',0,'2026-11-29 12:25:40','2026-11-29 12:25:40'),(8,NULL,'User Test','customer','Nilai: 2',1,'2026-11-29 12:25:41','2026-12-02 11:27:41'),(9,NULL,'User Test','bot','Pertanyaan 3: Anggaran (1:Ekonomis - 5:Premium)',0,'2026-11-29 12:25:42','2026-11-29 12:25:42'),(10,NULL,'User Test','customer','Nilai: 3',1,'2026-11-29 12:25:44','2026-12-02 11:27:41'),(11,NULL,'User Test','bot','Terima kasih! Terakhir, berapa perkiraan pasti luas lahan Anda (dalam meter persegi)?',0,'2026-11-29 12:25:45','2026-11-29 12:25:45'),(12,NULL,'User Test','customer','40',1,'2026-11-29 12:25:52','2026-12-02 11:27:41'),(13,NULL,'User Test','bot','Analisis selesai! 🌟\nBerikut Top 3 Rekomendasi Tema untuk lahan seluas 40 m²:\n[Menampilkan Kartu Rekomendasi]',0,'2026-11-29 12:25:53','2026-11-29 12:25:53'),(14,NULL,'User Test','bot','Rekap Detail Rekomendasi untuk admin:\n- #1 Taman Kering & Landscape Outdoor (80% Cocok) | Estimasi: Rp Rp 33.165.000 - Rp Rp 40.535.000\n- #2 Taman Tropis Teduh (79% Cocok) | Estimasi: Rp Rp 19.485.000 - Rp Rp 23.815.000\n- #3 Taman Kering & Penataan Indoor (76% Cocok) | Estimasi: Rp Rp 20.205.000 - Rp Rp 24.695.000\n',0,'2026-11-29 12:25:53','2026-11-29 12:25:53'),(15,NULL,'User Test','bot','Admin Mitra Rizki akan segera menghubungi Anda untuk mendiskusikan RAB ini. Anda juga bisa langsung mengetik pesan di bawah ini jika ada pertanyaan khusus.',0,'2026-11-29 12:25:53','2026-11-29 12:25:53'),(16,NULL,'User Test','bot','Langkah 5/6 (C4 – Kapasitas Luas Pengerjaan):\nBerapa perkiraan luas lahan taman horizontal Anda (dalam m²)?\n(Luas ini akan dikonversi ke skor kapasitas luas C4 & perhitungan RAB)',0,'2026-12-06 16:15:18','2026-12-06 16:15:18'),(17,NULL,'User Test','customer','25 m²',0,'2026-12-06 16:15:23','2026-12-06 16:15:23'),(18,NULL,'User Test','bot','Langkah 6/6 (C3 – Batas Kelayakan Anggaran):\nBerapa anggaran maksimal (Rp) yang Anda siapkan untuk luas 25.0 m² ini?\n(Pilih di bawah atau ketik nominal Rupiah, misal: 5000000)',0,'2026-12-06 16:15:24','2026-12-06 16:15:24'),(19,NULL,'User Test','customer','Rp 20.000.000',0,'2026-12-06 16:15:27','2026-12-06 16:15:27'),(20,NULL,'User Test','bot','Gagal menghitung estimasi RAB. Silakan coba lagi atau konsultasi langsung dengan Admin.',0,'2026-12-06 16:15:27','2026-12-06 16:15:27'),(21,NULL,'User Test','bot','Halo! Saya SiramBot 🤖 dari MITRA RIZKI – Tukang Taman Pontianak.\nMari kita tentukan rekomendasi tema taman & estimasi RAB yang paling sesuai dengan bidang lahan dan anggaran Anda.',0,'2026-12-06 16:15:31','2026-12-06 16:15:31'),(22,NULL,'User Test','bot','Langkah 1/6 (C1 – Intensitas Cahaya):\nBagaimana kondisi pencahayaan matahari di lokasi Anda?',0,'2026-12-06 16:15:32','2026-12-06 16:15:32'),(23,NULL,'User Test','customer','3 - Sedang / Fleksibel',0,'2026-12-06 16:15:38','2026-12-06 16:15:38'),(24,NULL,'User Test','bot','Langkah 2/6 (C2 – Intensitas Perawatan):\nSeberapa sering Anda dapat melakukan perawatan taman?',0,'2026-12-06 16:15:39','2026-12-06 16:15:39'),(25,NULL,'User Test','customer','2 - Jarang (2-3x Seminggu)',0,'2026-12-06 16:15:42','2026-12-06 16:15:42'),(26,NULL,'User Test','bot','Langkah 3/6 (Filter Jenis Bidang Penempatan):\nPilih satu jenis bidang utama yang akan dikerjakan:',0,'2026-12-06 16:15:43','2026-12-06 16:15:43'),(27,NULL,'User Test','customer','Vertikal (Dinding / Vertical Garden)',0,'2026-12-06 16:15:46','2026-12-06 16:15:46'),(28,NULL,'User Test','bot','Langkah 4/6 (C5 – Fungsi Utama):\nPilih satu fungsi utama taman yang paling Anda prioritaskan:',0,'2026-12-06 16:15:47','2026-12-06 16:15:47'),(29,NULL,'User Test','customer','F1 – Estetika dan dekorasi taman',0,'2026-12-06 16:15:49','2026-12-06 16:15:49'),(30,NULL,'User Test','bot','Langkah 5/6 (C4 – Kapasitas Luas Pengerjaan):\nBerapa perkiraan luas dinding vertikal Anda (dalam m²)?\n(Luas ini akan dikonversi ke skor kapasitas luas C4 & perhitungan RAB)',0,'2026-12-06 16:15:50','2026-12-06 16:15:50'),(31,NULL,'User Test','customer','6 m²',0,'2026-12-06 16:15:53','2026-12-06 16:15:53'),(32,NULL,'User Test','bot','Langkah 6/6 (C3 – Batas Kelayakan Anggaran):\nBerapa anggaran maksimal (Rp) yang Anda siapkan untuk luas 6.0 m² ini?\n(Pilih di bawah atau ketik nominal Rupiah, misal: 5000000)',0,'2026-12-06 16:15:53','2026-12-06 16:15:53'),(33,NULL,'User Test','customer','Rp 5.000.000',0,'2026-12-06 16:15:57','2026-12-06 16:15:57'),(34,NULL,'User Test','bot','Belum ditemukan tema taman yang sesuai dengan anggaran dan kebutuhan Anda. Silakan sesuaikan anggaran atau luas pengerjaan untuk melakukan perhitungan ulang.\n\nRingkasan Pemeriksaan Kelayakan (VERTIKAL - 6.0 m²):\n• A5 (Vertical Garden): Rp 6.340.000 → Melebihi Anggaran',0,'2026-12-06 16:15:58','2026-12-06 16:15:58'),(35,NULL,'User Test','bot','Halo! Saya SiramBot 🤖 dari MITRA RIZKI – Tukang Taman Pontianak.\nMari kita tentukan rekomendasi tema taman & estimasi RAB yang paling sesuai dengan bidang lahan dan anggaran Anda.',0,'2026-12-06 16:16:09','2026-12-06 16:16:09'),(36,NULL,'User Test','bot','Langkah 1/6 (C1 – Intensitas Cahaya):\nBagaimana kondisi pencahayaan matahari di lokasi Anda?',0,'2026-12-06 16:16:10','2026-12-06 16:16:10'),(37,NULL,'User Test','customer','5 - Panas Terik (Outdoor)',0,'2026-12-06 16:16:16','2026-12-06 16:16:16'),(38,NULL,'User Test','bot','Langkah 2/6 (C2 – Intensitas Perawatan):\nSeberapa sering Anda dapat melakukan perawatan taman?',0,'2026-12-06 16:16:17','2026-12-06 16:16:17'),(39,NULL,'User Test','customer','2 - Jarang (2-3x Seminggu)',0,'2026-12-06 16:16:21','2026-12-06 16:16:21'),(40,NULL,'User Test','bot','Langkah 3/6 (Filter Jenis Bidang Penempatan):\nPilih satu jenis bidang utama yang akan dikerjakan:',0,'2026-12-06 16:16:21','2026-12-06 16:16:21'),(41,NULL,'User Test','customer','Vertikal (Dinding / Vertical Garden)',0,'2026-12-06 16:16:23','2026-12-06 16:16:23'),(42,NULL,'User Test','bot','Langkah 4/6 (C5 – Fungsi Utama):\nPilih satu fungsi utama taman yang paling Anda prioritaskan:',0,'2026-12-06 16:16:24','2026-12-06 16:16:24'),(43,NULL,'User Test','customer','F5 – Dekorasi dinding',0,'2026-12-06 16:16:30','2026-12-06 16:16:30'),(44,NULL,'User Test','bot','Langkah 5/6 (C4 – Kapasitas Luas Pengerjaan):\nBerapa perkiraan luas dinding vertikal Anda (dalam m²)?\n(Luas ini akan dikonversi ke skor kapasitas luas C4 & perhitungan RAB)',0,'2026-12-06 16:16:30','2026-12-06 16:16:30'),(45,NULL,'User Test','customer','10 m²',0,'2026-12-06 16:16:32','2026-12-06 16:16:32'),(46,NULL,'User Test','bot','Langkah 6/6 (C3 – Batas Kelayakan Anggaran):\nBerapa anggaran maksimal (Rp) yang Anda siapkan untuk luas 10.0 m² ini?\n(Pilih di bawah atau ketik nominal Rupiah, misal: 5000000)',0,'2026-12-06 16:16:32','2026-12-06 16:16:32'),(47,NULL,'User Test','customer','Rp 3.500.000',0,'2026-12-06 16:16:48','2026-12-06 16:16:48'),(48,NULL,'User Test','bot','Belum ditemukan tema taman yang sesuai dengan anggaran dan kebutuhan Anda. Silakan sesuaikan anggaran atau luas pengerjaan untuk melakukan perhitungan ulang.\n\nRingkasan Pemeriksaan Kelayakan (VERTIKAL - 10.0 m²):\n• A5 (Vertical Garden): Rp 10.400.000 → Melebihi Anggaran',0,'2026-12-06 16:16:48','2026-12-06 16:16:48'),(49,NULL,'User Test','bot','Halo! Saya SiramBot 🤖 dari MITRA RIZKI – Tukang Taman Pontianak.\nMari kita tentukan rekomendasi tema taman & estimasi RAB yang paling sesuai dengan bidang lahan dan anggaran Anda.',0,'2026-12-06 16:20:45','2026-12-06 16:20:45'),(50,NULL,'User Test','bot','Langkah 1/6 (C1 – Intensitas Cahaya):\nBagaimana kondisi pencahayaan matahari di lokasi Anda?',0,'2026-12-06 16:20:45','2026-12-06 16:20:45'),(51,NULL,'User Test','bot','Halo! Saya SiramBot 🤖 dari MITRA RIZKI – Tukang Taman Pontianak.\nMari kita tentukan rekomendasi tema taman & estimasi RAB yang paling sesuai dengan bidang lahan dan anggaran Anda.',0,'2026-12-06 16:21:40','2026-12-06 16:21:40'),(52,NULL,'User Test','bot','Langkah 1/6 (C1 – Intensitas Cahaya):\nBagaimana kondisi pencahayaan matahari di lokasi Anda?',0,'2026-12-06 16:21:41','2026-12-06 16:21:41'),(53,NULL,'User Test','customer','2 - Semi-Teduh',0,'2026-12-06 16:21:58','2026-12-06 16:21:58'),(54,NULL,'User Test','bot','Langkah 2/6 (C2 – Intensitas Perawatan):\nSeberapa sering Anda dapat melakukan perawatan taman?',0,'2026-12-06 16:21:58','2026-12-06 16:21:58'),(55,NULL,'User Test','customer','3 - Sedang',0,'2026-12-06 16:22:16','2026-12-06 16:22:16'),(56,NULL,'User Test','bot','Langkah 3/6 (Filter Jenis Bidang Penempatan):\nPilih satu jenis bidang utama yang akan dikerjakan:',0,'2026-12-06 16:22:17','2026-12-06 16:22:17'),(57,NULL,'User Test','bot','Langkah 3/6 (Filter Jenis Bidang Penempatan):\nPilih satu jenis bidang utama yang akan dikerjakan:',0,'2026-12-06 16:22:24','2026-12-06 16:22:24'),(58,NULL,'User Test','customer','Horizontal (Lahan Taman / Halaman / Indoor)',0,'2026-12-06 16:22:34','2026-12-06 16:22:34'),(59,NULL,'User Test','bot','Langkah 4/6 (C5 – Fungsi Utama):\nPilih satu fungsi utama taman yang paling Anda prioritaskan:',0,'2026-12-06 16:22:34','2026-12-06 16:22:34'),(60,NULL,'User Test','bot','Halo! Saya SiramBot 🤖 dari MITRA RIZKI – Tukang Taman Pontianak.\nMari kita tentukan rekomendasi tema taman & estimasi RAB yang paling sesuai dengan bidang lahan dan anggaran Anda.',0,'2026-12-06 16:22:54','2026-12-06 16:22:54'),(61,NULL,'User Test','bot','Langkah 1/6 (C1 – Intensitas Cahaya):\nBagaimana kondisi pencahayaan matahari di lokasi Anda?',0,'2026-12-06 16:22:55','2026-12-06 16:22:55'),(62,NULL,'User Test','customer','2 - Semi-Teduh',0,'2026-12-06 16:22:58','2026-12-06 16:22:58'),(63,NULL,'User Test','bot','Langkah 2/6 (C2 – Intensitas Perawatan):\nSeberapa sering Anda dapat melakukan perawatan taman?',0,'2026-12-06 16:22:58','2026-12-06 16:22:58'),(64,NULL,'Bpk. H. Syarif Abdullah (Demo)','bot','Halo! Saya SiramBot 🤖 dari MITRA RIZKI – Tukang Taman Pontianak.\nMari kita tentukan rekomendasi tema taman & estimasi RAB yang paling sesuai dengan bidang lahan dan anggaran Anda.',0,'2026-12-06 16:39:30','2026-12-06 16:39:30'),(65,NULL,'Bpk. H. Syarif Abdullah (Demo)','bot','Langkah 1/6 (C1 – Intensitas Cahaya):\nBagaimana kondisi pencahayaan matahari di lokasi Anda?',0,'2026-12-06 16:39:30','2026-12-06 16:39:30'),(66,NULL,'Bpk. H. Syarif Abdullah (Demo)','customer','2 - Semi-Teduh',0,'2026-12-06 16:40:00','2026-12-06 16:40:00'),(67,NULL,'Bpk. H. Syarif Abdullah (Demo)','bot','Langkah 2/6 (C2 – Intensitas Perawatan):\nSeberapa sering Anda dapat melakukan perawatan taman?',0,'2026-12-06 16:40:00','2026-12-06 16:40:00'),(68,NULL,'Bpk. H. Syarif Abdullah (Demo)','customer','3 - Sedang',0,'2026-12-06 16:40:10','2026-12-06 16:40:10'),(69,NULL,'Bpk. H. Syarif Abdullah (Demo)','bot','Langkah 3/6 (Filter Jenis Bidang Penempatan):\nPilih satu jenis bidang utama yang akan dikerjakan:',0,'2026-12-06 16:40:10','2026-12-06 16:40:10'),(70,NULL,'Bpk. H. Syarif Abdullah (Demo)','customer','Horizontal (Lahan Taman / Halaman / Indoor)',0,'2026-12-06 16:40:17','2026-12-06 16:40:17'),(71,NULL,'Bpk. H. Syarif Abdullah (Demo)','bot','Langkah 4/6 (C5 – Fungsi Utama):\nPilih satu fungsi utama taman yang paling Anda prioritaskan:',0,'2026-12-06 16:40:17','2026-12-06 16:40:17'),(72,NULL,'Bpk. H. Syarif Abdullah (Demo)','customer','F5 – Dekorasi dinding',0,'2026-12-06 16:40:23','2026-12-06 16:40:23'),(73,NULL,'Bpk. H. Syarif Abdullah (Demo)','bot','Langkah 5/6 (C4 – Kapasitas Luas Pengerjaan):\nBerapa perkiraan luas lahan taman horizontal Anda (dalam m²)?\n(Pilih angka di bawah atau ketik luas m² secara manual)',0,'2026-12-06 16:40:23','2026-12-06 16:40:23'),(74,NULL,'Bpk. H. Syarif Abdullah (Demo)','customer','10 m²',0,'2026-12-06 16:40:26','2026-12-06 16:40:26'),(75,NULL,'Bpk. H. Syarif Abdullah (Demo)','bot','Langkah 6/6 (C3 – Batas Kelayakan Anggaran):\nBerapa anggaran maksimal (Rp) yang Anda siapkan untuk luas 10.0 m² ini?\n(Pilih nominal di bawah atau ketik langsung, misal: 5000000)',0,'2026-12-06 16:40:27','2026-12-06 16:40:27'),(76,NULL,'Bpk. H. Syarif Abdullah (Demo)','customer','Rp 5.000.000',0,'2026-12-06 16:40:29','2026-12-06 16:40:29'),(77,NULL,'Bpk. H. Syarif Abdullah (Demo)','bot','Analisis Kelayakan & Perangkingan SAW Selesai! 🌟\n• Bidang: HORIZONTAL (10.0 m²)\n• Batas Anggaran: Rp 5.000.000\nBerikut rekomendasi tema yang LAYAK dan memiliki skor SAW tertinggi:\n[Menampilkan Kartu Rekomendasi]',0,'2026-12-06 16:40:30','2026-12-06 16:40:30'),(78,NULL,'Bpk. H. Syarif Abdullah (Demo)','bot','Rekap SPK SAW (HORIZONTAL, 10.0 m², Anggaran: Rp 5.000.000):\n- #1 [A2] Taman Tropis Teduh (95% SAW) | Estimasi RAB: Rp 2.590.000\n- #2 [A3] Taman Kering & Landscape Outdoor (85% SAW) | Estimasi RAB: Rp 4.337.500\n- #3 [A4] Taman Landscape Hijau & Kebun Bibit Buah (62.5% SAW) | Estimasi RAB: Rp 1.788.500\n',0,'2026-12-06 16:40:31','2026-12-06 16:40:31'),(79,NULL,'Bpk. H. Syarif Abdullah (Demo)','bot','Admin Mitra Rizki siap membantu konsultasi lanjutan untuk penyesuaian material atau kombinasi tema. Anda juga bisa klik \"Ubah Input & Hitung Ulang\" kapan saja.',0,'2026-12-06 16:40:31','2026-12-06 16:40:31');
/*!40000 ALTER TABLE `messages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `version` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `class` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `group` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `namespace` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `time` int NOT NULL,
  `batch` int unsigned NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'2026-05-04-150923','App\\Database\\Migrations\\CreateProjectsTable','default','App',1783688944,1),(2,'2026-05-04-151600','App\\Database\\Migrations\\CreateCatalogsTable','default','App',1783688944,1),(3,'2026-05-04-151604','App\\Database\\Migrations\\CreateInventoryTable','default','App',1783688944,1),(4,'2026-05-04-172038','App\\Database\\Migrations\\CreateTestimonialsTable','default','App',1783688944,1),(5,'2026-05-05-135656','App\\Database\\Migrations\\AddKlienEmailToProjects','default','App',1783688944,1),(6,'2026-05-06-080000','App\\Database\\Migrations\\CreateUsersTable','default','App',1783688944,1),(7,'2026-05-06-080100','App\\Database\\Migrations\\CreateAssignmentsTable','default','App',1783688944,1),(8,'2026-05-06-080200','App\\Database\\Migrations\\CreateAttendanceTable','default','App',1783688944,1),(9,'2026-05-06-080300','App\\Database\\Migrations\\CreateMaterialRequestsTable','default','App',1783688944,1),(10,'2026-05-06-080400','App\\Database\\Migrations\\CreateProgressUpdatesTable','default','App',1783688944,1),(11,'2026-05-08-153028','App\\Database\\Migrations\\AddIsArchivedToProjects','default','App',1783688944,1),(12,'2026-05-12-090426','App\\Database\\Migrations\\AddTimelineToProjects','default','App',1783688944,1),(13,'2026-05-13-122800','App\\Database\\Migrations\\CreateMessagesTable','default','App',1783688944,1),(14,'2026-06-02-110638','App\\Database\\Migrations\\AddProjectIdToProgressUpdates','default','App',1783688944,1),(15,'2026-06-02-112507','App\\Database\\Migrations\\AddHargaAndKategoriToInventory','default','App',1783688944,1),(16,'2026-06-18-161642','App\\Database\\Migrations\\SpkTables','default','App',1783688944,1),(17,'2026-06-19-144628','App\\Database\\Migrations\\AddKategoriToCatalogs','default','App',1783688944,1),(18,'2026-06-19-152339','App\\Database\\Migrations\\CreateProjectToolsTable','default','App',1783688945,1),(19,'2026-06-19-165832','App\\Database\\Migrations\\SpkDatasetTables','default','App',1783688945,1),(20,'2026-06-19-183437','App\\Database\\Migrations\\AddPaketIdToSpkResults','default','App',1783688945,1),(21,'2026-06-22-100000','App\\Database\\Migrations\\CreateSpkSawTables','default','App',1783688945,1),(22,'2026-07-06-180000','App\\Database\\Migrations\\AddSubKategoriToCatalogs','default','App',1783688945,1),(23,'2026-07-15-000001','App\\Database\\Migrations\\MigrateFirestoreToMysql','default','App',1795950699,2),(24,'2026-07-16-000001','App\\Database\\Migrations\\CreateSpkTropicalThemeTables','default','App',1796395488,3),(25,'2026-12-16-000001','App\\Database\\Migrations\\DropLegacySixThemeSpkTables','default','App',1797397595,4),(26,'2026-12-16-000002','App\\Database\\Migrations\\Phase1CustomerExperienceTables','default','App',1797400281,5),(27,'2026-12-16-000003','App\\Database\\Migrations\\EnhanceThemePlantsDetails','default','App',1797401313,6),(28,'2026-12-16-000004','App\\Database\\Migrations\\CreatePaymentsAndBookingSurveyTables','default','App',1797401820,7),(29,'2026-12-16-000005','App\\Database\\Migrations\\CreateAuditLogsTable','default','App',1797404503,8);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notifications` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `project_id` int unsigned DEFAULT NULL,
  `type` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `title` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `body` text COLLATE utf8mb4_general_ci NOT NULL,
  `link_url` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_read` tinyint NOT NULL DEFAULT '0',
  `read_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id_is_read` (`user_id`,`is_read`),
  CONSTRAINT `notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `packages`
--

DROP TABLE IF EXISTS `packages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `packages` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `category` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `price` decimal(15,2) NOT NULL DEFAULT '0.00',
  `image_url` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `included_items` json DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `category` (`category`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `packages`
--

LOCK TABLES `packages` WRITE;
/*!40000 ALTER TABLE `packages` DISABLE KEYS */;
INSERT INTO `packages` VALUES (1,'Paket Taman Minimalis & Landscape','Pembuatan & Perawatan Taman',6200000.00,'https://images.unsplash.com/photo-1558904541-efa843a96f0f?q=80&w=600&auto=format&fit=crop','Pembuatan taman landscape minimalis modern untuk halaman rumah dan bangunan di Pontianak. Termasuk perataan tanah merah subur, penanaman rumput, tanaman hias pilihan, serta batu pijakan (stepping stone). [Estimasi Harga Awal - Dapat Disesuaikan Luas Lahan]','[{\"qty\": 20, \"nama\": \"Rumput Gajah Mini\", \"harga\": 30000, \"satuan\": \"m2\"}, {\"qty\": 10, \"nama\": \"Pucuk Merah\", \"harga\": 25000, \"satuan\": \"polybag\"}, {\"qty\": 8, \"nama\": \"Stepping Stone\", \"harga\": 45000, \"satuan\": \"pcs\"}, {\"qty\": 2, \"nama\": \"Tanah Merah Subur\", \"harga\": 220000, \"satuan\": \"m3\"}, {\"qty\": 20, \"nama\": \"Jasa Pembuatan Taman\", \"harga\": 75000, \"satuan\": \"m2\"}]','2026-11-29 11:33:13','2026-11-29 11:33:13'),(2,'Paket Taman Kering & Indoor/Outdoor','Pembuatan & Perawatan Taman',4500000.00,'https://images.unsplash.com/photo-1585320806297-9794b3e4eeae?q=80&w=600&auto=format&fit=crop','Desain dan pembuatan taman kering estetik yang bersih dan hemat perawatan (low maintenance) untuk area indoor, void dalam rumah, maupun semi-outdoor dengan perpaduan batu koral hias, bromelia, agave, dan sansevieria. [Estimasi Harga Awal - Dapat Disesuaikan]','[{\"qty\": 6, \"nama\": \"Batu Koral Putih\", \"harga\": 100000, \"satuan\": \"karung\"}, {\"qty\": 4, \"nama\": \"Batu Koral Hitam\", \"harga\": 110000, \"satuan\": \"karung\"}, {\"qty\": 3, \"nama\": \"Agave\", \"harga\": 75000, \"satuan\": \"pohon\"}, {\"qty\": 5, \"nama\": \"Bromelia\", \"harga\": 45000, \"satuan\": \"pot\"}, {\"qty\": 6, \"nama\": \"Sansevieria\", \"harga\": 35000, \"satuan\": \"pot\"}, {\"qty\": 10, \"nama\": \"Jasa Pembuatan Taman\", \"harga\": 75000, \"satuan\": \"m2\"}]','2026-11-29 11:33:13','2026-11-29 11:33:13'),(3,'Paket Perawatan Taman Berkala','Pembuatan & Perawatan Taman',850000.00,'https://images.unsplash.com/photo-1598902108854-10e335adac99?q=80&w=600&auto=format&fit=crop','Layanan perawatan dan pemeliharaan taman rutin oleh tim Mitra Rizki meliputi pemangkasan rumput, pembentukan tajuk tanaman hias, pembersihan gulma, pemupukan organik/NPK, dan pengecekan kesehatan tanaman. [Estimasi Tarif Awal per Kunjungan/Bulanan]','[{\"qty\": 4, \"nama\": \"Pupuk Kompos\", \"harga\": 25000, \"satuan\": \"karung\"}, {\"qty\": 2, \"nama\": \"Pupuk NPK\", \"harga\": 22000, \"satuan\": \"Kg\"}, {\"qty\": 1, \"nama\": \"Jasa Perawatan Taman\", \"harga\": 500000, \"satuan\": \"kunjungan\"}]','2026-11-29 11:33:13','2026-11-29 11:33:13'),(4,'Paket Vertical Garden (Taman Dinding)','Vertical Garden',5500000.00,'https://images.unsplash.com/photo-1507484467459-0c84bc222237?q=80&w=600&auto=format&fit=crop','Instalasi Vertical Garden (Taman Dinding) baik menggunakan tanaman hidup maupun sintetis berkualitas tinggi. Solusi hijau estetik untuk dinding fasad, kafe, kantor, maupun halaman sempit di Pontianak. [Estimasi Harga Awal per Paket Luas Dasar]','[{\"qty\": 6, \"nama\": \"Karpet Geotextile Vertical Garden\", \"harga\": 185000, \"satuan\": \"m2\"}, {\"qty\": 6, \"nama\": \"Modul Frame Vertical Garden\", \"harga\": 220000, \"satuan\": \"m2\"}, {\"qty\": 30, \"nama\": \"Philodendron\", \"harga\": 30000, \"satuan\": \"pot\"}, {\"qty\": 30, \"nama\": \"Calathea\", \"harga\": 35000, \"satuan\": \"pot\"}, {\"qty\": 6, \"nama\": \"Jasa Instalasi Vertical Garden\", \"harga\": 250000, \"satuan\": \"m2\"}]','2026-11-29 11:33:13','2026-11-29 11:33:13'),(5,'Paket Kolam Koi & Relief (All Variasi)','Pembuatan Kolam',9500000.00,'https://images.unsplash.com/photo-1519331379826-f10be5486c6f?q=80&w=600&auto=format&fit=crop','Pembuatan kolam berbagai variasi: Kolam Ikan Koi Minimalis, Kolam Batu Alam Andesit, hingga Kolam Relief & Tebing Air Terjun lengkap dengan instalasi pompa, sistem ruang filter air jernih, dan lampu sorot waterproof. [Estimasi Harga Awal - Menyesuaikan Dimensi Kolam]','[{\"qty\": 10, \"nama\": \"Batu Alam Andesit\", \"harga\": 165000, \"satuan\": \"m2\"}, {\"qty\": 3, \"nama\": \"Batu Kali Belah\", \"harga\": 230000, \"satuan\": \"m3\"}, {\"qty\": 1, \"nama\": \"Pompa Kolam\", \"harga\": 650000, \"satuan\": \"unit\"}, {\"qty\": 1, \"nama\": \"Sistem Filter Kolam\", \"harga\": 1250000, \"satuan\": \"set\"}, {\"qty\": 2, \"nama\": \"Lampu Sorot Taman/Kolam Waterproof\", \"harga\": 185000, \"satuan\": \"pcs\"}, {\"qty\": 6, \"nama\": \"Jasa Pembuatan Kolam\", \"harga\": 650000, \"satuan\": \"m2\"}]','2026-11-29 11:33:13','2026-11-29 11:33:13'),(6,'Paket Dekorasi Panggung & Acara','Dekorasi Panggung & Event',3500000.00,'https://images.unsplash.com/photo-1519741497674-611481863552?q=80&w=600&auto=format&fit=crop','Jasa dekorasi mini garden panggung untuk acara pemerintahan, wisuda, seminar, pernikahan, dan event korporat di Pontianak. Sudah termasuk penataan tanaman hias segar, rumput sintetis, spotlight taman, serta bongkar pasang. [Estimasi Tarif Awal per Paket Event]','[{\"qty\": 1, \"nama\": \"Jasa Dekorasi Panggung Taman\", \"harga\": 2500000, \"satuan\": \"paket\"}, {\"qty\": 6, \"nama\": \"Rumput Sintetis Landscape\", \"harga\": 145000, \"satuan\": \"m2\"}, {\"qty\": 2, \"nama\": \"Lampu Sorot Taman/Kolam Waterproof\", \"harga\": 185000, \"satuan\": \"pcs\"}]','2026-11-29 11:33:13','2026-11-29 11:33:13'),(7,'Paket Rental & Penataan Tanaman Indoor/Outdoor','Penataan & Rental Tanaman',1500000.00,'https://images.unsplash.com/photo-1463936575829-25148e1db1b8?q=80&w=600&auto=format&fit=crop','Layanan sewa (rental) dan penataan tanaman hias indoor maupun outdoor lengkap dengan pot minimalis/terakota untuk mempercantik interior kantor, bank, hotel, dan ruang komersial, termasuk pergantian dan perawatan rutin. [Estimasi Tarif Awal Sewa Bulanan]','[{\"qty\": 15, \"nama\": \"Jasa Rental Tanaman Hias\", \"harga\": 85000, \"satuan\": \"pot/bulan\"}, {\"qty\": 5, \"nama\": \"Pot Minimalis\", \"harga\": 65000, \"satuan\": \"pcs\"}]','2026-11-29 11:33:13','2026-11-29 11:33:13'),(8,'Paket Bundling Tanaman Hias & Bibit Buah Unggul','Tanaman Hias & Bibit Buah',1250000.00,'https://images.unsplash.com/photo-1416879595882-3373a0480b5b?q=80&w=600&auto=format&fit=crop','Paket penjualan aneka tanaman hias daun/bunga serta bibit pohon buah unggul siap tanam (Mangga Harumanis, Durian, Kelengkeng, Jambu Kristal, Alpukat, Jeruk Sambal/Pontianak) lengkap dengan media tanam dan pupuk. [Estimasi Harga Awal Paket Bundling]','[{\"qty\": 2, \"nama\": \"Mangga Harumanis\", \"harga\": 65000, \"satuan\": \"bibit\"}, {\"qty\": 2, \"nama\": \"Jambu Kristal\", \"harga\": 55000, \"satuan\": \"bibit\"}, {\"qty\": 3, \"nama\": \"Jeruk Sambal/Pontianak\", \"harga\": 45000, \"satuan\": \"bibit\"}, {\"qty\": 2, \"nama\": \"Kelengkeng Itoh\", \"harga\": 85000, \"satuan\": \"bibit\"}, {\"qty\": 2, \"nama\": \"Monstera\", \"harga\": 85000, \"satuan\": \"pohon\"}, {\"qty\": 5, \"nama\": \"Pupuk Kompos\", \"harga\": 25000, \"satuan\": \"karung\"}]','2026-11-29 11:33:13','2026-11-29 11:33:13');
/*!40000 ALTER TABLE `packages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `payments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `project_id` int unsigned NOT NULL,
  `user_id` int unsigned DEFAULT NULL,
  `invoice_number` varchar(40) COLLATE utf8mb4_general_ci NOT NULL,
  `order_id` varchar(80) COLLATE utf8mb4_general_ci NOT NULL,
  `amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `method` varchar(50) COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'midtrans_snap',
  `status` enum('pending','verifying','paid','failed','expired','cancelled') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'pending',
  `proof_url` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `midtrans_transaction_id` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `midtrans_status` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `raw_payload` longtext COLLATE utf8mb4_general_ci,
  `paid_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `invoice_number` (`invoice_number`),
  UNIQUE KEY `order_id` (`order_id`),
  KEY `project_id_status` (`project_id`,`status`),
  KEY `user_id_created_at` (`user_id`,`created_at`),
  KEY `paid_at` (`paid_at`),
  CONSTRAINT `payments_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `payments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payments`
--

LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `progress_updates`
--

DROP TABLE IF EXISTS `progress_updates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `progress_updates` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `project_id` int unsigned DEFAULT NULL,
  `nama_klien` varchar(150) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `assignment_id` int unsigned DEFAULT NULL,
  `progress_percentage` decimal(5,2) NOT NULL COMMENT '0.00 to 100.00',
  `workers_count` int DEFAULT '1',
  `notes` text COLLATE utf8mb4_general_ci COMMENT 'Laporan harian / catatan progres',
  `photos` json DEFAULT NULL COMMENT 'Array: [{photo_url, timestamp, latitude, longitude}, ...]',
  `materials` json DEFAULT NULL,
  `status` enum('Pending','Disetujui') COLLATE utf8mb4_general_ci DEFAULT 'Pending',
  `approved_at` datetime DEFAULT NULL,
  `created_by` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_progress_project_id` (`project_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `progress_updates`
--

LOCK TABLES `progress_updates` WRITE;
/*!40000 ALTER TABLE `progress_updates` DISABLE KEYS */;
/*!40000 ALTER TABLE `progress_updates` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_status_logs`
--

DROP TABLE IF EXISTS `project_status_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `project_status_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `project_id` int unsigned NOT NULL,
  `old_status` varchar(80) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `new_status` varchar(80) COLLATE utf8mb4_general_ci NOT NULL,
  `notes` text COLLATE utf8mb4_general_ci,
  `changed_by` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `project_id` (`project_id`),
  CONSTRAINT `project_status_logs_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_status_logs`
--

LOCK TABLES `project_status_logs` WRITE;
/*!40000 ALTER TABLE `project_status_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `project_status_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_tools`
--

DROP TABLE IF EXISTS `project_tools`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `project_tools` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `project_id` int unsigned NOT NULL,
  `inventory_id` int unsigned NOT NULL,
  `qty` int NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `project_tools_inventory_id_foreign` (`inventory_id`),
  KEY `project_tools_project_id_foreign` (`project_id`),
  CONSTRAINT `project_tools_inventory_id_foreign` FOREIGN KEY (`inventory_id`) REFERENCES `inventory` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `project_tools_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_tools`
--

LOCK TABLES `project_tools` WRITE;
/*!40000 ALTER TABLE `project_tools` DISABLE KEYS */;
/*!40000 ALTER TABLE `project_tools` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `projects`
--

DROP TABLE IF EXISTS `projects`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `projects` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `nama_klien` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_general_ci,
  `telepon` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `klien_email` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `progress` decimal(5,2) DEFAULT '0.00',
  `timeline` json DEFAULT NULL,
  `status` varchar(50) COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Survey',
  `is_archived` tinyint(1) DEFAULT '0',
  `bukti_pembayaran` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `rabItems` json DEFAULT NULL,
  `survey` json DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_projects_klien_email` (`klien_email`),
  KEY `idx_projects_status` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `projects`
--

LOCK TABLES `projects` WRITE;
/*!40000 ALTER TABLE `projects` DISABLE KEYS */;
INSERT INTO `projects` VALUES (1,'Bpk. H. Syarif Abdullah (Demo)','Jl. Ahmad Yani II, Sungai Raya, Kab. Kubu Raya, Kalimantan Barat','081256001122','syarif.ptk@example.com',50.00,'{\"lahan\": \"2026-11-28\", \"desain\": \"2026-11-26\", \"survei\": \"2026-11-24\"}','Sedang Dikerjakan',0,NULL,'[{\"qty\": 20, \"nama\": \"Rumput Gajah Mini\", \"harga\": 30000, \"satuan\": \"m2\", \"kategori\": \"Tanaman & Rumput\", \"detail_qty\": \"Halaman Depan\", \"keterangan\": \"\", \"sub_kategori\": \"Hijau, Tebal, Siap Tanam\"}, {\"qty\": 1, \"nama\": \"Kamboja Fosil\", \"harga\": 1800000, \"satuan\": \"pohon\", \"kategori\": \"Tanaman & Rumput\", \"detail_qty\": \"Focal Point Sudut\", \"keterangan\": \"\", \"sub_kategori\": \"Tinggi 2-3m\"}, {\"qty\": 6, \"nama\": \"Batu Alam Andesit\", \"harga\": 165000, \"satuan\": \"m2\", \"kategori\": \"Material (Hardscape)\", \"detail_qty\": \"Dinding Kolam\", \"keterangan\": \"\", \"sub_kategori\": \"Kolam Koi Minimalis\"}, {\"qty\": 4, \"nama\": \"Jasa Pembuatan Kolam\", \"harga\": 650000, \"satuan\": \"m2\", \"kategori\": \"Jasa & Operasional\", \"detail_qty\": \"2x2m\", \"keterangan\": \"\", \"sub_kategori\": \"Kolam Koi Minimalis\"}, {\"qty\": 20, \"nama\": \"Jasa Pembuatan Taman\", \"harga\": 75000, \"satuan\": \"m2\", \"kategori\": \"Jasa & Operasional\", \"detail_qty\": \"Full Area\", \"keterangan\": \"\", \"sub_kategori\": \"Penataan Landscape\"}]','{\"l\": 4, \"p\": 5, \"desain_2d_status\": \"approved\"}','2026-11-29 11:33:13','2026-11-29 11:33:13'),(2,'Manajemen Kopi Khatulistiwa (Demo)','Jl. Gajah Mada, Kec. Pontianak Selatan, Kota Pontianak','085256005566','kopikhatulistiwa.ptk@example.com',0.00,'[]','Menunggu Survei',0,NULL,'[{\"qty\": 6, \"nama\": \"Karpet Geotextile Vertical Garden\", \"harga\": 185000, \"satuan\": \"m2\", \"kategori\": \"Material (Hardscape)\", \"detail_qty\": \"Dinding Utama 3x2m\", \"keterangan\": \"\", \"sub_kategori\": \"Dinding Indoor Cafe\"}, {\"qty\": 6, \"nama\": \"Modul Frame Vertical Garden\", \"harga\": 220000, \"satuan\": \"m2\", \"kategori\": \"Material (Hardscape)\", \"detail_qty\": \"3x2m\", \"keterangan\": \"\", \"sub_kategori\": \"Rangka Besi\"}, {\"qty\": 36, \"nama\": \"Philodendron\", \"harga\": 30000, \"satuan\": \"pot\", \"kategori\": \"Tanaman & Rumput\", \"detail_qty\": \"6 pot/m2\", \"keterangan\": \"\", \"sub_kategori\": \"Tanaman Vertical Garden\"}, {\"qty\": 6, \"nama\": \"Jasa Instalasi Vertical Garden\", \"harga\": 250000, \"satuan\": \"m2\", \"kategori\": \"Jasa & Operasional\", \"detail_qty\": \"\", \"keterangan\": \"\", \"sub_kategori\": \"Pemasangan Lengkap\"}]','{\"l\": 2, \"p\": 3, \"desain_2d_status\": \"pending\"}','2026-11-29 11:33:13','2026-11-29 11:33:13');
/*!40000 ALTER TABLE `projects` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `promos`
--

DROP TABLE IF EXISTS `promos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `promos` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(150) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `image_url` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `content` text COLLATE utf8mb4_general_ci,
  `cta_label` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `cta_url` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sort_order` (`sort_order`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `promos`
--

LOCK TABLES `promos` WRITE;
/*!40000 ALTER TABLE `promos` DISABLE KEYS */;
INSERT INTO `promos` VALUES (1,'MITRA RIZKI – Tukang Taman Pontianak','https://images.unsplash.com/photo-1558904541-efa843a96f0f?q=80&w=1000&auto=format&fit=crop','Solusi Lengkap Pembuatan Taman, Vertical Garden, Kolam Variasi, Dekorasi Panggung & Rental Tanaman di Pontianak.','Percayakan keindahan ruang hijau rumah, kantor, dan acara Anda kepada MITRA RIZKI – TUKANG TAMAN PONTIANAK. Melayani survei lokasi, konsultasi desain, pembuatan taman kering/landscape, kolam koi & relief, hingga penjualan tanaman hias dan bibit buah unggul.','Konsultasi via WhatsApp','https://wa.me/62895618164691',1,'2026-11-29 11:33:13','2026-11-29 11:33:13'),(2,'Spesialis Vertical Garden & Kolam Variasi Pontianak','https://images.unsplash.com/photo-1507484467459-0c84bc222237?q=80&w=1000&auto=format&fit=crop','Hadirkan dinding hijau estetik dan kolam ikan koi menenangkan di hunian maupun tempat usaha Anda.','Layanan pengerjaan Vertical Garden (Tanaman Hidup & Sintetis) serta pembuatan kolam berbagai variasi lengkap dengan sistem filtrasi air jernih oleh tenaga ahli berpengalaman di Kota Pontianak dan sekitarnya.','Hubungi Mitra Rizki','https://wa.me/62895618164691',2,'2026-11-29 11:33:13','2026-11-29 11:33:13');
/*!40000 ALTER TABLE `promos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `spk_criteria`
--

DROP TABLE IF EXISTS `spk_criteria`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `spk_criteria` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `type` enum('benefit','cost') COLLATE utf8mb4_general_ci NOT NULL,
  `weight` float NOT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `spk_criteria`
--

LOCK TABLES `spk_criteria` WRITE;
/*!40000 ALTER TABLE `spk_criteria` DISABLE KEYS */;
INSERT INTO `spk_criteria` VALUES (1,'C1 - Intensitas Cahaya','benefit',25,NULL),(2,'C2 - Intensitas Perawatan','cost',30,NULL),(3,'C3 - Anggaran Maksimal (Filter Kelayakan)','cost',0,NULL),(4,'C4 - Kapasitas Luas Pengerjaan (Skala 1-5 dari Luas m²)','benefit',20,NULL),(5,'C5 - Fungsi Utama Taman','benefit',25,NULL);
/*!40000 ALTER TABLE `spk_criteria` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `spk_dataset`
--

DROP TABLE IF EXISTS `spk_dataset`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `spk_dataset` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `lokasi` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `cahaya` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `perawatan` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `luas_lahan` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `anggaran` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `fungsi` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `result_id` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `spk_dataset_result_id_foreign` (`result_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `spk_dataset`
--

LOCK TABLES `spk_dataset` WRITE;
/*!40000 ALTER TABLE `spk_dataset` DISABLE KEYS */;
/*!40000 ALTER TABLE `spk_dataset` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `spk_nodes`
--

DROP TABLE IF EXISTS `spk_nodes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `spk_nodes` (
  `id` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `question` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `is_root` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `spk_nodes`
--

LOCK TABLES `spk_nodes` WRITE;
/*!40000 ALTER TABLE `spk_nodes` DISABLE KEYS */;
INSERT INTO `spk_nodes` VALUES ('n1','Apa fungsi utama dari taman yang Anda inginkan?',1,'2026-11-29 12:03:08','2026-11-29 12:03:08'),('n2','Bagaimana preferensi anggaran (budget) Anda untuk taman ini?',0,'2026-11-29 12:03:08','2026-11-29 12:03:08'),('n3','Di mana lokasi lahan Anda?',0,'2026-11-29 12:03:08','2026-11-29 12:03:08'),('n4','Bagaimana perkiraan ukuran lahan yang akan dijadikan taman?',0,'2026-11-29 12:03:08','2026-11-29 12:03:08'),('n5','Bagaimana intensitas cahaya matahari di lahan tersebut?',0,'2026-11-29 12:03:08','2026-11-29 12:03:08'),('n6','Di mana lokasi lahan Anda?',0,'2026-11-29 12:03:08','2026-11-29 12:03:08'),('n7','Bagaimana preferensi anggaran (budget) Anda untuk taman ini?',0,'2026-11-29 12:03:08','2026-11-29 12:03:08'),('n8','Seberapa sering Anda dapat menyiram/merawat taman?',0,'2026-11-29 12:03:08','2026-11-29 12:03:08'),('n9','Bagaimana intensitas cahaya matahari di lahan tersebut?',0,'2026-11-29 12:03:08','2026-11-29 12:03:08');
/*!40000 ALTER TABLE `spk_nodes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `spk_options`
--

DROP TABLE IF EXISTS `spk_options`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `spk_options` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `node_id` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `text` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `next_node` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`id`),
  KEY `spk_options_node_id_foreign` (`node_id`),
  CONSTRAINT `spk_options_node_id_foreign` FOREIGN KEY (`node_id`) REFERENCES `spk_nodes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `spk_options`
--

LOCK TABLES `spk_options` WRITE;
/*!40000 ALTER TABLE `spk_options` DISABLE KEYS */;
INSERT INTO `spk_options` VALUES (1,'n3','Indoor','result_a'),(2,'n3','Outdoor','result_c'),(3,'n2','Ekonomis','n3'),(4,'n4','Sedang','result_c'),(5,'n4','Sempit','result_e'),(6,'n2','Menengah','n4'),(7,'n2','Premium','result_e'),(8,'n1','Estetika Visual','n2'),(9,'n6','Indoor','result_b'),(10,'n7','Menengah','result_b'),(11,'n7','Premium','result_f'),(12,'n6','Outdoor','n7'),(13,'n5','Teduh','n6'),(14,'n8','Jarang','result_c'),(15,'n8','Sering','result_f'),(16,'n5','Panas','n8'),(17,'n1','Area Bersantai Keluarga','n5'),(18,'n9','Teduh','result_b'),(19,'n9','Panas','result_d'),(20,'n1','Area Bermain','n9');
/*!40000 ALTER TABLE `spk_options` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `spk_saw_results`
--

DROP TABLE IF EXISTS `spk_saw_results`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `spk_saw_results` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `theme_id` bigint unsigned NOT NULL,
  `input_area` decimal(8,2) DEFAULT NULL,
  `input_budget` decimal(15,2) DEFAULT NULL,
  `input_c1` tinyint unsigned DEFAULT NULL,
  `input_c2` tinyint unsigned DEFAULT NULL,
  `input_c5` varchar(10) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c4_dynamic_score` tinyint unsigned DEFAULT NULL,
  `estimated_rab_min` decimal(15,2) DEFAULT NULL,
  `estimated_rab_max` decimal(15,2) DEFAULT NULL,
  `is_budget_eligible` tinyint(1) NOT NULL DEFAULT '1',
  `preference_score` decimal(8,4) NOT NULL,
  `ranking` int unsigned NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `theme_id` (`theme_id`),
  CONSTRAINT `spk_saw_results_theme_id_foreign` FOREIGN KEY (`theme_id`) REFERENCES `spk_themes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `spk_saw_results`
--

LOCK TABLES `spk_saw_results` WRITE;
/*!40000 ALTER TABLE `spk_saw_results` DISABLE KEYS */;
INSERT INTO `spk_saw_results` VALUES (1,1,20.00,15000000.00,5,3,'F1',3,7800000.00,12000000.00,1,0.9600,1,'2026-12-16 05:11:10','2026-12-16 05:11:10'),(2,7,20.00,15000000.00,5,3,'F1',3,7000000.00,10800000.00,1,0.9600,2,'2026-12-16 05:11:10','2026-12-16 05:11:10'),(3,6,20.00,15000000.00,5,3,'F1',3,8800000.00,13400000.00,1,0.7600,3,'2026-12-16 05:11:10','2026-12-16 05:11:10'),(4,3,20.00,15000000.00,5,3,'F1',3,7400000.00,11400000.00,1,0.7400,4,'2026-12-16 05:11:10','2026-12-16 05:11:10'),(5,2,20.00,15000000.00,5,3,'F1',3,8600000.00,13200000.00,1,0.5900,5,'2026-12-16 05:11:10','2026-12-16 05:11:10'),(6,1,20.00,15000000.00,5,3,'F1',3,7800000.00,12000000.00,1,0.9600,1,'2026-12-16 05:51:58','2026-12-16 05:51:58'),(7,7,20.00,15000000.00,5,3,'F1',3,7000000.00,10800000.00,1,0.9600,2,'2026-12-16 05:51:58','2026-12-16 05:51:58'),(8,6,20.00,15000000.00,5,3,'F1',3,8800000.00,13400000.00,1,0.7600,3,'2026-12-16 05:51:58','2026-12-16 05:51:58'),(9,3,20.00,15000000.00,5,3,'F1',3,7400000.00,11400000.00,1,0.7400,4,'2026-12-16 05:51:58','2026-12-16 05:51:58'),(10,2,20.00,15000000.00,5,3,'F1',3,8600000.00,13200000.00,1,0.5900,5,'2026-12-16 05:51:58','2026-12-16 05:51:58'),(11,1,20.00,15000000.00,5,3,'F1',3,7800000.00,12000000.00,1,0.9600,1,'2026-12-16 06:09:22','2026-12-16 06:09:22'),(12,7,20.00,15000000.00,5,3,'F1',3,7000000.00,10800000.00,1,0.9600,2,'2026-12-16 06:09:22','2026-12-16 06:09:22'),(13,6,20.00,15000000.00,5,3,'F1',3,8800000.00,13400000.00,1,0.7600,3,'2026-12-16 06:09:22','2026-12-16 06:09:22'),(14,3,20.00,15000000.00,5,3,'F1',3,7400000.00,11400000.00,1,0.7400,4,'2026-12-16 06:09:22','2026-12-16 06:09:22'),(15,2,20.00,15000000.00,5,3,'F1',3,8600000.00,13200000.00,1,0.5900,5,'2026-12-16 06:09:22','2026-12-16 06:09:22');
/*!40000 ALTER TABLE `spk_saw_results` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `spk_themes`
--

DROP TABLE IF EXISTS `spk_themes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `spk_themes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `theme_code` varchar(10) COLLATE utf8mb4_general_ci NOT NULL,
  `theme_name` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `primary_function` varchar(10) COLLATE utf8mb4_general_ci NOT NULL,
  `orientation` enum('horizontal','vertikal') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'horizontal',
  `design_character` text COLLATE utf8mb4_general_ci,
  `description` text COLLATE utf8mb4_general_ci NOT NULL,
  `lighting_requirement` varchar(150) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `suitability_reason` text COLLATE utf8mb4_general_ci,
  `hardscape_drainage` text COLLATE utf8mb4_general_ci,
  `maintenance_schedule` text COLLATE utf8mb4_general_ci,
  `maintenance_effort` varchar(120) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `key_advantage` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `key_limitation` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `min_area` decimal(8,2) NOT NULL,
  `max_area` decimal(8,2) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `theme_code` (`theme_code`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `spk_themes`
--

LOCK TABLES `spk_themes` WRITE;
/*!40000 ALTER TABLE `spk_themes` DISABLE KEYS */;
INSERT INTO `spk_themes` VALUES (1,'T01','Tropical Color Garden','F1','horizontal','Taman tropis penuh warna, berlapis, dan memiliki komposisi tanaman berbunga.','Taman tropis penuh warna dengan tanaman berbunga.','Matahari langsung 5-8 jam/hari','Memanfaatkan intensitas cahaya Pontianak untuk menghasilkan warna bunga dan dedaunan yang kuat. Pada tanah gambut, tanaman ditanam pada bedengan yang ditinggikan dengan media tanam terkontrol. Bougainvillea membutuhkan drainase baik dan tidak cocok dengan akar yang terus-menerus tergenang.','- Jalur pijakan menggunakan paving block berpori atau concrete paver bertekstur.\n- Batu koral sebagai aksen dan penutup permukaan terbatas.\n- Pembatas bedengan menggunakan beton pracetak atau batu alam yang tidak mudah lapuk.\n- Saluran drainase perimeter dengan kemiringan sekitar 1-2%.\n- Lapisan dasar planter berupa agregat dan geotekstil separator jika dibutuhkan.\n- Hindari permukaan licin dan kayu tanpa perlindungan antijamur.','[{\"kegiatan\":\"Penyiraman\",\"frekuensi\":\"3-4 kali\\/minggu, disesuaikan hujan\"},{\"kegiatan\":\"Pemupukan\",\"frekuensi\":\"1 kali\\/bulan\"},{\"kegiatan\":\"Pemangkasan\",\"frekuensi\":\"2 kali\\/bulan\"},{\"kegiatan\":\"Pembersihan bunga dan daun\",\"frekuensi\":\"1-2 kali\\/minggu\"},{\"kegiatan\":\"Pemeriksaan hama\",\"frekuensi\":\"1 kali\\/minggu\"}]','2-3 jam/minggu per 10 m2','Estetika dan warna bunga','Membutuhkan pemangkasan berkala',20.00,35.00,'2026-12-04 14:45:00','2026-12-16 05:06:36'),(2,'T02','Tropical Shade Retreat','F2','horizontal','Taman rindang dengan lapisan vegetasi, tanaman daun lebar, dan suasana sejuk.','Taman rindang dengan tanaman tropis berdaun lebar.','Teduh hingga cahaya tidak langsung','Sesuai untuk area rumah yang panas karena paparan matahari tetapi memiliki naungan bangunan atau pohon. Kelembapan tinggi mendukung pertumbuhan tanaman tropis berdaun dengan jarak tanam yang menjaga sirkulasi udara. Pada tanah gambut, planter atau raised bed menjaga kondisi perakaran.','- Bangku beton finishing kasar atau batu alam bertekstur.\n- Planter beton ringan atau pot fiberglass.\n- Jalur stepping stone dengan nat terbuka.\n- Mulsa organik untuk mempertahankan kelembapan.\n- Drainase bawah planter dan saluran pembuangan terpisah.\n- Hindari kolam tertutup yang tidak memiliki sirkulasi.','[{\"kegiatan\":\"Penyiraman\",\"frekuensi\":\"3-5 kali\\/minggu, berdasarkan kelembapan media\"},{\"kegiatan\":\"Pemupukan\",\"frekuensi\":\"1 kali\\/6 minggu\"},{\"kegiatan\":\"Pemangkasan daun\",\"frekuensi\":\"2 kali\\/bulan\"},{\"kegiatan\":\"Pembersihan daun\",\"frekuensi\":\"1 kali\\/minggu\"},{\"kegiatan\":\"Pemeriksaan jamur\",\"frekuensi\":\"1 kali\\/minggu\"}]','1-2 jam/minggu per 10 m2','Perawatan relatif ringan','Tidak cocok untuk area matahari penuh',10.00,20.00,'2026-12-04 14:45:00','2026-12-16 05:06:36'),(3,'T03','Edible Tropical Garden','F3','horizontal','Taman produktif untuk tanaman pangan, bumbu dapur, dan tanaman konsumsi.','Taman produktif untuk tanaman pangan dan bumbu dapur.','5-7 jam matahari langsung','Memberikan hasil konsumsi sekaligus meningkatkan efisiensi pemanfaatan lahan rumah. Pada tanah gambut, tanaman sayuran ditanam menggunakan raised bed atau planter dengan pemeriksaan pH karena beberapa tanaman pangan kurang optimal pada tanah sangat asam.','- Raised bed setinggi 30-50 cm sebagai titik awal desain.\n- Material raised bed: beton pracetak, bata diplester, atau kayu tahan cuaca.\n- Jalur inspeksi menggunakan paving bertekstur.\n- Instalasi penyiraman tetes sederhana.\n- Saluran drainase di sisi bedengan.\n- Tempat kompos tertutup untuk mengurangi gangguan hama.','[{\"kegiatan\":\"Penyiraman\",\"frekuensi\":\"4-6 kali\\/minggu, disesuaikan hujan\"},{\"kegiatan\":\"Pemupukan organik\",\"frekuensi\":\"2 kali\\/bulan\"},{\"kegiatan\":\"Pemangkasan\",\"frekuensi\":\"1 kali\\/minggu\"},{\"kegiatan\":\"Pengendalian hama\",\"frekuensi\":\"1-2 kali\\/minggu\"},{\"kegiatan\":\"Panen\",\"frekuensi\":\"Sesuai siklus tanaman\"}]','3-4 jam/minggu per 10 m2','Menghasilkan tanaman konsumsi','Membutuhkan pemantauan hama lebih intensif',15.00,25.00,'2026-12-04 14:45:00','2026-12-16 05:06:36'),(4,'T04','Tropical Water Garden','F4','horizontal','Taman air dengan kolam dangkal, tanaman air, dan elemen suara air.','Taman air dengan kolam dan tanaman akuatik.','4-6 jam matahari','Elemen air memperkuat karakter taman tropis dan memanfaatkan kondisi lingkungan lembap, namun memerlukan pengelolaan air ketat. Pada tanah gambut, kolam wajib menggunakan konstruksi kedap air tersendiri.','- Kolam menggunakan beton bertulang dengan waterproofing atau liner EPDM.\n- Pompa air dengan sistem filtrasi mekanis dan biologis.\n- Overflow kolam menuju saluran pembuangan.\n- Bak kontrol dan akses pembersihan filter.\n- Batu alam bertekstur antiselip.\n- Jalur inspeksi dengan kemiringan ke saluran.\n- Hindari genangan terbuka tanpa sirkulasi dan pengendalian jentik.','[{\"kegiatan\":\"Penyiraman tanaman tepi\",\"frekuensi\":\"2-3 kali\\/minggu sesuai cuaca\"},{\"kegiatan\":\"Pemeriksaan pompa\",\"frekuensi\":\"2-3 kali\\/minggu\"},{\"kegiatan\":\"Pembersihan filter\",\"frekuensi\":\"1 kali\\/minggu\"},{\"kegiatan\":\"Pemupukan tanaman\",\"frekuensi\":\"1 kali\\/bulan\"},{\"kegiatan\":\"Pemangkasan tanaman air\",\"frekuensi\":\"2 kali\\/bulan\"},{\"kegiatan\":\"Pembersihan kolam\",\"frekuensi\":\"1 kali\\/bulan\"}]','4-6 jam/minggu per 10 m2','Relaksasi dan elemen air','Biaya pembangunan dan perawatan tinggi',20.00,35.00,'2026-12-04 14:45:00','2026-12-16 05:06:36'),(5,'T05','Tropical Vertical Garden','F5','vertikal','Taman vertikal untuk mengoptimalkan ruang dinding dan lahan terbatas.','Taman vertikal untuk optimalisasi ruang dinding.','Teduh hingga semi-teduh','Cocok untuk rumah dengan keterbatasan lahan horizontal menggunakan modul planter vertikal. Di Pontianak, dinding yang terkena hujan memerlukan waterproofing dan saluran pembuangan air agar air tidak merembes ke dinding bangunan.','- Modul vertical planter berbahan HDPE atau fiberglass.\n- Rangka aluminium antikorosi atau baja galvanis dengan perlindungan tambahan.\n- Geomembran waterproofing pada bidang dinding.\n- Sistem irigasi tetes dengan timer.\n- Talang penampung air bawah.\n- Pipa pembuangan dengan akses pembersihan.\n- Pemeriksaan beban struktur dinding sebelum pemasangan.','[{\"kegiatan\":\"Penyiraman\",\"frekuensi\":\"4-6 kali\\/minggu atau otomatis\"},{\"kegiatan\":\"Pemupukan cair\",\"frekuensi\":\"1 kali\\/2 minggu\"},{\"kegiatan\":\"Pemangkasan\",\"frekuensi\":\"2 kali\\/bulan\"},{\"kegiatan\":\"Pemeriksaan irigasi\",\"frekuensi\":\"1 kali\\/minggu\"},{\"kegiatan\":\"Pemeriksaan akar dan modul\",\"frekuensi\":\"1 kali\\/bulan\"}]','2-3 jam/minggu per 10 m2 bidang tanam','Efisiensi ruang horizontal','Membutuhkan instalasi dan pemantauan irigasi',5.00,10.00,'2026-12-04 14:45:00','2026-12-16 05:06:36'),(6,'T06','Tropical Peatland Adaptive Garden','F1','horizontal','Taman tropis adaptif yang memanfaatkan tanaman toleran kelembapan dan media tanam terangkat.','Taman tropis adaptif terhadap karakter tanah gambut dan kelembapan tinggi.','Semi-terbuka hingga matahari penuh','Dirancang dengan pendekatan adaptasi terhadap karakter lahan gambut menggunakan bedengan, tanaman toleran kelembapan, serta drainase terkendali agar tidak mengeringkan gambut secara berlebihan (mencegah subsidensi dan risiko kebakaran).','- Raised bed dengan ketinggian sekitar 30-50 cm sesuai kondisi tapak.\n- Boardwalk dari material komposit atau beton bertekstur.\n- Drainase dangkal dengan pengendalian elevasi.\n- Bak kontrol muka air.\n- Geotekstil separator untuk memisahkan agregat dan tanah.\n- Penggunaan material lokal yang tahan lembap.\n- Hindari penggalian dalam dan pembuatan saluran yang menyebabkan pengeringan gambut.','[{\"kegiatan\":\"Penyiraman\",\"frekuensi\":\"2-3 kali\\/minggu sesuai hujan dan media\"},{\"kegiatan\":\"Pemupukan\",\"frekuensi\":\"1 kali\\/2 bulan\"},{\"kegiatan\":\"Pemangkasan\",\"frekuensi\":\"1 kali\\/bulan\"},{\"kegiatan\":\"Pemeriksaan drainase\",\"frekuensi\":\"1 kali\\/minggu\"},{\"kegiatan\":\"Pemeriksaan media dan pH\",\"frekuensi\":\"1 kali\\/3 bulan\"}]','1-2 jam/minggu per 10 m2','Adaptif terhadap karakter tanah gambut','Perlu pengendalian muka air dan media',35.00,NULL,'2026-12-04 14:45:00','2026-12-16 05:06:36'),(7,'T07','Tropical Pollinator Garden','F1','horizontal','Taman bunga tropis yang menarik kupu-kupu dan serangga penyerbuk.','Taman bunga tropis yang mendukung serangga penyerbuk.','Matahari penuh hingga semi-terbuka','Menggabungkan nilai estetika dan fungsi ekologis sebagai sumber nektar bagi serangga penyerbuk dengan spesies noninvasif dan tidak beracun. Pada tanah gambut, bedengan dan media tanam terkontrol digunakan untuk spesies yang sensitif terhadap keasaman ekstrem.','- Jalur taman menggunakan paving berpori.\n- Batu koral sebagai elemen dekoratif.\n- Area tanah terbuka untuk tanaman bunga.\n- Tempat minum serangga dengan kedalaman dangkal dan batu pijakan.\n- Hindari pestisida spektrum luas.\n- Drainase bedengan diarahkan ke saluran resapan yang sesuai kondisi tanah.','[{\"kegiatan\":\"Penyiraman\",\"frekuensi\":\"3-4 kali\\/minggu\"},{\"kegiatan\":\"Pemupukan\",\"frekuensi\":\"1 kali\\/bulan\"},{\"kegiatan\":\"Pemangkasan bunga\",\"frekuensi\":\"1 kali\\/minggu\"},{\"kegiatan\":\"Pengendalian gulma\",\"frekuensi\":\"1 kali\\/minggu\"},{\"kegiatan\":\"Pemeriksaan hama\",\"frekuensi\":\"1 kali\\/minggu\"}]','2-3 jam/minggu per 10 m2','Estetika dan mendukung penyerbuk','Membutuhkan pemangkasan bunga dan pengendalian gulma',20.00,35.00,'2026-12-04 14:45:00','2026-12-16 05:06:36');
/*!40000 ALTER TABLE `spk_themes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `testimonials`
--

DROP TABLE IF EXISTS `testimonials`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `testimonials` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(150) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `ig_url` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `thumbnail_url` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `testimonials`
--

LOCK TABLES `testimonials` WRITE;
/*!40000 ALTER TABLE `testimonials` DISABLE KEYS */;
INSERT INTO `testimonials` VALUES (1,'Pembuatan Taman & Kolam Koi – Pontianak Selatan (Demo)','https://www.instagram.com/p/C8aMvHCkrXN/','https://images.unsplash.com/photo-1519331379826-f10be5486c6f?q=80&w=600&auto=format&fit=crop','2026-11-29 11:33:13','2026-11-29 11:33:13'),(2,'Vertical Garden Cafe – Pontianak Kota (Demo)','https://www.instagram.com/p/C6dYwEGasN2/','https://images.unsplash.com/photo-1507484467459-0c84bc222237?q=80&w=600&auto=format&fit=crop','2026-11-29 11:33:13','2026-11-29 11:33:13'),(3,'Dekorasi Panggung & Rental Tanaman – Kubu Raya (Demo)','https://www.instagram.com/p/C7cZwDFbsM1/','https://images.unsplash.com/photo-1519741497674-611481863552?q=80&w=600&auto=format&fit=crop','2026-11-29 11:33:13','2026-11-29 11:33:13'),(4,'Taman Kering Minimalis – Pontianak Tenggara (Demo)','https://www.instagram.com/p/C9bXyCDasL9/','https://images.unsplash.com/photo-1585320806297-9794b3e4eeae?q=80&w=600&auto=format&fit=crop','2026-11-29 11:33:13','2026-11-29 11:33:13');
/*!40000 ALTER TABLE `testimonials` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `theme_costs`
--

DROP TABLE IF EXISTS `theme_costs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `theme_costs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `theme_id` bigint unsigned NOT NULL,
  `soil_cost_min` decimal(12,2) NOT NULL,
  `soil_cost_max` decimal(12,2) NOT NULL,
  `plant_cost_min` decimal(12,2) NOT NULL,
  `plant_cost_max` decimal(12,2) NOT NULL,
  `hardscape_cost_min` decimal(12,2) NOT NULL,
  `hardscape_cost_max` decimal(12,2) NOT NULL,
  `labor_cost_min` decimal(12,2) NOT NULL,
  `labor_cost_max` decimal(12,2) NOT NULL,
  `total_cost_min` decimal(12,2) NOT NULL,
  `total_cost_max` decimal(12,2) NOT NULL,
  `price_source` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `price_updated_at` date DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `theme_id` (`theme_id`),
  CONSTRAINT `theme_costs_theme_id_foreign` FOREIGN KEY (`theme_id`) REFERENCES `spk_themes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `theme_costs`
--

LOCK TABLES `theme_costs` WRITE;
/*!40000 ALTER TABLE `theme_costs` DISABLE KEYS */;
INSERT INTO `theme_costs` VALUES (1,1,100000.00,150000.00,100000.00,160000.00,120000.00,180000.00,70000.00,110000.00,390000.00,600000.00,'Perwali Pontianak Nomor 27 Tahun 2025 & Estimasi Perencanaan Awal Siram Tumbuh (Mitra Rizki)','2026-05-18','2026-12-04 14:45:00','2026-12-16 05:06:36'),(2,2,120000.00,180000.00,140000.00,220000.00,100000.00,160000.00,70000.00,100000.00,430000.00,660000.00,'Perwali Pontianak Nomor 27 Tahun 2025 & Estimasi Perencanaan Awal Siram Tumbuh (Mitra Rizki)','2026-05-18','2026-12-04 14:45:00','2026-12-16 05:06:36'),(3,3,130000.00,190000.00,60000.00,110000.00,110000.00,170000.00,70000.00,100000.00,370000.00,570000.00,'Perwali Pontianak Nomor 27 Tahun 2025 & Estimasi Perencanaan Awal Siram Tumbuh (Mitra Rizki)','2026-05-18','2026-12-04 14:45:00','2026-12-16 05:06:36'),(4,4,100000.00,160000.00,90000.00,150000.00,300000.00,500000.00,120000.00,180000.00,610000.00,990000.00,'Perwali Pontianak Nomor 27 Tahun 2025 & Estimasi Perencanaan Awal Siram Tumbuh (Mitra Rizki)','2026-05-18','2026-12-04 14:45:00','2026-12-16 05:06:36'),(5,5,150000.00,220000.00,120000.00,200000.00,250000.00,400000.00,100000.00,150000.00,620000.00,970000.00,'Perwali Pontianak Nomor 27 Tahun 2025 & Estimasi Perencanaan Awal Siram Tumbuh (Mitra Rizki)','2026-05-18','2026-12-04 14:45:00','2026-12-16 05:06:36'),(6,6,140000.00,200000.00,80000.00,130000.00,140000.00,220000.00,80000.00,120000.00,440000.00,670000.00,'Perwali Pontianak Nomor 27 Tahun 2025 & Estimasi Perencanaan Awal Siram Tumbuh (Mitra Rizki)','2026-05-18','2026-12-04 14:45:00','2026-12-16 05:06:36'),(7,7,90000.00,140000.00,90000.00,150000.00,100000.00,150000.00,70000.00,100000.00,350000.00,540000.00,'Perwali Pontianak Nomor 27 Tahun 2025 & Estimasi Perencanaan Awal Siram Tumbuh (Mitra Rizki)','2026-05-18','2026-12-04 14:45:00','2026-12-16 05:06:36');
/*!40000 ALTER TABLE `theme_costs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `theme_plants`
--

DROP TABLE IF EXISTS `theme_plants`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `theme_plants` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `theme_id` bigint unsigned NOT NULL,
  `local_name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `scientific_name` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `photo_url` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `light_need` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `water_need` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `maintenance_level` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `estimated_price` decimal(12,2) DEFAULT NULL,
  `growth_character` varchar(150) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `pontianak_suitability` text COLLATE utf8mb4_general_ci,
  `planting_treatment` text COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `theme_id` (`theme_id`),
  CONSTRAINT `theme_plants_theme_id_foreign` FOREIGN KEY (`theme_id`) REFERENCES `spk_themes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=127 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `theme_plants`
--

LOCK TABLES `theme_plants` WRITE;
/*!40000 ALTER TABLE `theme_plants` DISABLE KEYS */;
INSERT INTO `theme_plants` VALUES (85,1,'Bunga kertas','Bougainvillea glabra',NULL,'Tanaman semak merambat berbunga cerah (magenta, oranye, putih) yang menjadi aksen warna utama taman tropis.','Matahari penuh (6-8 jam/hari)','Rendah - sedang (hindari akar tergenang)','Sedang',45000.00,'Semak berkayu merambat, tumbuh cepat hingga 2-4 m jika tidak dipangkas','Sangat tahan panas khatulistiwa Pontianak; wajib tanam di raised bed/pot berdrainase baik pada lahan gambut.','Panas tinggi, toleransi hujan baik jika drainase baik. Hindari akar tergenang.','2026-12-16 05:06:36','2026-12-16 06:08:34'),(86,1,'Bunga soka','Ixora coccinea',NULL,'Tanaman perdu tropis dengan gugusan bunga merah/oranye/kuning yang mekar sepanjang tahun.','Matahari penuh - semi-terbuka (5-7 jam/hari)','Sedang (3-4x/minggu)','Ringan',20000.00,'Perdu rimbun kompak 0,5-1,5 m, cocok sebagai border dan pagar rendah','Sangat adaptif di Pontianak karena menyukai media sedikit asam dan kelembapan tinggi.','Panas dan hujan tropis. Gunakan media subur, gembur, sedikit asam.','2026-12-16 05:06:36','2026-12-16 06:08:34'),(87,1,'Helikonia','Heliconia psittacorum',NULL,'Pisang-pisangan hias berbunga tropis eksotis berwarna kuning-merah yang memberi lapisan vertikal.','Matahari penuh - semi-teduh (4-6 jam/hari)','Sedang - tinggi (media tetap lembap)','Sedang',25000.00,'Rumpun tegak setinggi 1-1,8 m, berkembang via rimpang','Cocok dengan curah hujan tinggi Pontianak; gunakan pembatas bedengan agar rumpun rapi.','Menyukai panas hingga semi-teduh, membutuhkan air cukup. Tanam di raised bed.','2026-12-16 05:06:36','2026-12-16 06:08:34'),(88,1,'Bunga kana','Canna indica',NULL,'Tanaman berbunga besar dengan daun lebar tropis yang tahan panas sekaligus curah hujan tinggi.','Matahari penuh (5-8 jam/hari)','Sedang - tinggi','Ringan',18000.00,'Rumpun berumbi setinggi 0,8-1,5 m, cepat berbunga','Toleran hujan tropis dan kelembapan lahan gambut selama akar mendapat aerasi cukup.','Tahan panas dan hujan, tetapi perlu drainase akar yang baik.','2026-12-16 05:06:36','2026-12-16 06:08:34'),(89,1,'Bunga pukul delapan','Turnera subulata',NULL,'Tanaman groundcover berbunga putih-kuning yang mekar pagi hingga siang dan menarik serangga penyerbuk.','Matahari penuh (5-8 jam/hari)','Rendah - sedang','Ringan',12000.00,'Semak rendah penutup tanah 30-50 cm, cepat menutup area','Sangat kuat terhadap terik matahari Pontianak dan tumbuh baik di media berpasir/kompos.','Menyukai matahari penuh, cukup adaptif pada kondisi tropis.','2026-12-16 05:06:36','2026-12-16 06:08:34'),(90,1,'Adam hawa','Tradescantia spathacea',NULL,'Tanaman pembatas rendah dengan daun dua warna hijau-ungu yang rapi tanpa perlu sering dipangkas.','Matahari penuh - semi-teduh','Rendah - sedang','Ringan',10000.00,'Roset rumpun rendah 25-40 cm, sangat rapat sebagai border','Sangat tangguh di iklim panas-lembap Pontianak dan tahan fluktuasi hujan.','Tahan panas dan relatif mudah dirawat, gunakan sebagai pembatas rendah.','2026-12-16 05:06:36','2026-12-16 06:08:34'),(91,2,'Sri rezeki','Aglaonema commutatum',NULL,'Tanaman hias daun tropis berpola perak-hijau yang elegan untuk area teduh dan teras.','Teduh / cahaya tidak langsung','Sedang (siram saat permukaan media mulai kering)','Ringan',40000.00,'Rumpun kompak 30-60 cm, pertumbuhan stabil','Kelembapan 84-87% di Pontianak ideal bagi Aglaonema; gunakan media porous sekam bakar.','Menyukai teduh, hindari matahari langsung. Media porous.','2026-12-16 05:06:36','2026-12-16 06:08:34'),(92,2,'Keladi hias','Caladium bicolor',NULL,'Keladi hias berdaun bentuk hati dengan corak merah, putih, dan hijau yang memperkaya tekstur teduh.','Semi-teduh / cahaya tersaring','Sedang - tinggi (lembap stabil)','Ringan',25000.00,'Tanaman berumbi setinggi 35-60 cm','Tumbuh subur alami di iklim lembap Kalimantan Barat dan adaptif pada bedengan gambut.','Cocok semi-teduh, perlu kelembapan stabil.','2026-12-16 05:06:36','2026-12-16 06:08:34'),(93,2,'Philodendron','Philodendron hederaceum',NULL,'Tanaman daun berbentuk hati yang fleksibel sebagai penutup tanah teduh maupun tanaman rambat dinding.','Teduh - semi-teduh','Sedang (hindari genangan)','Ringan',25000.00,'Menjuntai / merambat cepat, daun mengilap','Sangat menyukai udara hangat dan lembap Pontianak; aman di planter atau modul vertikal.','Toleran cahaya rendah, hindari media tergenang.','2026-12-16 05:06:36','2026-12-16 06:08:34'),(94,2,'Pakis boston','Nephrolepis exaltata',NULL,'Pakis hias rimbun berdaun menjuntai lembut yang memberikan efek sejuk instan pada taman.','Teduh - cahaya tidak langsung','Sedang - tinggi (suka lembap)','Ringan',22000.00,'Rumpun pelepah melengkung 40-70 cm, cepat rimbun','Sangat cocok dengan kelembapan tinggi Pontianak; jaga sirkulasi udara agar bebas jamur.','Menyukai kelembapan dan teduh, perlu drainase baik.','2026-12-16 05:06:36','2026-12-16 06:08:34'),(95,2,'Lili perdamaian','Spathiphyllum wallisii',NULL,'Lili perdamaian berdaun hijau gelap dengan bunga putih bersih yang tahan naungan.','Teduh - cahaya rendah','Sedang - tinggi','Ringan',30000.00,'Rumpun tegak 35-60 cm, berbunga berkala','Ideal untuk area teduh di bawah kanopi rumah Pontianak dengan media kaya kompos.','Cocok teduh, membutuhkan air cukup.','2026-12-16 05:06:36','2026-12-16 06:08:34'),(96,2,'Calathea','Goeppertia makoyana',NULL,'Calathea bercorak daun artistik seperti bulu merak sebagai fokus estetika taman teduh.','Teduh / cahaya tidak langsung','Sedang (air bersih, media lembap merata)','Sedang',45000.00,'Rumpun daun lebar 35-55 cm','Kelembapan udara tinggi Pontianak mencegah pinggir daun kering; lindungi dari terik langsung.','Menyukai cahaya tidak langsung, sensitif terhadap kekeringan dan panas langsung.','2026-12-16 05:06:36','2026-12-16 06:08:34'),(97,3,'Cabai rawit','Capsicum frutescens',NULL,'Tanaman cabai rawit produktif untuk kebutuhan bumbu dapur segar langsung dari halaman rumah.','Matahari langsung (5-7 jam/hari)','Sedang (teratur, tidak tergenang)','Sedang - intensif',15000.00,'Perdu 50-90 cm, mulai panen 75-90 hari','Wajib ditanam di raised bed dengan dolomit/kompos agar pH tanah gambut tidak terlalu asam.','Membutuhkan matahari, hindari akar tergenang. Raised bed dianjurkan.','2026-12-16 05:06:36','2026-12-16 06:08:34'),(98,3,'Serai','Cymbopogon citratus',NULL,'Serai dapur beraroma segar sekaligus berfungsi sebagai tanaman pembatas pengusir nyamuk alami.','Matahari penuh (5-8 jam/hari)','Sedang','Ringan',12000.00,'Rumpun berdaun panjang 70-120 cm, mudah diperbanyak','Sangat tahan panas dan hujan lebat Pontianak, tumbuh kuat di raised bed.','Tahan panas dan hujan, cocok sebagai tanaman pembatas.','2026-12-16 05:06:36','2026-12-16 06:08:34'),(99,3,'Pandan wangi','Pandanus amaryllifolius',NULL,'Pandan wangi kuliner dengan daun hijau segar yang rapi untuk sudut taman produktif.','Semi-teduh - matahari pagi','Sedang - tinggi','Ringan',15000.00,'Rumpun 40-80 cm, beranakan aktif','Sangat cocok dengan iklim lembap dan karakter tanah lembap khas Pontianak.','Cocok semi-teduh hingga matahari, menyukai media lembap tetapi tidak tergenang.','2026-12-16 05:06:36','2026-12-16 06:08:34'),(100,3,'Kunyit','Curcuma longa',NULL,'Tanaman rimpang kunyit dengan daun hijau tropis lebar sekaligus menghasilkan bumbu dan herbal.','Matahari penuh - semi-teduh','Sedang (drainase baik)','Ringan',12000.00,'Rumpun rimpang 60-100 cm, panen 8-10 bulan','Sangat adaptif pada iklim khatulistiwa Pontianak di media gembur kaya kompos.','Cocok iklim tropis, memerlukan media gembur dan drainase baik.','2026-12-16 05:06:36','2026-12-16 06:08:34'),(101,3,'Jahe','Zingiber officinale',NULL,'Tanaman jahe produktif dengan batang tegak ramping yang mudah ditanam di bedengan terangkat.','Semi-teduh - matahari pagi','Sedang (cegah busuk rimpang)','Sedang',15000.00,'Rumpun tegak 50-90 cm','Tumbuh optimal di raised bed Pontianak dengan tambahan sekam bakar untuk drainase.','Menyukai kelembapan dan naungan parsial, sensitif terhadap busuk rimpang.','2026-12-16 05:06:36','2026-12-16 06:08:34'),(102,3,'Kangkung','Ipomoea aquatica',NULL,'Sayuran daun kangkung cepat panen (25-30 hari) untuk produksi pangan harian keluarga.','Matahari penuh (5-7 jam/hari)','Tinggi (media basah/lembap)','Sedang',8000.00,'Semak menjalar cepat 25-40 cm','Sangat menyukai iklim hangat-basah Pontianak; cocok untuk bedengan sayur organik.','Cepat tumbuh, cocok kondisi basah, tetapi tetap perlu pengelolaan air dan media bersih.','2026-12-16 05:06:36','2026-12-16 06:08:34'),(103,4,'Teratai','Nymphaea spp.',NULL,'Teratai air berbunga indah yang mengapung di permukaan kolam dan membantu meneduhkan air.','Matahari langsung (4-6 jam/hari)','Akuatik penuh (dalam pot di kolam)','Sedang',55000.00,'Daun mengapung 30-60 cm, berbunga sepanjang tahun','Suhu hangat Pontianak merangsang pembungaan teratai; tanam di pot tanah liat dalam kolam kedap air.','Menyukai matahari, ditanam dalam wadah khusus di kolam.','2026-12-16 05:06:36','2026-12-16 06:08:34'),(104,4,'Papirus','Cyperus papyrus',NULL,'Tanaman tepi kolam bertangkai tinggi dengan tajuk memayung yang memberi siluet dramatis.','Matahari penuh - semi-terbuka','Tinggi / semi-akuatik','Sedang',35000.00,'Rumpun tegak 1-1,8 m, perlu pot pembatas akar','Tumbuh sangat subur di iklim basah Pontianak dan membantu filtrasi biologis kolam.','Cocok kondisi basah, membutuhkan wadah pembatas akar.','2026-12-16 05:06:36','2026-12-16 06:08:34'),(105,4,'Iris kuning','Iris pseudacorus',NULL,'Iris air berbunga kuning cerah untuk aksen tepi kolam dan zona basah terkontrol.','Matahari penuh - semi-teduh','Tinggi / tepi air','Sedang',30000.00,'Rumpun berdaun pedang 60-90 cm','Wajib ditanam dalam pot/wadah tertutup agar rimpang tidak menyebar invasif ke saluran alami.','Tahan basah, tetapi perlu pengendalian karena berpotensi invasif. Gunakan alternatif iris lokal noninvasif jika tersedia.','2026-12-16 05:06:36','2026-12-16 06:08:34'),(106,4,'Kana air','Thalia geniculata',NULL,'Kana air berdaun lebar tinggi yang memberi kesan resort tropis di sekitar kolam.','Matahari penuh (4-6 jam/hari)','Tinggi / akuatik dangkal','Sedang',40000.00,'Rumpun tegak besar 1,2-2 m','Ideal untuk iklim panas-lembap Pontianak pada zona dangkal kolam kedap air.','Cocok tanah basah, memerlukan ruang tumbuh.','2026-12-16 05:06:36','2026-12-16 06:08:34'),(107,4,'Kala lili','Zantedeschia aethiopica',NULL,'Kala lili berbunga corong putih elegan untuk transisi tepi kolam yang teduh parsial.','Semi-teduh (3-5 jam matahari pagi)','Sedang - tinggi (lembap tidak busuk)','Sedang',50000.00,'Rumpun 50-80 cm berdaun mengilap','Tempatkan di sisi kolam yang mendapat teduhan sore agar tidak layu oleh panas Pontianak.','Cocok kondisi lembap dan teduh parsial, perlu drainase media.','2026-12-16 05:06:36','2026-12-16 06:08:34'),(108,4,'Bambu air','Equisetum hyemale',NULL,'Bambu air berbatang vertikal minimalis beruas rapi untuk garis arsitektural tepi kolam.','Matahari penuh - semi-teduh','Tinggi / media basah','Ringan',20000.00,'Batang tegak lurus 60-120 cm','Sangat tahan hujan dan lembap Pontianak; tanam di bak/pot untuk mengontrol rimpang.','Cocok media lembap, ditanam dalam pot untuk mengendalikan rimpang.','2026-12-16 05:06:36','2026-12-16 06:08:34'),(109,5,'Sirih gading','Epipremnum aureum',NULL,'Sirih gading tangguh berdaun hijau-kuning yang cepat menutup modul dinding vertikal.','Teduh - semi-teduh','Sedang','Ringan',18000.00,'Menjuntai / merambat cepat, daya adaptasi sangat tinggi','Tanaman andalan vertical garden Pontianak karena tahan kelembapan tinggi dan hujan.','Tahan panas tidak langsung, hujan, dan teduh.','2026-12-16 05:06:36','2026-12-16 06:08:34'),(110,5,'Philodendron hati','Philodendron hederaceum',NULL,'Tanaman daun berbentuk hati yang fleksibel sebagai penutup tanah teduh maupun tanaman rambat dinding.','Teduh - semi-teduh','Sedang (hindari genangan)','Ringan',25000.00,'Menjuntai / merambat cepat, daun mengilap','Sangat menyukai udara hangat dan lembap Pontianak; aman di planter atau modul vertikal.','Cocok semi-teduh, gunakan media porous.','2026-12-16 05:06:36','2026-12-16 06:08:34'),(111,5,'Lili paris','Chlorophytum comosum',NULL,'Lili paris berdaun pita hijau-putih yang ringan dan memberi kontras cerah pada dinding hijau.','Teduh - semi-terbuka','Sedang','Ringan',12000.00,'Rumpun menjuntai 20-35 cm dengan stolon anakan','Sangat ringan untuk beban modul dinding dan cepat pulih di iklim tropis Pontianak.','Toleran berbagai kondisi cahaya, hindari akar tergenang.','2026-12-16 05:06:36','2026-12-16 06:08:34'),(112,5,'Pakis boston','Nephrolepis exaltata',NULL,'Pakis hias rimbun berdaun menjuntai lembut yang memberikan efek sejuk instan pada taman.','Teduh - cahaya tidak langsung','Sedang - tinggi (suka lembap)','Ringan',22000.00,'Rumpun pelepah melengkung 40-70 cm, cepat rimbun','Sangat cocok dengan kelembapan tinggi Pontianak; jaga sirkulasi udara agar bebas jamur.','Menyukai kelembapan tinggi, perlu sirkulasi udara.','2026-12-16 05:06:36','2026-12-16 06:08:34'),(113,5,'Dischidia','Dischidia ruscifolia',NULL,'Tanaman epifit menjuntai berdaun mini yang rapi untuk aksen tekstur vertical garden.','Teduh - cahaya tidak langsung','Rendah - sedang (media sangat porous)','Ringan',30000.00,'Menjuntai halus 30-60 cm, bobot sangat ringan','Menyukai kelembapan udara Pontianak; pastikan modul memiliki drainase cepat.','Cocok semi-teduh, hindari penyiraman berlebihan.','2026-12-16 05:06:36','2026-12-16 06:08:34'),(114,5,'Paku tanduk rusa','Platycerium bifurcatum',NULL,'Paku tanduk rusa epifit yang menjadi focal point artistik pada taman vertikal.','Teduh - cahaya tersaring','Sedang (semprot/siram media tempel)','Sedang',65000.00,'Epifit membentuk mahkota daun 40-80 cm','Sangat sesuai dengan iklim khatulistiwa lembap Kalimantan Barat jika sirkulasi udara lancar.','Cocok ditempel pada papan/media khusus, perlu aliran udara.','2026-12-16 05:06:36','2026-12-16 06:08:34'),(115,6,'Keladi hias','Caladium bicolor',NULL,'Keladi hias berdaun bentuk hati dengan corak merah, putih, dan hijau yang memperkaya tekstur teduh.','Semi-teduh / cahaya tersaring','Sedang - tinggi (lembap stabil)','Ringan',25000.00,'Tanaman berumbi setinggi 35-60 cm','Tumbuh subur alami di iklim lembap Kalimantan Barat dan adaptif pada bedengan gambut.','Menyukai kelembapan, cocok semi-teduh.','2026-12-16 05:06:36','2026-12-16 06:08:34'),(116,6,'Pakis sarang burung','Asplenium nidus',NULL,'Pakis sarang burung asli hutan tropis berdaun roset lebar mengilap untuk taman gambut adaptif.','Teduh - semi-teduh','Sedang - tinggi (lembap)','Ringan',35000.00,'Roset melingkar 45-90 cm','Spesies asli iklim basah Kalimantan; sangat tahan kelembapan tinggi dan tanah asam organik.','Cocok kelembapan tinggi dan teduh, hindari genangan pada pangkal.','2026-12-16 05:06:36','2026-12-16 06:08:34'),(117,6,'Pandan hias','Pandanus spp.',NULL,'Pandan hias arsitektural bertajuk tegas yang sangat toleran terhadap lahan lembap.','Semi-terbuka - matahari penuh','Sedang - tinggi','Ringan',35000.00,'Perdu / pohon rendah 0,8-2 m','Sangat adaptif di karakter tanah gambut basah dan hujan sepanjang tahun Pontianak.','Pilih spesies sesuai ruang, toleran kondisi tropis lembap.','2026-12-16 05:06:36','2026-12-16 06:08:34'),(118,6,'Soka','Ixora coccinea',NULL,'Tanaman perdu tropis dengan gugusan bunga merah/oranye/kuning yang mekar sepanjang tahun.','Matahari penuh - semi-terbuka (5-7 jam/hari)','Sedang (3-4x/minggu)','Ringan',20000.00,'Perdu rimbun kompak 0,5-1,5 m, cocok sebagai border dan pagar rendah','Sangat adaptif di Pontianak karena menyukai media sedikit asam dan kelembapan tinggi.','Cocok untuk bedengan dengan media subur dan drainase baik.','2026-12-16 05:06:36','2026-12-16 06:08:34'),(119,6,'Melati air','Echinodorus palaefolius',NULL,'Melati air berbunga putih kecil dengan daun lebar yang tahan tanah sangat lembap hingga basah.','Matahari penuh - semi-terbuka','Tinggi (zona basah/tepi drainase)','Ringan',22000.00,'Rumpun tegak 50-90 cm','Cocok pada zona resapan dan cekungan lembap lahan gambut Pontianak.','Cocok area basah dan tepi kolam, gunakan zona tanam terkontrol.','2026-12-16 05:06:36','2026-12-16 06:08:34'),(120,6,'Bunga kana','Canna indica',NULL,'Tanaman berbunga besar dengan daun lebar tropis yang tahan panas sekaligus curah hujan tinggi.','Matahari penuh (5-8 jam/hari)','Sedang - tinggi','Ringan',18000.00,'Rumpun berumbi setinggi 0,8-1,5 m, cepat berbunga','Toleran hujan tropis dan kelembapan lahan gambut selama akar mendapat aerasi cukup.','Toleran hujan dan kelembapan, tetapi akar tetap memerlukan aerasi.','2026-12-16 05:06:36','2026-12-16 06:08:34'),(121,7,'Bunga pentas','Pentas lanceolata',NULL,'Bunga pentas berbentuk bintang bergerombol yang merupakan sumber nektar favorit kupu-kupu.','Matahari penuh (5-7 jam/hari)','Sedang','Sedang',18000.00,'Perdu berbunga 40-70 cm, rajin mekar','Tumbuh optimal di bawah sinar matahari Pontianak pada bedengan berdrainase baik.','Menyukai matahari, berbunga baik pada media berdrainase baik.','2026-12-16 05:06:36','2026-12-16 06:08:34'),(122,7,'Bunga zinnia','Zinnia elegans',NULL,'Bunga kertas zinnia berwarna cerah (merah, kuning, pink) penarik kupu-kupu dan lebah lokal.','Matahari penuh (6-8 jam/hari)','Sedang (siram di pangkal, bukan daun)','Sedang',15000.00,'Tanaman semusim tegak 40-75 cm, cepat berbunga','Berikan jarak tanam longgar agar daun cepat kering setelah hujan Pontianak.','Tahan panas, sensitif terhadap kelembapan berlebih pada daun.','2026-12-16 05:06:36','2026-12-16 06:08:34'),(123,7,'Bunga soka','Ixora coccinea',NULL,'Tanaman perdu tropis dengan gugusan bunga merah/oranye/kuning yang mekar sepanjang tahun.','Matahari penuh - semi-terbuka (5-7 jam/hari)','Sedang (3-4x/minggu)','Ringan',20000.00,'Perdu rimbun kompak 0,5-1,5 m, cocok sebagai border dan pagar rendah','Sangat adaptif di Pontianak karena menyukai media sedikit asam dan kelembapan tinggi.','Adaptif terhadap iklim tropis, media sedikit asam.','2026-12-16 05:06:36','2026-12-16 06:08:34'),(124,7,'Bunga salvia','Salvia splendens',NULL,'Bunga salvia bertangkai merah menyala yang kaya nektar dan memperkaya gradasi warna taman.','Matahari penuh - semi-teduh','Sedang (hindari genangan akar)','Sedang',18000.00,'Semak berbunga 35-60 cm','Cocok pada raised bed bermedia gembur dan pH seimbang di halaman Pontianak.','Cocok matahari hingga semi-teduh, hindari akar tergenang.','2026-12-16 05:06:36','2026-12-16 06:08:34'),(125,7,'Bunga pukul delapan','Turnera subulata',NULL,'Tanaman groundcover berbunga putih-kuning yang mekar pagi hingga siang dan menarik serangga penyerbuk.','Matahari penuh (5-8 jam/hari)','Rendah - sedang','Ringan',12000.00,'Semak rendah penutup tanah 30-50 cm, cepat menutup area','Sangat kuat terhadap terik matahari Pontianak dan tumbuh baik di media berpasir/kompos.','Menyukai matahari, relatif mudah tumbuh.','2026-12-16 05:06:36','2026-12-16 06:08:34'),(126,7,'Kenikir','Cosmos caudatus',NULL,'Kenikir berbunga merah muda-ungu yang sekaligus menarik penyerbuk dan daunnya dapat dikonsumsi.','Matahari penuh (5-8 jam/hari)','Sedang','Ringan',12000.00,'Perdu tegak 60-120 cm, mudah tumbuh dari biji','Sangat adaptif di iklim tropis Pontianak dan tumbuh subur di media kompos.','Cocok matahari, dapat digunakan sebagai tanaman berbunga dan pangan.','2026-12-16 05:06:36','2026-12-16 06:08:34');
/*!40000 ALTER TABLE `theme_plants` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `theme_profiles`
--

DROP TABLE IF EXISTS `theme_profiles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `theme_profiles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `theme_id` bigint unsigned NOT NULL,
  `c1_score` tinyint unsigned NOT NULL,
  `c2_score` tinyint unsigned NOT NULL,
  `c4_reference` tinyint unsigned NOT NULL,
  `c5_function` varchar(10) COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `theme_id` (`theme_id`),
  CONSTRAINT `theme_profiles_theme_id_foreign` FOREIGN KEY (`theme_id`) REFERENCES `spk_themes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `theme_profiles`
--

LOCK TABLES `theme_profiles` WRITE;
/*!40000 ALTER TABLE `theme_profiles` DISABLE KEYS */;
INSERT INTO `theme_profiles` VALUES (1,1,5,3,4,'F1','2026-12-04 14:45:00','2026-12-16 05:06:36'),(2,2,2,2,3,'F2','2026-12-04 14:45:00','2026-12-16 05:06:36'),(3,3,5,4,3,'F3','2026-12-04 14:45:00','2026-12-16 05:06:36'),(4,4,4,5,4,'F4','2026-12-04 14:45:00','2026-12-16 05:06:36'),(5,5,2,3,2,'F5','2026-12-04 14:45:00','2026-12-16 05:06:36'),(6,6,3,2,5,'F1','2026-12-04 14:45:00','2026-12-16 05:06:36'),(7,7,5,3,4,'F1','2026-12-04 14:45:00','2026-12-16 05:06:36');
/*!40000 ALTER TABLE `theme_profiles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `phone` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_general_ci,
  `avatar` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `role` enum('worker','supervisor','admin','client') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'client',
  `position` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `status` enum('active','inactive') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'active',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Admin Mitra Rizki','admin@mitrarizki.com','0895618164691','Jl. Parit Demang, Parit Tokaya, Kec. Pontianak Selatan, Kota Pontianak, Kalimantan Barat 78115',NULL,'admin','Pemilik & Administrator','$2y$10$mw2qolLvIazcVbDJnbXkHOQcWVKzGtsebQZv5R0JZH7ij8tosMrDe','active','2026-11-29 11:33:11','2026-11-29 11:33:11'),(2,'Owner Mitra Rizki','admin@siramtumbuh.com','0895618164691','Jl. Parit Demang, Parit Tokaya, Pontianak Selatan',NULL,'admin','Administrator','$2y$10$9LosZCAMIMUNzyP44.dp5.kjjL6SXY9phZN/zsBlJfdnAiNjW7exu','active','2026-11-29 11:33:11','2026-11-29 11:33:11'),(3,'Hendra Saputra','hendra.mandor@mitrarizki.com','081256789011','Jl. Purnama, Pontianak Selatan',NULL,'worker','Mandor Lapangan & Spesialis Kolam','$2y$10$mv2SQRl3NA0tCCvSyHs7EuDqRzLeZuU9huBuuFnaSoZsFiY6QX.VK','active','2026-11-29 11:33:11','2026-11-29 11:33:11'),(4,'Rizky Pratama','rizky.taman@mitrarizki.com','081345678922','Jl. Tanjung Raya II, Pontianak Timur',NULL,'worker','Spesialis Vertical Garden & Landscape','$2y$10$8vZ9CfzyhXDps3Sytj9OqOqUkSxVmqc5/8FlRGnrDmKx4OdIUuhdy','active','2026-11-29 11:33:11','2026-11-29 11:33:11'),(5,'Dedi Kurniawan','dedi.rawat@mitrarizki.com','085245678933','Jl. Sungai Raya Dalam, Kubu Raya',NULL,'worker','Tim Perawatan & Rental Tanaman','$2y$10$YTMPkAPmMwHCJzJ7jsukMeCpQOuIh/ullayMnWmgt.j7ryW8zeJHe','active','2026-11-29 11:33:11','2026-11-29 11:33:11'),(6,'Bpk. H. Syarif Abdullah (Demo)','syarif.ptk@example.com','081256001122','Jl. Ahmad Yani II, Sungai Raya, Kab. Kubu Raya, Kalimantan Barat',NULL,'client',NULL,'$2y$10$9N/o1URDVX66mBLnabOlN.yaoh00n7xNlsAQR61aoshFTjyndFFJ.','active','2026-11-29 11:33:11','2026-11-29 11:33:11'),(7,'Ibu Drg. Ratna Sari (Demo)','ratna.pontianak@example.com','081356003344','Jl. Sultan Abdurrahman, Kec. Pontianak Kota, Kota Pontianak',NULL,'client',NULL,'$2y$10$/pydm4MASE6lbdPgSDGEs.WyHBD9Rr0ZmaZ.Y2cTN6PmS3jv5b.Em','active','2026-11-29 11:33:11','2026-11-29 11:33:11'),(8,'Manajemen Kopi Khatulistiwa (Demo)','kopikhatulistiwa.ptk@example.com','085256005566','Jl. Gajah Mada, Kec. Pontianak Selatan, Kota Pontianak',NULL,'client',NULL,'$2y$10$UZlWWqwbOGKxVh6EOqCrv.ewoZySXr9NOx6CwJUnTw7Gt7cUse5sq','active','2026-11-29 11:33:11','2026-11-29 11:33:11');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wishlists`
--

DROP TABLE IF EXISTS `wishlists`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wishlists` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `theme_id` bigint unsigned NOT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id_theme_id` (`user_id`,`theme_id`),
  KEY `wishlists_theme_id_foreign` (`theme_id`),
  CONSTRAINT `wishlists_theme_id_foreign` FOREIGN KEY (`theme_id`) REFERENCES `spk_themes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `wishlists_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wishlists`
--

LOCK TABLES `wishlists` WRITE;
/*!40000 ALTER TABLE `wishlists` DISABLE KEYS */;
/*!40000 ALTER TABLE `wishlists` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'siram_tumbuh'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-17 16:55:28
