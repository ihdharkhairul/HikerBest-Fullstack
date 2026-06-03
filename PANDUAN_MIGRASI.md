# Panduan Migrasi HikerBest: HTML Statis → CodeIgniter 3 HMVC

## Tujuan
Mengubah project HTML/CSS/JS dengan data dummy menjadi aplikasi web dinamis berbasis CI3 HMVC + MySQL.

---

## FASE 1 — Persiapan Lingkungan (Hari 1)

### Checklist Setup
- [ ] Install XAMPP / Laragon (PHP 7.4–8.1 + MySQL 5.7+)
- [ ] Download CodeIgniter 3.1.13 dari https://codeigniter.com/download
- [ ] Ekstrak ke `htdocs/hikerbest/`
- [ ] Download HMVC dari https://github.com/jenssegers/codeigniter-hmvc-modules
- [ ] Salin `MX/` ke `application/third_party/MX/`
- [ ] Salin `core/MY_Loader.php` ke `application/core/`
- [ ] Salin `core/MY_Router.php` ke `application/core/`
- [ ] Buat folder `application/modules/`
- [ ] Buat folder `assets/uploads/gunung/` dan `assets/uploads/foto/`
- [ ] Buat `.htaccess` di root project (sudah disediakan)

### Verifikasi
```
Buka: http://localhost/hikerbest/
Harus tampil: "Welcome to CodeIgniter!" (halaman CI default)
```

---

## FASE 2 — Setup Database (Hari 1–2)

### Checklist
- [ ] Buka phpMyAdmin
- [ ] Import `hikerbest_database.sql` → buat semua tabel + data gunung & peralatan
- [ ] Import `hikerbest_seed.sql` → buat tabel session CI + data dummy testing
- [ ] Edit `application/config/database.php` → sesuaikan username & password
- [ ] Edit `application/config/config.php` → set `base_url` yang benar
- [ ] Copy file `application/config/routes.php` yang sudah disediakan
- [ ] Copy file `application/config/autoload.php` yang sudah disediakan
- [ ] Copy file `application/helpers/auth_helper.php` yang sudah disediakan

### Verifikasi
```php
// Test koneksi di controller sementara:
$this->db->query('SELECT 1');
echo 'DB OK';
```

---

## FASE 3 — Modul Auth (Hari 2–3)

### Pemetaan File: HTML → CI3

| File HTML Lama | File CI3 Baru |
|---|---|
| `pages/auth/login.html` | `modules/auth/views/login.php` |
| `pages/auth/registrasi.html` | `modules/auth/views/register.php` |

### Perubahan Kode Kunci

**Sebelum (HTML statis):**
```html
<form action="#" method="POST">
  <input type="email" name="email">
  <button>Login</button>
</form>
```

**Sesudah (CI3 View):**
```php
<form action="<?= base_url('login/proses') ?>" method="POST">
  <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>"
         value="<?= $this->security->get_csrf_hash() ?>">
  <input type="email" name="email">
  <button>Login</button>
</form>

<?php if ($this->session->flashdata('error')): ?>
  <div class="alert-error"><?= $this->session->flashdata('error') ?></div>
<?php endif; ?>
```

### Checklist
- [ ] Buat `modules/auth/controllers/Auth.php`
- [ ] Buat `modules/auth/models/Auth_model.php`
- [ ] Konversi `login.html` → `modules/auth/views/login.php`
- [ ] Konversi `registrasi.html` → `modules/auth/views/register.php`
- [ ] Test login dengan akun: `admin@hikerbest.id` / `password`
- [ ] Test redirect ke `/admin/dashboard` untuk admin
- [ ] Test redirect ke `/user/dashboard` untuk user biasa
- [ ] Test logout menghapus session

---

## FASE 4 — Modul Home (Hari 3)

### Pemetaan File: HTML → CI3

| File HTML Lama | File CI3 Baru |
|---|---|
| `index.html` | `modules/home/views/index.php` |

### Perubahan Kode Kunci

**Sebelum (data dummy di HTML):**
```html
<!-- Data gunung hardcoded di HTML -->
<div class="gunung-card">
  <img src="img/gede.jpg">
  <h3>Gunung Gede</h3>
  <p>2958 mdpl</p>
</div>
<div class="gunung-card">
  <img src="img/ceremai.jpg">
  <h3>Gunung Ciremai</h3>
  <p>3078 mdpl</p>
</div>
<!-- ... 13 gunung lainnya hardcoded ... -->
```

**Sesudah (dinamis dari DB):**
```php
<!-- Data dari database via Gunung_model::get_featured() -->
<?php foreach ($gunung_featured as $g): ?>
<div class="gunung-card">
  <img src="<?= base_url('assets/uploads/gunung/'.$g->gambar) ?>">
  <h3><?= htmlspecialchars($g->nama_gunung) ?></h3>
  <p><?= number_format($g->ketinggian) ?> mdpl</p>
</div>
<?php endforeach; ?>
```

### Checklist
- [ ] Buat `modules/home/controllers/Home.php`
- [ ] Buat `modules/home/views/_header.php` (navbar dengan cek session)
- [ ] Buat `modules/home/views/_footer_script.php`
- [ ] Konversi `index.html` → hapus semua data gunung hardcoded, ganti dengan loop PHP
- [ ] Pastikan semua link menggunakan `base_url()`, bukan path relatif
- [ ] Test halaman utama tampil gunung dari database

---

## FASE 5 — Modul Gunung (Hari 4–5)

### Pemetaan File: HTML → CI3

| File HTML Lama | File CI3 Baru |
|---|---|
| `pages/info/Destinasi/destinasi.html` | `modules/gunung/views/index.php` |
| `pages/info/Destinasi/gunung/gununggede.html` | DIHAPUS |
| `pages/info/Destinasi/gunung/gununggciremai.html` | DIHAPUS |
| *(14 file HTML gunung lainnya)* | DIHAPUS |
| *(tidak ada padanannya)* | `modules/gunung/views/detail.php` (1 file untuk semua gunung!) |

> **KEUNTUNGAN BESAR**: 15 file HTML terpisah → 1 file view dinamis.
> Tambah gunung baru = cukup insert ke database, tidak perlu buat file HTML baru.

### Checklist
- [ ] Buat `modules/gunung/controllers/Gunung.php`
- [ ] Buat `modules/gunung/models/Gunung_model.php`
- [ ] Konversi `destinasi.html` → `index.php` (ganti data hardcoded dengan loop)
- [ ] Buat `detail.php` satu file yang menampilkan data dinamis
- [ ] Test `/gunung` → tampil semua gunung dari DB
- [ ] Test `/gunung/1` → detail Gunung Gede
- [ ] Test `/gunung/2` → detail Gunung Ciremai (file sama, data berbeda!)
- [ ] Test filter berdasarkan tingkat kesulitan

---

## FASE 6 — Modul Booking (Hari 5–6)

### Pemetaan File

| File HTML Lama | File CI3 Baru |
|---|---|
| `pages/Users/bookingUser.html` | `modules/booking/views/form.php` |
| *(tidak ada)* | `modules/booking/views/status.php` |

### Fitur Baru yang Ditambahkan (tidak ada di HTML lama)
- Validasi kuota pendaki real-time dari database
- Auto-generate kode booking unik (format: HB-XXXXXXXX)
- Validasi tanggal (minimal H+1 dari hari ini)
- Cek status login sebelum akses form

### Checklist
- [ ] Buat `modules/booking/controllers/Booking.php`
- [ ] Buat `modules/booking/models/Booking_model.php`
- [ ] Konversi `bookingUser.html` → `form.php`
- [ ] Tambah validasi server-side (form_validation CI3)
- [ ] Test booking berhasil → redirect ke halaman status
- [ ] Test validasi kuota terlampaui → pesan error
- [ ] Test pembatalan booking (status pending saja)

---

## FASE 7 — Modul User (Hari 6–7)

### Pemetaan File

| File HTML Lama | File CI3 Baru |
|---|---|
| `pages/Users/DashboardUsers.html` | `modules/user/views/dashboard.php` |
| `pages/Users/ProfilUsers.html` | `modules/user/views/profil.php` |
| `pages/Users/RiwayatPendakian.html` | `modules/user/views/riwayat.php` |
| `pages/info/Sertifikat/certificate.html` | `modules/user/views/sertifikat.php` |
| *(tidak ada)* | `modules/user/views/sertifikat_detail.php` |

### Perubahan Kode Kunci

**Sebelum (statistik dummy di HTML):**
```html
<div class="stat">
  <span>12</span>  <!-- hardcoded! -->
  <p>Total Pendakian</p>
</div>
```

**Sesudah (dari database):**
```php
<div class="stat">
  <span><?= $stats['total_pendakian'] ?></span>  <!-- real data -->
  <p>Total Pendakian</p>
</div>
```

### Checklist
- [ ] Buat `modules/user/controllers/User.php`
- [ ] Buat `modules/user/models/User_model.php`
- [ ] Konversi semua view user → data dinamis
- [ ] Test update profil + upload foto
- [ ] Test halaman riwayat menampilkan data dari DB
- [ ] Test halaman sertifikat + cetak/print

---

## FASE 8 — Modul Admin (Hari 7–9)

### Pemetaan File

| File HTML Lama | File CI3 Baru |
|---|---|
| `pages/admin/Dashboard.html` | `modules/admin/views/dashboard.php` |
| `pages/admin/data_gunung.html` | `modules/admin/views/gunung_list.php` |
| `pages/admin/user_manajemen.html` | `modules/admin/views/user_list.php` |
| `pages/admin/crudcuaca.html` | `modules/admin/views/cuaca_list.php` |
| `pages/admin/peralatancrud.html` | `modules/admin/views/peralatan_list.php` |
| *(tidak ada — baru)* | `modules/admin/views/booking_list.php` |

### Fitur Baru yang Ditambahkan
- Dashboard dengan statistik real-time dari DB
- CRUD lengkap semua entitas dengan konfirmasi hapus
- Konfirmasi/tolak/selesaikan booking
- Auto-generate sertifikat saat booking ditandai selesai

### Checklist
- [ ] Buat `modules/admin/controllers/Admin.php` (berisi 6 class controller)
- [ ] Konversi semua view admin
- [ ] Test CRUD gunung (tambah, edit, hapus)
- [ ] Test CRUD user (tambah, edit, hapus)
- [ ] Test konfirmasi booking → cek sertifikat otomatis terbuat
- [ ] Test CRUD cuaca
- [ ] Test CRUD peralatan
- [ ] Pastikan admin tidak bisa hapus akun sendiri

---

## FASE 9 — Modul Cuaca & Peralatan (Hari 9–10)

### Pemetaan File

| File HTML Lama | File CI3 Baru |
|---|---|
| `pages/Users/cuacaUser.html` | `modules/cuaca/views/index.php` |
| `pages/admin/checklist.html` | `modules/peralatan/views/checklist.php` |

### Checklist
- [ ] Buat `modules/cuaca/controllers/Cuaca.php`
- [ ] Buat `modules/cuaca/models/Cuaca_model.php`
- [ ] Buat `modules/peralatan/controllers/Peralatan.php`
- [ ] Buat `modules/peralatan/models/Peralatan_model.php`
- [ ] Test halaman cuaca tampil data dari DB
- [ ] Test checklist peralatan + toggle AJAX berfungsi
- [ ] Test progress bar checklist update real-time

---

## FASE 10 — Testing & Finishing (Hari 10–12)

### Checklist Security
- [ ] Semua input di-escape dengan `htmlspecialchars()`
- [ ] Semua form menggunakan CSRF token
- [ ] Query menggunakan Query Builder CI3 (bukan raw SQL)
- [ ] Halaman user terproteksi `require_login()`
- [ ] Halaman admin terproteksi `require_admin()`
- [ ] Upload file dibatasi tipe dan ukurannya
- [ ] Tidak ada informasi sensitif di komentar kode

### Checklist Fungsional
- [ ] Register → Login → Booking → Konfirmasi Admin → Sertifikat
- [ ] CRUD semua entitas admin berfungsi
- [ ] Cuaca tampil per gunung
- [ ] Checklist tersimpan per user
- [ ] 404 page tampil jika URL salah
- [ ] Logout membersihkan session

### Checklist Performance
- [ ] Index database sudah dibuat (ada di SQL)
- [ ] Gambar dioptimasi sebelum upload
- [ ] Tidak ada N+1 query problem (cek dengan CI Profiler)

---

## Perintah SQL Berguna untuk Debug

```sql
-- Cek semua tabel
SHOW TABLES FROM hikerbest_db;

-- Cek data user
SELECT id_user, nama, email, role FROM users;

-- Cek booking terbaru
SELECT b.kode_booking, u.nama, g.nama_gunung, b.status
FROM booking b
JOIN users u ON u.id_user = b.id_user
JOIN gunung g ON g.id_gunung = b.id_gunung
ORDER BY b.created_at DESC LIMIT 10;

-- Cek kuota tersisa untuk gunung + tanggal tertentu
SELECT
  g.nama_gunung,
  g.kuota_per_hari,
  COALESCE(SUM(b.jumlah_pendaki), 0) AS terpakai,
  g.kuota_per_hari - COALESCE(SUM(b.jumlah_pendaki), 0) AS tersisa
FROM gunung g
LEFT JOIN booking b ON b.id_gunung = g.id_gunung
  AND b.tanggal_pendakian = CURDATE()
  AND b.status IN ('pending', 'dikonfirmasi')
GROUP BY g.id_gunung;

-- Reset password admin (ganti 'password_baru' dengan hash baru)
UPDATE users SET password = '$2y$10$...' WHERE email = 'admin@hikerbest.id';

-- Buat hash password baru:
-- php -r "echo password_hash('password_baru', PASSWORD_DEFAULT);"
```
