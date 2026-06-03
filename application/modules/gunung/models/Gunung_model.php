<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Model Gunung
 * Menangani semua query terkait tabel gunung, galeri, dan ulasan.
 */
class Gunung_model extends CI_Model
{
    protected $table       = 'gunung';
    protected $tbl_galeri  = 'galeri_gunung';
    protected $tbl_ulasan  = 'ulasan';

    // ── Semua gunung aktif ───────────────────────────────
    public function get_all($filter = [])
    {
        $this->db->where('status', 'aktif');
        if (!empty($filter['kesulitan'])) {
            $this->db->where('tingkat_kesulitan', $filter['kesulitan']);
        }
        if (!empty($filter['search'])) {
            $this->db->like('nama_gunung', $filter['search']);
        }
        $this->db->order_by('rating', 'DESC');
        return $this->db->get($this->table)->result();
    }

    // ── Gunung featured (rating tinggi) ─────────────────
    public function get_featured($limit = 6)
    {
        return $this->db
            ->where('status', 'aktif')
            ->order_by('rating', 'DESC')
            ->limit($limit)
            ->get($this->table)
            ->result();
    }

    // ── Detail satu gunung ───────────────────────────────
    public function get_by_id($id)
    {
        return $this->db->get_where($this->table, ['id_gunung' => $id])->row();
    }

    // ── Galeri gunung ────────────────────────────────────
    public function get_galeri($id_gunung)
    {
        return $this->db
            ->where('id_gunung', $id_gunung)
            ->order_by('urutan', 'ASC')
            ->get($this->tbl_galeri)
            ->result();
    }

    // ── Ulasan gunung ────────────────────────────────────
    public function get_ulasan($id_gunung, $limit = 5)
    {
        return $this->db
            ->select('u.*, us.nama, us.foto')
            ->from($this->tbl_ulasan . ' u')
            ->join('users us', 'us.id_user = u.id_user')
            ->where('u.id_gunung', $id_gunung)
            ->where('u.status', 'tampil')
            ->order_by('u.created_at', 'DESC')
            ->limit($limit)
            ->get()
            ->result();
    }

    // ── Rata-rata rating ─────────────────────────────────
    public function get_avg_rating($id_gunung)
    {
        $row = $this->db
            ->select_avg('rating')
            ->where('id_gunung', $id_gunung)
            ->where('status', 'tampil')
            ->get($this->tbl_ulasan)
            ->row();
        return $row ? round($row->rating, 1) : 0;
    }

    // ── Kuota tersisa ─────────────────────────────────────
    public function get_kuota_tersisa($id_gunung, $tanggal)
    {
        $gunung       = $this->get_by_id($id_gunung);
        $terpakai     = $this->db
            ->where('id_gunung', $id_gunung)
            ->where('tanggal_pendakian', $tanggal)
            ->where_in('status', ['pending','dikonfirmasi'])
            ->select_sum('jumlah_pendaki')
            ->get('booking')
            ->row()->jumlah_pendaki;
        return max(0, $gunung->kuota_per_hari - (int)$terpakai);
    }

    // ── CRUD Admin ───────────────────────────────────────
    public function insert($data)   { return $this->db->insert($this->table, $data); }
    public function update($id, $data)
    {
        return $this->db->where('id_gunung', $id)->update($this->table, $data);
    }
    public function delete($id)
    {
        return $this->db->where('id_gunung', $id)->delete($this->table);
    }
    public function count_all()     { return $this->db->count_all($this->table); }
}
