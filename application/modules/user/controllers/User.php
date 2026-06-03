<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends MX_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('user/User_model',     'user_model');
        $this->load->model('booking/Booking_model','booking_model');
        $this->load->helper(['url', 'auth']);
        $this->load->library(['session', 'form_validation']);
        require_login(); // Semua method di controller ini butuh login
    }

    // ── Dashboard ────────────────────────────────────────
    public function dashboard()
    {
        $data = [
            'judul'    => 'Dashboard — HikerBest',
            'user'     => $this->user_model->get_by_id(user_id()),
            'stats'    => $this->user_model->get_stats(user_id()),
            'booking_terbaru' => $this->booking_model->get_by_user(user_id()),
            'riwayat_terbaru' => $this->user_model->get_riwayat(user_id()),
        ];
        $this->load->view('user/dashboard', $data);
    }

    // ── Profil ───────────────────────────────────────────
    public function profil()
    {
        $data = [
            'judul' => 'Profil Saya — HikerBest',
            'user'  => $this->user_model->get_by_id(user_id()),
        ];
        $this->load->view('user/profil', $data);
    }

    // ── Update Profil ────────────────────────────────────
    public function update_profil()
    {
        $this->form_validation->set_rules('nama',    'Nama',    'required|min_length[3]');
        $this->form_validation->set_rules('no_telp', 'No Telp', 'permit_empty|max_length[20]');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('user/profil');
        }

        $update_data = [
            'nama'    => $this->input->post('nama',    TRUE),
            'no_telp' => $this->input->post('no_telp', TRUE),
            'alamat'  => $this->input->post('alamat',  TRUE),
        ];

        // Ganti password jika diisi
        $pw_baru = $this->input->post('password_baru');
        if (!empty($pw_baru)) {
            $update_data['password'] = password_hash($pw_baru, PASSWORD_DEFAULT);
        }

        // Upload foto
        if (!empty($_FILES['foto']['name'])) {
            $config = [
                'upload_path'   => './assets/uploads/foto/',
                'allowed_types' => 'jpg|jpeg|png|webp',
                'max_size'      => 2048,
                'file_name'     => 'user_' . user_id() . '_' . time(),
            ];
            $this->load->library('upload', $config);
            if ($this->upload->do_upload('foto')) {
                $update_data['foto'] = $this->upload->data('file_name');
            }
        }

        if ($this->user_model->update_profil(user_id(), $update_data)) {
            // Refresh session nama & foto
            $this->session->set_userdata('nama', $update_data['nama']);
            $this->session->set_flashdata('sukses', 'Profil berhasil diperbarui.');
        } else {
            $this->session->set_flashdata('error', 'Gagal memperbarui profil.');
        }
        redirect('user/profil');
    }

    // ── Riwayat Pendakian ────────────────────────────────
    public function riwayat()
    {
        $data = [
            'judul'   => 'Riwayat Pendakian — HikerBest',
            'riwayat' => $this->user_model->get_riwayat(user_id()),
        ];
        $this->load->view('user/riwayat', $data);
    }

    // ── Sertifikat ───────────────────────────────────────
    public function sertifikat()
    {
        $data = [
            'judul'       => 'Sertifikat Saya — HikerBest',
            'sertifikat'  => $this->user_model->get_sertifikat(user_id()),
        ];
        $this->load->view('user/sertifikat', $data);
    }

    public function sertifikat_detail($id)
    {
        $sertifikat = $this->user_model->get_sertifikat_by_id($id);
        if (!$sertifikat || $sertifikat->id_user != user_id()) { show_404(); }
        $this->load->view('user/sertifikat_detail', ['judul' => 'Sertifikat', 'sertifikat' => $sertifikat]);
    }

    // ── Booking user ─────────────────────────────────────
    public function booking()
    {
        $data = [
            'judul'   => 'Booking Saya — HikerBest',
            'booking' => $this->booking_model->get_by_user(user_id()),
        ];
        $this->load->view('user/booking', $data);
    }
}
