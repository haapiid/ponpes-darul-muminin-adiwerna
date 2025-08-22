<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pembayaran_model extends CI_Model
{

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	public function get_payments($jenis = 'Daftar Ulang', $tahun_ajaran = null, $semester = null, $bulan = null, $status = null)
	{
		$this->db->select("
        pembayaran.*,
        IF(pembayaran.jenis_pembayaran = 'Pendaftaran', pendaftaran.nama, santri.nama) AS nama_santri,
        IF(pembayaran.jenis_pembayaran = 'Pendaftaran', pendaftaran.nik, santri.nis) AS identitas_santri
    ");
		$this->db->from('pembayaran');
		$this->db->join('santri', 'santri.id = pembayaran.santri_id', 'left');
		$this->db->join('pendaftaran', 'pendaftaran.id = pembayaran.santri_id', 'left');

		$this->db->where('pembayaran.jenis_pembayaran', $jenis);

		if ($jenis !== 'Pendaftaran') {
			$this->db->where('santri.status', 'Aktif');
		}

		if ($tahun_ajaran) {
			$this->db->where('pembayaran.tahun_ajaran', $tahun_ajaran);
		}

		if ($semester) {
			if ($semester == 'Ganjil') {
				$this->db->where('MONTH(pembayaran.tanggal_pembayaran) >=', 1);
				$this->db->where('MONTH(pembayaran.tanggal_pembayaran) <=', 6);
			} elseif ($semester == 'Genap') {
				$this->db->where('MONTH(pembayaran.tanggal_pembayaran) >=', 7);
				$this->db->where('MONTH(pembayaran.tanggal_pembayaran) <=', 12);
			}
		}

		if ($bulan && $jenis == 'SPP') {
			$this->db->where('MONTH(pembayaran.tanggal_pembayaran)', $bulan);
		}

		if ($status) {
			$this->db->where('pembayaran.status', $status);
		}

		$this->db->order_by('pembayaran.tanggal_pembayaran', 'DESC');

		return $this->db->get()->result_array();
	}

	public function get_payment($id)
	{
		$this->db->select('pembayaran.*, santri.nama as santri_nama, santri.nis as santri_nis');
		$this->db->from('pembayaran');
		$this->db->join('santri', 'santri.id = pembayaran.santri_id', 'left');
		$this->db->where('pembayaran.id', $id);
		return $this->db->get()->row_array();
	}

	public function add_payment($data)
	{
		$this->db->insert('pembayaran', $data);
		return $this->db->insert_id();
	}

	public function update_payment($id, $data)
	{
		$this->db->where('id', $id);
		return $this->db->update('pembayaran', $data);
	}

	public function delete_payment($id)
	{
		return $this->db->delete('pembayaran', array('id' => $id));
	}

	public function get_total_payments($jenis)
	{
		$this->db->select_sum('jumlah');
		$this->db->where('jenis_pembayaran', $jenis);
		$result = $this->db->get('pembayaran')->row_array();
		return $result['jumlah'] ?? 0;
	}

	public function get_paid_count()
	{
		$this->db->where('status', 'Lunas');
		$this->db->where('jenis_pembayaran', 'SPP');
		return $this->db->count_all_results('pembayaran');
	}

	public function get_academic_years()
	{
		$this->db->distinct();
		$this->db->select('program.tahun_ajaran');
		$this->db->from('santri');
		$this->db->join('program', 'program.id = santri.program_id');
		$this->db->order_by('program.tahun_ajaran', 'DESC');

		$query = $this->db->get();

		$years = [];
		foreach ($query->result() as $row) {
			$years[] = $row->tahun_ajaran;
		}

		return $years;
	}

	public function count_all_payments($jenis = null, $tahun_ajaran = null, $semester = null, $bulan = null, $status = null)
	{
		$this->db->from('pembayaran');

		if ($jenis) {
			$this->db->where('jenis_pembayaran', $jenis);
		}

		if ($tahun_ajaran) {
			$this->db->where('tahun_ajaran', $tahun_ajaran);
		}

		if ($semester) {
			if ($semester == 'Ganjil') {
				$this->db->where("MONTH(tanggal_pembayaran) >=", 1);
				$this->db->where("MONTH(tanggal_pembayaran) <=", 6);
			} elseif ($semester == 'Genap') {
				$this->db->where("MONTH(tanggal_pembayaran) >=", 7);
				$this->db->where("MONTH(tanggal_pembayaran) <=", 12);
			}
		}

		if ($bulan) {
			$this->db->where("MONTH(tanggal_pembayaran)", $bulan);
		}

		if ($status) {
			$this->db->where('status', $status);
		}

		return $this->db->count_all_results();
	}

	public function create_pendaftaran_payment($pendaftar_id, $program_id = null)
	{
		$biaya = 0;
		if ($program_id) {
			$program = $this->db->get_where('program', ['id' => $program_id])->row();
			if ($program) {
				$biaya = $program->biaya_pendaftaran;
			}
		}

		$data = [
			'santri_id' => $pendaftar_id,
			'jenis_pembayaran' => 'Pendaftaran',
			'tahun_ajaran' => date('Y'),
			'metode_pembayaran' => null,
			'tanggal_pembayaran' => null,
			'jumlah' => $biaya,
			'status' => 'Belum Lunas',
			'created_at' => date('Y-m-d H:i:s')
		];

		return $this->db->insert('pembayaran', $data);
	}

	public function insert($data)
	{
		return $this->db->insert('pembayaran', $data);
	}

	public function cek_spp_sudah_ada($santri_id, $bulan, $tahun)
	{
		$this->db->from('pembayaran');
		$this->db->where('jenis_pembayaran', 'SPP');
		$this->db->where('santri_id', $santri_id);
		$this->db->where('MONTH(tanggal_pembayaran)', $bulan);
		$this->db->where('YEAR(tanggal_pembayaran)', $tahun);
		return $this->db->count_all_results() > 0;
	}

	public function update($id, $data)
	{
		$this->db->where('id', $id);
		return $this->db->update('pembayaran', $data);
	}

	public function get_by_id($id)
	{
		return $this->db->get_where('pembayaran', ['id' => $id])->row_array();
	}

	public function get_pembayaran_with_santri($id)
	{
		return $this->db->select('p.*, s.nama as nama_santri')
			->from('pembayaran p')
			->join('santri s', 's.id = p.santri_id', 'left')
			->where('p.id', $id)
			->get()
			->row_array();
	}

	public function get_payments_by_santri_ids($santri_ids)
	{
		if (empty($santri_ids)) {
			return [];
		}

		$this->db->select("
        pembayaran.*,
        santri.nama as nama_santri,
        santri.nis as identitas_santri
    ");
		$this->db->from('pembayaran');
		$this->db->join('santri', 'santri.id = pembayaran.santri_id');
		$this->db->where_in('pembayaran.santri_id', $santri_ids);
		$this->db->order_by('pembayaran.tanggal_pembayaran', 'DESC');

		return $this->db->get()->result_array();
	}

	public function create_payment_request($data)
	{
		$data['status'] = 'Menunggu Validasi';
		$data['created_at'] = date('Y-m-d H:i:s');
		return $this->db->insert('pembayaran', $data);
	}

	public function get_pending_payments()
	{
		$this->db->where('status', 'Menunggu Validasi');
		$this->db->order_by('created_at', 'DESC');
		return $this->db->get('pembayaran')->result_array();
	}

	public function validate_payment($id, $admin_id, $action, $reason = null)
	{
		$this->db->where('id', $id);

		if ($action === 'approve') {
			$data = [
				'status' => 'Lunas',
				'validated_by' => $admin_id,
				'validated_at' => date('Y-m-d H:i:s'),
				'reject_reason' => null
			];
		} else {
			$data = [
				'status' => 'Ditolak',
				'validated_by' => $admin_id,
				'validated_at' => date('Y-m-d H:i:s'),
				'reject_reason' => $reason
			];
		}

		return $this->db->update('pembayaran', $data);
	}
}
