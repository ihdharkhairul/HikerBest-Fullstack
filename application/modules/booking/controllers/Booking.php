<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Booking extends MX_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('booking/Booking_model', 'booking_model');
        $this->load->model('gunung/Gunung_model',   'gunung_model');
        $this->load->library(['session', 'form_validation']);
        $this->load->helper(['url', 'auth']);
    }

    // ── Daftar booking user ──────────────────────────────
    public function index()
    {
        require_login();
        $data = [
            'judul'   => 'Booking Saya — HikerBest',
            'booking' => $this->booking_model->get_by_user(user_id()),
        ];
        $this->load->view('booking/index', $data);
    }

    // ── Form booking ─────────────────────────────────────
    public function buat($id_gunung)
    {
        require_login();
        $gunung = $this->gunung_model->get_by_id($id_gunung);
        if (!$gunung || $gunung->status !== 'aktif') { show_404(); }
        $data = [
            'judul'  => 'Booking ' . $gunung->nama_gunung . ' — HikerBest',
            'gunung' => $gunung,
        ];
        $this->load->view('booking/form', $data);
    }

    // ── Proses simpan booking ────────────────────────────
    public function proses()
    {
        require_login();
        $this->form_validation->set_rules('id_gunung',        'Gunung',            'required|integer');
        $this->form_validation->set_rules('tanggal_pendakian','Tanggal Pendakian',  'required');
        $this->form_validation->set_rules('jumlah_pendaki',   'Jumlah Pendaki',     'required|integer|greater_than[0]|less_than[11]');
        $this->form_validation->set_rules('nama_kontak',      'Nama Kontak',        'required');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('booking/buat/' . $this->input->post('id_gunung'));
        }

        $id_gunung        = (int) $this->input->post('id_gunung');
        $tanggal          = $this->input->post('tanggal_pendakian', TRUE);
        $jumlah           = (int) $this->input->post('jumlah_pendaki');
        $kuota_tersisa    = $this->gunung_model->get_kuota_tersisa($id_gunung, $tanggal);

        if ($jumlah > $kuota_tersisa) {
            $this->session->set_flashdata('error', "Kuota pendaki tidak mencukupi. Tersisa: {$kuota_tersisa} orang.");
            redirect('booking/buat/' . $id_gunung);
        }

        $data = [
            'id_user'           => user_id(),
            'id_gunung'         => $id_gunung,
            'tanggal_pendakian' => $tanggal,
            'jumlah_pendaki'    => $jumlah,
            'nama_kontak'       => $this->input->post('nama_kontak',      TRUE),
            'no_telp_darurat'   => $this->input->post('no_telp_darurat',  TRUE),
            'catatan'           => $this->input->post('catatan',           TRUE),
            'status'            => 'pending',
        ];

        $id_baru = $this->booking_model->insert($data);
        if ($id_baru) {
            $booking = $this->booking_model->get_detail($id_baru);
            $this->session->set_flashdata('sukses', "Booking berhasil! Kode: {$booking->kode_booking}");
            redirect('booking/status/' . $booking->kode_booking);
        }

        $this->session->set_flashdata('error', 'Booking gagal disimpan. Coba lagi.');
        redirect('booking/buat/' . $id_gunung);
    }

    // ── Status booking ────────────────────────────────────
    public function status($kode)
    {
        require_login();
        $booking = $this->booking_model->get_by_kode($kode);
        if (!$booking || $booking->id_user != user_id()) { show_404(); }
        $this->load->view('booking/status', ['judul' => 'Status Booking', 'booking' => $booking]);
    }

    // ── Batalkan booking ──────────────────────────────────
    public function batalkan($id)
    {
        require_login();
        $this->booking_model->batalkan($id, user_id());
        $this->session->set_flashdata('sukses', 'Booking berhasil dibatalkan.');
        redirect('user/booking');
    }
}
