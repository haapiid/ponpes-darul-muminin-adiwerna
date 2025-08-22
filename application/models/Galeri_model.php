<?php
class Galeri_model extends CI_Model
{
    public function get_all($keyword = null, $status_filter = 'Semua')
    {
        $this->db->select('*');
        $this->db->from('galeri');

        if ($keyword) {
            $this->db->like('judul', $keyword);
        }

        if ($status_filter != 'Semua') {
            $this->db->where('status', $status_filter);
        }

        $this->db->order_by('tanggal', 'DESC');
        return $this->db->get()->result_array();
    }

    public function get_by_id($id)
    {
        return $this->db->get_where('galeri', ['id' => $id])->row_array();
    }

    public function create($data)
    {
        $this->db->insert('galeri', $data);
        return $this->db->insert_id();
    }

    public function update($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('galeri', $data);
    }

    public function delete($id)
    {
        return $this->db->delete('galeri', ['id' => $id]);
    }

    public function count_all()
    {
        return $this->db->count_all('galeri');
    }

    public function count_active()
    {
        return $this->db->where('status', 'Aktif')->count_all_results('galeri');
    }

    public function get_active_galeri($limit = null)
    {
        $this->db->where('status', 'Aktif');
        $this->db->order_by('tanggal', 'DESC');
        if ($limit) {
            $this->db->limit($limit);
        }
        return $this->db->get('galeri')->result_array();
    }

    public function get_active_struktur($limit = null)
    {
        $this->db->where('status', 'Aktif');
        $this->db->order_by('urutan', 'ASC');
        if ($limit) {
            $this->db->limit($limit);
        }
        return $this->db->get('struktur_organisasi')->result_array();
    }

    public function get_latest_gallery($limit = 4)
    {
        $this->db->where('status', 'Aktif');
        $this->db->order_by('tanggal', 'DESC');
        $this->db->limit($limit);
        return $this->db->get('galeri')->result_array();
    }
}