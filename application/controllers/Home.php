<?php
defined('BASEPATH') or exit('No diret script access allowed');

class Home extends CI_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->load->helper('text');
		$this->load->model('Galeri_model');
		$this->load->model('Struktur_model');
		$this->load->model('Informasi_model');
		$this->load->model('Kegiatan_model');
		$this->load->library('pagination');
	}

	public function index()
	{
		$data['kegiatan'] = $this->Kegiatan_model->get_all();
		foreach ($data['kegiatan'] as $key => &$item) {
			$item['delay'] = ($key % 3) * 100;
		}
		$data['informasi_terbaru'] = $this->Informasi_model->get_pengumuman_terbaru(6);
		$data['latest_gallery'] = $this->Galeri_model->get_latest_gallery(4);
		$this->loadLandingView('index', $data);
	}

	public function profil()
	{
		$this->loadLandingView('profil');
	}

	public function sejarah()
	{
		$this->loadLandingView('sejarah');
	}

	public function visi_misi()
	{
		$this->loadLandingView('visi_misi');
	}

	public function struktur()
	{
		$data['strukturs'] = $this->Struktur_model->get_all(null, 'Aktif');
		$this->loadLandingView('struktur', $data);
	}
	public function program_l()
	{
		$this->loadLandingView('program');
	}

	public function alur()
	{
		$this->loadLandingView('alur');
	}

	public function galeri()
	{
		$data['galeri'] = $this->Galeri_model->get_all(null, 'Aktif');
		$this->loadLandingView('galeri', $data);
	}

	public function pengumuman()
	{
		$this->loadLandingView('pengumuman');
	}

	public function agenda()
	{
		$config['base_url'] = base_url('informasi/semua_informasi');
		$config['total_rows'] = $this->Informasi_model->count_all_active();
		$config['per_page'] = 6;
		$config['page_query_string'] = TRUE;
		$config['query_string_segment'] = 'page';
		$config['reuse_query_string'] = TRUE;

		$this->pagination->initialize($config);

		$keyword = $this->input->get('keyword');
		$jenis = $this->input->get('jenis');
		$page = $this->input->get('page') ? $this->input->get('page') : 0;

		$data['informasi'] = $this->Informasi_model->get_for_visitors(
			$keyword,
			$jenis,
			$config['per_page'],
			$page
		);

		$data['pagination'] = $this->pagination->create_links();
		$data['title'] = 'Semua Informasi';
		$this->loadLandingView('agenda', $data);
	}

	public function detail_agenda($id)
	{
		$data['informasi'] = $this->Informasi_model->get_by_id($id);
		$data['pengumuman_terbaru'] = $this->Informasi_model->get_pengumuman_terbaru(5);

		if (!$data['informasi']) {
			show_404();
		}

		$data['title'] = $data['informasi']->judul;
		$this->loadLandingView('detail_agenda', $data);
	}

	public function informasi()
	{
		$this->loadLandingView('informasi');
	}
	public function kontak()
	{
		$this->loadLandingView('kontak');
	}

	public function kegiatan()
	{
		$this->load->library('pagination');

		$config['base_url'] = base_url('kegiatan');
		$config['total_rows'] = $this->Kegiatan_model->count_all();
		$config['per_page'] = 6;
		$config['uri_segment'] = 2;

		$config['full_tag_open'] = '<nav class="inline-flex rounded-md shadow"><ul class="inline-flex -space-x-px">';
		$config['full_tag_close'] = '</ul></nav>';
		$config['first_link'] = 'First';
		$config['first_tag_open'] = '<li><a href="#" class="px-3 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">';
		$config['first_tag_close'] = '</a></li>';
		$config['last_link'] = 'Last';
		$config['last_tag_open'] = '<li><a href="#" class="px-3 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">';
		$config['last_tag_close'] = '</a></li>';
		$config['next_link'] = 'Next';
		$config['next_tag_open'] = '<li><a href="#" class="px-3 py-2 border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">';
		$config['next_tag_close'] = '</a></li>';
		$config['prev_link'] = 'Previous';
		$config['prev_tag_open'] = '<li><a href="#" class="px-3 py-2 border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">';
		$config['prev_tag_close'] = '</a></li>';
		$config['cur_tag_open'] = '<li><a href="#" class="px-3 py-2 border-t border-b border-gray-300 bg-white text-sm font-medium text-blue-600 hover:bg-blue-50">';
		$config['cur_tag_close'] = '</a></li>';
		$config['num_tag_open'] = '<li><a href="#" class="px-3 py-2 border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">';
		$config['num_tag_close'] = '</a></li>';

		$this->pagination->initialize($config);

		$jenis = $this->input->get('jenis');
		$search = $this->input->get('search');
		$page = ($this->uri->segment(2)) ? $this->uri->segment(2) : 0;

		$data['kegiatan'] = $this->Kegiatan_model->get_filtered($config['per_page'], $page, $jenis, $search);
		$data['title'] = 'Kegiatan Pesantren';
		$data['pagination'] = $this->pagination->create_links();
		$data['jenis_aktif'] = $jenis;
		$data['search_query'] = $search;

		$this->loadLandingView('kegiatan', $data);
	}

	public function detail_kegiatan($id)
	{
		$data['kegiatan'] = $this->Kegiatan_model->get_by_id($id);
		$data['title'] = $data['kegiatan']['nama_kegiatan'];

		$this->loadLandingView('detail_kegiatan', $data);
	}

	private function loadLandingView($viewName, $data = [])
	{
		$this->load->view('layouts/header_landing', $data);
		$this->load->view('layouts/navbar_landing');
		$this->load->view('home/' . $viewName, $data);
		$this->load->view('layouts/footer_landing');
	}
}
