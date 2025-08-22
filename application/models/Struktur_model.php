<?php
class Struktur_model extends CI_Model {
    public function get_all($keyword = null, $status_filter = 'Semua') {
        $this->db->select('*');
        $this->db->from('struktur_organisasi');
        
        if ($keyword) {
            $this->db->like('nama', $keyword);
            $this->db->or_like('jabatan', $keyword);
        }
        
        if ($status_filter != 'Semua') {
            $this->db->where('status', $status_filter);
        }
        return $this->db->get()->result_array();
    }
    
    public function get_by_id($id) {
        return $this->db->get_where('struktur_organisasi', ['id' => $id])->row_array();
    }
    
    public function create($data) {
        $this->db->insert('struktur_organisasi', $data);
        return $this->db->insert_id();
    }
    
    public function update($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('struktur_organisasi', $data);
    }
    
    public function delete($id) {
        return $this->db->delete('struktur_organisasi', ['id' => $id]);
    }
    
    public function count_all() {
        return $this->db->count_all('struktur_organisasi');
    }
    
    public function count_active() {
        return $this->db->where('status', 'Aktif')->count_all_results('struktur_organisasi');
    }
}