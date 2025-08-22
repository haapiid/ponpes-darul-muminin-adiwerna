<?php
defined('BASEPATH') or exit('No direct script access allowed');

class ValidasiPembayaran extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Pembayaran_model');
		$this->load->model('Notifikasi_model');

		$user = $this->session->userdata('user');
		if (!$user || $user['role'] != 'Administrator') {
			redirect('auth/login');
		}
	}

	public function index()
	{
		$data['title'] = 'Validasi Pembayaran';
		$data['payments'] = $this->Pembayaran_model->get_pending_payments();

		$this->load->view('layouts/header', $data);
		$this->load->view('pembayaran/validasi_pembayaran', $data);
		$this->load->view('layouts/footer');
	}

	public function detail($id)
	{
		$data['title'] = 'Detail Pembayaran';
		$data['payment'] = $this->Pembayaran_model->get_payment_with_detail($id);

		$this->load->view('layouts/header', $data);
		$this->load->view('pembayaran/detail_pembayaran', $data);
		$this->load->view('layouts/footer');
	}

	public function approve($id, $jenis)
	{
		$user = $this->session->userdata('user');
		$this->Pembayaran_model->validate_payment($id, $user['id'], 'approve');

		$this->Notifikasi_model->create(
			'Wali Santri',
			'Pembayaran di Approve',
			"Pembayaran $jenis telah disetujui oleh admin.",
			'administrator/tagihan_saya'
		);

		$this->session->set_flashdata('success', 'Pembayaran telah disetujui');
		redirect('administrator/pembayaran?jenis=' . $jenis);
	}

	public function reject($id, $jenis)
	{
		$user = $this->session->userdata('user');
		$reason = $this->input->post('reject_reason');
		$this->Pembayaran_model->validate_payment($id, $user['id'], 'reject', $reason);

		$this->Notifikasi_model->create(
			'Wali Santri',
			'Pembayaran Ditolak',
			"Pembayaran ditolak oleh admin. Alasan: " . $reason,
			'administrator/tagihan_saya'
		);

		$this->session->set_flashdata('success', 'Pembayaran telah ditolak');
		redirect('administrator/pembayaran?jenis=' . $jenis);
	}
}
