<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard_model extends CI_Model
{
    public function get_total_santri()
    {
        return $this->db->count_all('santri');
    }

    public function get_pendaftaran_baru($tahun = null)
    {
        $tahun = $tahun ?? date('Y');
        $this->db->where('YEAR(created_at)', $tahun);
        return $this->db->count_all_results('pendaftaran');
    }

    public function get_total_pembayaran_bulan_ini()
    {
        $bulan = date('m');
        $tahun = date('Y');
        $this->db->select_sum('jumlah');
        $this->db->where('MONTH(tanggal_pembayaran)', $bulan);
        $this->db->where('YEAR(tanggal_pembayaran)', $tahun);
        $this->db->where('status', 'Lunas');
        return $this->db->get('pembayaran')->row()->jumlah ?? 0;
    }

    public function get_kenaikan_pembayaran_persen()
    {
        $bulan = (int)date('m');
        $tahun = (int)date('Y');
        $total_sekarang = $this->get_total_pembayaran_bulan_ini();
        $bulan_lalu = $bulan - 1;
        $tahun_lalu = $tahun;

        if ($bulan_lalu < 1) {
            $bulan_lalu = 12;
            $tahun_lalu--;
        }

        $this->db->select_sum('jumlah');
        $this->db->where('MONTH(tanggal_pembayaran)', $bulan_lalu);
        $this->db->where('YEAR(tanggal_pembayaran)', $tahun_lalu);
        $this->db->where('status', 'Lunas');
        $total_lalu = $this->db->get('pembayaran')->row()->jumlah ?? 0;

        if ($total_lalu == 0) return 100;
        return (($total_sekarang - $total_lalu) / $total_lalu) * 100;
    }

    public function get_kapasitas_asrama_persen()
    {
        $this->db->select_sum('kapasitas');
        $total_kapasitas = $this->db->get('kamar')->row()->kapasitas ?? 1;
        $this->db->from('santri');
        $total_penghuni = $this->db->count_all_results();
        return ($total_penghuni / $total_kapasitas) * 100;
    }

    public function get_grafik_pendaftaran($tahun)
    {
        $result = [];
        for ($bulan = 1; $bulan <= 12; $bulan++) {
            $this->db->where('YEAR(created_at)', $tahun);
            $this->db->where('MONTH(created_at)', $bulan);
            $result[] = $this->db->count_all_results('pendaftaran');
        }
        return $result;
    }

    public function get_grafik_pembayaran($tahun)
    {
        $result = [];
        for ($bulan = 1; $bulan <= 12; $bulan++) {
            $this->db->select_sum('jumlah');
            $this->db->where('YEAR(tanggal_pembayaran)', $tahun);
            $this->db->where('MONTH(tanggal_pembayaran)', $bulan);
            $this->db->where('status', 'Lunas');
            $row = $this->db->get('pembayaran')->row();
            $result[] = $row->jumlah ?? 0;
        }
        return $result;
    }
}