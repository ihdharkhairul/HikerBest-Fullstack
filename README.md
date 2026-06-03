# HikerBest — CodeIgniter 3 + HMVC
> Platform Pendakian Gunung Jawa Barat | Skripsi / Proyek Akhir

---

## Daftar Isi
1. [Persyaratan Sistem](#persyaratan)
2. [Struktur Folder HMVC](#struktur-folder)
3. [Langkah Instalasi](#instalasi)
4. [Konfigurasi Database](#konfigurasi)
5. [Modul & Fitur](#modul)
6. [Hak Akses](#hak-akses)
7. [Langkah Migrasi dari HTML](#migrasi)
8. [Penjelasan ERD Database](#erd)
9. [Akun Default](#akun-default)
10. [Tips Pengembangan Lanjutan](#tips)

---

## 1. Persyaratan Sistem {#persyaratan}
| Kebutuhan     | Versi Minimum |
|---------------|---------------|
| PHP           | 7.4 — 8.1     |
| MySQL / MariaDB | 5.7+        |
| CodeIgniter   | 3.1.13        |
| HMVC Modular Extensions | terbaru |
| Web Server    | Apache / Nginx |

---

## 2. Struktur Folder HMVC {#struktur-folder}

```
hikerbest/
├── application/
│   ├── config/
│   │   ├── config.php          ← base_url, encryption key, dsb
│   │   ├── database.php        ← koneksi MySQL
│   │   ├── routes.php          ← semua URL routing
│   │   └── autoload.php        ← autoload helper, library
│   ├── helpers/
│   │   └── auth_helper.php     ← is_logged_in(), require_admin()
│   ├── modules/
│   │   ├── home/
│   │   │   ├── controllers/Home.php
│   │   │   ├── models/         (tidak ada — home hanya tampil)
│   │   │   └── views/
│   │   │       ├── _header.php
│   │   │       ├── _footer_script.php
│   │   │       ├── index.php
│   │   │       ├── destinasi.php
│   │   │       ├── tips.php
│   │   │       └── syarat.php
│   │   ├── auth/
│   │   │   ├── controllers/Auth.php
│   │   │   ├── models/Auth_model.php
│   │   │   └── views/
│   │   │       ├── login.php
│   │   │       └── register.php
│   │   ├── user/
│   │   │   ├── controllers/User.php
│   │   │   ├── models/User_model.php
│   │   │   └── views/
│   │   │       ├── dashboard.php
│   │   │       ├── profil.php
│   │   │       ├── riwayat.php
│   │   │       ├── sertifikat.php
│   │   │       ├── sertifikat_detail.php
│   │   │       └── booking.php
│   │   ├── gunung/
│   │   │   ├── controllers/Gunung.php
│   │   │   ├── models/Gunung_model.php
│   │   │   └── views/
│   │   │       ├── index.php
│   │   │       └── detail.php
│   │   ├── booking/
│   │   │   ├── controllers/Booking.php
│   │   │   ├── models/Booking_model.php
│   │   │   └── views/
│   │   │       ├── index.php
│   │   │       ├── form.php
│   │   │       └── status.php
│   │   ├── cuaca/
│   │   │   ├── controllers/Cuaca.php
│   │   │   ├── models/Cuaca_model.php
│   │   │   └── views/
│   │   │       ├── index.php
│   │   │       └── detail.php
│   │   ├── peralatan/
│   │   │   ├── controllers/Peralatan.php
│   │   │   ├── models/Peralatan_model.php
│   │   │   └── views/
│   │   │       ├── index.php
│   │   │       └── checklist.php
│   │   └── admin/
│   │       ├── controllers/Admin.php   ← berisi: Admin, AdminGunung, AdminBooking,
│   │       │                              AdminUser, AdminCuaca, AdminPeralatan
│   │       ├── models/                (pakai model dari modul lain via load)
│   │       └── views/
│   │           ├── dashboard.php
│   │           ├── gunung_list.php
│   │           ├── gunung_form.php
│   │           ├── booking_list.php
│   │           ├── booking_detail.php
│   │           ├── user_list.php
│   │           ├── user_form.php
│   │           ├── cuaca_list.php
│   │           ├── cuaca_form.php
│   │           ├── peralatan_list.php
│   │           └── peralatan_form.php
│   └── third_party/
│       └── MX/                 ← file HMVC Modular Extensions
├── assets/
│   ├── css/
│   ├── js/
│   └── uploads/
│       ├── gunung/             ← foto gunung
│       └── foto/               ← foto profil user
└── index.php
```

---

## 3. Langkah Instalasi {#instalasi}

### A. Download & Siapkan Framework

```bash
# 1. Download CodeIgniter 3 dari https://codeigniter.com/download
# 2. Download HMVC Modular Extensions dari:
#    https://github.com/jenssegers/codeigniter-hmvc-modules

# 3. Salin file HMVC ke application/third_party/MX/
# 4. Salin Loader.php dari HMVC ke application/core/MY_Loader.php
# 5. Salin Router.php dari HMVC ke application/core/MY_Router.php
```

### B. Konfigurasi application/config/config.php

```php
$config['base_url']         = 'http://localhost/hikerbest/';
$config['encryption_key']   = 'hikerbest_rahasia_2024_abc123xyz';
$config['sess_driver']      = 'database';           // gunakan session DB
$config['sess_save_path']   = 'ci_sessions';        // nama tabel
$config['sess_expiration']  = 7200;                 // 2 jam
$config['sess_regenerate_destroy'] = TRUE;
```

### C. Konfigurasi application/config/autoload.php

```php
$autoload['libraries'] = ['database', 'session', 'form_validation'];
$autoload['helper']    = ['url', 'form', 'auth'];
$autoload['packages']  = [APPPATH.'third_party/MX'];
```

### D. Import Database

```bash
mysql -u root -p < hikerbest_database.sql
```

### E. Buat Tabel Sesi CI

```sql
CREATE TABLE ci_sessions (
  id            varchar(128)     NOT NULL,
  ip_address    varchar(45)      NOT NULL,
  timestamp     int(10) unsigned NOT NULL DEFAULT 0,
  data          blob             NOT NULL,
  PRIMARY KEY (id, ip_address),
  KEY ci_sessions_timestamp (timestamp)
);
```

### F. Buat Folder Upload

```bash
mkdir -p assets/uploads/gunung
mkdir -p assets/uploads/foto
chmod 755 assets/uploads/gunung assets/uploads/foto
```

### G. Konfigurasi .htaccess (di root project)

```apache
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ index.php/$1 [L]
```

---

## 4. Konfigurasi Database {#konfigurasi}

Edit `application/config/database.php`:

```php
$db['default'] = [
    'hostname' => 'localhost',
    'username' => 'root',        // sesuaikan
    'password' => '',            // sesuaikan
    'database' => 'hikerbest_db',
    'dbdriver' => 'mysqli',
    'char_set'  => 'utf8mb4',
    'dbcollat'  => 'utf8mb4_unicode_ci',
];
```

---

## 5. Modul & Fitur {#modul}

| Modul       | URL                    | Fitur                                           |
|-------------|------------------------|-------------------------------------------------|
| **home**    | `/`                    | Homepage, destinasi, tips, syarat & ketentuan   |
| **auth**    | `/login` `/register`   | Login, register, logout, session                |
| **gunung**  | `/gunung`              | Daftar, detail, jalur, kuota pendaki            |
| **booking** | `/booking`             | Form booking, validasi kuota, status, batalkan  |
| **cuaca**   | `/cuaca`               | Info cuaca per gunung                           |
| **peralatan**| `/peralatan`          | Daftar alat, checklist personal                 |
| **user**    | `/user/dashboard`      | Dashboard, profil, riwayat, sertifikat          |
| **admin**   | `/admin`               | CRUD semua entitas, konfirmasi booking          |

---

## 6. Hak Akses {#hak-akses}

### Akses Publik (tanpa login)
- Homepage, daftar gunung, detail gunung
- Halaman cuaca, peralatan, tips
- Login & Register

### Akses User (role: user)
- Dashboard personal
- Edit profil & upload foto
- Booking pendakian
- Checklist peralatan
- Lihat riwayat & sertifikat

### Akses Admin (role: admin)
- Semua akses user
- Dashboard statistik
- CRUD Gunung (tambah, edit, hapus, kelola gambar)
- Konfirmasi / tolak / selesaikan booking
- CRUD User, Cuaca, Peralatan
- Generate sertifikat otomatis saat booking selesai

### Cara Kerja Guard

```php
// Di setiap controller yang butuh login:
require_login();   // redirect ke /login jika belum login

// Di setiap controller admin:
require_admin();   // cek role === 'admin', else 403
```

Kedua fungsi didefinisikan di `application/helpers/auth_helper.php`.

---

## 7. Langkah Migrasi dari HTML ke CI3 HMVC {#migrasi}

### Fase 1 — Setup Fondasi (Hari 1–2)
```
✅ Install CI3 + HMVC Modular Extensions
✅ Konfigurasi database, routes, autoload
✅ Import SQL hikerbest_database.sql
✅ Buat auth_helper.php
✅ Setup session CI3 (tabel ci_sessions)
```

### Fase 2 — Modul Auth (Hari 3)
```
✅ Buat modules/auth/ (controller, model, view)
✅ Konversi pages/auth/login.html → modules/auth/views/login.php
   - Ganti <form> dengan action ke base_url('login/proses')
   - Tambah CSRF token: <?= $this->security->get_csrf_token_name() ?>
   - Tambah flash message dari session
✅ Konversi pages/auth/registrasi.html → modules/auth/views/register.php
✅ Test login dengan akun default
```

### Fase 3 — Modul Home (Hari 4)
```
✅ Buat modules/home/ 
✅ Konversi index.html → modules/home/views/index.php
   - Hapus var gunungFeatured = [...] (JavaScript data dummy)
   - Ganti dengan PHP loop: <?php foreach ($gunung_featured as $g): ?>
   - Hubungkan ke Gunung_model::get_featured()
   - Ganti URL hardcoded dengan base_url('gunung/'.$g->id_gunung)
✅ Buat _header.php dan _footer_script.php sebagai partial
```

### Fase 4 — Modul Gunung (Hari 5–6)
```
✅ Buat modules/gunung/
✅ Konversi pages/info/Destinasi/destinasi.html → views/gunung/index.php
✅ Konversi pages/info/Destinasi/gunung/gununggede.html (dan 14 lainnya)
   → SATU file dinamis: modules/gunung/views/detail.php
   Pakai data dari DB: <?= htmlspecialchars($gunung->nama_gunung) ?>
   TIDAK PERLU 15 file HTML terpisah lagi!
```

### Fase 5 — Modul Booking (Hari 7–8)
```
✅ Buat modules/booking/
✅ Konversi pages/Users/bookingUser.html → views/booking/form.php
✅ Tambah validasi kuota server-side
✅ Implement auto-generate kode booking
```

### Fase 6 — Modul User (Hari 9–10)
```
✅ Buat modules/user/
✅ Konversi pages/Users/DashboardUsers.html → views/user/dashboard.php
   - Ganti data dummy statistik dengan: $stats['total_pendakian']
✅ Konversi pages/Users/ProfilUsers.html → views/user/profil.php
✅ Konversi pages/Users/RiwayatPendakian.html → views/user/riwayat.php
✅ Konversi pages/info/Sertifikat/certificate.html → views/user/sertifikat.php
```

### Fase 7 — Modul Admin (Hari 11–13)
```
✅ Buat modules/admin/
✅ Konversi pages/admin/Dashboard.html → views/admin/dashboard.php
   - Ganti data hardcoded dengan query DB dinamis
✅ Konversi pages/admin/data_gunung.html → views/admin/gunung_list.php
✅ Konversi pages/admin/user_manajemen.html → views/admin/user_list.php
✅ Konversi pages/admin/crudcuaca.html → views/admin/cuaca_list.php
✅ Konversi pages/admin/peralatancrud.html → views/admin/peralatan_list.php
```

### Fase 8 — Modul Cuaca & Peralatan (Hari 14)
```
✅ Buat modules/cuaca/ dan modules/peralatan/
✅ Konversi pages/Users/cuacaUser.html → views/cuaca/index.php
✅ Konversi pages/admin/checklist.html → views/peralatan/checklist.php
   - Ganti data dummy dengan loop dari Peralatan_model::get_checklist()
   - Tambah AJAX toggle checklist
```

### Fase 9 — Testing & Polish (Hari 15–16)
```
□ Test semua route
□ Test validasi form
□ Test hak akses (coba akses /admin tanpa login)
□ Test upload foto
□ Test booking + konfirmasi + generate sertifikat
□ Optimasi query (tambah index jika perlu)
□ Setup .htaccess untuk hide index.php dari URL
```

---

## 8. Penjelasan ERD Database {#erd}

```
users ─────────┬──── booking ─────────── gunung
               │          │                  │
               │          └──── riwayat_pendakian
               │                             │
               ├──── sertifikat ─────────────┘
               │
               └──── checklist_peralatan ─── peralatan
                                         
gunung ───────── cuaca
gunung ───────── galeri_gunung
gunung ───────── ulasan ─────── users
```

### Relasi Utama:
- **users** `1:N` **booking** (satu user bisa booking banyak kali)
- **gunung** `1:N` **booking** (satu gunung bisa dibooking banyak user)
- **booking** `1:1` **riwayat_pendakian** (selesai → otomatis buat riwayat)
- **riwayat_pendakian** `1:1` **sertifikat** (satu riwayat → satu sertifikat)
- **users** `N:M` **peralatan** via **checklist_peralatan**
- **gunung** `1:N` **cuaca** (data cuaca historis per gunung)
- **gunung** `1:N` **galeri_gunung** (banyak foto per gunung)
- **users** `N:M` **gunung** via **ulasan** (ulasan + rating)

---

## 9. Akun Default {#akun-default}

Setelah import SQL, tersedia dua akun:

| Role  | Email                | Password  | Redirect         |
|-------|----------------------|-----------|------------------|
| Admin | admin@hikerbest.id   | password  | /admin/dashboard |
| User  | budi@hikerbest.id    | password  | /user/dashboard  |

> ⚠️ Ganti password default sebelum deploy ke production!

---

## 10. Tips Pengembangan Lanjutan {#tips}

### Keamanan
```php
// Selalu escape output:
echo htmlspecialchars($data);

// Gunakan Query Builder, JANGAN query raw:
$this->db->get_where('users', ['email' => $email]);  // ✅ aman
$this->db->query("SELECT * WHERE email = '$email'");  // ❌ rentan SQL Injection

// CSRF sudah aktif otomatis — selalu tambah di setiap form:
<input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>"
       value="<?= $this->security->get_csrf_hash() ?>">
```

### Upload Gambar
```php
// Di controller, gunakan CI Upload Library:
$config = [
    'upload_path'   => './assets/uploads/gunung/',
    'allowed_types' => 'jpg|jpeg|png|webp',
    'max_size'      => 2048,    // 2MB
    'file_name'     => 'gunung_' . $id . '_' . time(),
];
$this->load->library('upload', $config);
if ($this->upload->do_upload('gambar')) {
    $file_data = $this->upload->data();
    // simpan $file_data['file_name'] ke database
}
```

### Pagination
```php
// Di model:
$this->db->limit($per_page, $offset)->get('gunung')->result();

// Di controller:
$this->load->library('pagination');
$config['base_url']   = base_url('gunung');
$config['total_rows'] = $this->gunung_model->count_all();
$config['per_page']   = 9;
$this->pagination->initialize($config);
$data['links'] = $this->pagination->create_links();
```

### Cara Tambah Modul Baru (Contoh: Ulasan)
```bash
1. Buat folder:  application/modules/ulasan/
                               ├── controllers/Ulasan.php
                               ├── models/Ulasan_model.php
                               └── views/form.php

2. Tambah route di config/routes.php:
   $route['ulasan/kirim'] = 'ulasan/Ulasan/kirim';

3. Load model di controller lain jika perlu:
   $this->load->model('ulasan/Ulasan_model', 'ulasan_model');
```

---

## Referensi
- [CodeIgniter 3 User Guide](https://codeigniter.com/userguide3/)
- [HMVC Modular Extensions](https://github.com/jenssegers/codeigniter-hmvc-modules)
- [CI3 Form Validation](https://codeigniter.com/userguide3/libraries/form_validation.html)
- [CI3 Upload Library](https://codeigniter.com/userguide3/libraries/file_uploading.html)
#   H i k e r B e s t - F u l l s t a c k  
 