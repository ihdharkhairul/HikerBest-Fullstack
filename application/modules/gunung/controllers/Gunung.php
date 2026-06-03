<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Modul  : gunung
 * Controller : Gunung
 * Fungsi  : Daftar, Detail, Jalur, Kuota
 */
class Gunung extends MX_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('gunung/Gunung_model', 'gunung_model');
        $this->load->model('cuaca/Cuaca_model',   'cuaca_model');
        $this->load->helper(['url', 'auth']);
        $this->load->library('session');
    }

    // ── Daftar semua gunung ──────────────────────────────
    public function index()
    {
        $filter = [
            'kesulitan' => $this->input->get('kesulitan', TRUE),
            'search'    => $this->input->get('q', TRUE),
        ];
        $data = [
            'judul'      => 'Destinasi Gunung — HikerBest',
            'daftar'     => $this->gunung_model->get_all($filter),
            'filter'     => $filter,
        ];
        $this->load->view('gunung/index', $data);
    }

    // ── Detail gunung ─────────────────────────────────────
    public function detail($id)
    {
        $gunung = $this->gunung_model->get_by_id($id);
        if (!$gunung) { show_404(); }

        $data = [
            'judul'      => $gunung->nama_gunung . ' — HikerBest',
            'gunung'     => $gunung,
            'galeri'     => $this->gunung_model->get_galeri($id),
            'ulasan'     => $this->gunung_model->get_ulasan($id),
            'cuaca_terkini' => $this->cuaca_model->get_latest($id),
        ];
        $this->load->view('gunung/detail', $data);
    }
}
