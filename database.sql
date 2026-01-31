CREATE DATABASE IF NOT EXISTS `pet_daycare`;
USE `pet_daycare`;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `detail_penitipan`;
DROP TABLE IF EXISTS `penitipan`;
DROP TABLE IF EXISTS `hewan`;
DROP TABLE IF EXISTS `users`;

SET FOREIGN_KEY_CHECKS = 1;

-- 1. Tabel Users
CREATE TABLE `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `nama` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `role` ENUM('admin', 'user') DEFAULT 'user',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Tabel Hewan
CREATE TABLE `hewan` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `nama_hewan` VARCHAR(100) NOT NULL,
    `jenis` VARCHAR(50) NOT NULL, -- Anjing, Kucing, dll
    `ras` VARCHAR(50),
    `umur` INT,
    `catatan` TEXT,
    `alergi` TEXT,
    `riwayat_vaksin` TEXT, 
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
);

-- 3. Tabel Penitipan
CREATE TABLE `penitipan` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `tanggal_masuk` DATETIME NOT NULL,
    `tanggal_keluar` DATETIME NOT NULL,
    `status` ENUM('pending', 'menitipkan', 'selesai', 'batal') DEFAULT 'pending',
    `layanan_tambahan` VARCHAR(255),
    `laporan_harian` TEXT, 
    `total_biaya` DECIMAL(10, 2) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
);

-- 4. Detail Penitipan (Many-to-Many logic if needed, or just linking pets to booking)
CREATE TABLE `detail_penitipan` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `penitipan_id` INT NOT NULL,
    `hewan_id` INT NOT NULL,
    `harga_per_hari` DECIMAL(10, 2) NOT NULL,
    `durasi` INT NOT NULL,
    FOREIGN KEY (`penitipan_id`) REFERENCES `penitipan`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`hewan_id`) REFERENCES `hewan`(`id`) ON DELETE CASCADE
);

-- DATA DUMMY ORIGINAL

INSERT INTO `users` (`id`, `nama`, `email`, `password`, `role`) VALUES
(1, 'Administrator', 'admin@pet.com', '$2y$10$X8w.HwA1.k/Bmw/g/5lPKe.uJm.5Tj7y.c/8.h/k/p.u.l.c.8.i', 'admin'), -- admin123
(2, 'Andi Pemilik', 'andi@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user'); -- password

INSERT INTO `hewan` (`id`, `user_id`, `nama_hewan`, `jenis`, `ras`, `umur`, `catatan`, `alergi`, `riwayat_vaksin`) VALUES
(1, 2, 'Bobi', 'Anjing', 'Golden Retriever', 3, 'Suka main bola', 'Tidak ada', 'Lengkap'),
(2, 2, 'Mimi', 'Kucing', 'Anggora', 2, 'Suka tidur', 'Ikan asin', 'Booster 1');

INSERT INTO `penitipan` (`id`, `user_id`, `tanggal_masuk`, `tanggal_keluar`, `status`, `layanan_tambahan`, `laporan_harian`, `total_biaya`) VALUES
(1, 2, NOW(), DATE_ADD(NOW(), INTERVAL 2 DAY), 'menitipkan', 'Grooming', '08:00 Makan Pagi\n10:00 Main Lari-larian', 150000);

INSERT INTO `detail_penitipan` (`penitipan_id`, `hewan_id`, `harga_per_hari`, `durasi`) VALUES
(1, 1, 50000, 2);
