<?php
/**
 * CodeIgniter 3 — index.php untuk HikerBest
 * Sudah dikonfigurasi untuk folder hikerbest
 */

// Versi CI yang digunakan
define('CI_VERSION', '3.1.13');

/*
 *---------------------------------------------------------------
 * Path ke folder SYSTEM
 *---------------------------------------------------------------
 */
$system_path = 'system';

/*
 *---------------------------------------------------------------
 * Path ke folder APPLICATION
 *---------------------------------------------------------------
 */
$application_folder = 'application';

/*
 *---------------------------------------------------------------
 * Path ke folder VIEW (kosongkan = default di dalam application)
 *---------------------------------------------------------------
 */
$view_folder = '';

/*
 *---------------------------------------------------------------
 * ENVIRONMENT (development / testing / production)
 *---------------------------------------------------------------
 */
define('ENVIRONMENT', isset($_SERVER['CI_ENV']) ? $_SERVER['CI_ENV'] : 'development');

// Error reporting sesuai environment
switch (ENVIRONMENT) {
    case 'development':
        error_reporting(-1);
        ini_set('display_errors', 1);
        break;
    case 'testing':
    case 'production':
        ini_set('display_errors', 0);
        error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED & ~E_STRICT & ~E_USER_NOTICE & ~E_USER_DEPRECATED);
        break;
    default:
        header('HTTP/1.1 503 Service Unavailable.', TRUE, 503);
        echo 'The application environment is not set correctly.';
        exit(1);
}

/*
 *---------------------------------------------------------------
 * Cek keberadaan folder system
 *---------------------------------------------------------------
 */
if (defined('STDIN')) {
    chdir(dirname(__FILE__));
}

if (($_temp = realpath($system_path)) !== FALSE) {
    $system_path = $_temp . DIRECTORY_SEPARATOR;
} else {
    $system_path = rtrim($system_path, '/\\') . DIRECTORY_SEPARATOR;
}

if (!is_dir($system_path)) {
    header('HTTP/1.1 503 Service Unavailable.', TRUE, 503);
    echo 'Folder system tidak ditemukan. Pastikan folder system ada di: ' . $system_path;
    exit(3);
}

/*
 *---------------------------------------------------------------
 * Definisi path penting
 *---------------------------------------------------------------
 */
define('SELF',        pathinfo(__FILE__, PATHINFO_BASENAME));
define('BASEPATH',    $system_path);
define('FCPATH',      dirname(__FILE__) . DIRECTORY_SEPARATOR);
define('SYSPATH',     $system_path);
define('APPPATH',     $application_folder . DIRECTORY_SEPARATOR);
define('VIEWPATH',    $view_folder !== '' ? rtrim($view_folder, '/\\') . DIRECTORY_SEPARATOR : APPPATH . 'views' . DIRECTORY_SEPARATOR);

/*
 *---------------------------------------------------------------
 * Load Bootstrap CI3
 *---------------------------------------------------------------
 */