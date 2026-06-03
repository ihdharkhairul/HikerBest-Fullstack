<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends MX_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('gunung/Gunung_model',   'gunung_model');
        $this->load->model('cuaca/Cuaca_model',     'cuaca_model');
        $this->load->helper(['url', 'auth']);
        $this->load->library('session');
    }

    // ── Homepage ─────────────────────────────────────────
    public function index()
    {
        $data = [
            'judul'          => 'HikerBest — Jelajahi Puncak Jawa Barat',
            'gunung_featured'=> $this->gunung_model->get_featured(6),
            'total_gunung'   => $this->gunung_model->count_all(),
        ];
        $this->load->view('home/index', $data);
    }

    // ── Halaman destinasi ────────────────────────────────
    public function destinasi()
    {
        $data = [
            'judul'   => 'Destinasi — HikerBest',
            'daftar'  => $this->gunung_model->get_all(),
        ];
        $this->load->view('home/destinasi', $data);
    }

    // ── Tips mendaki ─────────────────────────────────────
    public function tips()
    {
        $this->load->view('home/tips', ['judul' => 'Tips Mendaki — HikerBest']);
    }

    // ── Syarat & Ketentuan ───────────────────────────────
    public function syarat()
    {
        $this->load->view('home/syarat', ['judul' => 'Syarat & Ketentuan — HikerBest']);
    }

    // ── 404 ───────────────────────────────────────────────
    public function notfound()
    {
        $this->output->set_status_header(404);
        $this->load->view('home/404', ['judul' => '404 — HikerBest']);
    }
}
