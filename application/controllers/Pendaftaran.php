<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pendaftaran extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Pendaftaran_model');
		$this->load->library('form_validation');
	}

	public function formulir()
	{
		$data['programs'] = $this->Pendaftaran_model->get_all_programs();

		$this->load->view('layouts/header_landing');
		$this->load->view('layouts/navbar_landing');
		$this->load->view('pendaftaran/formulir', $data);
		$this->load->view('layouts/footer_landing');
	}

	public function proses()
	{
		$this->form_validation->set_rules('nik', 'NIK', 'required|numeric|max_length[16]');
		$this->form_validation->set_rules('nama', 'Nama Lengkap', 'required');

		if ($this->form_validation->run() == FALSE) {
			$this->formulir();
		} else {
			$upload_path = './uploads/pendaftaran/';

			$data = array(
				'nik' => $this->input->post('nik'),
				'nama' => $this->input->post('nama'),
				'tempat_lahir' => $this->input->post('tempat_lahir'),
				'tanggal_lahir' => $this->input->post('tanggal_lahir'),
				'jenis_kelamin' => $this->input->post('jenis_kelamin'),
				'nama_ayah' => $this->input->post('nama_ayah'),
				'pekerjaan_ayah' => $this->input->post('pekerjaan_ayah'),
				'nama_ibu' => $this->input->post('nama_ibu'),
				'pekerjaan_ibu' => $this->input->post('pekerjaan_ibu'),
				'alamat' => $this->input->post('alamat'),
				'no_hp_orang_tua' => $this->input->post('no_hp_orang_tua'),
				'program_id' => $this->input->post('program_id'),
				'pendidikan_terakhir' => $this->input->post('pendidikan_terakhir'),
				'asal_sekolah' => $this->input->post('asal_sekolah'),
				'tahun_lulus' => $this->input->post('tahun_lulus')
			);

			if (!empty($_FILES['foto']['name'])) {
				$upload = $this->Pendaftaran_model->upload_file('foto', $upload_path . 'foto/');
				if (!isset($upload['error'])) {
					$data['foto'] = $upload['upload_data']['file_name'];
				}
			}

			$dokumen_fields = array('kartu_keluarga', 'akta_kelahiran', 'ijazah_terakhir', 'foto_3x4');
			foreach ($dokumen_fields as $field) {
				if (!empty($_FILES[$field]['name'])) {
					$upload = $this->Pendaftaran_model->upload_file($field, $upload_path . $field . '/');
					if (!isset($upload['error'])) {
						$data[$field] = $upload['upload_data']['file_name'];
					}
				}
			}

			$id_pendaftaran = $this->Pendaftaran_model->save_pendaftaran($data);

			if ($id_pendaftaran) {
				redirect('pendaftaran/success/' . $id_pendaftaran);
			} else {
				$this->session->set_flashdata('error', 'Gagal menyimpan data pendaftaran');
				redirect('pendaftaran/formulir');
			}
		}
	}

	public function success($id_pendaftaran)
	{
		$data['id_pendaftaran'] = $id_pendaftaran;

		$this->load->view('layouts/header_landing');
		$this->load->view('layouts/navbar_landing');
		$this->load->view('pendaftaran/success', $data);
		$this->load->view('layouts/footer_landing');
	}

	public function index()
	{
		$this->load->library('pagination');
		$data['title'] = 'Data Pendaftaran';

		$keyword = $this->input->get('keyword');
		$status = $this->input->get('status');

		$config['base_url'] = base_url('pendaftaran/index');
		$config['total_rows'] = $this->Pendaftaran_model->count_filtered_pendaftaran($keyword, $status);
		$config['per_page'] = 15;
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

		$page = $this->input->get('page') ?? 0;

		$data['pendaftaran'] = $this->Pendaftaran_model->get_filtered_pendaftaran($config['per_page'], $page, $keyword, $status);
		$data['pagination'] = $this->pagination->create_links();

		$data['total_pendaftar'] = $this->Pendaftaran_model->count_pendaftaran();
		$data['total_diterima'] = $this->Pendaftaran_model->count_pendaftaran('Diterima');
		$data['total_proses'] = $this->Pendaftaran_model->count_pendaftaran('Baru');

		$data['from'] = $config['total_rows'] > 0 ? ($page + 1) : 0;
		$data['to'] = $page + count($data['pendaftaran']);
		$data['total_filtered'] = $config['total_rows'];

		$data['keyword'] = $keyword;
		$data['status_filter'] = $status;

		$this->load->view('layouts/header', $data);
		$this->load->view('pendaftaran/index', $data);
		$this->load->view('layouts/footer');
	}


	public function tambah()
	{
		$data['title'] = 'Tambah Pendaftaran';
		$data['programs'] = $this->Pendaftaran_model->get_all_programs();

		$this->load->view('layouts/header', $data);
		$this->load->view('pendaftaran/tambah', $data);
		$this->load->view('layouts/footer');
	}

	public function proses_tambah()
	{
		$this->form_validation->set_rules('nik', 'NIK', 'required|numeric|max_length[16]');
		$this->form_validation->set_rules('nama', 'Nama Lengkap', 'required');

		if ($this->form_validation->run() == FALSE) {
			$this->tambah();
		} else {
			$upload_path = './uploads/pendaftaran/';

			$data = array(
				'nik' => $this->input->post('nik'),
				'nama' => $this->input->post('nama'),
				'tempat_lahir' => $this->input->post('tempat_lahir'),
				'tanggal_lahir' => $this->input->post('tanggal_lahir'),
				'jenis_kelamin' => $this->input->post('jenis_kelamin'),
				'nama_ayah' => $this->input->post('nama_ayah'),
				'pekerjaan_ayah' => $this->input->post('pekerjaan_ayah'),
				'nama_ibu' => $this->input->post('nama_ibu'),
				'pekerjaan_ibu' => $this->input->post('pekerjaan_ibu'),
				'alamat' => $this->input->post('alamat'),
				'no_hp_orang_tua' => $this->input->post('no_hp_orang_tua'),
				'program_id' => $this->input->post('program_id'),
				'pendidikan_terakhir' => $this->input->post('pendidikan_terakhir'),
				'asal_sekolah' => $this->input->post('asal_sekolah'),
				'tahun_lulus' => $this->input->post('tahun_lulus'),
				'status' => $this->input->post('status')
			);

			if (!empty($_FILES['foto']['name'])) {
				$upload = $this->Pendaftaran_model->upload_file('foto', $upload_path . 'foto/');
				if (!isset($upload['error'])) {
					$data['foto'] = $upload['upload_data']['file_name'];
				}
			}

			$dokumen_fields = array('kartu_keluarga', 'akta_kelahiran', 'ijazah_terakhir', 'foto_3x4');
			foreach ($dokumen_fields as $field) {
				if (!empty($_FILES[$field]['name'])) {
					$upload = $this->Pendaftaran_model->upload_file($field, $upload_path . $field . '/');
					if (!isset($upload['error'])) {
						$data[$field] = $upload['upload_data']['file_name'];
					}
				}
			}

			$id_pendaftaran = $this->Pendaftaran_model->save_pendaftaran($data);

			if ($id_pendaftaran) {
				$this->load->model('Program_model');
				$this->load->model('Pembayaran_model');

				$program = $this->Program_model->get_by_id($data['program_id']);
				$biaya_pendaftaran = $program['biaya_pendaftaran'] ?? 0;

				$pembayaran = [
					'tahun_ajaran' => date('Y'),
					'santri_id' => $id_pendaftaran,
					'jenis_pembayaran' => 'Pendaftaran',
					'jumlah' => $biaya_pendaftaran,
					'status' => 'Belum Lunas',
					'tanggal_pembayaran' => date('Y-m-d'),
					'created_at' => date('Y-m-d H:i:s')
				];

				$this->Pembayaran_model->insert($pembayaran);

				$this->session->set_flashdata('success', 'Pendaftaran berhasil ditambahkan dan biaya pendaftaran dicatat.');
				redirect('pendaftaran');
			} else {
				$this->session->set_flashdata('error', 'Gagal menambahkan pendaftaran');
				redirect('pendaftaran/tambah');
			}
		}
	}

	public function detail($id)
	{
		$data['title'] = 'Detail Pendaftaran';
		$data['pendaftaran'] = $this->Pendaftaran_model->get_pendaftaran($id);
		$data['program'] = $this->Pendaftaran_model->get_program($data['pendaftaran']['program_id']);

		$this->load->view('layouts/header', $data);
		$this->load->view('pendaftaran/detail', $data);
		$this->load->view('layouts/footer');
	}

	public function edit($id)
	{
		$data['title'] = 'Edit Pendaftaran';
		$data['pendaftaran'] = $this->Pendaftaran_model->get_pendaftaran($id);
		$data['programs'] = $this->Pendaftaran_model->get_all_programs();

		$this->load->view('layouts/header', $data);
		$this->load->view('pendaftaran/edit', $data);
		$this->load->view('layouts/footer');
	}

	public function proses_edit($id)
	{
		$this->form_validation->set_rules('nik', 'NIK', 'required|numeric|max_length[16]');
		$this->form_validation->set_rules('nama', 'Nama Lengkap', 'required');

		if ($this->form_validation->run() == FALSE) {
			$this->edit($id);
		} else {
			$upload_path = './uploads/pendaftaran/';
			$current_data = $this->Pendaftaran_model->get_pendaftaran($id);

			$data = array(
				'nik' => $this->input->post('nik'),
				'nama' => $this->input->post('nama'),
				'tempat_lahir' => $this->input->post('tempat_lahir'),
				'tanggal_lahir' => $this->input->post('tanggal_lahir'),
				'jenis_kelamin' => $this->input->post('jenis_kelamin'),
				'nama_ayah' => $this->input->post('nama_ayah'),
				'pekerjaan_ayah' => $this->input->post('pekerjaan_ayah'),
				'nama_ibu' => $this->input->post('nama_ibu'),
				'pekerjaan_ibu' => $this->input->post('pekerjaan_ibu'),
				'alamat' => $this->input->post('alamat'),
				'no_hp_orang_tua' => $this->input->post('no_hp_orang_tua'),
				'program_id' => $this->input->post('program_id'),
				'pendidikan_terakhir' => $this->input->post('pendidikan_terakhir'),
				'asal_sekolah' => $this->input->post('asal_sekolah'),
				'tahun_lulus' => $this->input->post('tahun_lulus'),
				'status' => $this->input->post('status')
			);

			$file_fields = array('foto', 'kartu_keluarga', 'akta_kelahiran', 'ijazah_terakhir', 'foto_3x4');
			foreach ($file_fields as $field) {
				if (!empty($_FILES[$field]['name'])) {
					$upload = $this->Pendaftaran_model->upload_file($field, $upload_path . $field . '/');
					if (!isset($upload['error'])) {
						if (!empty($current_data[$field])) {
							@unlink($upload_path . $field . '/' . $current_data[$field]);
						}
						$data[$field] = $upload['upload_data']['file_name'];
					}
				}
			}

			$updated = $this->Pendaftaran_model->update_pendaftaran($id, $data);

			if ($updated) {
				if ($data['status'] == 'Diterima' && $current_data['status'] != 'Diterima') {
					$this->load->model('Santri_model');
					$this->load->model('Program_model');

					$last_nis = $this->Santri_model->get_last_nis();
					$nis_baru = 'S' . str_pad(($last_nis + 1), 5, '0', STR_PAD_LEFT);

					$program_id = $data['program_id'];
					$program = $this->Program_model->get_by_id($program_id);

					$biaya_daftar_ulang = $program['biaya_daftar_ulang'] ?? 0;

					$santri_data = array(
						'nis' => $nis_baru,
						'nama' => $data['nama'],
						'nik' => $data['nik'],
						'tempat_lahir' => $data['tempat_lahir'],
						'tanggal_lahir' => $data['tanggal_lahir'],
						'jenis_kelamin' => $data['jenis_kelamin'],
						'foto' => $data['foto'] ?? null,
						'nama_ayah' => $data['nama_ayah'],
						'pekerjaan_ayah' => $data['pekerjaan_ayah'],
						'nama_ibu' => $data['nama_ibu'],
						'pekerjaan_ibu' => $data['pekerjaan_ibu'],
						'alamat' => $data['alamat'],
						'no_hp_orang_tua' => $data['no_hp_orang_tua'],
						'program_id' => $program_id,
						'kelas' => null,
						'pendidikan_terakhir' => $data['pendidikan_terakhir'],
						'asal_sekolah' => $data['asal_sekolah'],
						'tahun_lulus' => $data['tahun_lulus'],
						'kamar_id' => null,
						'status' => 'Aktif',
						'kartu_keluarga' => $data['kartu_keluarga'] ?? null,
						'akta_kelahiran' => $data['akta_kelahiran'] ?? null,
						'ijazah_terakhir' => $data['ijazah_terakhir'] ?? null,
						'foto_3x4' => $data['foto_3x4'] ?? null,
						'created_at' => date('Y-m-d H:i:s'),
						'updated_at' => date('Y-m-d H:i:s'),
						'wali_id' => null,
						'pengajar_id' => null,
					);

					$this->Santri_model->insert($santri_data);
					$santri_id = $this->db->insert_id();

					$pembayaran_data = array(
						'tahun_ajaran' => date('Y'),
						'santri_id' => $santri_id,
						'jenis_pembayaran' => 'Daftar Ulang',
						'metode_pembayaran' => null,
						'tanggal_pembayaran' => null,
						'jumlah' => 800000,
						'status' => 'Belum Lunas',
						'created_at' => date('Y-m-d H:i:s'),
					);

					$this->db->insert('pembayaran', $pembayaran_data);
				}

				$this->session->set_flashdata('success', 'Data pendaftaran berhasil diperbarui');
				redirect('pendaftaran/detail/' . $id);
			} else {
				$this->session->set_flashdata('error', 'Gagal memperbarui data pendaftaran');
				redirect('pendaftaran/edit/' . $id);
			}
		}
	}

	public function hapus($id)
	{
		$current_data = $this->Pendaftaran_model->get_pendaftaran($id);
		$upload_path = './uploads/pendaftaran/';

		$file_fields = array('foto', 'kartu_keluarga', 'akta_kelahiran', 'ijazah_terakhir', 'foto_3x4');
		foreach ($file_fields as $field) {
			if (!empty($current_data[$field])) {
				@unlink($upload_path . $field . '/' . $current_data[$field]);
			}
		}

		$deleted = $this->Pendaftaran_model->delete_pendaftaran($id);

		if ($deleted) {
			$this->session->set_flashdata('success', 'Data pendaftaran berhasil dihapus');
		} else {
			$this->session->set_flashdata('error', 'Gagal menghapus data pendaftaran');
		}

		redirect('pendaftaran');
	}

	public function cetak()
	{
		$this->load->library('pdf');

		$keyword = $this->input->get('keyword');
		$status = $this->input->get('status');

		$data = [
			'title' => 'Laporan Pendaftaran Santri',
			'keyword' => $keyword,
			'status' => $status,
			'pendaftaran' => $this->Pendaftaran_model->get_filtered_pendaftaran(null, 0, $keyword, $status),
			'total_pendaftar' => $this->Pendaftaran_model->count_pendaftaran(),
			'total_diterima' => $this->Pendaftaran_model->count_pendaftaran('Diterima'),
			'total_proses' => $this->Pendaftaran_model->count_pendaftaran('Proses Tes'),
			'tanggal_cetak' => date('d/m/Y H:i:s')
		];

		$html = $this->load->view('pendaftaran/cetak_pdf', $data, true);

		$this->pdf->loadHtml($html);
		$this->pdf->setPaper('A4', 'potrait');
		$this->pdf->render();
		$this->pdf->stream("laporan_pendaftaran_santri.pdf", array("Attachment" => false));
	}

}
