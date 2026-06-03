<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * HikerBest — Auth Helper
 * Fungsi pembantu untuk cek sesi & hak akses.
 */

// ── Cek apakah user sudah login ──────────────────────────
if ( ! function_exists('is_logged_in')) {
    function is_logged_in()
    {
        $CI =& get_instance();
        $CI->load->library('session');
        return (bool) $CI->session->userdata('logged_in');
    }
}

// ── Cek apakah user adalah admin ────────────────────────
if ( ! function_exists('is_admin')) {
    function is_admin()
    {
        $CI =& get_instance();
        $CI->load->library('session');
        return $CI->session->userdata('role') === 'admin';
    }
}

// ── Redirect ke login jika belum login ──────────────────
if ( ! function_exists('require_login')) {
    function require_login()
    {
        if ( ! is_logged_in()) {
            $CI =& get_instance();
            $CI->session->set_flashdata('error', 'Silakan login terlebih dahulu.');
            redirect('login');
        }
    }
}

// ── Hanya untuk admin ────────────────────────────────────
if ( ! function_exists('require_admin')) {
    function require_admin()
    {
        require_login();
        if ( ! is_admin()) {
            show_error('Akses ditolak. Halaman ini hanya untuk Admin.', 403);
        }
    }
}

// ── Data session user aktif ──────────────────────────────
if ( ! function_exists('user_session')) {
    function user_session()
    {
        $CI =& get_instance();
        $CI->load->library('session');
        return $CI->session->userdata();
    }
}

// ── Get id user aktif ────────────────────────────────────
if ( ! function_exists('user_id')) {
    function user_id()
    {
        $CI =& get_instance();
        return (int) $CI->session->userdata('id_user');
    }
}
