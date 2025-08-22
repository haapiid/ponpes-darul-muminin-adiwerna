<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Santri extends CI_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Santri_model');
		$this->load->model('Kamar_model');
		$this->load->model('Program_model');
		$this->load->model('Akademik_model');
		$this->load->library('form_validation');
		$this->load->helper('document');
		$this->load->helper('santri');
	}

	public function index()
	{
		$this->load->library('pagination');
		$user = $this->session->userdata('user');
		$data['title'] = 'Manajemen Santri';

		$keyword = $this->input->get('keyword');
		$asrama = $this->input->get('asrama');
		$page = $this->input->get('page') ?? 0;
		$per_page = 5;

		$total_rows = $this->Santri_model->count_filtered_santri($keyword, $asrama);

		$config = [
			'base_url' => base_url('administrator/santri'),
			'total_rows' => $total_rows,
			'per_page' => $per_page,
			'page_query_string' => true,
			'query_string_segment' => 'page',
			'reuse_query_string' => true,

			'full_tag_open' => '<ul class="flex justify-center gap-1 mt-4">',
			'full_tag_close' => '</ul>',
			'first_link' => 'First',
			'last_link' => 'Last',
			'first_tag_open' => '<li>',
			'first_tag_close' => '</li>',
			'last_tag_open' => '<li>',
			'last_tag_close' => '</li>',
			'next_tag_open' => '<li>',
			'next_tag_close' => '</li>',
			'prev_tag_open' => '<li>',
			'prev_tag_close' => '</li>',
			'cur_tag_open' => '<li><span class="bg-blue-600 text-white px-3 py-1 rounded">',
			'cur_tag_close' => '</span></li>',
			'num_tag_open' => '<li>',
			'num_tag_close' => '</li>',
			'attributes' => ['class' => 'px-3 py-1 border rounded hover:bg-gray-100'],
		];

		$this->pagination->initialize($config);

		$data['santri'] = $this->Santri_model->get_filtered_santri($per_page, $page, $keyword, $asrama);
		$data['pagination'] = $this->pagination->create_links();
		$data['stats'] = $this->Santri_model->get_stats();
		$data['asrama_list'] = $this->Santri_model->get_all_asrama();

		$data['keyword'] = $keyword;
		$data['asrama_filter'] = $asrama;
		$data['from'] = $total_rows > 0 ? ($page + 1) : 0;
		$data['to'] = $page + count($data['santri']);
		$data['total_filtered'] = $total_rows;

		$this->load->view('layouts/header', $data);
		$this->load->view('santri/index', $data);
		$this->load->view('layouts/footer');
	}


	public function tambah()
	{
		$data['title'] = 'Tambah Santri Baru';
		$data['kamars'] = $this->Kamar_model->get_all_kamar_with_asrama();
		$data['programs'] = $this->Program_model->get_all_programs();

		$this->form_validation->set_rules('nis', 'NIS', 'required|numeric');
		$this->form_validation->set_rules('nama', 'Nama Lengkap', 'required');

		if ($this->form_validation->run() === FALSE) {
			$this->load->view('layouts/header', $data);
			$this->load->view('santri/tambah', $data);
			$this->load->view('layouts/footer');
		} else {
			$config['upload_path'] = './uploads/santri/';
			$config['allowed_types'] = 'jpg|jpeg|png|pdf';
			$config['max_size'] = 2048;

			$this->load->library('upload', $config);

			$upload_data = array();

			if ($this->upload->do_upload('foto')) {
				$upload_data['foto'] = $this->upload->data('file_name');
			}

			$this->Santri_model->create_santri($upload_data);
			$this->session->set_flashdata('success', 'Santri baru berhasil ditambahkan');
			redirect('santri');
		}
	}

	public function lihat($id)
	{
		$data['title'] = 'Detail Santri';
		$data['santri'] = $this->Santri_model->get_santri_with_relations($id);

		if (empty($data['santri'])) {
			show_404();
		}

		$this->load->view('layouts/header', $data);
		$this->load->view('santri/lihat', $data);
		$this->load->view('layouts/footer');
	}

	public function edit($id)
	{
		$data['title'] = 'Edit Data Santri';
		$data['santri'] = $this->Santri_model->get_santri($id);
		$data['programs'] = $this->Program_model->get_all_programs();
		$data['kamars'] = $this->Kamar_model->get_all_kamar_with_asrama();

		$data['pengajars'] = $this->db
			->select('id, nama_lengkap as nama')
			->from('users')
			->where('role', 'Pengajar')
			->get()
			->result_array();

		if (empty($data['santri'])) {
			show_404();
		}

		$this->form_validation->set_rules('nis', 'NIS', 'required|numeric');
		$this->form_validation->set_rules('nama', 'Nama Lengkap', 'required');
		$this->form_validation->set_rules('kamar_id', 'Kamar', 'required');

		if ($this->form_validation->run() === FALSE) {
			$this->load->view('layouts/header', $data);
			$this->load->view('santri/edit', $data);
			$this->load->view('layouts/footer');
		} else {
			$kamar_baru_id = $this->input->post('kamar_id');
			$kamar_lama_id = $data['santri']['kamar_id'];

			if ($kamar_baru_id != $kamar_lama_id) {
				$this->load->model('Kamar_model');
				$this->load->model('Santri_model');

				$kamar = $this->Kamar_model->get_by_id($kamar_baru_id);
				$jumlah_penghuni = $this->Santri_model->count_by_kamar($kamar_baru_id);

				if ($jumlah_penghuni >= $kamar['kapasitas']) {
					$this->session->set_flashdata('error', 'Kamar penuh. Silakan pilih kamar lain.');
					redirect('santri/edit/' . $id);
					return;
				}
			}

			$config['upload_path'] = './uploads/santri/';
			$config['allowed_types'] = 'jpg|jpeg|png|pdf';
			$config['max_size'] = 2048;

			$this->load->library('upload', $config);

			$upload_data = [];
			$files = ['foto', 'kartu_keluarga', 'akta_kelahiran', 'ijazah_terakhir', 'foto_3x4'];

			foreach ($files as $file) {
				if (!empty($_FILES[$file]['name'])) {
					$config['file_name'] = time() . '_' . $_FILES[$file]['name'];
					$this->upload->initialize($config);

					if ($this->upload->do_upload($file)) {
						if (!empty($data['santri'][$file]) && file_exists('./uploads/santri/' . $data['santri'][$file])) {
							unlink('./uploads/santri/' . $data['santri'][$file]);
						}
						$upload_data[$file] = $this->upload->data('file_name');
					}
				}
			}

			if ($this->input->post('hapus_foto') && !empty($data['santri']['foto']) && file_exists('./uploads/santri/' . $data['santri']['foto'])) {
				unlink('./uploads/santri/' . $data['santri']['foto']);
				$upload_data['foto'] = null;
			}

			$input_data = [
				'nis' => $this->input->post('nis', TRUE),
				'nama' => $this->input->post('nama', TRUE),
				'nik' => $this->input->post('nik', TRUE),
				'tempat_lahir' => $this->input->post('tempat_lahir', TRUE),
				'tanggal_lahir' => $this->input->post('tanggal_lahir', TRUE),
				'jenis_kelamin' => $this->input->post('jenis_kelamin', TRUE),
				'nama_ayah' => $this->input->post('nama_ayah', TRUE),
				'pekerjaan_ayah' => $this->input->post('pekerjaan_ayah', TRUE),
				'nama_ibu' => $this->input->post('nama_ibu', TRUE),
				'pekerjaan_ibu' => $this->input->post('pekerjaan_ibu', TRUE),
				'alamat' => $this->input->post('alamat', TRUE),
				'no_hp_orang_tua' => $this->input->post('no_hp_orang_tua', TRUE),
				'program_id' => $this->input->post('program_id', TRUE),
				'kelas' => $this->input->post('kelas', TRUE),
				'pendidikan_terakhir' => $this->input->post('pendidikan_terakhir', TRUE),
				'asal_sekolah' => $this->input->post('asal_sekolah', TRUE),
				'tahun_lulus' => $this->input->post('tahun_lulus', TRUE),
				'kamar_id' => $this->input->post('kamar_id', TRUE),
				'status' => $this->input->post('status', TRUE),
				'pengajar_id' => $this->input->post('pengajar_id', TRUE),
				'updated_at' => date('Y-m-d H:i:s')
			];

			if ($kamar_baru_id != $kamar_lama_id) {
				$this->Santri_model->add_riwayat_kamar([
					'santri_id' => $id,
					'kamar_id' => $kamar_baru_id,
					'tanggal_masuk' => date('Y-m-d')
				]);

				if ($kamar_lama_id) {
					$this->Santri_model->update_tanggal_keluar($id, $kamar_lama_id, date('Y-m-d'));
				}
			}

			$this->Santri_model->update_santri($id, array_merge($input_data, $upload_data));
			$this->session->set_flashdata('success', 'Data santri berhasil diperbarui');
			redirect('santri/lihat/' . $id);
		}
	}

	public function delete($id)
	{
		$this->Santri_model->delete_santri($id);
		$this->session->set_flashdata('success', 'Santri berhasil dihapus');
		redirect('santri');
	}
}
