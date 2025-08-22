<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Profile extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('user')) {
            redirect('auth/login');
        }

        $this->load->model('User_model');
        $this->load->library('form_validation');
    }

    public function index()
    {
        $user_id = $this->session->userdata('user')['id'];
        $data['title'] = 'Kelola Profil';
        $data['user'] = $this->User_model->get_user_by_id($user_id);

        $this->load->view('layouts/header', $data);
        $this->load->view('profile/index', $data);
        $this->load->view('layouts/footer');
    }

    public function update()
    {
        $user_id = $this->session->userdata('user')['id'];
        $user = $this->User_model->get_user_by_id($user_id);

        $this->form_validation->set_rules('nama_lengkap', 'Nama Lengkap', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');

        if ($this->form_validation->run() === FALSE) {
            $this->index();
        } else {
            $data = [
                'nama_lengkap' => $this->input->post('nama_lengkap'),
                'email'        => $this->input->post('email'),
            ];

            if ($this->input->post('password')) {
                $data['password'] = password_hash($this->input->post('password'), PASSWORD_DEFAULT);
            }

            if ($_FILES['foto_profil']['name']) {
                $config['upload_path'] = './uploads/profile/';
                $config['allowed_types'] = 'jpg|jpeg|png';
                $config['max_size'] = 2048;
                $config['file_name'] = 'profile_' . $user_id;

                $this->load->library('upload', $config);
                if ($this->upload->do_upload('foto_profil')) {
                    $upload_data = $this->upload->data();
                    $data['foto_profil'] = 'uploads/profile/' . $upload_data['file_name'];
                } else {
                    $this->session->set_flashdata('error', $this->upload->display_errors());
                    redirect('profile');
                }
            }

            $this->User_model->update_profile($user_id, $data);
            $this->session->set_flashdata('success', 'Profil berhasil diperbarui.');
            redirect('profile');
        }
    }
}
