<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Peralatan_model extends CI_Model
{
    protected $table          = 'peralatan';
    protected $table_checklist = 'checklist_peralatan';

    public function get_all($kategori = null)
    {
        if ($kategori) { $this->db->where('kategori', $kategori); }
        return $this->db->order_by('kategori','ASC')->get($this->table)->result();
    }

    public function get_by_id($id)
    {
        return $this->db->get_where($this->table, ['id_peralatan' => $id])->row();
    }

    // ── Checklist user ───────────────────────────────────
    public function get_checklist($id_user, $id_booking = null)
    {
        $this->db
            ->select('p.*, cp.id_checklist, cp.sudah_disiapkan')
            ->from($this->table . ' p')
            ->join($this->table_checklist . ' cp',
                   "cp.id_peralatan = p.id_peralatan AND cp.id_user = {$id_user}"
                   . ($id_booking ? " AND cp.id_booking = {$id_booking}" : ''),
                   'left')
            ->order_by('p.kategori', 'ASC');
        return $this->db->get()->result();
    }

    public function toggle_checklist($id_user, $id_peralatan, $id_booking = null)
    {
        $where = ['id_user' => $id_user, 'id_peralatan' => $id_peralatan];
        if ($id_booking) { $where['id_booking'] = $id_booking; }

        $existing = $this->db->get_where($this->table_checklist, $where)->row();
        if ($existing) {
            $this->db->where($where)->update($this->table_checklist, [
                'sudah_disiapkan' => !$existing->sudah_disiapkan
            ]);
        } else {
            $this->db->insert($this->table_checklist, array_merge($where, ['sudah_disiapkan' => 1]));
        }
        return TRUE;
    }

    // ── CRUD Admin ───────────────────────────────────────
    public function insert($data)  { return $this->db->insert($this->table, $data); }
    public function update($id, $data)
    {
        return $this->db->where('id_peralatan', $id)->update($this->table, $data);
    }
    public function delete($id)    { return $this->db->where('id_peralatan', $id)->delete($this->table); }
    public function count_all()    { return $this->db->count_all($this->table); }
}
