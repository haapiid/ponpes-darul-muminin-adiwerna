<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kegiatan_model extends CI_Model
{

     public function get_all($limit = null, $offset = null)
     {
          $this->db->order_by('tanggal_mulai', 'DESC');
          if ($limit) {
               $this->db->limit($limit, $offset);
          }
          return $this->db->get('kegiatan')->result_array();
     }

     public function get_by_id($id)
     {
          return $this->db->get_where('kegiatan', ['id' => $id])->row_array();
     }

     public function insert($data)
     {
          $this->db->insert('kegiatan', $data);
          return $this->db->insert_id();
     }

     public function update($id, $data)
     {
          $this->db->where('id', $id);
          return $this->db->update('kegiatan', $data);
     }

     public function delete($id)
     {
          $this->db->where('id', $id);
          return $this->db->delete('kegiatan');
     }

     public function get_jenis_options()
     {
          return [
               'rutinitas' => 'Rutinitas Harian',
               'pembelajaran' => 'Pembelajaran',
               'ekstrakurikuler' => 'Ekstrakurikuler',
               'khusus' => 'Kegiatan Khusus'
          ];
     }

     public function count_all($jenis = null, $search = null)
     {
          if ($jenis) {
               $this->db->where('jenis_kegiatan', $jenis);
          }

          if ($search) {
               $this->db->group_start();
               $this->db->like('nama_kegiatan', $search);
               $this->db->or_like('deskripsi', $search);
               $this->db->or_like('peserta', $search);
               $this->db->group_end();
          }

          return $this->db->count_all_results('kegiatan');
     }

     public function get_filtered($limit, $start, $jenis = null, $search = null)
     {
          if ($jenis) {
               $this->db->where('jenis_kegiatan', $jenis);
          }

          if ($search) {
               $this->db->group_start();
               $this->db->like('nama_kegiatan', $search);
               $this->db->or_like('deskripsi', $search);
               $this->db->or_like('peserta', $search);
               $this->db->group_end();
          }

          $this->db->order_by('tanggal_mulai', 'DESC');
          $this->db->limit($limit, $start);
          return $this->db->get('kegiatan')->result_array();
     }
}