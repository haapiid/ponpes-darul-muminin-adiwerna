<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Asrama_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public function get_all_asrama() {
        $query = $this->db->get('asrama');
        return $query->result_array();
    }

    public function create_asrama($upload_data) {
        $data = array(
            'nama' => $this->input->post('nama'),
            'kode_asrama' => $this->input->post('kode_asrama'),
            'jumlah_lantai' => $this->input->post('jumlah_lantai'),
            'kamar_per_lantai' => $this->input->post('kamar_per_lantai'),
            'kapasitas' => $this->input->post('kapasitas'),
            'jenis_asrama' => $this->input->post('jenis_asrama'),
            'foto_asrama' => isset($upload_data['foto_asrama']) ? $upload_data['foto_asrama'] : NULL,
            'keterangan' => $this->input->post('keterangan')
        );
        
        return $this->db->insert('asrama', $data);
    }

    public function get_asrama($id) {
        $this->db->where('id', $id);
        $query = $this->db->get('asrama');
        return $query->row_array();
    }

    public function update_asrama($id) {
        $data = array(
            'nama' => $this->input->post('nama'),
            'kode_asrama' => $this->input->post('kode_asrama'),
            'jumlah_lantai' => $this->input->post('jumlah_lantai'),
            'kamar_per_lantai' => $this->input->post('kamar_per_lantai'),
            'kapasitas' => $this->input->post('kapasitas'),
            'jenis_asrama' => $this->input->post('jenis_asrama'),
            'keterangan' => $this->input->post('keterangan')
        );
        
        $this->db->where('id', $id);
        return $this->db->update('asrama', $data);
    }

    public function delete_asrama($id) {
        $this->db->where('id', $id);
        return $this->db->delete('asrama');
    }

    public function get_stats() {
        $stats = array();
        
        $stats['total_kamar'] = $this->db->count_all('kamar');
        
        $this->db->select_sum('kapasitas');
        $stats['total_kapasitas'] = $this->db->get('kamar')->row()->kapasitas;
        
        $this->db->where('status', 'Penuh');
        $stats['kamar_terisi'] = $this->db->count_all_results('kamar');
        
        $this->db->where('status', 'Tersedia');
        $stats['kamar_kosong'] = $this->db->count_all_results('kamar');
        
        return $stats;
    }
}