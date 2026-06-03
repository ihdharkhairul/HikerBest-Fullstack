<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Peralatan extends MX_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('peralatan/Peralatan_model', 'peralatan_model');
        $this->load->helper(['url', 'auth']);
        $this->load->library('session');
    }

    // ── Daftar Peralatan (publik) ────────────────────────
    public function index()
    {
        $data = [
            'judul'    => 'Peralatan Pendakian — HikerBest',
            'daftar'   => $this->peralatan_model->get_all(),
        ];
        $this->load->view('peralatan/index', $data);
    }

    // ── Checklist Peralatan (butuh login) ────────────────
    public function checklist()
    {
        require_login();
        $data = [
            'judul'     => 'Checklist Peralatan — HikerBest',
            'checklist' => $this->peralatan_model->get_checklist(user_id()),
        ];
        $this->load->view('peralatan/checklist', $data);
    }

    // ── Toggle checklist via AJAX ────────────────────────
    public function toggle_checklist()
    {
        require_login();
        $id_peralatan = (int) $this->input->post('id_peralatan');
        $id_booking   = (int) $this->input->post('id_booking') ?: null;

        $result = $this->peralatan_model->toggle_checklist(user_id(), $id_peralatan, $id_booking);
        $this->output
             ->set_content_type('application/json')
             ->set_output(json_encode(['success' => $result]));
    }
}
