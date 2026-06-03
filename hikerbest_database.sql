-- ============================================================
--  HikerBest — Database MySQL Lengkap
--  CodeIgniter 3 + HMVC
--  Dibuat otomatis berdasarkan project HikerBest_Redesign
-- ============================================================

CREATE DATABASE IF NOT EXISTS hikerbest_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE hikerbest_db;

-- ============================================================
-- 1. TABEL USERS
-- ============================================================
CREATE TABLE users (
  id_user       INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama          VARCHAR(100)  NOT NULL,
  email         VARCHAR(150)  NOT NULL UNIQUE,
  password      VARCHAR(255)  NOT NULL,
  role          ENUM('admin','user') NOT NULL DEFAULT 'user',
  foto          VARCHAR(255)  DEFAULT NULL,
  no_telp       VARCHAR(20)   DEFAULT NULL,
  alamat        TEXT          DEFAULT NULL,
  created_at    TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at    TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_email (email),
  INDEX idx_role  (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- 2. TABEL GUNUNG
-- ============================================================
CREATE TABLE gunung (
  id_gunung         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama_gunung       VARCHAR(100)  NOT NULL,
  lokasi            VARCHAR(200)  NOT NULL,
  ketinggian        INT UNSIGNED  NOT NULL COMMENT 'dalam mdpl',
  tingkat_kesulitan ENUM('mudah','sedang','sulit') NOT NULL DEFAULT 'sedang',
  deskripsi         TEXT          DEFAULT NULL,
  gambar            VARCHAR(255)  DEFAULT NULL,
  kuota_per_hari    INT UNSIGNED  NOT NULL DEFAULT 50,
  jalur_pendakian   TEXT          DEFAULT NULL,
  flora_fauna       TEXT          DEFAULT NULL,
  status            ENUM('aktif','tutup') NOT NULL DEFAULT 'aktif',
  rating            DECIMAL(3,1)  DEFAULT 0.0,
  created_at        TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at        TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_tingkat (tingkat_kesulitan),
  INDEX idx_status  (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- 3. TABEL GALERI GUNUNG
-- ============================================================
CREATE TABLE galeri_gunung (
  id_galeri   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_gunung   INT UNSIGNED NOT NULL,
  judul       VARCHAR(150) DEFAULT NULL,
  gambar      VARCHAR(255) NOT NULL,
  urutan      TINYINT UNSIGNED DEFAULT 0,
  created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_gunung) REFERENCES gunung(id_gunung) ON DELETE CASCADE,
  INDEX idx_gunung (id_gunung)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- 4. TABEL BOOKING
-- ============================================================
CREATE TABLE booking (
  id_booking        INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  kode_booking      VARCHAR(20)   NOT NULL UNIQUE,
  id_user           INT UNSIGNED  NOT NULL,
  id_gunung         INT UNSIGNED  NOT NULL,
  tanggal_pendakian DATE          NOT NULL,
  jumlah_pendaki    TINYINT UNSIGNED NOT NULL DEFAULT 1,
  nama_kontak       VARCHAR(100)  NOT NULL,
  no_telp_darurat   VARCHAR(20)   DEFAULT NULL,
  catatan           TEXT          DEFAULT NULL,
  status            ENUM('pending','dikonfirmasi','ditolak','selesai','dibatalkan')
                    NOT NULL DEFAULT 'pending',
  total_biaya       DECIMAL(12,2) DEFAULT 0.00,
  bukti_pembayaran  VARCHAR(255)  DEFAULT NULL,
  created_at        TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at        TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (id_user)   REFERENCES users(id_user)   ON DELETE CASCADE,
  FOREIGN KEY (id_gunung) REFERENCES gunung(id_gunung) ON DELETE CASCADE,
  INDEX idx_user   (id_user),
  INDEX idx_gunung (id_gunung),
  INDEX idx_status (status),
  INDEX idx_tgl    (tanggal_pendakian)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- 5. TABEL RIWAYAT PENDAKIAN
-- ============================================================
CREATE TABLE riwayat_pendakian (
  id_riwayat      INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_user         INT UNSIGNED NOT NULL,
  id_gunung       INT UNSIGNED NOT NULL,
  id_booking      INT UNSIGNED DEFAULT NULL,
  tanggal_mulai   DATE         NOT NULL,
  tanggal_selesai DATE         DEFAULT NULL,
  status          ENUM('berlangsung','selesai','gagal') NOT NULL DEFAULT 'selesai',
  catatan         TEXT         DEFAULT NULL,
  created_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_user)    REFERENCES users(id_user)      ON DELETE CASCADE,
  FOREIGN KEY (id_gunung)  REFERENCES gunung(id_gunung)   ON DELETE CASCADE,
  FOREIGN KEY (id_booking) REFERENCES booking(id_booking) ON DELETE SET NULL,
  INDEX idx_user   (id_user),
  INDEX idx_gunung (id_gunung)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- 6. TABEL CUACA
-- ============================================================
CREATE TABLE cuaca (
  id_cuaca    INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_gunung   INT UNSIGNED NOT NULL,
  suhu        DECIMAL(4,1) NOT NULL COMMENT 'derajat Celsius',
  kondisi     ENUM('cerah','berawan','hujan','badai','berkabut') NOT NULL,
  kelembaban  TINYINT UNSIGNED DEFAULT NULL COMMENT 'persen',
  kecepatan_angin TINYINT UNSIGNED DEFAULT NULL COMMENT 'km/jam',
  tanggal     DATE         NOT NULL,
  created_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_gunung) REFERENCES gunung(id_gunung) ON DELETE CASCADE,
  INDEX idx_gunung (id_gunung),
  INDEX idx_tgl    (tanggal)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- 7. TABEL PERALATAN
-- ============================================================
CREATE TABLE peralatan (
  id_peralatan    INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama_peralatan  VARCHAR(150) NOT NULL,
  kategori        ENUM('pakaian','navigasi','shelter','masak','keselamatan','medis','lain') NOT NULL,
  deskripsi       TEXT         DEFAULT NULL,
  gambar          VARCHAR(255) DEFAULT NULL,
  stok            INT UNSIGNED NOT NULL DEFAULT 0,
  harga_sewa      DECIMAL(10,2) DEFAULT 0.00,
  status          ENUM('tersedia','habis') NOT NULL DEFAULT 'tersedia',
  created_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_kategori (kategori),
  INDEX idx_status   (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- 8. TABEL CHECKLIST PERALATAN
-- ============================================================
CREATE TABLE checklist_peralatan (
  id_checklist    INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_user         INT UNSIGNED NOT NULL,
  id_peralatan    INT UNSIGNED NOT NULL,
  id_booking      INT UNSIGNED DEFAULT NULL,
  sudah_disiapkan TINYINT(1)   NOT NULL DEFAULT 0,
  catatan         VARCHAR(255) DEFAULT NULL,
  created_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_user)      REFERENCES users(id_user)         ON DELETE CASCADE,
  FOREIGN KEY (id_peralatan) REFERENCES peralatan(id_peralatan) ON DELETE CASCADE,
  FOREIGN KEY (id_booking)   REFERENCES booking(id_booking)    ON DELETE SET NULL,
  UNIQUE KEY uq_user_alat_booking (id_user, id_peralatan, id_booking),
  INDEX idx_user    (id_user),
  INDEX idx_booking (id_booking)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- 9. TABEL SERTIFIKAT
-- ============================================================
CREATE TABLE sertifikat (
  id_sertifikat   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  no_sertifikat   VARCHAR(30)  NOT NULL UNIQUE,
  id_user         INT UNSIGNED NOT NULL,
  id_gunung       INT UNSIGNED NOT NULL,
  id_riwayat      INT UNSIGNED DEFAULT NULL,
  tanggal_selesai DATE         NOT NULL,
  file_sertifikat VARCHAR(255) DEFAULT NULL,
  created_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_user)    REFERENCES users(id_user)              ON DELETE CASCADE,
  FOREIGN KEY (id_gunung)  REFERENCES gunung(id_gunung)           ON DELETE CASCADE,
  FOREIGN KEY (id_riwayat) REFERENCES riwayat_pendakian(id_riwayat) ON DELETE SET NULL,
  INDEX idx_user   (id_user),
  INDEX idx_gunung (id_gunung)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- 10. TABEL ULASAN
-- ============================================================
CREATE TABLE ulasan (
  id_ulasan   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_user     INT UNSIGNED NOT NULL,
  id_gunung   INT UNSIGNED NOT NULL,
  rating      TINYINT UNSIGNED NOT NULL DEFAULT 5 COMMENT '1-5',
  komentar    TEXT         DEFAULT NULL,
  gambar      VARCHAR(255) DEFAULT NULL,
  status      ENUM('tampil','disembunyikan') NOT NULL DEFAULT 'tampil',
  created_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_user)   REFERENCES users(id_user)   ON DELETE CASCADE,
  FOREIGN KEY (id_gunung) REFERENCES gunung(id_gunung) ON DELETE CASCADE,
  INDEX idx_gunung (id_gunung),
  INDEX idx_rating (rating)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- DATA AWAL — ADMIN & CONTOH USER
-- ============================================================
INSERT INTO users (nama, email, password, role) VALUES
('Administrator', 'admin@hikerbest.id',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', -- password: password
 'admin'),
('Budi Pendaki', 'budi@hikerbest.id',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 'user');

-- ============================================================
-- DATA AWAL — GUNUNG JAWA BARAT (dari HTML asli)
-- ============================================================
INSERT INTO gunung (nama_gunung, lokasi, ketinggian, tingkat_kesulitan, deskripsi, kuota_per_hari, status) VALUES
('Gunung Gede',       'Cianjur / Sukabumi, Jawa Barat',  2958, 'sedang',
 'Gunung paling populer Jawa Barat. Kawah megah, padang edelweis, dan jalur pendakian yang sudah sangat terkelola dengan baik.',
 200, 'aktif'),
('Gunung Ciremai',    'Kuningan / Majalengka, Jawa Barat', 3078, 'sulit',
 'Puncak tertinggi Jawa Barat. Jalur panjang dan menantang namun memberikan pemandangan luar biasa.',
 100, 'aktif'),
('Gunung Papandayan', 'Garut, Jawa Barat',               2665, 'mudah',
 'Gunung berapi aktif dengan kawah yang dramatis, hutan mati yang ikonik, dan padang edelweis yang luas.',
 150, 'aktif'),
('Gunung Cikuray',    'Garut, Jawa Barat',               2821, 'sedang',
 'Gunung kerucut yang megah. Jalur terjal namun pemandangan dari puncak sangat memuaskan.',
 75, 'aktif'),
('Gunung Pangrango',  'Cianjur, Jawa Barat',             3019, 'sulit',
 'Kembar Gunung Gede. Lembah Mandalawangi dengan lautan edelweis adalah imbalan tak terlupakan.',
 100, 'aktif'),
('Gunung Galunggung', 'Tasikmalaya, Jawa Barat',         2168, 'mudah',
 'Gunung berapi aktif dengan danau kawah berwarna biru toska yang menakjubkan.',
 100, 'aktif'),
('Gunung Manglayang', 'Bandung, Jawa Barat',             1818, 'mudah',
 'Gunung paling dekat dari Kota Bandung. Cocok untuk pemula dan pendaki akhir pekan.',
 80, 'aktif'),
('Gunung Malabar',    'Bandung Selatan, Jawa Barat',     2321, 'sedang',
 'Kawasan hutan yang rindang dengan udara segar dan pemandangan indah.',
 60, 'aktif'),
('Gunung Puntang',    'Bandung Selatan, Jawa Barat',     2223, 'sedang',
 'Kawasan hutan pinus yang indah dengan jalur yang terjaga rapi.',
 60, 'aktif'),
('Gunung Burangrang', 'Bandung Barat, Jawa Barat',       2064, 'sedang',
 'Gunung bersejarah dengan panorama Bandung dan sekitarnya.',
 50, 'aktif'),
('Gunung Ceremai',    'Kuningan, Jawa Barat',            3078, 'sulit',
 'Variasi: nama lain Ciremai, puncak tertinggi Jawa Barat.',
 100, 'aktif'),
('Gunung Tilu',       'Ciwidey, Jawa Barat',             2040, 'sedang',
 'Kawasan hutan hujan tropis yang masih alami.',
 40, 'aktif'),
('Gunung Salak',      'Bogor / Sukabumi, Jawa Barat',    2211, 'sedang',
 'Gunung mistis dengan beberapa puncak dan rute beragam.',
 75, 'aktif'),
('Gunung Putri',      'Cianjur, Jawa Barat',             1416, 'mudah',
 'Destinasi populer keluarga dengan jalur yang nyaman.',
 100, 'aktif'),
('Gunung Bentareja',  'Ciamis, Jawa Barat',              1301, 'mudah',
 'Gunung kecil dengan pemandangan perkebunan yang asri.',
 50, 'aktif');

-- ============================================================
-- DATA AWAL — PERALATAN
-- ============================================================
INSERT INTO peralatan (nama_peralatan, kategori, stok, status) VALUES
('Tenda Dome 2 Orang',     'shelter',     10, 'tersedia'),
('Sleeping Bag',            'shelter',     20, 'tersedia'),
('Matras Lipat',            'shelter',     25, 'tersedia'),
('Carrier 60L',             'lain',        15, 'tersedia'),
('Kompor Portable',         'masak',       10, 'tersedia'),
('Nesting / Mess Kit',      'masak',       15, 'tersedia'),
('Head Lamp',               'navigasi',    20, 'tersedia'),
('Trekking Pole',           'lain',        12, 'tersedia'),
('Jas Hujan / Raincoat',    'pakaian',     18, 'tersedia'),
('P3K Kit Lengkap',         'medis',       10, 'tersedia'),
('Kompas',                  'navigasi',     8, 'tersedia'),
('Peluit Darurat',          'keselamatan', 30, 'tersedia'),
('Jaket Gunung',            'pakaian',     15, 'tersedia'),
('Gaiter / Pelindung Kaki', 'pakaian',     10, 'tersedia'),
('Water Filter',            'lain',         8, 'tersedia');
