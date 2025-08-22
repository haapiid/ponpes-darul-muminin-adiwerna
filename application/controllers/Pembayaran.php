<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pembayaran extends CI_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Pembayaran_model');
		$this->load->model('Notifikasi_model');
		$this->load->model('Santri_model');
		$this->load->model('Pendaftaran_model');
		$this->load->library('form_validation');
	}

	public function index()
	{
		$data['title'] = 'Manajemen Pembayaran';
		$this->load->library('pagination');

		if ($this->input->get('notif_id')) {
			$this->load->model('Notifikasi_model');

			$notif_id = $this->input->get('notif_id');
			$user_id = $this->session->userdata('user')['id'];

			$this->Notifikasi_model->mark_as_read($notif_id, $user_id);
		}

		$jenis = $this->input->get('jenis') ?? 'Daftar Ulang';
		$tahun_ajaran = $this->input->get('tahun_ajaran');
		$semester = $this->input->get('semester');
		$bulan = $this->input->get('bulan');
		$status = $this->input->get('status');

		$config['base_url'] = base_url('pembayaran');
		$config['total_rows'] = $this->Pembayaran_model->count_all_payments($jenis, $tahun_ajaran, $semester, $bulan, $status);
		$config['per_page'] = 5;
		$config['page_query_string'] = TRUE;
		$config['reuse_query_string'] = TRUE;
		$config['query_string_segment'] = 'page';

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

		$page = $this->input->get('page') ? $this->input->get('page') : 0;

		$data['payments'] = $this->Pembayaran_model->get_payments(
			$jenis,
			$tahun_ajaran,
			$semester,
			$bulan,
			$status,
			$config['per_page'],
			$page
		);

		// echo '<pre>';
		// var_dump($data['payments']);
		// echo '</pre>';
		// die;

		$data['total_pendaftaran'] = $this->Pembayaran_model->get_total_payments('Pendaftaran', date('Y'));
		$data['total_daftar_ulang'] = $this->Pembayaran_model->get_total_payments('Daftar Ulang', null, $semester);
		$data['total_spp'] = $this->Pembayaran_model->get_total_payments('SPP');
		$data['paid_count'] = $this->Pembayaran_model->get_paid_count();

		$data['santri_options'] = $this->Santri_model->get_all_santri();
		$data['pendaftar_options'] = $this->Pendaftaran_model->get_all_pendaftaran();
		$data['tahun_ajaran_options'] = $this->Pembayaran_model->get_academic_years();

		$data['page'] = $page;
		$data['per_page'] = $config['per_page'];
		$data['total_rows'] = $config['total_rows'];
		$data['pagination'] = $this->pagination->create_links();

		$this->load->view('layouts/header', $data);
		$this->load->view('pembayaran/index', $data);
		$this->load->view('layouts/footer');
	}

	public function get_program_by_santri($santri_id)
	{
		$santri = $this->Santri_model->get_santri_by_id_with_program($santri_id);

		if ($santri) {
			echo json_encode([
				'biaya_pendaftaran' => $santri['biaya_pendaftaran'],
				'spp_bulanan' => $santri['spp_bulanan'],
			]);
		} else {
			echo json_encode(null);
		}
	}

	public function tambah()
	{
		if ($this->input->method() !== 'post') {
			show_error('Invalid request method', 405);
			return;
		}

		$this->form_validation->set_rules('santri_id', 'Student', 'required');
		$this->form_validation->set_rules('jenis_pembayaran', 'Payment Type', 'required');
		$this->form_validation->set_rules('metode_pembayaran', 'Payment Method', 'required');
		$this->form_validation->set_rules('tanggal_pembayaran', 'Payment Date', 'required');
		$this->form_validation->set_rules('jumlah', 'Amount', 'numeric|required');

		if ($this->form_validation->run() === FALSE) {
			$this->session->set_flashdata('error', validation_errors());
			redirect('pembayaran');
			return;
		}

		$payment_data = [
			'tahun_ajaran' => $this->input->post('tahun_ajaran'),
			'jenis_pembayaran' => $this->input->post('jenis_pembayaran'),
			'santri_id' => $this->input->post('santri_id'),
			'metode_pembayaran' => $this->input->post('metode_pembayaran'),
			'tanggal_pembayaran' => $this->input->post('tanggal_pembayaran'),
			'jumlah' => str_replace('.', '', $this->input->post('jumlah'))
		];

		$this->Pembayaran_model->add_payment($payment_data);
		$this->session->set_flashdata('success', 'Berhasil melakukan pembayaran.');
		redirect('pembayaran');
	}

	public function edit($id)
	{
		$data['title'] = 'Edit Payment';
		$data['payment'] = $this->Pembayaran_model->get_payment($id);
		$data['santri_options'] = $this->Santri_model->get_all_santri();

		$this->form_validation->set_rules('santri_id', 'Student', 'required');
		$this->form_validation->set_rules('jenis_pembayaran', 'Payment Type', 'required');
		$this->form_validation->set_rules('metode_pembayaran', 'Payment Method', 'required');
		$this->form_validation->set_rules('tanggal_pembayaran', 'Payment Date', 'required');
		$this->form_validation->set_rules('jumlah', 'Amount', 'required|numeric');

		if ($this->form_validation->run() === FALSE) {
			$this->load->view('layouts/header', $data);
			$this->load->view('pembayaran/edit', $data);
			$this->load->view('layouts/footer');
		} else {
			$payment_data = [
				'tahun_ajaran' => $this->input->post('tahun_ajaran'),
				'jenis_pembayaran' => $this->input->post('jenis_pembayaran'),
				'santri_id' => $this->input->post('santri_id'),
				'metode_pembayaran' => $this->input->post('metode_pembayaran'),
				'tanggal_pembayaran' => $this->input->post('tanggal_pembayaran'),
				'jumlah' => str_replace('.', '', $this->input->post('jumlah'))
			];

			$this->Pembayaran_model->update_payment($id, $payment_data);
			$this->session->set_flashdata('success', 'Pembayaran berhasil diupdate');
			redirect('pembayaran');
		}
	}

	public function hapus($id)
	{
		$this->Pembayaran_model->delete_payment($id);
		$this->session->set_flashdata('success', 'Pembayaran berhasil dihapus');
		redirect('pembayaran');
	}

	public function detail($id)
	{
		$data['title'] = 'Payment Details';
		$data['payment'] = $this->Pembayaran_model->get_payment($id);

		$this->load->view('layouts/header', $data);
		$this->load->view('pembayaran/detail', $data);
		$this->load->view('layouts/footer');
	}

	public function generate_spp_bulanan()
	{
		$this->load->model('Santri_model');
		$this->load->model('Pembayaran_model');

		$santri_list = $this->Santri_model->get_santri_aktif_dengan_program();
		$tanggal = date('Y-m-d');
		$tahun_ajaran = date('Y');
		$bulan_ini = date('m');

		$jumlah_dibuat = 0;

		foreach ($santri_list as $santri) {
			$existing = $this->Pembayaran_model->cek_spp_sudah_ada($santri['santri_id'], $bulan_ini, $tahun_ajaran);
			if (!$existing) {
				$data = [
					'tahun_ajaran' => $tahun_ajaran,
					'santri_id' => $santri['santri_id'],
					'jenis_pembayaran' => 'SPP',
					'metode_pembayaran' => null,
					'tanggal_pembayaran' => $tanggal,
					'jumlah' => 400000,
					'status' => 'Belum Lunas',
					'created_at' => date('Y-m-d H:i:s')
				];
				$this->Pembayaran_model->insert($data);
				$jumlah_dibuat++;
			}
		}

		$this->session->set_flashdata('success', "Generate SPP selesai. Jumlah data baru: $jumlah_dibuat");
		redirect('pembayaran?jenis=SPP');
	}

	public function cron_generate_spp()
	{
		$token = $this->input->get('token');
		if ($token !== 'rahasia123') {
			show_error('Unauthorized', 401);
			return;
		}

		$this->generate_spp_bulanan();
	}

	public function update()
	{
		$id = $this->input->post('id');
		$data = [
			'tahun_ajaran' => $this->input->post('tahun_ajaran'),
			'semester' => $this->input->post('semester'),
			'tanggal_pembayaran' => $this->input->post('tanggal_pembayaran'),
			'metode_pembayaran' => $this->input->post('metode_pembayaran'),
			'jumlah' => $this->input->post('jumlah'),
			'status' => $this->input->post('status'),
			'updated_at' => date('Y-m-d H:i:s')
		];
		$this->Pembayaran_model->update($id, $data);
		$this->session->set_flashdata('success', 'Data pembayaran berhasil diperbarui.');
		redirect('pembayaran');
	}

	public function cetak_kwitansi($id)
	{
		$this->load->model('Pembayaran_model');
		$this->load->library('pdf');

		$data['pembayaran'] = $this->Pembayaran_model->get_pembayaran_with_santri($id);

		if (!$data['pembayaran']) {
			show_404();
		}

		$html = $this->load->view('pembayaran/kwitansi', $data, true);
		$this->pdf->loadHtml($html);
		$this->pdf->setPaper('A4', 'potrait');
		$this->pdf->render();
		$this->pdf->stream("kwitansi-{$id}.pdf", array("Attachment" => false));
	}

	public function cetak_pdf()
	{
		$this->load->library('pdf');

		$tahun_ajaran = $this->input->get('tahun_ajaran');
		$semester = $this->input->get('semester');
		$status = $this->input->get('status');
		$jenis = $this->input->get('jenis') ?? 'Daftar Ulang';
		$bulan = $this->input->get('bulan');

		$data = [
			'title' => 'Laporan Pembayaran ' . $jenis,
			'jenis_pembayaran' => $jenis,
			'tahun_ajaran' => $tahun_ajaran,
			'semester' => $semester,
			'status' => $status,
			'bulan' => $bulan,
			'payments' => $this->Pembayaran_model->get_payments($jenis, $tahun_ajaran, $semester, $bulan, $status),
			'tanggal_cetak' => date('d/m/Y H:i:s')
		];

		// var_dump($data);
		// die;

		$html = $this->load->view('pembayaran/cetak_pdf', $data, true);

		$this->pdf->loadHtml($html);
		$this->pdf->setPaper('A4', 'landscape');
		$this->pdf->render();
		$this->pdf->stream("laporan_pembayaran_" . strtolower(str_replace(' ', '_', $jenis)) . ".pdf", array("Attachment" => false));
	}
}
