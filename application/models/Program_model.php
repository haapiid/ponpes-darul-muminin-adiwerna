<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Program_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function get_all_programs()
    {
        return $this->db->get('program')->result_array();
    }

    public function get_program_by_id($id)
    {
        return $this->db->get_where('program', ['id' => $id])->row_array();
    }

    public function add_program($data)
    {
        $this->db->insert('program', $data);
        return $this->db->insert_id();
    }

    public function update_program($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('program', $data);
    }

    public function delete_program($id)
    {
        return $this->db->delete('program', ['id' => $id]);
    }

    public function count_total_programs()
    {
        return $this->db->count_all('program');
    }

    public function count_active_programs()
    {
        $this->db->where('status', 'Aktif');
        return $this->db->count_all_results('program');
    }

    public function get_by_id($id)
    {
        return $this->db->get_where('program', ['id' => $id])->row_array();
    }

    public function count_filtered_programs($keyword = null, $jenis = null, $status = null)
    {
        if ($keyword) {
            $this->db->like('nama', $keyword);
        }
        if ($jenis && $jenis !== 'Semua') {
            $this->db->where('jenis_program', $jenis);
        }
        if ($status && $status !== 'Semua') {
            $this->db->where('status', $status);
        }
        return $this->db->count_all_results('program');
    }

    public function get_filtered_programs($limit, $start, $keyword = null, $jenis = null, $status = null)
    {
        if ($keyword) {
            $this->db->like('nama', $keyword);
        }
        if ($jenis && $jenis !== 'Semua') {
            $this->db->where('jenis_program', $jenis);
        }
        if ($status && $status !== 'Semua') {
            $this->db->where('status', $status);
        }
        return $this->db->get('program', $limit, $start)->result_array();
    }

}
