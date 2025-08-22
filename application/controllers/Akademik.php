<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Akademik extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Akademik_model');
		$this->load->model('Santri_model');
		$this->load->library('form_validation');
		$this->load->helper('date');
		$this->load->helper('santri');
	}

	public function index()
	{
		$data['title'] = 'Manajemen Akademik';
		$data['total_santri'] = $this->Santri_model->count_all_santri();
		$data['tuntas_30juz'] = $this->Akademik_model->count_tuntas_30juz();
		$data['setoran_hari_ini'] = $this->Akademik_model->count_setoran_hari_ini();
		$data['aktivitas_terakhir'] = $this->Akademik_model->get_aktivitas_terakhir();
		$data['statistik_bulan_ini'] = $this->Akademik_model->get_statistik_hafalan_bulan_ini();

		$this->load->view('layouts/header', $data);
		$this->load->view('akademik/index', $data);
		$this->load->view('layouts/footer');
	}

	public function setoran()
	{
		$data['title'] = 'Setoran Hafalan';
		$data['santri_list'] = $this->Santri_model->get_all_santri();

		$this->load->view('layouts/header', $data);
		$this->load->view('akademik/setoran', $data);
		$this->load->view('layouts/footer');
	}

	public function simpan_setoran()
	{
		$this->form_validation->set_rules('santri_id', 'Santri', 'required');
		$this->form_validation->set_rules('jenis_setoran', 'Jenis Setoran', 'required');
		$this->form_validation->set_rules('juz', 'Juz', 'required|numeric');
		$this->form_validation->set_rules('surat', 'Surat', 'required');
		$this->form_validation->set_rules('nilai_kualitas', 'Nilai Kualitas', 'required');
		$this->form_validation->set_rules('nilai_kelancaran', 'Nilai Kelancaran', 'required');
		$this->form_validation->set_rules('nilai_tajwid', 'Nilai Tajwid', 'required');

		if ($this->form_validation->run() === FALSE) {
			$this->setoran();
		} else {
			$santri_id = $this->input->post('santri_id');
			$nilai = "Kualitas:" . $this->input->post('nilai_kualitas') . ",Kelancaran:" . $this->input->post('nilai_kelancaran') . ",Tajwid:" . $this->input->post('nilai_tajwid');

			$data_hafalan = [
				'santri_id' => $santri_id,
				'jenis_setoran' => $this->input->post('jenis_setoran'),
				'juz' => $this->input->post('juz'),
				'surat' => $this->input->post('surat'),
				'ayat' => $this->input->post('ayat'),
				'hizb' => $this->input->post('hizb'),
				'halaman' => $this->input->post('halaman'),
				'catatan' => $this->input->post('catatan'),
				'nilai' => $nilai,
				'tanggal_setoran' => date('Y-m-d H:i:s'),
				'penguji_id' => $this->session->userdata('user_id')
			];

			$this->Akademik_model->simpan_hafalan($data_hafalan);
			$this->session->set_flashdata('success', 'Setoran hafalan berhasil disimpan');
			redirect('akademik');
		}
	}

	public function progress()
	{
		$data['title'] = 'Progress Hafalan';
		$santri_id = $this->input->get('santri_id');

		if ($santri_id) {
			$data['santri'] = $this->Santri_model->get_santri($santri_id);
			$data['progress'] = $this->Akademik_model->get_progress_hafalan($santri_id);
			$data['detail_hafalan'] = $this->Akademik_model->get_detail_hafalan($santri_id);
		}

		$data['santri_list'] = $this->Santri_model->get_all_santri();
		$this->load->view('layouts/header', $data);
		$this->load->view('akademik/progress', $data);
		$this->load->view('layouts/footer');
	}

	public function rapor()
	{
		$data['title'] = 'Rapor Hafalan';
		$santri_id = $this->input->get('santri_id');
		$tahun_ajaran = $this->input->get('tahun_ajaran') ?? date('Y') . '/' . (date('Y') + 1);
		$semester = $this->input->get('semester') ?? 'Ganjil';

		if ($santri_id) {
			$data['santri'] = $this->Santri_model->get_santri($santri_id);
			$hafalan_data = $this->Akademik_model->get_hafalan_for_rapor($santri_id, $tahun_ajaran, $semester);
			$data['hafalan'] = $hafalan_data;
			$data['semester_display'] = "Semester $semester Tahun Ajaran $tahun_ajaran";
		}

		$current_year = date('Y');
		$data['tahun_ajaran_options'] = [];
		for ($i = $current_year; $i >= $current_year - 5; $i--) {
			$data['tahun_ajaran_options'][] = $i . '/' . ($i + 1);
		}

		$data['semester_list'] = [
			['id' => 'Ganjil', 'nama' => 'Ganjil'],
			['id' => 'Genap', 'nama' => 'Genap']
		];

		$data['santri_list'] = $this->Santri_model->get_all_santri();
		$this->load->view('layouts/header', $data);
		$this->load->view('akademik/rapor', $data);
		$this->load->view('layouts/footer');
	}

	public function cetak_rapor_pdf()
	{
		$this->load->library('pdf');
		$santri_id = $this->input->get('santri_id');
		$tahun_ajaran = $this->input->get('tahun_ajaran');
		$semester = $this->input->get('semester');

		$data['santri'] = $this->Santri_model->get_santri($santri_id);
		$data['hafalan'] = $this->Akademik_model->get_hafalan_for_rapor($santri_id, $tahun_ajaran, $semester);
		$data['tahun_ajaran'] = $tahun_ajaran;
		$data['semester_nama'] = "Semester $semester";
		$data['title'] = 'Rapor Hafalan - ' . $data['santri']['nama'];

		$html = $this->load->view('akademik/rapor_pdf', $data, true);
		$this->pdf->loadHtml($html);
		$this->pdf->setPaper('A4', 'portrait');
		$this->pdf->render();

		$filename = 'Rapor_Hafalan_' . $data['santri']['nama'] . '_' . $semester . '_' . str_replace('/', '-', $tahun_ajaran) . '.pdf';
		$this->pdf->stream($filename, array("Attachment" => false));
	}

	public function get_nilai_huruf($nilai)
	{
		if ($nilai >= 85)
			return 'A';
		if ($nilai >= 75)
			return 'B';
		if ($nilai >= 65)
			return 'C';
		return 'D';
	}
}