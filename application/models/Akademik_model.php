<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Akademik_model extends CI_Model
{
	public function count_tuntas_30juz()
	{
		$this->db->select('COUNT(DISTINCT santri_id) as total')
			->from('hafalan')
			->where('juz', 30)
			->where('jenis_setoran', 'Ujian');
		return $this->db->get()->row()->total;
	}

	public function count_setoran_hari_ini()
	{
		$today = date('Y-m-d');
		$this->db->where('DATE(tanggal_setoran)', $today);
		return $this->db->count_all_results('hafalan');
	}

	public function get_aktivitas_terakhir($limit = 5)
	{
		$this->db->select('h.*, s.nama as nama_santri')
			->from('hafalan h')
			->join('santri s', 's.id = h.santri_id')
			->order_by('h.tanggal_setoran', 'DESC')
			->limit($limit);
		return $this->db->get()->result_array();
	}

	public function simpan_hafalan($data)
	{
		return $this->db->insert('hafalan', $data);
	}

	public function get_progress_hafalan($santri_id)
	{
		$this->db->select('juz, MAX(tanggal_setoran) as terakhir_disetor, COUNT(*) as total_setoran')
			->from('hafalan')
			->where('santri_id', $santri_id)
			->group_by('juz')
			->order_by('juz');
		return $this->db->get()->result_array();
	}

	public function get_detail_hafalan($santri_id)
	{
		$this->db->select('juz, surat, ayat, jenis_setoran, nilai, tanggal_setoran')
			->from('hafalan')
			->where('santri_id', $santri_id)
			->order_by('juz, tanggal_setoran', 'DESC');
		return $this->db->get()->result_array();
	}

	public function get_statistik_hafalan_bulan_ini()
	{
		$bulan_ini = date('m');
		$tahun_ini = date('Y');

		$this->db->select('jenis_setoran, COUNT(*) as total')
			->from('hafalan')
			->where('MONTH(tanggal_setoran)', $bulan_ini)
			->where('YEAR(tanggal_setoran)', $tahun_ini)
			->group_by('jenis_setoran');

		$result = $this->db->get()->result_array();
		$data = ['Hafalan Baru' => 0, 'Murojaah' => 0, 'Ujian' => 0];

		foreach ($result as $row) {
			$jenis = $row['jenis_setoran'];
			if (isset($data[$jenis])) {
				$data[$jenis] = $row['total'];
			}
		}

		return $data;
	}

	public function get_hafalan_for_rapor($santri_id, $tahun_ajaran, $semester)
	{
		$years = explode('/', $tahun_ajaran);
		$start_year = (int) $years[0];
		$end_year = (int) $years[1];

		if ($semester == 'Ganjil') {
			$start_date = $start_year . '-07-01';
			$end_date = $start_year . '-12-31';
		} else {
			$start_date = $end_year . '-01-01';
			$end_date = $end_year . '-06-30';
		}

		$this->db->where('santri_id', $santri_id);
		$this->db->where('tanggal_setoran >=', $start_date);
		$this->db->where('tanggal_setoran <=', $end_date);
		$this->db->order_by('juz, tanggal_setoran', 'ASC');
		return $this->db->get('hafalan')->result_array();
	}
}