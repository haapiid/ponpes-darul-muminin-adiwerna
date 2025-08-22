<?php
defined('BASEPATH') or exit('No direct script access allowed');

class TagihanSaya extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Pembayaran_model');
		$this->load->model('Notifikasi_model');
		$this->load->model('Santri_model');
		$this->load->library('form_validation');

		$user = $this->session->userdata('user');
		if (!$user || $user['role'] != 'Wali Santri') {
			redirect('auth/login');
		}
	}

	public function index()
	{
		$nis = $this->input->get('nis');
		$tanggal_lahir = $this->input->get('tanggal_lahir');
		$nama_ibu = $this->input->get('nama_ibu');

		if ($nis && $tanggal_lahir && $nama_ibu) {
			$santri = $this->Santri_model->get_by_nis_tanggal_lahir_nama_ibu($nis, $tanggal_lahir, $nama_ibu);

			if ($santri) {
				$this->session->set_userdata('santri_terkait', $santri['id']);

				$current_url = current_url() . '?' . $_SERVER['QUERY_STRING'];
				$this->session->set_userdata('tagihan_referer', $current_url);

				$santri_ids = [$santri['id']];
				$data['payments'] = $this->Pembayaran_model->get_payments_by_santri_ids($santri_ids);

				$data['message'] = null;
				$data['santri_list'] = [$santri];
			} else {
				$this->session->unset_userdata('santri_terkait');
				$this->session->unset_userdata('tagihan_referer');

				$data['payments'] = [];
				$data['message'] = "Data santri tidak ditemukan atau tidak cocok.";
				$data['santri_list'] = [];
			}
		} else {
			$this->session->unset_userdata('santri_terkait');
			$this->session->unset_userdata('tagihan_referer');

			$data['payments'] = [];
			$data['message'] = "Silakan masukkan data santri terlebih dahulu.";
			$data['santri_list'] = [];
		}

		$data['title'] = 'Tagihan Santri Saya';

		$this->load->view('layouts/header', $data);
		$this->load->view('pembayaran/tagihan_saya', $data);
		$this->load->view('layouts/footer');
	}

	public function bayar($id)
	{
		$user = $this->session->userdata('user');
		$santri_terkait = $this->session->userdata('santri_terkait');

		$payment = $this->Pembayaran_model->get_by_id($id);
		$santri = $this->Santri_model->get_santri_by_id($payment['santri_id']);

		if (!$santri_terkait || $santri['id'] != $santri_terkait) {
			$this->session->set_flashdata('error', 'Anda tidak memiliki akses ke tagihan ini.');
			redirect($this->session->userdata('tagihan_referer') ?? base_url('administrator/tagihan_saya'));
		}

		$data['title'] = 'Konfirmasi Pembayaran';
		$data['payment'] = $payment;
		$data['santri'] = $santri;

		$this->load->view('layouts/header', $data);
		$this->load->view('pembayaran/bayar_tagihan', $data);
		$this->load->view('layouts/footer');
	}

	public function proses_bayar()
	{
		$user = $this->session->userdata('user');
		$santri_terkait = $this->session->userdata('santri_terkait');
		$payment_id = $this->input->post('payment_id');

		$payment = $this->Pembayaran_model->get_by_id($payment_id);
		$santri = $this->Santri_model->get_santri_by_id($payment['santri_id']);

		if (!$santri_terkait || $santri['id'] != $santri_terkait) {
			$this->session->set_flashdata('error', 'Anda tidak memiliki akses ke tagihan ini.');
			redirect($this->session->userdata('tagihan_referer') ?? base_url('administrator/tagihan_saya'));
		}

		$this->form_validation->set_rules('metode_pembayaran', 'Metode Pembayaran', 'required');
		$this->form_validation->set_rules('bukti_pembayaran', 'Bukti Pembayaran', 'callback_validate_image');

		if ($this->form_validation->run() === FALSE) {
			$this->bayar($payment_id);
		} else {
			$config['upload_path'] = './uploads/bukti_pembayaran/';
			$config['allowed_types'] = 'jpg|jpeg|png';
			$config['max_size'] = 2048;
			$config['encrypt_name'] = TRUE;

			$this->load->library('upload', $config);

			if (!$this->upload->do_upload('bukti_pembayaran')) {
				$error = $this->upload->display_errors();
				$this->session->set_flashdata('error', $error);
				$this->bayar($payment_id);
			} else {
				$upload_data = $this->upload->data();
				$bukti_pembayaran = $upload_data['file_name'];

				$data = [
					'metode_pembayaran' => $this->input->post('metode_pembayaran'),
					'bukti_pembayaran' => $bukti_pembayaran,
					'status' => 'Menunggu Validasi',
					'paid_by' => $user['id'],
					'paid_at' => date('Y-m-d H:i:s')
				];

				$this->Pembayaran_model->update($payment_id, $data);

				$nama_santri = $this->db->get_where('santri', ['id' => $santri_terkait])->row()->nama;


				$this->Notifikasi_model->create(
					'Administrator',
					'Pembayaran Baru',
					"Pembayaran dari $nama_santri menunggu konfirmasi.",
					'administrator/pembayaran'

				);

				$this->session->set_flashdata('success', 'Pembayaran berhasil diajukan. Menunggu validasi admin.');
				redirect($this->session->userdata('tagihan_referer') ?? base_url('administrator/tagihan_saya'));
			}
		}
	}

	public function validate_image()
	{
		if (empty($_FILES['bukti_pembayaran']['name'])) {
			$this->form_validation->set_message('validate_image', 'Bukti pembayaran wajib diunggah');
			return false;
		}
		return true;
	}
}
