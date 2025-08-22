<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Galeri extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Galeri_model');
		$this->load->library('form_validation');
		$this->load->helper('file');
	}

	public function index()
	{
		$keyword = $this->input->get('keyword');
		$status_filter = $this->input->get('status') ? $this->input->get('status') : 'Semua';

		$data['galeri'] = $this->Galeri_model->get_all($keyword, $status_filter);
		$data['total_galeri'] = $this->Galeri_model->count_all();
		$data['active_galeri'] = $this->Galeri_model->count_active();
		$data['keyword'] = $keyword;
		$data['status_filter'] = $status_filter;

		$this->load->view('layouts/header', $data);
		$this->load->view('galeri/index', $data);
		$this->load->view('layouts/footer');
	}

	public function tambah()
	{
		$this->form_validation->set_rules('judul', 'Judul', 'required');
		$this->form_validation->set_rules('tanggal', 'Tanggal', 'required');

		if ($this->form_validation->run() === FALSE) {
			$this->load->view('layouts/header');
			$this->load->view('galeri/tambah');
			$this->load->view('layouts/footer');
		} else {
			$config['upload_path'] = './uploads/galeri/';
			$config['allowed_types'] = 'jpg|jpeg|png|gif';
			$config['max_size'] = 2048;

			$this->load->library('upload', $config);

			$data = [
				'judul' => $this->input->post('judul'),
				'tanggal' => $this->input->post('tanggal'),
				'status' => $this->input->post('status')
			];

			if ($this->upload->do_upload('gambar')) {
				$upload_data = $this->upload->data();
				$data['gambar'] = $upload_data['file_name'];
			} else {
				$this->session->set_flashdata('error', $this->upload->display_errors());
				redirect('administrator/galeri/tambah');
			}

			$this->Galeri_model->create($data);
			$this->session->set_flashdata('success', 'Galeri berhasil ditambahkan');
			redirect('administrator/galeri');
		}
	}

	public function edit($id)
	{
		$data['galeri'] = $this->Galeri_model->get_by_id($id);

		$this->form_validation->set_rules('judul', 'Judul', 'required');
		$this->form_validation->set_rules('tanggal', 'Tanggal', 'required');

		if ($this->form_validation->run() === FALSE) {
			$this->load->view('layouts/header');
			$this->load->view('galeri/edit', $data);
			$this->load->view('layouts/footer');
		} else {
			$config['upload_path'] = './uploads/galeri/';
			$config['allowed_types'] = 'jpg|jpeg|png|gif';
			$config['max_size'] = 2048;

			$this->load->library('upload', $config);

			$update_data = [
				'judul' => $this->input->post('judul'),
				'tanggal' => $this->input->post('tanggal'),
				'status' => $this->input->post('status')
			];

			if ($this->upload->do_upload('gambar')) {
				if ($data['galeri']['gambar']) {
					unlink('./uploads/galeri/' . $data['galeri']['gambar']);
				}

				$upload_data = $this->upload->data();
				$update_data['gambar'] = $upload_data['file_name'];
			}

			$this->Galeri_model->update($id, $update_data);
			$this->session->set_flashdata('success', 'Galeri berhasil diperbarui');
			redirect('administrator/galeri');
		}
	}

	public function load_more()
	{
		$page = $this->input->get('page', 1);
		$perPage = 8;

		$this->db->limit($perPage, ($page - 1) * $perPage);
		$galeri = $this->db->get('galeri')->result_array();

		header('Content-Type: application/json');
		echo json_encode($galeri);
	}

	public function hapus($id)
	{
		$galeri = $this->Galeri_model->get_by_id($id);

		if ($galeri['gambar']) {
			unlink('./uploads/galeri/' . $galeri['gambar']);
		}

		$this->Galeri_model->delete($id);
		$this->session->set_flashdata('success', 'Galeri berhasil dihapus');
		redirect('administrator/galeri');
	}

	public function lihat($id)
	{
		$data['galeri'] = $this->Galeri_model->get_by_id($id);
		$this->load->view('galeri/lihat', $data);
	}
}
