<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Informasi_model extends CI_Model
{

     private $table = 'informasi';

     public function get_all()
     {
          return $this->db
               ->select('informasi.*, users.nama_lengkap AS nama_pembuat')
               ->from('informasi')
               ->join('users', 'users.id = informasi.dibuat_oleh', 'left')
               ->order_by('informasi.created_at', 'DESC')
               ->get()
               ->result();
     }

     public function get_by_id($id)
     {
          return $this->db
               ->select('informasi.*, users.nama_lengkap AS nama_pembuat, users.role as role_pembuat')
               ->from('informasi')
               ->join('users', 'users.id = informasi.dibuat_oleh', 'left')
               ->where('informasi.id', $id)
               ->get()
               ->row();
     }

     public function insert($data)
     {
          return $this->db->insert($this->table, $data);
     }

     public function update($id, $data)
     {
          return $this->db->where('id', $id)->update($this->table, $data);
     }

     public function delete($id)
     {
          return $this->db->where('id', $id)->delete($this->table);
     }

     public function get_filtered(
          $keyword = null,
          $jenis = null,
          $status = null,
          $tanggal_mulai = null,
          $tanggal_selesai = null,
          $limit = 10,
          $offset = 0
     ) {
          $this->db->select('*');
          $this->db->from('informasi');

          if ($keyword) {
               $this->db->group_start();
               $this->db->like('judul', $keyword);
               $this->db->group_end();
          }

          if ($jenis) {
               $this->db->where('jenis', $jenis);
          }

          if ($status) {
               $this->db->where('is_aktif', $status);
          }

          if ($tanggal_mulai) {
               $this->db->where('tanggal_mulai >=', $tanggal_mulai);
          }
          if ($tanggal_selesai) {
               $this->db->where('tanggal_selesai <=', $tanggal_selesai);
          }

          $this->db->order_by('created_at', 'DESC');
          $this->db->limit($limit, $offset);

          return $this->db->get()->result();
     }

     public function count_all()
     {
          return $this->db->count_all('informasi');
     }

     public function count_by_jenis($jenis)
     {
          $this->db->where('jenis', $jenis);
          return $this->db->count_all_results('informasi');
     }

     public function count_by_status($status)
     {
          $this->db->where('is_aktif', $status);
          return $this->db->count_all_results('informasi');
     }

     public function get_for_visitors($keyword = null, $jenis = null, $limit = 6, $offset = 0)
     {
          $now = date('Y-m-d') . ' 23:59:59';

          $this->db->select('*');
          $this->db->from('informasi');
          $this->db->where('is_aktif', 1);
          $this->db->where('ditampilkan_mulai <=', $now);
          $this->db->group_start();
          $this->db->where('ditampilkan_sampai IS NULL');
          $this->db->or_where('ditampilkan_sampai >=', $now);
          $this->db->group_end();

          if ($keyword) {
               $this->db->group_start();
               $this->db->like('judul', $keyword);
               $this->db->or_like('isi', $keyword);
               $this->db->group_end();
          }

          if ($jenis) {
               $this->db->where('jenis', $jenis);
          }

          $this->db->order_by('ditampilkan_mulai', 'DESC');
          $this->db->limit($limit, $offset);
          return $this->db->get()->result();
     }

     public function count_all_active($keyword = null, $jenis = null)
     {
          $now = date('Y-m-d') . ' 23:59:59';

          $this->db->from('informasi');
          $this->db->where('is_aktif', 1);
          $this->db->where('ditampilkan_mulai <=', $now);
          $this->db->group_start();
          $this->db->where('ditampilkan_sampai IS NULL');
          $this->db->or_where('ditampilkan_sampai >=', $now);
          $this->db->group_end();

          if ($keyword) {
               $this->db->group_start();
               $this->db->like('judul', $keyword);
               $this->db->or_like('isi', $keyword);
               $this->db->group_end();
          }

          if ($jenis) {
               $this->db->where('jenis', $jenis);
          }

          return $this->db->count_all_results();
     }

     public function get_pengumuman_terbaru($limit = 5)
     {
          $now = date('Y-m-d') . ' 23:59:59';

          $this->db->select('*');
          $this->db->from('informasi');
          $this->db->where('jenis', 'pengumuman');
          $this->db->where('is_aktif', 1);
          $this->db->where('ditampilkan_mulai <=', $now);
          $this->db->group_start();
          $this->db->where('ditampilkan_sampai IS NULL');
          $this->db->or_where('ditampilkan_sampai >=', $now);
          $this->db->group_end();
          $this->db->order_by('ditampilkan_mulai', 'DESC');
          $this->db->limit($limit);

          return $this->db->get()->result();
     }

}
