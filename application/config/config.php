<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
|--------------------------------------------------------------------------
| HikerBest — Konfigurasi Utama CodeIgniter 3
|--------------------------------------------------------------------------
| Sesuaikan nilai base_url dan encryption_key sebelum deploy.
*/

// URL dasar aplikasi — sesuaikan dengan lokasi folder Anda
$config['base_url']     = 'http://localhost/hikerbest/';
$config['index_page']   = '';           // kosongkan jika .htaccess sudah aktif
$config['uri_protocol'] = 'REQUEST_URI';

// Subclass prefix — WAJIB ada untuk HMVC / MY_ override
$config['subclass_prefix'] = 'MY_';

// Karakter yang diizinkan dalam URI
$config['permitted_uri_chars'] = 'a-z 0-9~%.:_\-';

// Enkripsi
$config['encryption_key'] = 'hikerbest_secret_key_2024_change_me!';

// Cookie
$config['cookie_prefix']  = 'hb_';
$config['cookie_domain']  = '';
$config['cookie_path']    = '/';
$config['cookie_secure']  = FALSE;
$config['cookie_httponly'] = TRUE;

// Session — simpan di database
$config['sess_driver']           = 'database';
$config['sess_cookie_name']      = 'hb_session';
$config['sess_expiration']       = 7200;        // 2 jam
$config['sess_save_path']        = 'ci_sessions';
$config['sess_match_ip']         = FALSE;
$config['sess_time_to_update']   = 300;
$config['sess_regenerate_destroy'] = TRUE;

// CSRF Protection — aktifkan di production
$config['csrf_protection']   = TRUE;
$config['csrf_token_name']   = 'csrf_token';
$config['csrf_cookie_name']  = 'csrf_cookie';
$config['csrf_expire']       = 7200;
$config['csrf_regenerate']   = TRUE;
$config['csrf_exclude_uris'] = array(
    'peralatan/checklist/toggle',   // AJAX endpoint — CSRF tetap dikirm via header
);

// Bahasa default
$config['language'] = 'indonesian';
$config['charset']  = 'UTF-8';

// Error display — matikan di production
$config['log_threshold']  = 1;
$config['log_path']       = '';
$config['log_date_format']= 'Y-m-d H:i:s';

// Output compression
$config['compress_output'] = FALSE;

// Master time reference
$config['time_reference'] = 'local';

// Timezone
date_default_timezone_set('Asia/Jakarta');

// Allowed file upload types
$config['upload_allowed_types'] = 'jpg|jpeg|png|webp|gif';
$config['upload_max_size']      = 2048; // 2MB
