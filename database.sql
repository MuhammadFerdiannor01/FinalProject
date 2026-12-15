-- Database UAS: aplikasi kos KOST/PENGINAPAN HARSYA BJ
-- Cara pakai: import file ini lewat phpMyAdmin (tab Import).
CREATE DATABASE IF NOT EXISTS kos_harsya CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE kos_harsya;

DROP TABLE IF EXISTS kamar;
DROP TABLE IF EXISTS users;

-- Tabel admin (password disimpan dalam bentuk hash, bukan teks biasa)
CREATE TABLE users (
  id_user INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  nama_lengkap VARCHAR(100) NOT NULL
);

-- Tabel utama yang di-CRUD
CREATE TABLE kamar (
  id_kamar INT AUTO_INCREMENT PRIMARY KEY,
  nama_kamar VARCHAR(50) NOT NULL,
  tipe VARCHAR(10) NOT NULL,
  harga INT NOT NULL,
  fasilitas TEXT,
  status VARCHAR(10) NOT NULL DEFAULT 'tersedia',
  foto VARCHAR(255) DEFAULT NULL,
  dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Akun admin awal. Username: admin | Password: admin123 (segera ganti setelah dipakai)
INSERT INTO users (username, password, nama_lengkap) VALUES
('admin', '$2y$10$BjoeQVBctV3U1IGMg5bDeu827nQ/GkKi9dxeA38JOuVxdTFyr2Axy', 'Administrator');

INSERT INTO kamar (nama_kamar, tipe, harga, fasilitas, status, foto) VALUES
('Kamar 1A', 'A', 600000, 'Kasur busa dan bantal\nKipas angin dinding\nKamar mandi dalam\nLantai keramik', 'tersedia', 'seed-1A.jpg'),
('Kamar 2A', 'A', 600000, 'Kasur busa dan bantal\nKipas angin dinding\nKamar mandi dalam\nLantai keramik', 'tersedia', 'seed-2A.jpg'),
('Kamar 3A', 'A', 600000, 'Kasur busa dan bantal\nLemari pakaian\nKipas angin dinding\nKamar mandi dalam', 'terisi', 'seed-3A.jpg'),
('Kamar 4A', 'A', 600000, 'Kasur busa dan bantal\nKipas angin dinding\nKamar mandi dalam', 'tersedia', NULL),
('Kamar 5B', 'B', 900000, 'Kasur busa dan bantal\nLemari pakaian\nKipas angin dinding\nKamar mandi dalam', 'tersedia', 'seed-5B.jpg'),
('VIP 1', 'VIP', 1300000, 'AC\nLemari geser dengan cermin\nKamar mandi dalam (kloset duduk)\nKunci pintu digital\nKasur busa dan bantal', 'tersedia', 'seed-VIP1.jpg'),
('VIP 2', 'VIP', 1300000, 'AC\nLemari geser dengan cermin\nKamar mandi dalam\nKunci pintu digital\nKasur busa dan bantal', 'terisi', 'seed-VIP2.jpg'),
('VIP 3', 'VIP', 1300000, 'AC\nLemari geser dengan cermin\nKamar mandi dalam (kloset jongkok)\nKunci pintu digital\nKasur busa dan bantal', 'tersedia', 'seed-VIP3.jpg');
