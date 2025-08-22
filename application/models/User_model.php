<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User_model extends CI_Model
{
    private $table = 'users';

    public function get_all_users()
    {
        return $this->db->get($this->table)->result_array();
    }

    public function get_user_by_id($id)
    {
        return $this->db->get_where($this->table, ['id' => $id])->row_array();
    }

    public function insert_user($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function update_user($id, $data)
    {
        return $this->db->where('id', $id)->update($this->table, $data);
    }

    public function delete_user($id)
    {
        return $this->db->delete($this->table, ['id' => $id]);
    }

    public function get_roles()
    {
        return ['Administrator', 'Wali Santri', 'Pengajar', 'Pimpinan'];
    }

    public function get_status_options()
    {
        return ['Aktif', 'Nonaktif'];
    }

    public function get_by_username_or_email($usernameOrEmail)
    {
        return $this->db->where('username', $usernameOrEmail)
            ->or_where('email', $usernameOrEmail)
            ->get('users')
            ->row_array();
    }

    public function update_profile($id, $data)
    {
        return $this->db->update('users', $data, ['id' => $id]);
    }

    public function count_filtered_users($keyword = null, $role = null, $status = null)
    {
        if ($keyword) {
            $this->db->group_start()
                ->like('nama_lengkap', $keyword)
                ->or_like('email', $keyword)
                ->group_end();
        }
        if ($role && $role !== 'Semua') {
            $this->db->where('role', $role);
        }
        if ($status && $status !== 'Semua') {
            $this->db->where('status', $status);
        }
        return $this->db->count_all_results('users');
    }

    public function get_filtered_users($limit, $start, $keyword = null, $role = null, $status = null)
    {
        if ($keyword) {
            $this->db->group_start()
                ->like('nama_lengkap', $keyword)
                ->or_like('email', $keyword)
                ->group_end();
        }
        if ($role && $role !== 'Semua') {
            $this->db->where('role', $role);
        }
        if ($status && $status !== 'Semua') {
            $this->db->where('status', $status);
        }

        $this->db->order_by('created_at', 'DESC');
        return $this->db->get('users', $limit, $start)->result_array();
    }

}
