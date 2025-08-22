<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Program extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Program_model');
        $this->load->library('form_validation');
    }

    public function index()
    {
        $this->load->library('pagination');
        $data['title'] = 'Program Management';

        $keyword = $this->input->get('keyword');
        $jenis = $this->input->get('jenis');
        $status = $this->input->get('status');

        $config['base_url'] = base_url('administrator/program');
        $config['total_rows'] = $this->Program_model->count_filtered_programs($keyword, $jenis, $status);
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
        $config['cur_tag_open'] = '<li><span class="bg-green-600 text-white px-3 py-1 rounded">';
        $config['cur_tag_close'] = '</span></li>';
        $config['num_tag_open'] = '<li>';
        $config['num_tag_close'] = '</li>';
        $config['attributes'] = ['class' => 'px-3 py-1 border rounded hover:bg-gray-100'];

        $this->pagination->initialize($config);

        $page = $this->input->get('page') ?? 0;

        $data['programs'] = $this->Program_model->get_filtered_programs($config['per_page'], $page, $keyword, $jenis, $status);
        $data['pagination'] = $this->pagination->create_links();

        $data['total_programs'] = $this->Program_model->count_total_programs();
        $data['active_programs'] = $this->Program_model->count_active_programs();

        $data['from'] = $config['total_rows'] > 0 ? ($page + 1) : 0;
        $data['to'] = $page + count($data['programs']);
        $data['total_filtered'] = $config['total_rows'];

        $data['keyword'] = $keyword;
        $data['status_filter'] = $status;
        $data['jenis_filter'] = $jenis;

        $this->load->view('layouts/header', $data);
        $this->load->view('program/index', $data);
        $this->load->view('layouts/footer');
    }

    public function tambah()
    {
        $data['title'] = 'Add New Program';

        $this->form_validation->set_rules('kode_program', 'Kode Program', 'required');
        $this->form_validation->set_rules('nama', 'Nama Program', 'required');
        $this->form_validation->set_rules('jenis_program', 'Jenis Program', 'required');

        if ($this->form_validation->run() === FALSE) {
            $this->load->view('layouts/header', $data);
            $this->load->view('program/tambah', $data);
            $this->load->view('layouts/footer');
        } else {
            $program_data = [
                'kode_program' => $this->input->post('kode_program'),
                'nama' => $this->input->post('nama'),
                'jenis_program' => $this->input->post('jenis_program'),
                'tahun_ajaran' => $this->input->post('tahun_ajaran'),
                'status' => $this->input->post('status'),
                'deskripsi' => $this->input->post('deskripsi'),
                'biaya_pendaftaran' => str_replace('.', '', $this->input->post('biaya_pendaftaran')),
                'spp_bulanan' => str_replace('.', '', $this->input->post('spp_bulanan')),
                'biaya_lainnya' => str_replace('.', '', $this->input->post('biaya_lainnya'))
            ];

            $this->Program_model->add_program($program_data);
            $this->session->set_flashdata('success', 'Program berhasil ditambahkan');
            redirect('program');
        }
    }

    public function edit($id)
    {
        $data['title'] = 'Edit Program';
        $data['program'] = $this->Program_model->get_program_by_id($id);

        $this->form_validation->set_rules('kode_program', 'Kode Program', 'required');
        $this->form_validation->set_rules('nama', 'Nama Program', 'required');
        $this->form_validation->set_rules('jenis_program', 'Jenis Program', 'required');

        if ($this->form_validation->run() === FALSE) {
            $this->load->view('layouts/header', $data);
            $this->load->view('program/edit', $data);
            $this->load->view('layouts/footer');
        } else {
            $program_data = [
                'kode_program' => $this->input->post('kode_program'),
                'nama' => $this->input->post('nama'),
                'jenis_program' => $this->input->post('jenis_program'),
                'tahun_ajaran' => $this->input->post('tahun_ajaran'),
                'status' => $this->input->post('status'),
                'deskripsi' => $this->input->post('deskripsi'),
                'biaya_pendaftaran' => str_replace('.', '', $this->input->post('biaya_pendaftaran')),
                'spp_bulanan' => str_replace('.', '', $this->input->post('spp_bulanan')),
                'biaya_lainnya' => str_replace('.', '', $this->input->post('biaya_lainnya')),
            ];

            $this->Program_model->update_program($id, $program_data);
            $this->session->set_flashdata('success', 'Program berhasil diupdate');
            redirect('program');
        }
    }

    public function lihat($id)
    {
        $data['title'] = 'Program Detail';
        $data['program'] = $this->Program_model->get_program_by_id($id);

        $this->load->view('layouts/header', $data);
        $this->load->view('program/lihat', $data);
        $this->load->view('layouts/footer');
    }

    public function hapus($id)
    {
        $this->Program_model->delete_program($id);
        $this->session->set_flashdata('success', 'Program berhasil dihapus');
        redirect('program');
    }
}
