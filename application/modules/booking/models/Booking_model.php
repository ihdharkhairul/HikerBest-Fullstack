<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Booking_model extends CI_Model
{
    protected $table = 'booking';

    // ── Generate kode booking unik ───────────────────────
    public function generate_kode()
    {
        do {
            $kode = 'HB-' . strtoupper(substr(md5(uniqid()), 0, 8));
        } while ($this->db->get_where($this->table, ['kode_booking' => $kode])->num_rows() > 0);
        return $kode;
    }

    // ── Buat booking baru ────────────────────────────────
    public function insert($data)
    {
        $data['kode_booking'] = $this->generate_kode();
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    // ── Booking milik user ───────────────────────────────
    public function get_by_user($id_user)
    {
        return $this->db
            ->select('b.*, g.nama_gunung, g.gambar, g.lokasi')
            ->from($this->table . ' b')
            ->join('gunung g', 'g.id_gunung = b.id_gunung')
            ->where('b.id_user', $id_user)
            ->order_by('b.created_at', 'DESC')
            ->get()
            ->result();
    }

    // ── Detail booking ────────────────────────────────────
    public function get_detail($id)
    {
        return $this->db
            ->select('b.*, g.nama_gunung, g.gambar, g.lokasi, g.ketinggian, u.nama, u.email')
            ->from($this->table . ' b')
            ->join('gunung g', 'g.id_gunung = b.id_gunung')
            ->join('users u',  'u.id_user  = b.id_user')
            ->where('b.id_booking', $id)
            ->get()
            ->row();
    }

    // ── Get by kode ───────────────────────────────────────
    public function get_by_kode($kode)
    {
        return $this->db
            ->select('b.*, g.nama_gunung, g.lokasi')
            ->from($this->table . ' b')
            ->join('gunung g', 'g.id_gunung = b.id_gunung')
            ->where('b.kode_booking', $kode)
            ->get()
            ->row();
    }

    // ── Semua booking (admin) ────────────────────────────
    public function get_all($status = null)
    {
        $this->db
            ->select('b.*, g.nama_gunung, u.nama AS nama_user, u.email')
            ->from($this->table . ' b')
            ->join('gunung g', 'g.id_gunung = b.id_gunung')
            ->join('users u',  'u.id_user  = b.id_user')
            ->order_by('b.created_at', 'DESC');
        if ($status) { $this->db->where('b.status', $status); }
        return $this->db->get()->result();
    }

    // ── Update status ─────────────────────────────────────
    public function update_status($id, $status)
    {
        return $this->db
            ->where('id_booking', $id)
            ->update($this->table, ['status' => $status]);
    }

    // ── Batalkan (oleh user) ─────────────────────────────
    public function batalkan($id, $id_user)
    {
        return $this->db
            ->where('id_booking', $id)
            ->where('id_user', $id_user)
            ->where('status', 'pending')
            ->update($this->table, ['status' => 'dibatalkan']);
    }

    // ── Stat dashboard ───────────────────────────────────
    public function count_by_status($status)
    {
        return $this->db->where('status', $status)->count_all_results($this->table);
    }

    public function count_all() { return $this->db->count_all($this->table); }
}
