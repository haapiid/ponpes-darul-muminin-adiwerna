<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kamar_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    public function get_all_kamar_with_asrama()
    {
        $this->db->select('k.*, a.nama as nama_asrama');
        $this->db->from('kamar k');
        $this->db->join('asrama a', 'k.asrama_id = a.id', 'left');
        $query = $this->db->get();
        return $query->result_array();
    }

    public function create_kamar($data)
    {
        return $this->db->insert('kamar', $data);
    }

    public function get_kamar($id)
    {
        $this->db->select('k.*, a.nama as nama_asrama');
        $this->db->from('kamar k');
        $this->db->join('asrama a', 'k.asrama_id = a.id', 'left');
        $this->db->where('k.id', $id);
        $query = $this->db->get();
        return $query->row_array();
    }

    public function update_kamar($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('kamar', $data);
    }

    public function delete_kamar($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('kamar');
    }

    public function get_penghuni_kamar($kamar_id)
    {
        $this->db->select('s.*');
        $this->db->from('santri s');
        $this->db->where('s.kamar_id', $kamar_id);
        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_kamar_with_stats($id)
    {
        $this->db->select('kamar.*, COUNT(santri.id) as jumlah_penghuni');
        $this->db->from('kamar');
        $this->db->join('santri', 'santri.kamar_id = kamar.id AND santri.status = "Aktif"', 'left');
        $this->db->where('kamar.id', $id);
        $this->db->group_by('kamar.id');
        return $this->db->get()->row_array();
    }

    public function get_by_id($id)
    {
        return $this->db->get_where('kamar', ['id' => $id])->row_array();
    }
}
