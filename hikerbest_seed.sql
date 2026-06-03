-- ============================================================
--  HikerBest — Tabel Tambahan (Jalankan setelah hikerbest_database.sql)
-- ============================================================

USE hikerbest_db;

-- ────────────────────────────────────────────────────────────
-- 1. Tabel Session CodeIgniter 3 (wajib jika sess_driver = database)
-- ────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS ci_sessions (
  id            varchar(128)      NOT NULL,
  ip_address    varchar(45)       NOT NULL,
  timestamp     int(10) unsigned  NOT NULL DEFAULT 0,
  data          blob              NOT NULL,
  PRIMARY KEY (id, ip_address),
  KEY ci_sessions_timestamp (timestamp)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- ────────────────────────────────────────────────────────────
-- 2. Contoh INSERT data cuaca awal (opsional untuk testing)
-- ────────────────────────────────────────────────────────────
INSERT INTO cuaca (id_gunung, suhu, kondisi, kelembaban, kecepatan_angin, tanggal) VALUES
(1, 18.5, 'cerah',    72, 12, CURDATE()),
(1, 16.0, 'berawan',  80, 18, DATE_SUB(CURDATE(), INTERVAL 1 DAY)),
(1, 14.2, 'hujan',    92, 25, DATE_SUB(CURDATE(), INTERVAL 2 DAY)),
(2, 12.0, 'cerah',    65, 10, CURDATE()),
(2, 11.5, 'berkabut', 88, 8,  DATE_SUB(CURDATE(), INTERVAL 1 DAY)),
(3, 20.0, 'cerah',    60, 15, CURDATE()),
(3, 19.5, 'cerah',    62, 14, DATE_SUB(CURDATE(), INTERVAL 1 DAY)),
(4, 17.0, 'berawan',  75, 20, CURDATE()),
(5, 13.5, 'cerah',    68, 11, CURDATE()),
(6, 22.5, 'cerah',    58, 8,  CURDATE());


-- ────────────────────────────────────────────────────────────
-- 3. Contoh INSERT booking awal (opsional untuk testing)
-- ────────────────────────────────────────────────────────────
INSERT INTO booking (kode_booking, id_user, id_gunung, tanggal_pendakian, jumlah_pendaki, nama_kontak, no_telp_darurat, status) VALUES
('HB-DEMO001', 2, 1, DATE_ADD(CURDATE(), INTERVAL 7  DAY), 2, 'Siti Ibu', '081234567890', 'dikonfirmasi'),
('HB-DEMO002', 2, 3, DATE_ADD(CURDATE(), INTERVAL 14 DAY), 4, 'Ahmad Ayah', '081234567891', 'pending'),
('HB-DEMO003', 2, 4, DATE_SUB(CURDATE(), INTERVAL 30 DAY), 2, 'Dewi Kakak', '081234567892', 'selesai');


-- ────────────────────────────────────────────────────────────
-- 4. Riwayat & sertifikat dari booking selesai
-- ────────────────────────────────────────────────────────────
INSERT INTO riwayat_pendakian (id_user, id_gunung, id_booking, tanggal_mulai, tanggal_selesai, status) VALUES
(2, 4, 3, DATE_SUB(CURDATE(), INTERVAL 30 DAY), DATE_SUB(CURDATE(), INTERVAL 29 DAY), 'selesai');

INSERT INTO sertifikat (no_sertifikat, id_user, id_gunung, id_riwayat, tanggal_selesai) VALUES
('CERT-HB-DEMO00001', 2, 4, 1, DATE_SUB(CURDATE(), INTERVAL 29 DAY));


-- ────────────────────────────────────────────────────────────
-- 5. Contoh ulasan
-- ────────────────────────────────────────────────────────────
INSERT INTO ulasan (id_user, id_gunung, rating, komentar, status) VALUES
(2, 1, 5, 'Gunung Gede luar biasa! Padang edelweis sangat indah, jalur cukup jelas dan terawat. Pemandangan dari puncak tidak mengecewakan.', 'tampil'),
(2, 3, 4, 'Papandayan cocok untuk pendaki pemula. Kawah sulfur dan hutan matinya unik sekali. Wajib dicoba!', 'tampil'),
(2, 4, 4, 'Cikuray jalurnya terjal tapi sepadan dengan pemandangannya. Sunrise dari puncak sangat memukau.', 'tampil');


-- ────────────────────────────────────────────────────────────
-- 6. Update rating gunung berdasarkan ulasan
-- ────────────────────────────────────────────────────────────
UPDATE gunung g
SET rating = (
  SELECT ROUND(AVG(u.rating), 1)
  FROM ulasan u
  WHERE u.id_gunung = g.id_gunung
  AND u.status = 'tampil'
)
WHERE EXISTS (
  SELECT 1 FROM ulasan u2
  WHERE u2.id_gunung = g.id_gunung
);
