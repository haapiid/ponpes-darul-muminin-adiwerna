<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('User_model');
		$this->load->library('session');
		$this->load->library('form_validation');
	}

	public function login()
	{
		if ($this->session->userdata('user')) {
			redirect('dashboard');
		}

		$this->form_validation->set_rules('username', 'Username or Email', 'required');
		$this->form_validation->set_rules('password', 'Password', 'required');

		if ($this->form_validation->run() === FALSE) {
			$this->load->view('auth/login');
		} else {
			$username = $this->input->post('username');
			$password = $this->input->post('password');

			$user = $this->User_model->get_by_username_or_email($username);

			if ($user && password_verify($password, $user['password'])) {
				if ($user['status'] !== 'Aktif') {
					$this->session->set_flashdata('error', 'Akun Anda nonaktif.');
					redirect('auth/login');
				}

				$this->session->set_userdata('user', [
					'id' => $user['id'],
					'nama' => $user['nama_lengkap'],
					'username' => $user['username'],
					'role' => $user['role'],
					'email' => $user['email']
				]);

				$this->session->set_userdata('is_logged_in', true);

				switch ($user['role']) {
					case 'Administrator':
						redirect('administrator');
						break;
					case 'Pengajar':
						redirect('pengajar');
						break;
					case 'Wali Santri':
						redirect('wali_santri');
						break;
					case 'Pimpinan':
						redirect('pimpinan');
						break;
					default:
						redirect('/');
				}
			} else {
				$this->session->set_flashdata('error', 'Username/email atau password salah.');
				redirect('auth/login');
			}
		}
	}

	public function register()
	{
		if ($this->session->userdata('user')) {
			redirect('dashboard');
		}

		$this->form_validation->set_rules('nama_lengkap', 'Nama Lengkap', 'required');
		$this->form_validation->set_rules('username', 'Username', 'required|is_unique[users.username]');
		$this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[users.email]');
		$this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
		$this->form_validation->set_rules('confirm_password', 'Konfirmasi Password', 'matches[password]');

		if ($this->form_validation->run() === FALSE) {
			$this->load->view('auth/register');
		} else {
			$userData = [
				'nama_lengkap' => $this->input->post('nama_lengkap'),
				'username' => $this->input->post('username'),
				'email' => $this->input->post('email'),
				'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
				'role' => 'Wali Santri',
				'status' => 'Nonaktif',
				'foto_profil' => null,
			];

			$this->User_model->insert_user($userData);

			$this->session->set_flashdata('success', 'Pendaftaran berhasil! Akun Anda akan diaktifkan oleh admin.');
			redirect('auth/login');
		}
	}

	public function logout()
	{
		$this->session->unset_userdata('user');
		$this->session->sess_destroy();
		redirect('auth/login');
	}
}
