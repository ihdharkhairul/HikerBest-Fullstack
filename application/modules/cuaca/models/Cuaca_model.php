<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cuaca_model extends CI_Model
{
    protected $table = 'cuaca';

    public function get_latest($id_gunung)
    {
        return $this->db
            ->where('id_gunung', $id_gunung)
            ->order_by('tanggal', 'DESC')
            ->limit(1)
            ->get($this->table)
            ->row();
    }

    public function get_all_by_gunung($id_gunung)
    {
        return $this->db
            ->where('id_gunung', $id_gunung)
            ->order_by('tanggal', 'DESC')
            ->get($this->table)
            ->result();
    }

    public function get_all_with_gunung()
    {
        return $this->db
            ->select('c.*, g.nama_gunung')
            ->from($this->table . ' c')
            ->join('gunung g', 'g.id_gunung = c.id_gunung')
            ->order_by('c.tanggal', 'DESC')
            ->get()
            ->result();
    }

    public function get_by_id($id)
    {
        return $this->db->get_where($this->table, ['id_cuaca' => $id])->row();
    }

    public function insert($data)  { return $this->db->insert($this->table, $data); }
    public function update($id, $data)
    {
        return $this->db->where('id_cuaca', $id)->update($this->table, $data);
    }
    public function delete($id)    { return $this->db->where('id_cuaca', $id)->delete($this->table); }
}
