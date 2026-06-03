<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Modul  : auth
 * Controller : Auth
 * Fungsi  : Login, Register, Logout, Session Management
 */
class Auth extends MX_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('auth/Auth_model', 'auth_model');
        $this->load->library(['session', 'form_validation']);
        $this->load->helper(['url', 'auth']);
        $this->load->database();
    }

    // ── Tampilkan form login ─────────────────────────────
    public function login()
    {
        // Kalau sudah login, redirect sesuai role
        if (is_logged_in()) {
            redirect(is_admin() ? 'admin/dashboard' : 'user/dashboard');
        }
        $this->load->view('auth/login', ['judul' => 'Login — HikerBest']);
    }

    // ── Proses login ─────────────────────────────────────
    public function proses_login()
    {
        $this->form_validation->set_rules('email',    'Email',    'required|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('login');
        }

        $email    = $this->input->post('email',    TRUE);
        $password = $this->input->post('password', TRUE);
        $user     = $this->auth_model->get_user_by_email($email);

        if ($user && password_verify($password, $user->password)) {
            // Set session
            $this->session->set_userdata([
                'logged_in' => TRUE,
                'id_user'   => $user->id_user,
                'nama'      => $user->nama,
                'email'     => $user->email,
                'role'      => $user->role,
                'foto'      => $user->foto,
            ]);

            $this->session->set_flashdata('sukses', 'Selamat datang, ' . $user->nama . '!');
            redirect($user->role === 'admin' ? 'admin/dashboard' : 'user/dashboard');
        }

        $this->session->set_flashdata('error', 'Email atau password salah.');
        redirect('login');
    }

    // ── Tampilkan form register ──────────────────────────
    public function register()
    {
        if (is_logged_in()) { redirect('user/dashboard'); }
        $this->load->view('auth/register', ['judul' => 'Daftar — HikerBest']);
    }

    // ── Proses register ───────────────────────────────────
    public function proses_register()
    {
        $this->form_validation->set_rules('nama',             'Nama',            'required|min_length[3]|max_length[100]');
        $this->form_validation->set_rules('email',            'Email',           'required|valid_email|is_unique[users.email]');
        $this->form_validation->set_rules('password',         'Password',        'required|min_length[8]');
        $this->form_validation->set_rules('konfirmasi_pass',  'Konfirmasi Pass', 'required|matches[password]');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('register');
        }

        $data = [
            'nama'     => $this->input->post('nama',     TRUE),
            'email'    => $this->input->post('email',    TRUE),
            'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
            'role'     => 'user',
        ];

        if ($this->auth_model->insert_user($data)) {
            $this->session->set_flashdata('sukses', 'Registrasi berhasil! Silakan login.');
            redirect('login');
        }

        $this->session->set_flashdata('error', 'Registrasi gagal. Coba lagi.');
        redirect('register');
    }

    // ── Logout ────────────────────────────────────────────
    public function logout()
    {
        $this->session->sess_destroy();
        $this->session->set_flashdata('sukses', 'Anda telah keluar dari sistem.');
        redirect('login');
    }
}
