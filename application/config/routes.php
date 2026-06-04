<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
|--------------------------------------------------------------------------
| HikerBest — Routing CI3 HMVC
|--------------------------------------------------------------------------
*/

$route['default_controller'] = 'home/Home';
$route['404_override']       = 'home/Home/notfound';
$route['translate_uri_dashes'] = FALSE;

// ── HOME ─────────────────────────────────────────────────
// $route[''] dihapus — sudah ditangani oleh default_controller di atas
$route['home']                = 'home/Home/index';
$route['destinasi']           = 'home/Home/destinasi';
$route['tips']                = 'home/Home/tips';
$route['syarat']              = 'home/Home/syarat';

// ── AUTH ─────────────────────────────────────────────────
$route['login']               = 'auth/Auth/login';
$route['login/proses']        = 'auth/Auth/proses_login';
$route['register']            = 'auth/Auth/register';
$route['register/proses']     = 'auth/Auth/proses_register';
$route['logout']              = 'auth/Auth/logout';

// ── GUNUNG ───────────────────────────────────────────────
$route['gunung']              = 'gunung/Gunung/index';
$route['gunung/(:num)']       = 'gunung/Gunung/detail/$1';
$route['gunung/(:num)/cuaca'] = 'gunung/Gunung/cuaca/$1';

// ── BOOKING ──────────────────────────────────────────────
$route['booking']             = 'booking/Booking/index';
$route['booking/buat/(:num)'] = 'booking/Booking/buat/$1';
$route['booking/proses']      = 'booking/Booking/proses';
$route['booking/status/(:any)'] = 'booking/Booking/status/$1';
$route['booking/batalkan/(:num)'] = 'booking/Booking/batalkan/$1';

// ── CUACA ────────────────────────────────────────────────
$route['cuaca']               = 'cuaca/Cuaca/index';
$route['cuaca/(:num)']        = 'cuaca/Cuaca/detail/$1';

// ── PERALATAN ────────────────────────────────────────────
$route['peralatan']           = 'peralatan/Peralatan/index';
$route['peralatan/checklist'] = 'peralatan/Peralatan/checklist';
$route['peralatan/checklist/toggle'] = 'peralatan/Peralatan/toggle_checklist';

// ── USER AREA ────────────────────────────────────────────
$route['user/dashboard']      = 'user/User/dashboard';
$route['user/profil']         = 'user/User/profil';
$route['user/profil/update']  = 'user/User/update_profil';
$route['user/riwayat']        = 'user/User/riwayat';
$route['user/sertifikat']     = 'user/User/sertifikat';
$route['user/sertifikat/(:num)'] = 'user/User/sertifikat_detail/$1';
$route['user/booking']        = 'user/User/booking';

// ── ADMIN AREA ───────────────────────────────────────────
$route['admin']               = 'admin/Admin/dashboard';
$route['admin/dashboard']     = 'admin/Admin/dashboard';

// Admin — Gunung
$route['admin/gunung']        = 'admin/AdminGunung/index';
$route['admin/gunung/tambah'] = 'admin/AdminGunung/tambah';
$route['admin/gunung/simpan'] = 'admin/AdminGunung/simpan';
$route['admin/gunung/edit/(:num)']   = 'admin/AdminGunung/edit/$1';
$route['admin/gunung/update/(:num)'] = 'admin/AdminGunung/update/$1';
$route['admin/gunung/hapus/(:num)']  = 'admin/AdminGunung/hapus/$1';

// Admin — User
$route['admin/user']          = 'admin/AdminUser/index';
$route['admin/user/tambah']   = 'admin/AdminUser/tambah';
$route['admin/user/simpan']   = 'admin/AdminUser/simpan';
$route['admin/user/edit/(:num)']   = 'admin/AdminUser/edit/$1';
$route['admin/user/update/(:num)'] = 'admin/AdminUser/update/$1';
$route['admin/user/hapus/(:num)']  = 'admin/AdminUser/hapus/$1';

// Admin — Booking
$route['admin/booking']       = 'admin/AdminBooking/index';
$route['admin/booking/konfirmasi/(:num)'] = 'admin/AdminBooking/konfirmasi/$1';
$route['admin/booking/tolak/(:num)']      = 'admin/AdminBooking/tolak/$1';
$route['admin/booking/selesai/(:num)']    = 'admin/AdminBooking/selesai/$1';
$route['admin/booking/detail/(:num)']     = 'admin/AdminBooking/detail/$1';

// Admin — Cuaca
$route['admin/cuaca']         = 'admin/AdminCuaca/index';
$route['admin/cuaca/tambah']  = 'admin/AdminCuaca/tambah';
$route['admin/cuaca/simpan']  = 'admin/AdminCuaca/simpan';
$route['admin/cuaca/edit/(:num)']   = 'admin/AdminCuaca/edit/$1';
$route['admin/cuaca/update/(:num)'] = 'admin/AdminCuaca/update/$1';
$route['admin/cuaca/hapus/(:num)']  = 'admin/AdminCuaca/hapus/$1';

// Admin — Peralatan
$route['admin/peralatan']         = 'admin/AdminPeralatan/index';
$route['admin/peralatan/tambah']  = 'admin/AdminPeralatan/tambah';
$route['admin/peralatan/simpan']  = 'admin/AdminPeralatan/simpan';
$route['admin/peralatan/edit/(:num)']   = 'admin/AdminPeralatan/edit/$1';
$route['admin/peralatan/update/(:num)'] = 'admin/AdminPeralatan/update/$1';
$route['admin/peralatan/hapus/(:num)']  = 'admin/AdminPeralatan/hapus/$1';
