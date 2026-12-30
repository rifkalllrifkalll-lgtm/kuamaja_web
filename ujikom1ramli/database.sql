-- Database Schema for School Website
CREATE DATABASE IF NOT EXISTS `db_sekolah`;
USE `db_sekolah`;

-- Table for Admin Users
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `full_name` VARCHAR(100) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table for News / Announcements
CREATE TABLE IF NOT EXISTS `news` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `content` TEXT NOT NULL,
  `image` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `author` VARCHAR(100) DEFAULT 'Admin'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table for Contact Messages
CREATE TABLE IF NOT EXISTS `messages` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `subject` VARCHAR(150) NOT NULL,
  `message` TEXT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default admin user (username: admin, password: admin123)
-- Password hash is generated using password_hash('admin123', PASSWORD_DEFAULT)
INSERT INTO `users` (`username`, `password`, `full_name`) VALUES
('admin', '$2y$10$RHWm2MaFQfEvcjtn44oKO.7scVHaIANZ6bTvZlg7MoxW4WUfwBVTa', 'Administrator Utama')
ON DUPLICATE KEY UPDATE `username`=`username`;

-- Insert some dummy news
INSERT INTO `news` (`title`, `content`, `image`, `author`) VALUES
('Penerimaan Peserta Didik Baru (PPDB) Tahun Ajaran 2024/2025', 'SMA Negeri 1 Harapan membuka pendaftaran peserta didik baru untuk tahun ajaran 2024/2025. Pendaftaran dapat dilakukan secara online melalui website resmi atau langsung datang ke sekretariat pendaftaran di sekolah. Persiapkan berkas-berkas seperti Kartu Keluarga, Akta Kelahiran, dan Rapor SMP.', 'ppdb.jpg', 'Admin'),
('Siswa SMA Negeri 1 Harapan Meraih Juara 1 Olimpiade Sains Nasional', 'Prestasi membanggakan kembali diukir oleh siswa SMA Negeri 1 Harapan dalam ajang Olimpiade Sains Nasional (OSN) tingkat provinsi. Ananda Budi Santoso berhasil meraih medali emas di bidang Fisika dan akan mewakili provinsi ke tingkat nasional.', 'prestasi.jpg', 'Admin'),
('Kegiatan Bakti Sosial dan Donor Darah OSIS', 'Dalam rangka memperingati hari jadi sekolah yang ke-25, OSIS SMA Negeri 1 Harapan menyelenggarakan kegiatan bakti sosial pembagian sembako dan donor darah yang bekerja sama dengan Palang Merah Indonesia (PMI). Kegiatan ini terbuka untuk umum.', 'baksos.jpg', 'Admin');
