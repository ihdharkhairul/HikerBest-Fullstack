<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Admin Dashboard Controller
 */
class Admin extends MX_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper(['url', 'auth']);
        $this->load->library('session');
        require_admin();
        $this->load->model('gunung/Gunung_model',   'gunung_model');
        $this->load->model('booking/Booking_model', 'booking_model');
        $this->load->model('user/User_model',       'user_model');
        $this->load->model('peralatan/Peralatan_model', 'peralatan_model');
    }

    public function dashboard()
    {
        $data = [
            'judul'            => 'Dashboard Admin — HikerBest',
            'total_gunung'     => $this->gunung_model->count_all(),
            'total_user'       => $this->user_model->count_all(),
            'total_booking'    => $this->booking_model->count_all(),
            'booking_pending'  => $this->booking_model->count_by_status('pending'),
            'booking_konfirmasi'=> $this->booking_model->count_by_status('dikonfirmasi'),
            'booking_terbaru'  => $this->booking_model->get_all(),
        ];
        $this->load->view('admin/dashboard', $data);
    }
}

// ─────────────────────────────────────────────────────────
// CRUD Gunung
// ─────────────────────────────────────────────────────────
class AdminGunung extends MX_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper(['url', 'auth']);
        $this->load->library(['session', 'form_validation']);
        require_admin();
        $this->load->model('gunung/Gunung_model', 'gunung_model');
    }

    public function index()
    {
        $this->load->view('admin/gunung_list', [
            'judul'  => 'Kelola Gunung — Admin',
            'daftar' => $this->gunung_model->get_all(),
        ]);
    }

    public function tambah()
    {
        $this->load->view('admin/gunung_form', ['judul' => 'Tambah Gunung', 'gunung' => null]);
    }

    public function simpan()
    {
        $this->form_validation->set_rules('nama_gunung',  'Nama Gunung', 'required');
        $this->form_validation->set_rules('lokasi',       'Lokasi',      'required');
        $this->form_validation->set_rules('ketinggian',   'Ketinggian',  'required|integer');
        $this->form_validation->set_rules('tingkat_kesulitan', 'Tingkat', 'required');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('admin/gunung/tambah');
        }

        $data = $this->_get_form_data();
        $this->gunung_model->insert($data);
        $this->session->set_flashdata('sukses', 'Gunung berhasil ditambahkan.');
        redirect('admin/gunung');
    }

    public function edit($id)
    {
        $gunung = $this->gunung_model->get_by_id($id);
        if (!$gunung) { show_404(); }
        $this->load->view('admin/gunung_form', ['judul' => 'Edit Gunung', 'gunung' => $gunung]);
    }

    public function update($id)
    {
        $data = $this->_get_form_data();
        $this->gunung_model->update($id, $data);
        $this->session->set_flashdata('sukses', 'Gunung berhasil diperbarui.');
        redirect('admin/gunung');
    }

    public function hapus($id)
    {
        $this->gunung_model->delete($id);
        $this->session->set_flashdata('sukses', 'Gunung berhasil dihapus.');
        redirect('admin/gunung');
    }

    private function _get_form_data()
    {
        return [
            'nama_gunung'       => $this->input->post('nama_gunung',       TRUE),
            'lokasi'            => $this->input->post('lokasi',            TRUE),
            'ketinggian'        => $this->input->post('ketinggian',        TRUE),
            'tingkat_kesulitan' => $this->input->post('tingkat_kesulitan', TRUE),
            'deskripsi'         => $this->input->post('deskripsi',         TRUE),
            'kuota_per_hari'    => $this->input->post('kuota_per_hari',    TRUE) ?: 50,
            'jalur_pendakian'   => $this->input->post('jalur_pendakian',   TRUE),
            'status'            => $this->input->post('status',            TRUE) ?: 'aktif',
        ];
    }
}

// ─────────────────────────────────────────────────────────
// CRUD Booking
// ─────────────────────────────────────────────────────────
class AdminBooking extends MX_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper(['url', 'auth']);
        $this->load->library('session');
        require_admin();
        $this->load->model('booking/Booking_model', 'booking_model');
        $this->load->model('user/User_model',       'user_model');
    }

    public function index()
    {
        $status = $this->input->get('status', TRUE);
        $this->load->view('admin/booking_list', [
            'judul'   => 'Kelola Booking — Admin',
            'daftar'  => $this->booking_model->get_all($status),
            'status'  => $status,
        ]);
    }

    public function detail($id)
    {
        $booking = $this->booking_model->get_detail($id);
        if (!$booking) { show_404(); }
        $this->load->view('admin/booking_detail', ['judul' => 'Detail Booking', 'booking' => $booking]);
    }

    public function konfirmasi($id) { $this->_update_status($id, 'dikonfirmasi', 'Booking dikonfirmasi.'); }
    public function tolak($id)      { $this->_update_status($id, 'ditolak',      'Booking ditolak.'); }
    public function selesai($id)    { $this->_update_status($id, 'selesai',      'Booking ditandai selesai.'); }

    private function _update_status($id, $status, $msg)
    {
        $this->booking_model->update_status($id, $status);
        // Jika selesai → buat riwayat & sertifikat otomatis
        if ($status === 'selesai') {
            $booking = $this->booking_model->get_detail($id);
            if ($booking) { $this->_buat_sertifikat($booking); }
        }
        $this->session->set_flashdata('sukses', $msg);
        redirect('admin/booking');
    }

    private function _buat_sertifikat($booking)
    {
        // Riwayat
        $this->db->insert('riwayat_pendakian', [
            'id_user'         => $booking->id_user,
            'id_gunung'       => $booking->id_gunung,
            'id_booking'      => $booking->id_booking,
            'tanggal_mulai'   => $booking->tanggal_pendakian,
            'tanggal_selesai' => $booking->tanggal_pendakian,
            'status'          => 'selesai',
        ]);
        $id_riwayat = $this->db->insert_id();

        // Sertifikat
        $no_sertifikat = 'CERT-HB-' . strtoupper(substr(md5($booking->id_booking . time()), 0, 10));
        $this->db->insert('sertifikat', [
            'no_sertifikat'   => $no_sertifikat,
            'id_user'         => $booking->id_user,
            'id_gunung'       => $booking->id_gunung,
            'id_riwayat'      => $id_riwayat,
            'tanggal_selesai' => $booking->tanggal_pendakian,
        ]);
    }
}

// ─────────────────────────────────────────────────────────
// CRUD User
// ─────────────────────────────────────────────────────────
class AdminUser extends MX_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper(['url', 'auth']);
        $this->load->library(['session', 'form_validation']);
        require_admin();
        $this->load->model('user/User_model', 'user_model');
    }

    public function index()
    {
        $this->load->view('admin/user_list', [
            'judul'  => 'Kelola User — Admin',
            'daftar' => $this->user_model->get_all(),
        ]);
    }

    public function tambah() { $this->load->view('admin/user_form', ['judul' => 'Tambah User', 'user' => null]); }

    public function simpan()
    {
        $this->form_validation->set_rules('nama',  'Nama',  'required');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[users.email]');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[8]');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('admin/user/tambah');
        }
        $data = [
            'nama'     => $this->input->post('nama',  TRUE),
            'email'    => $this->input->post('email', TRUE),
            'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
            'role'     => $this->input->post('role',  TRUE) ?: 'user',
        ];
        $this->user_model->insert($data);
        $this->session->set_flashdata('sukses', 'User berhasil ditambahkan.');
        redirect('admin/user');
    }

    public function edit($id)
    {
        $user = $this->user_model->get_by_id($id);
        if (!$user) { show_404(); }
        $this->load->view('admin/user_form', ['judul' => 'Edit User', 'user' => $user]);
    }

    public function update($id)
    {
        $data = [
            'nama'  => $this->input->post('nama',  TRUE),
            'email' => $this->input->post('email', TRUE),
            'role'  => $this->input->post('role',  TRUE),
        ];
        $pw = $this->input->post('password');
        if (!empty($pw)) { $data['password'] = password_hash($pw, PASSWORD_DEFAULT); }
        $this->user_model->update($id, $data);
        $this->session->set_flashdata('sukses', 'User berhasil diperbarui.');
        redirect('admin/user');
    }

    public function hapus($id)
    {
        if ($id == user_id()) {
            $this->session->set_flashdata('error', 'Tidak dapat menghapus akun sendiri.');
            redirect('admin/user');
        }
        $this->user_model->delete($id);
        $this->session->set_flashdata('sukses', 'User berhasil dihapus.');
        redirect('admin/user');
    }
}

// ─────────────────────────────────────────────────────────
// CRUD Cuaca
// ─────────────────────────────────────────────────────────
class AdminCuaca extends MX_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper(['url', 'auth']);
        $this->load->library(['session', 'form_validation']);
        require_admin();
        $this->load->model('cuaca/Cuaca_model',   'cuaca_model');
        $this->load->model('gunung/Gunung_model', 'gunung_model');
    }

    public function index()
    {
        $this->load->view('admin/cuaca_list', [
            'judul'  => 'Kelola Cuaca — Admin',
            'daftar' => $this->cuaca_model->get_all_with_gunung(),
            'gunung' => $this->gunung_model->get_all(),
        ]);
    }

    public function tambah() {
        $this->load->view('admin/cuaca_form', [
            'judul'  => 'Tambah Data Cuaca',
            'cuaca'  => null,
            'gunung' => $this->gunung_model->get_all(),
        ]);
    }

    public function simpan()
    {
        $this->form_validation->set_rules('id_gunung', 'Gunung',  'required|integer');
        $this->form_validation->set_rules('suhu',      'Suhu',    'required|numeric');
        $this->form_validation->set_rules('kondisi',   'Kondisi', 'required');
        $this->form_validation->set_rules('tanggal',   'Tanggal', 'required');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('admin/cuaca/tambah');
        }
        $data = [
            'id_gunung'  => $this->input->post('id_gunung',  TRUE),
            'suhu'       => $this->input->post('suhu',       TRUE),
            'kondisi'    => $this->input->post('kondisi',    TRUE),
            'kelembaban' => $this->input->post('kelembaban', TRUE),
            'tanggal'    => $this->input->post('tanggal',    TRUE),
        ];
        $this->cuaca_model->insert($data);
        $this->session->set_flashdata('sukses', 'Data cuaca berhasil disimpan.');
        redirect('admin/cuaca');
    }

    public function edit($id)
    {
        $cuaca = $this->cuaca_model->get_by_id($id);
        if (!$cuaca) { show_404(); }
        $this->load->view('admin/cuaca_form', [
            'judul'  => 'Edit Data Cuaca',
            'cuaca'  => $cuaca,
            'gunung' => $this->gunung_model->get_all(),
        ]);
    }

    public function update($id)
    {
        $data = [
            'id_gunung'  => $this->input->post('id_gunung',  TRUE),
            'suhu'       => $this->input->post('suhu',       TRUE),
            'kondisi'    => $this->input->post('kondisi',    TRUE),
            'kelembaban' => $this->input->post('kelembaban', TRUE),
            'tanggal'    => $this->input->post('tanggal',    TRUE),
        ];
        $this->cuaca_model->update($id, $data);
        $this->session->set_flashdata('sukses', 'Data cuaca berhasil diperbarui.');
        redirect('admin/cuaca');
    }

    public function hapus($id)
    {
        $this->cuaca_model->delete($id);
        $this->session->set_flashdata('sukses', 'Data cuaca berhasil dihapus.');
        redirect('admin/cuaca');
    }
}

// ─────────────────────────────────────────────────────────
// CRUD Peralatan
// ─────────────────────────────────────────────────────────
class AdminPeralatan extends MX_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper(['url', 'auth']);
        $this->load->library(['session', 'form_validation']);
        require_admin();
        $this->load->model('peralatan/Peralatan_model', 'peralatan_model');
    }

    public function index()
    {
        $this->load->view('admin/peralatan_list', [
            'judul'  => 'Kelola Peralatan — Admin',
            'daftar' => $this->peralatan_model->get_all(),
        ]);
    }

    public function tambah()
    {
        $this->load->view('admin/peralatan_form', ['judul' => 'Tambah Peralatan', 'peralatan' => null]);
    }

    public function simpan()
    {
        $this->form_validation->set_rules('nama_peralatan', 'Nama', 'required');
        $this->form_validation->set_rules('kategori',       'Kategori', 'required');
        $this->form_validation->set_rules('stok',           'Stok', 'required|integer');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('admin/peralatan/tambah');
        }
        $data = [
            'nama_peralatan' => $this->input->post('nama_peralatan', TRUE),
            'kategori'       => $this->input->post('kategori',       TRUE),
            'deskripsi'      => $this->input->post('deskripsi',      TRUE),
            'stok'           => $this->input->post('stok',           TRUE),
            'harga_sewa'     => $this->input->post('harga_sewa',     TRUE) ?: 0,
            'status'         => $this->input->post('stok', TRUE) > 0 ? 'tersedia' : 'habis',
        ];
        $this->peralatan_model->insert($data);
        $this->session->set_flashdata('sukses', 'Peralatan berhasil ditambahkan.');
        redirect('admin/peralatan');
    }

    public function edit($id)
    {
        $peralatan = $this->peralatan_model->get_by_id($id);
        if (!$peralatan) { show_404(); }
        $this->load->view('admin/peralatan_form', ['judul' => 'Edit Peralatan', 'peralatan' => $peralatan]);
    }

    public function update($id)
    {
        $stok = (int) $this->input->post('stok', TRUE);
        $data = [
            'nama_peralatan' => $this->input->post('nama_peralatan', TRUE),
            'kategori'       => $this->input->post('kategori',       TRUE),
            'deskripsi'      => $this->input->post('deskripsi',      TRUE),
            'stok'           => $stok,
            'harga_sewa'     => $this->input->post('harga_sewa',     TRUE) ?: 0,
            'status'         => $stok > 0 ? 'tersedia' : 'habis',
        ];
        $this->peralatan_model->update($id, $data);
        $this->session->set_flashdata('sukses', 'Peralatan berhasil diperbarui.');
        redirect('admin/peralatan');
    }

    public function hapus($id)
    {
        $this->peralatan_model->delete($id);
        $this->session->set_flashdata('sukses', 'Peralatan berhasil dihapus.');
        redirect('admin/peralatan');
    }
}
