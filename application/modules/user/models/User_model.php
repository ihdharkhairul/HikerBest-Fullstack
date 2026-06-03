<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model
{
    protected $table = 'users';

    public function get_by_id($id)
    {
        return $this->db->get_where($this->table, ['id_user' => $id])->row();
    }

    public function update_profil($id, $data)
    {
        return $this->db->where('id_user', $id)->update($this->table, $data);
    }

    public function get_riwayat($id_user)
    {
        return $this->db
            ->select('r.*, g.nama_gunung, g.gambar, g.lokasi, g.ketinggian')
            ->from('riwayat_pendakian r')
            ->join('gunung g', 'g.id_gunung = r.id_gunung')
            ->where('r.id_user', $id_user)
            ->order_by('r.tanggal_mulai', 'DESC')
            ->get()
            ->result();
    }

    public function get_sertifikat($id_user)
    {
        return $this->db
            ->select('s.*, g.nama_gunung, g.lokasi, g.ketinggian')
            ->from('sertifikat s')
            ->join('gunung g', 'g.id_gunung = s.id_gunung')
            ->where('s.id_user', $id_user)
            ->order_by('s.created_at', 'DESC')
            ->get()
            ->result();
    }

    public function get_sertifikat_by_id($id)
    {
        return $this->db
            ->select('s.*, g.nama_gunung, g.lokasi, g.ketinggian, u.nama, u.email')
            ->from('sertifikat s')
            ->join('gunung g', 'g.id_gunung = s.id_gunung')
            ->join('users u',  'u.id_user = s.id_user')
            ->where('s.id_sertifikat', $id)
            ->get()
            ->row();
    }

    // ── Statistik dashboard user ─────────────────────────
    public function get_stats($id_user)
    {
        return [
            'total_pendakian' => $this->db->where('id_user', $id_user)->count_all_results('riwayat_pendakian'),
            'total_booking'   => $this->db->where('id_user', $id_user)->count_all_results('booking'),
            'total_sertifikat'=> $this->db->where('id_user', $id_user)->count_all_results('sertifikat'),
            'booking_pending' => $this->db->where(['id_user' => $id_user, 'status' => 'pending'])->count_all_results('booking'),
        ];
    }

    // ── Admin — CRUD ─────────────────────────────────────
    public function get_all()   { return $this->db->order_by('created_at','DESC')->get($this->table)->result(); }
    public function insert($data) { return $this->db->insert($this->table, $data); }
    public function update($id, $data) { return $this->db->where('id_user', $id)->update($this->table, $data); }
    public function delete($id) { return $this->db->where('id_user', $id)->delete($this->table); }
    public function count_all() { return $this->db->count_all($this->table); }
}
