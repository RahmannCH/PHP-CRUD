-- Skema tabel datalogin untuk PHP-CRUD.
-- File ini hanya berisi struktur tabel, tanpa data pengguna.
-- Dump lama yang memuat baris data sudah dikeluarkan dari branch utama
-- pada 26 Desember 2026. Riwayat Git lama masih perlu ditinjau pemilik repo.

CREATE TABLE IF NOT EXISTS `datalogin` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(64) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `tanggal` varchar(32) NOT NULL,
  `jeniskelamin` varchar(32) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
