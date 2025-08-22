<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->library('form_validation');
    }

    public function index()
    {
        $this->load->library('pagination');
        $data['title'] = 'User Management';

        $keyword = $this->input->get('keyword');
        $role = $this->input->get('role');
        $status = $this->input->get('status');
        $page = $this->input->get('page') ?? 0;
        $per_page = 15;

        $total_rows = $this->User_model->count_filtered_users($keyword, $role, $status);

        $config['base_url'] = base_url('administrator/user');
        $config['total_rows'] = $total_rows;
        $config['per_page'] = $per_page;
        $config['page_query_string'] = TRUE;
        $config['query_string_segment'] = 'page';
        $config['reuse_query_string'] = TRUE;

        $config['full_tag_open'] = '<ul class="flex justify-center gap-1 mt-4">';
        $config['full_tag_close'] = '</ul>';
        $config['first_link'] = 'First';
        $config['last_link'] = 'Last';
        $config['first_tag_open'] = '<li>';
        $config['first_tag_close'] = '</li>';
        $config['last_tag_open'] = '<li>';
        $config['last_tag_close'] = '</li>';
        $config['next_tag_open'] = '<li>';
        $config['next_tag_close'] = '</li>';
        $config['prev_tag_open'] = '<li>';
        $config['prev_tag_close'] = '</li>';
        $config['cur_tag_open'] = '<li><span class="bg-blue-600 text-white px-3 py-1 rounded">';
        $config['cur_tag_close'] = '</span></li>';
        $config['num_tag_open'] = '<li>';
        $config['num_tag_close'] = '</li>';
        $config['attributes'] = ['class' => 'px-3 py-1 border rounded hover:bg-gray-100'];

        $this->pagination->initialize($config);

        $data['users'] = $this->User_model->get_filtered_users($per_page, $page, $keyword, $role, $status);
        $data['pagination'] = $this->pagination->create_links();

        $data['keyword'] = $keyword;
        $data['role_filter'] = $role;
        $data['status_filter'] = $status;
        $data['total_filtered'] = $total_rows;
        $data['from'] = $total_rows > 0 ? ($page + 1) : 0;
        $data['to'] = $page + count($data['users']);

        $data['roles'] = ['Admin', 'Staff', 'Pengajar'];
        $data['status_options'] = ['Active', 'Nonactive'];

        $this->load->view('layouts/header', $data);
        $this->load->view('user/index', $data);
        $this->load->view('layouts/footer');
    }

    public function create()
    {
        $data['title'] = 'Tambah User Baru';
        $data['roles'] = $this->User_model->get_roles();
        $data['status_options'] = $this->User_model->get_status_options();

        $this->form_validation->set_rules('nama_lengkap', 'Nama Lengkap', 'required');
        $this->form_validation->set_rules('username', 'Username', 'required|is_unique[users.username]');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[users.email]');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
        $this->form_validation->set_rules('confirm_password', 'Konfirmasi Password', 'matches[password]');
        $this->form_validation->set_rules('role', 'Role', 'required');
        $this->form_validation->set_rules('status', 'Status', 'required');

        if ($this->form_validation->run() === FALSE) {
            $this->load->view('layouts/header', $data);
            $this->load->view('user/tambah', $data);
            $this->load->view('layouts/footer');
        } else {
            $userData = [
                'nama_lengkap' => $this->input->post('nama_lengkap'),
                'username' => $this->input->post('username'),
                'email' => $this->input->post('email'),
                'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
                'role' => $this->input->post('role'),
                'status' => $this->input->post('status'),
                'foto_profil' => null,
            ];

            $this->User_model->insert_user($userData);
            $this->session->set_flashdata('success', 'User berhasil ditambahkan.');
            redirect('user');
        }
    }

    public function edit($id)
    {
        $data['title'] = 'Edit User';
        $data['user'] = $this->User_model->get_user_by_id($id);
        $data['roles'] = $this->User_model->get_roles();
        $data['status_options'] = $this->User_model->get_status_options();

        if (!$data['user']) {
            show_404();
        }

        $this->form_validation->set_rules('nama_lengkap', 'Nama Lengkap', 'required');
        $this->form_validation->set_rules('role', 'Role', 'required');
        $this->form_validation->set_rules('status', 'Status', 'required');

        if ($this->form_validation->run() === FALSE) {
            $this->load->view('layouts/header', $data);
            $this->load->view('user/edit', $data);
            $this->load->view('layouts/footer');
        } else {
            $updateData = [
                'nama_lengkap' => $this->input->post('nama_lengkap'),
                'role' => $this->input->post('role'),
                'status' => $this->input->post('status'),
            ];

            $password = $this->input->post('password');
            if ($password) {
                $updateData['password'] = password_hash($password, PASSWORD_DEFAULT);
            }

            $this->User_model->update_user($id, $updateData);
            $this->session->set_flashdata('success', 'User berhasil diperbarui.');
            redirect('user');
        }
    }

    public function delete($id)
    {
        $this->User_model->delete_user($id);
        $this->session->set_flashdata('success', 'User berhasil dihapus.');
        redirect('user');
    }
}
