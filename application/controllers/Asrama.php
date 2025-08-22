<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Asrama extends CI_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Asrama_model');
		$this->load->model('Kamar_model');
		$this->load->model('Santri_model');
		$this->load->library('form_validation');
	}

	public function index()
	{
		$data['title'] = 'Manajemen Asrama';
		$data['asrama'] = $this->Asrama_model->get_all_asrama();
		$data['kamar'] = $this->Kamar_model->get_all_kamar_with_asrama();
		$data['santri'] = $this->Santri_model->get_all_santri_with_kamar();
		$data['stats'] = $this->Asrama_model->get_stats();

		$this->load->view('layouts/header', $data);
		$this->load->view('asrama/index', $data);
		$this->load->view('layouts/footer');
	}

	public function tambah_asrama()
	{
		$data['title'] = 'Tambah Asrama Baru';

		$this->form_validation->set_rules('nama', 'Nama Asrama', 'required');
		$this->form_validation->set_rules('kode_asrama', 'Kode Asrama', 'required');

		if ($this->form_validation->run() === FALSE) {
			$this->load->view('layouts/header', $data);
			$this->load->view('asrama/tambah-asrama', $data);
			$this->load->view('layouts/footer');
		} else {
			$config['upload_path'] = './uploads/asrama/';
			$config['allowed_types'] = 'jpg|jpeg|png';
			$config['max_size'] = 2048;

			$this->load->library('upload', $config);

			$upload_data = array();

			if ($this->upload->do_upload('foto_asrama')) {
				$upload_data['foto_asrama'] = $this->upload->data('file_name');
			}

			$this->Asrama_model->create_asrama($upload_data);
			$this->session->set_flashdata('success', 'Asrama baru berhasil ditambahkan');
			redirect('asrama');
		}
	}

	public function tambah_kamar()
	{
		$data['title'] = 'Tambah Kamar Baru';
		$data['asrama_list'] = $this->Asrama_model->get_all_asrama();

		$this->form_validation->set_rules('nomor', 'Nomor Kamar', 'required|numeric');
		$this->form_validation->set_rules('asrama_id', 'Asrama', 'required');

		if ($this->form_validation->run() === FALSE) {
			$this->load->view('layouts/header', $data);
			$this->load->view('asrama/tambah-kamar', $data);
			$this->load->view('layouts/footer');
		} else {
			$fasilitas = implode(',', $this->input->post('fasilitas'));

			$data = array(
				'nomor' => $this->input->post('nomor'),
				'asrama_id' => $this->input->post('asrama_id'),
				'kapasitas' => $this->input->post('kapasitas'),
				'fasilitas' => $fasilitas,
				'status' => $this->input->post('status'),
				'keterangan' => $this->input->post('keterangan')
			);

			$this->Kamar_model->create_kamar($data);
			$this->session->set_flashdata('success', 'Kamar baru berhasil ditambahkan');
			redirect('asrama');
		}
	}

	public function edit_asrama($id)
	{
		$data['title'] = 'Edit Data Asrama';
		$data['asrama'] = $this->Asrama_model->get_asrama($id);

		if (empty($data['asrama'])) {
			show_404();
		}

		$this->form_validation->set_rules('nama', 'Nama Asrama', 'required');
		$this->form_validation->set_rules('kode_asrama', 'Kode Asrama', 'required');

		if ($this->form_validation->run() === FALSE) {
			$this->load->view('layouts/header', $data);
			$this->load->view('asrama/edit-asrama', $data);
			$this->load->view('layouts/footer');
		} else {
			$this->Asrama_model->update_asrama($id);
			$this->session->set_flashdata('success', 'Data asrama berhasil diperbarui');
			redirect('asrama');
		}
	}

	public function edit_kamar($id)
	{
		$data['title'] = 'Edit Data Kamar';
		$data['kamar'] = $this->Kamar_model->get_kamar_with_stats($id);
		$data['asrama_list'] = $this->Asrama_model->get_all_asrama();

		if (empty($data['kamar'])) {
			show_404();
		}

		$this->form_validation->set_rules('nomor', 'Nomor Kamar', 'required|numeric');
		$this->form_validation->set_rules('asrama_id', 'Asrama', 'required');

		if ($this->form_validation->run() === FALSE) {
			$this->load->view('layouts/header', $data);
			$this->load->view('asrama/edit-kamar', $data);
			$this->load->view('layouts/footer');
		} else {
			$fasilitas = $this->input->post('fasilitas') ? implode(',', $this->input->post('fasilitas')) : '';

			$data = array(
				'nomor' => $this->input->post('nomor'),
				'asrama_id' => $this->input->post('asrama_id'),
				'kapasitas' => $this->input->post('kapasitas'),
				'fasilitas' => $fasilitas,
				'status' => $this->input->post('status'),
				'keterangan' => $this->input->post('keterangan'),
				'updated_at' => date('Y-m-d H:i:s')
			);

			$this->Kamar_model->update_kamar($id, $data);

			if (in_array($data['status'], ['Dalam Perbaikan', 'Tidak Tersedia'])) {
				$this->Santri_model->update_santri_by_kamar($id, ['status' => 'Ditangguhkan']);
			} elseif ($data['status'] == 'Tersedia') {
				$this->Santri_model->update_santri_by_kamar($id, ['status' => 'Aktif']);
			}

			$this->session->set_flashdata('success', 'Data kamar berhasil diperbarui');
			redirect('asrama');
		}
	}

	public function delete_asrama($id)
	{
		$this->Asrama_model->delete_asrama($id);
		$this->session->set_flashdata('success', 'Asrama berhasil dihapus');
		redirect('asrama');
	}

	public function delete_kamar($id)
	{
		$this->Kamar_model->delete_kamar($id);
		$this->session->set_flashdata('success', 'Kamar berhasil dihapus');
		redirect('asrama');
	}

	public function lihat_penghuni($id)
	{
		$data['title'] = 'Detail Penghuni Asrama';
		$data['santri'] = $this->Santri_model->get_santri_with_kamar($id);

		if (empty($data['santri'])) {
			show_404();
		}

		$this->load->view('layouts/header', $data);
		$this->load->view('asrama/lihat-penghuni', $data);
		$this->load->view('layouts/footer');
	}

	public function edit_penghuni($id)
	{
		$data['title'] = 'Edit Data Penghuni';
		$data['santri'] = $this->Santri_model->get_santri_with_kamar($id);
		$data['asrama_list'] = $this->Asrama_model->get_all_asrama();
		$data['kamar_list'] = $this->Kamar_model->get_all_kamar_with_asrama();

		if (empty($data['santri'])) {
			show_404();
		}

		$this->form_validation->set_rules('nama', 'Nama Santri', 'required');
		$this->form_validation->set_rules('nis', 'NIS', 'required');

		if ($this->form_validation->run() === FALSE) {
			$this->load->view('layouts/header', $data);
			$this->load->view('asrama/edit-penghuni', $data);
			$this->load->view('layouts/footer');
		} else {
			$config['upload_path'] = './uploads/santri/';
			$config['allowed_types'] = 'jpg|jpeg|png';
			$config['max_size'] = 2048;

			$this->load->library('upload', $config);

			$upload_data = array();

			if ($this->upload->do_upload('foto')) {
				if (!empty($data['santri']['foto'])) {
					unlink('./uploads/santri/' . $data['santri']['foto']);
				}
				$upload_data['foto'] = $this->upload->data('file_name');
			}

			$data = array(
				'nama' => $this->input->post('nama'),
				'nis' => $this->input->post('nis'),
				'kamar_id' => $this->input->post('kamar_id'),
				'status' => $this->input->post('status'),
				'keterangan' => $this->input->post('keterangan')
			);

			$this->Santri_model->update_santri($id, array_merge($data, $upload_data));
			$this->session->set_flashdata('success', 'Data santri berhasil diperbarui');
			redirect('asrama');
		}
	}
}
