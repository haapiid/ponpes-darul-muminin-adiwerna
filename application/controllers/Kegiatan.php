<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kegiatan extends CI_Controller
{

     public function __construct()
     {
          parent::__construct();
          $this->load->model('Kegiatan_model');
          $this->load->library(['form_validation', 'upload']);
          $this->load->helper(['url', 'form']);
     }

     public function index()
     {
          $data['kegiatan'] = $this->Kegiatan_model->get_all();
          $data['title'] = 'Manajemen Kegiatan';

          $this->load->view('layouts/header', $data);
          $this->load->view('kegiatan/index', $data);
          $this->load->view('layouts/footer');
     }

     public function create()
     {
          $data['title'] = 'Tambah Kegiatan';
          $data['jenis_options'] = $this->Kegiatan_model->get_jenis_options();

          $this->load->view('layouts/header', $data);
          $this->load->view('kegiatan/tambah', $data);
          $this->load->view('layouts/footer');
     }

     public function store()
     {
          $this->form_validation->set_rules('nama_kegiatan', 'Nama Kegiatan', 'required');
          $this->form_validation->set_rules('jenis_kegiatan', 'Jenis Kegiatan', 'required');
          $this->form_validation->set_rules('tanggal_mulai', 'Tanggal Mulai', 'required');
          $this->form_validation->set_rules('waktu_mulai', 'Waktu Mulai', 'required');
          $this->form_validation->set_rules('waktu_selesai', 'Waktu Selesai', 'required');

          if ($this->form_validation->run() === FALSE) {
               $data['jenis_options'] = $this->Kegiatan_model->get_jenis_options();
               $data['title'] = 'Tambah Kegiatan Baru';

               $this->load->view('layouts/header', $data);
               $this->load->view('kegiatan/create', $data);
               $this->load->view('layouts/footer');
          } else {
               $data = $this->input->post();

               $data['hari_pelaksanaan'] = !empty($data['hari_pelaksanaan']) ? implode(',', $data['hari_pelaksanaan']) : null;

               if (!empty($_FILES['gambar']['name'])) {
                    $config['upload_path'] = './uploads/kegiatan/';
                    $config['allowed_types'] = 'jpg|jpeg|png';
                    $config['max_size'] = 2048;
                    $config['encrypt_name'] = TRUE;

                    if (!is_dir($config['upload_path'])) {
                         mkdir($config['upload_path'], 0755, TRUE);
                    }

                    $this->upload->initialize($config);

                    if ($this->upload->do_upload('gambar')) {
                         $data['gambar'] = $this->upload->data('file_name');
                    } else {
                         $this->session->set_flashdata('error', $this->upload->display_errors());
                         redirect('administrator/kegiatan/create');
                    }
               }

               if ($this->Kegiatan_model->insert($data)) {
                    $this->session->set_flashdata('success', 'Kegiatan berhasil ditambahkan');
                    redirect('administrator/kegiatan');
               } else {
                    $this->session->set_flashdata('error', 'Gagal menambahkan kegiatan');
                    redirect('administrator/kegiatan/create');
               }
          }
     }

     public function edit($id)
     {
          $data['kegiatan'] = $this->Kegiatan_model->get_by_id($id);
          $data['jenis_options'] = $this->Kegiatan_model->get_jenis_options();
          $data['title'] = 'Edit Kegiatan';

          $this->load->view('layouts/header', $data);
          $this->load->view('kegiatan/edit', $data);
          $this->load->view('layouts/footer');
     }

     // Update Data
     public function update($id)
     {
          $this->form_validation->set_rules('nama_kegiatan', 'Nama Kegiatan', 'required');
          $this->form_validation->set_rules('jenis_kegiatan', 'Jenis Kegiatan', 'required');
          $this->form_validation->set_rules('tanggal_mulai', 'Tanggal Mulai', 'required');
          $this->form_validation->set_rules('waktu_mulai', 'Waktu Mulai', 'required');
          $this->form_validation->set_rules('waktu_selesai', 'Waktu Selesai', 'required');

          if ($this->form_validation->run() === FALSE) {
               $this->edit($id);
          } else {
               $data = $this->input->post();
               $old_data = $this->Kegiatan_model->get_by_id($id);

               $data['hari_pelaksanaan'] = !empty($data['hari_pelaksanaan']) ? implode(',', $data['hari_pelaksanaan']) : null;

               if (!empty($_FILES['gambar']['name'])) {
                    $config['upload_path'] = './uploads/kegiatan/';
                    $config['allowed_types'] = 'jpg|jpeg|png';
                    $config['max_size'] = 2048;
                    $config['encrypt_name'] = TRUE;

                    if (!is_dir($config['upload_path'])) {
                         mkdir($config['upload_path'], 0755, TRUE);
                    }

                    $this->upload->initialize($config);

                    if ($this->upload->do_upload('gambar')) {
                         if ($old_data->gambar && file_exists('./uploads/kegiatan/' . $old_data->gambar)) {
                              unlink('./uploads/kegiatan/' . $old_data->gambar);
                         }
                         $data['gambar'] = $this->upload->data('file_name');
                    } else {
                         $this->session->set_flashdata('error', $this->upload->display_errors());
                         redirect('administrator/kegiatan/edit/' . $id);
                    }
               }

               if ($this->Kegiatan_model->update($id, $data)) {
                    $this->session->set_flashdata('success', 'Kegiatan berhasil diperbarui');
                    redirect('administrator/kegiatan');
               } else {
                    $this->session->set_flashdata('error', 'Gagal memperbarui kegiatan');
                    redirect('administrator/kegiatan/edit/' . $id);
               }
          }
     }

     // Delete Data
     public function delete($id)
     {
          $kegiatan = $this->Kegiatan_model->get_by_id($id);

          if ($kegiatan->gambar && file_exists('./uploads/kegiatan/' . $kegiatan->gambar)) {
               unlink('./uploads/kegiatan/' . $kegiatan->gambar);
          }

          $this->Kegiatan_model->delete($id);
          $this->session->set_flashdata('success', 'Kegiatan berhasil dihapus');
          redirect('administrator/kegiatan');
     }
}
