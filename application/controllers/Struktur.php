<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Struktur extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Struktur_model');
        $this->load->library('form_validation');
        $this->load->helper('file');
    }

    public function index()
    {
        $keyword = $this->input->get('keyword');
        $status_filter = $this->input->get('status') ? $this->input->get('status') : 'Semua';

        $data['struktur'] = $this->Struktur_model->get_all($keyword, $status_filter);
        $data['total_struktur'] = $this->Struktur_model->count_all();
        $data['active_struktur'] = $this->Struktur_model->count_active();
        $data['keyword'] = $keyword;
        $data['status_filter'] = $status_filter;

        $this->load->view('layouts/header', $data);
        $this->load->view('struktur/index', $data);
        $this->load->view('layouts/footer');
    }

    public function tambah()
    {
        $this->form_validation->set_rules('nama', 'Nama', 'required');
        $this->form_validation->set_rules('jabatan', 'Jabatan', 'required');

        if ($this->form_validation->run() === FALSE) {
            $this->load->view('layouts/header');
            $this->load->view('struktur/tambah');
            $this->load->view('layouts/footer');
        } else {
            $config['upload_path'] = './uploads/struktur/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['max_size'] = 2048;

            $this->load->library('upload', $config);

            $data = [
                'nama' => $this->input->post('nama'),
                'jabatan' => $this->input->post('jabatan'),
                'status' => $this->input->post('status')
            ];

            if ($this->upload->do_upload('foto')) {
                $upload_data = $this->upload->data();
                $data['foto'] = $upload_data['file_name'];
            }

            $this->Struktur_model->create($data);
            $this->session->set_flashdata('success', 'Struktur berhasil ditambahkan');
            redirect('administrator/struktur');
        }
    }

    public function edit($id)
    {
        $data['struktur'] = $this->Struktur_model->get_by_id($id);

        $this->form_validation->set_rules('nama', 'Nama', 'required');
        $this->form_validation->set_rules('jabatan', 'Jabatan', 'required');

        if ($this->form_validation->run() === FALSE) {
            $this->load->view('layouts/header', $data);
            $this->load->view('struktur/edit', $data);
            $this->load->view('layouts/footer', $data);
        } else {
            $config['upload_path'] = './uploads/struktur/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['max_size'] = 2048;

            $this->load->library('upload', $config);

            $update_data = [
                'nama' => $this->input->post('nama'),
                'jabatan' => $this->input->post('jabatan'),
                'status' => $this->input->post('status')
            ];

            if ($this->upload->do_upload('foto')) {
                if ($data['struktur']['foto']) {
                    unlink('./uploads/struktur/' . $data['struktur']['foto']);
                }

                $upload_data = $this->upload->data();
                $update_data['foto'] = $upload_data['file_name'];
            }

            $this->Struktur_model->update($id, $update_data);
            $this->session->set_flashdata('success', 'Struktur berhasil diperbarui');
            redirect('administrator/struktur');
        }
    }

    public function hapus($id)
    {
        $struktur = $this->Struktur_model->get_by_id($id);

        if ($struktur['foto']) {
            unlink('./uploads/struktur/' . $struktur['foto']);
        }

        $this->Struktur_model->delete($id);
        $this->session->set_flashdata('success', 'Struktur berhasil dihapus');
        redirect('administrator/struktur');
    }

    public function lihat($id)
    {
        $data['struktur'] = $this->Struktur_model->get_by_id($id);
        $this->load->view('struktur/lihat', $data);
    }
}
