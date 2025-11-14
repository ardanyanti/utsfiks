-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               5.7.33 - MySQL Community Server (GPL)
-- Server OS:                    Win64
-- HeidiSQL Version:             12.10.0.7000
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for db_simplecrud
CREATE DATABASE IF NOT EXISTS `db_travel` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */;
USE `db_travel`;

-- Dumping structure for table db_simplecrud.tb_mahasiswa
CREATE TABLE IF NOT EXISTS `tb_paket` (
  `id_paket` INT(11) NOT NULL AUTO_INCREMENT,
  `nama_paket` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` TEXT COLLATE utf8mb4_unicode_ci,
  -- Foreign Key untuk Destinasi
  `id_destinasi` INT(11) NOT NULL,
  `durasi` VARCHAR(50) COLLATE utf8mb4_unicode_ci, -- Misalnya: '3 Hari 2 Malam'
  `harga` DECIMAL(10, 2) NOT NULL,
  `fasilitas` TEXT COLLATE utf8mb4_unicode_ci,
  `jadwal` DATE, -- Tanggal mulai tour utama
  -- Foreign Key untuk Kategori
  `id_kategori` INT(11) NOT NULL,
  `kuota` INT(5) DEFAULT 0,
  PRIMARY KEY (`id_paket`),
  -- Relasi Kunci Asing (Foreign Key)
  -- Catatan: Asumsi tabel tb_destinasi dan tb_kategori sudah ada.
  CONSTRAINT `fk_tur_destinasi` 
    FOREIGN KEY (`id_destinasi`) 
    REFERENCES `tb_destinasi`(`id_destinasi`)
    ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_tur_kategori` 
    FOREIGN KEY (`id_kategori`) 
    REFERENCES `tb_kategori`(`id_kategori`)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_simplecrud.tb_mahasiswa: ~0 rows (approximately)

-- Dumping structure for table db_simplecrud.tb_prodi
CREATE TABLE IF NOT EXISTS `tb_destinasi` (
  `id_destinasi` INT(11) NOT NULL AUTO_INCREMENT,
  `nama_destinasi` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` TEXT COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id_destinasi`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_simplecrud.tb_prodi: ~9 rows (approximately)
INSERT INTO `tb_destinasi` (`id_destinasi`, `nama_destinasi`, `deskripsi`) VALUES
(1, 'Pantai Kuta', 'Pantai Kuta adalah pantai berpasir putih panjang yang terkenal di Bali bagian selatan, populer karena pemandangan matahari terbenamnya yang indah, ombak yang cocok untuk berselancar (terutama pemula), dan beragam fasilitas pariwisata seperti hotel, restoran, bar, dan toko. Lokasinya strategis, dekat dengan Bandara Internasional Ngurah Rai, dan menjadi pusat wisata internasional dengan fasilitas lengkap. '),
(2, 'Pantai Melasti', 'Pantai Melasti adalah pantai berpasir putih yang terletak di Ungasan, Bali Selatan, terkenal dengan keindahan alamnya yang memadukan tebing kapur megah dan air laut biru jernih. Destinasi ini menawarkan beragam aktivitas, mulai dari bersantai di pasir, menikmati pemandangan matahari terbenam, berfoto di spot-spot menarik, hingga menyaksikan pertunjukan Tari Kecak.'),
(3, 'Pantai Seminyak', 'Pantai Seminyak adalah destinasi populer di Bali yang terkenal dengan pasir putih, ombak yang cocok untuk berselancar, dan pemandangan matahari terbenam yang spektakuler. Pantai ini menawarkan suasana yang lebih santai dan eksklusif dibandingkan Kuta, serta dilengkapi dengan berbagai fasilitas mewah seperti restoran, kafe, beach club, butik, dan spa. '),
(4, 'Pantai Pandawa', 'Pantai Pandawa adalah pantai berpasir putih yang terletak di balik tebing kapur tinggi di Kutuh, Kuta Selatan, Bali, dan dijuluki "Pantai Rahasia" karena lokasinya yang tersembunyi. Daya tarik utamanya termasuk tebing-tebing megah dengan ukiran lima patung Pandawa dan Dewi Kunti, serta panorama laut jernih yang tenang.'),
(5, 'Pura Uluwatu', 'Pura Uluwatu adalah sebuah pura Hindu yang terletak di atas tebing curam, sekitar 70 meter di atas permukaan laut, di Desa Pecatu, Bali. Pura ini terkenal sebagai salah satu dari enam pura utama yang menjadi pilar spiritual Bali, menawarkan pemandangan laut yang menakjubkan dan lokasi terbaik untuk menyaksikan matahari terbenam.'),
(6, 'Taman Safari', 'Taman safari adalah tempat wisata edukasi dan konservasi satwa di mana pengunjung dapat melihat berbagai hewan liar dari dekat di lingkungan yang dibuat semirip mungkin dengan habitat aslinya, seringkali sambil berkendara di dalam mobil pribadi atau bus yang disediakan. Pengunjung dapat berinteraksi dengan hewan tertentu seperti memberi makan, dan seringkali ada fasilitas tambahan seperti wahana permainan dan pertunjukan. '),
(7, 'Garuda Wisnu Kencana', 'Garuda Wisnu Kencana (GWK) adalah patung monumental setinggi 121 meter yang menggambarkan Dewa Wisnu sedang menunggangi burung Garuda, yang terletak di Taman Budaya GWK di Bali. Dan juga merupakan  salah satu patung tertinggi di dunia.'),
(8, 'Waterfall', 'Air terjun di Ubud, Bali, menawarkan pengalaman alam yang indah dan menenangkan dengan beragam karakteristik; salah satu yang paling terkenal adalah Tegenungan Waterfall (juga dikenal sebagai Blangsinga Waterfall), yang memiliki aliran deras setinggi sekitar 15 meter dan dikelilingi oleh vegetasi hijau.'),
(9, 'Nusa Penida', 'Nusa Penida adalah sebuah pulau di tenggara Bali yang terkenal dengan keindahan alamnya, termasuk tebing-tebing curam, pantai-pantai eksotis, dan kehidupan bawah laut yang kaya.'),
(10, 'Nuanu City', 'Nuanu City adalah sebuah kota kreatif di Tabanan, Bali, yang memadukan seni, budaya, alam, dan gaya hidup.'),
(11, 'Kintamani', 'Kintamani adalah kecamatan di Kabupaten Bangli, Bali, yang terkenal sebagai kawasan wisata alam dataran tinggi dengan suhu sejuk. Daya tarik utamanya adalah pemandangan Gunung Batur yang masih aktif dan Danau Batur yang luas, dengan pemandangan kaldera yang menakjubkan.'),
(12, 'Pura Tanah Lot', 'Pura Tanah Lot adalah pura Hindu di Bali yang ikonik, dibangun di atas batu karang besar di tepi laut lepas pantai barat daya');

-- Dumping structure for table db_simplecrud.tb_provinsi
CREATE TABLE IF NOT EXISTS `tb_kategori` (
  `id_kategori` INT(11) NOT NULL AUTO_INCREMENT,
  `nama_kategori` VARCHAR(100) COLLATE utf8mb4_unicode_ci NOT NULL, 
  PRIMARY KEY (`id_kategori`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_simplecrud.tb_provinsi: ~6 rows (approximately)
INSERT INTO `tb_kategori` (`id_kategori`, `nama_kategori`) VALUES
	(1, 'International'),
	(2, 'Domestik'),
	(3, 'Advanture');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
