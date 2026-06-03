<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Modul   : cuaca
 * Controller : Cuaca
 * Fungsi  : Info cuaca per gunung (publik)
 */
class Cuaca extends MX_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('cuaca/Cuaca_model',   'cuaca_model');
        $this->load->model('gunung/Gunung_model', 'gunung_model');
        $this->load->helper(['url', 'auth']);
        $this->load->library('session');
    }

    // ── Daftar cuaca semua gunung ─────────────────────────
    public function index()
    {
        $gunung_list = $this->gunung_model->get_all();
        $cuaca_terkini = [];
        foreach ($gunung_list as $g) {
            $cuaca_terkini[$g->id_gunung] = $this->cuaca_model->get_latest($g->id_gunung);
        }

        $data = [
            'judul'          => 'Cuaca Gunung — HikerBest',
            'gunung_list'    => $gunung_list,
            'cuaca_terkini'  => $cuaca_terkini,
        ];
        $this->load->view('cuaca/index', $data);
    }

    // ── Detail cuaca satu gunung ──────────────────────────
    public function detail($id_gunung)
    {
        $gunung  = $this->gunung_model->get_by_id($id_gunung);
        if (!$gunung) { show_404(); }

        $data = [
            'judul'   => 'Cuaca ' . $gunung->nama_gunung . ' — HikerBest',
            'gunung'  => $gunung,
            'cuaca'   => $this->cuaca_model->get_all_by_gunung($id_gunung),
            'terkini' => $this->cuaca_model->get_latest($id_gunung),
        ];
        $this->load->view('cuaca/detail', $data);
    }
}
