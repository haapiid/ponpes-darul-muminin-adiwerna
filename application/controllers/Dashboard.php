<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Dashboard_model');
    }

    public function index()
    {
        $data['title'] = 'Dashboard';
        $data['total_santri'] = $this->Dashboard_model->get_total_santri();
        $data['pendaftaran_baru'] = $this->Dashboard_model->get_pendaftaran_baru();
        $data['total_pembayaran_bulan_ini'] = $this->Dashboard_model->get_total_pembayaran_bulan_ini();
        $data['kenaikan_persen'] = $this->Dashboard_model->get_kenaikan_pembayaran_persen();
        $data['kapasitas_asrama'] = $this->Dashboard_model->get_kapasitas_asrama_persen();

        $this->load->view('layouts/header', $data);
        $this->load->view('welcome_page', $data);
        $this->load->view('layouts/footer');
    }

    public function grafik_pendaftaran()
    {
        $tahun = $this->input->get('tahun') ?? date('Y');
        $data = $this->Dashboard_model->get_grafik_pendaftaran($tahun);
        echo json_encode($data);
    }

    public function grafik_pembayaran()
    {
        $tahun = $this->input->get('tahun') ?? date('Y');
        $data = $this->Dashboard_model->get_grafik_pembayaran($tahun);
        echo json_encode($data);
    }
}