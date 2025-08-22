<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Informasi extends CI_Controller
{
     public function __construct()
     {
          parent::__construct();
          $this->load->model('Informasi_model');
          $this->load->helper(['url', 'form', 'download']);
          $this->load->library(['session', 'upload', 'pagination']);
     }

     public function index()
     {
          $config['base_url'] = base_url('administrator/informasi');
          $config['total_rows'] = $this->Informasi_model->count_all();
          $config['per_page'] = 10;
          $config['page_query_string'] = TRUE;
          $config['query_string_segment'] = 'page';
          $config['reuse_query_string'] = TRUE;

          $this->pagination->initialize($config);

          $keyword = $this->input->get('keyword');
          $jenis = $this->input->get('jenis');
          $status = $this->input->get('status');
          $tanggal_mulai = $this->input->get('tanggal_mulai');
          $tanggal_selesai = $this->input->get('tanggal_selesai');
          $page = $this->input->get('page') ? $this->input->get('page') : 0;

          $data['total_informasi'] = $this->Informasi_model->count_all();
          $data['total_agenda'] = $this->Informasi_model->count_by_jenis('agenda');
          $data['total_pengumuman'] = $this->Informasi_model->count_by_jenis('pengumuman');
          $data['total_aktif'] = $this->Informasi_model->count_by_status('1');

          $data['informasi'] = $this->Informasi_model->get_filtered(
               $keyword,
               $jenis,
               $status,
               $tanggal_mulai,
               $tanggal_selesai,
               $config['per_page'],
               $page
          );

          $data['pagination'] = $this->pagination->create_links();
          $data['start'] = $page + 1;
          $data['end'] = min($page + $config['per_page'], $config['total_rows']);
          $data['total'] = $config['total_rows'];
          $data['title'] = 'Manajemen Informasi';

          $this->load->view('layouts/header', $data);
          $this->load->view('informasi/index', $data);
          $this->load->view('layouts/footer');
     }

     public function create()
     {
          $data['title'] = 'Tambah Informasi';
          $this->load->view('layouts/header', $data);
          $this->load->view('informasi/tambah');
          $this->load->view('layouts/footer');
     }

     public function store()
     {
          $lampiran = null;

          if (!empty($_FILES['lampiran']['name'])) {
               $config['upload_path'] = './uploads/lampiran/';
               $config['allowed_types'] = 'pdf|doc|docx|jpg|jpeg|png';
               $config['max_size'] = 2048;
               $config['encrypt_name'] = true;

               if (!is_dir($config['upload_path'])) {
                    mkdir($config['upload_path'], 0755, true);
               }

               $this->upload->initialize($config);

               if ($this->upload->do_upload('lampiran')) {
                    $lampiran = $this->upload->data('file_name');
               } else {
                    $this->session->set_flashdata('error', $this->upload->display_errors());
                    redirect('informasi/create');
               }
          }

          $data = [
               'jenis' => $this->input->post('jenis'),
               'judul' => $this->input->post('judul'),
               'isi' => $this->input->post('isi'),
               'tanggal_mulai' => $this->input->post('tanggal_mulai') ?: null,
               'tanggal_selesai' => $this->input->post('tanggal_selesai') ?: null,
               'ditampilkan_mulai' => $this->input->post('ditampilkan_mulai'),
               'ditampilkan_sampai' => $this->input->post('ditampilkan_sampai') ?: null,
               'lampiran' => $lampiran,
               'dibuat_oleh' => $this->session->userdata('user')['id'],
               'is_aktif' => $this->input->post('is_aktif') ? 1 : 0,
          ];

          $this->Informasi_model->insert($data);
          redirect('administrator/informasi');
     }

     public function edit($id)
     {
          $data['title'] = 'Edit Informasi';
          $data['informasi'] = $this->Informasi_model->get_by_id($id);
          $this->load->view('layouts/header', $data);
          $this->load->view('informasi/edit', $data);
          $this->load->view('layouts/footer');
     }

     public function detail($id)
     {
          $data['title'] = 'Detail Informasi';
          $data['informasi'] = $this->Informasi_model->get_by_id($id);
          $this->load->view('layouts/header', $data);
          $this->load->view('informasi/detail', $data);
          $this->load->view('layouts/footer');
     }

     public function update($id)
     {
          $old_data = $this->Informasi_model->get_by_id($id);
          $lampiran = $old_data->lampiran;

          if (!empty($_FILES['lampiran']['name'])) {
               $config['upload_path'] = './uploads/lampiran/';
               $config['allowed_types'] = 'pdf|doc|docx|jpg|jpeg|png';
               $config['max_size'] = 2048;
               $config['encrypt_name'] = true;

               $this->upload->initialize($config);

               if ($this->upload->do_upload('lampiran')) {
                    if ($lampiran && file_exists('./uploads/lampiran/' . $lampiran)) {
                         unlink('./uploads/lampiran/' . $lampiran);
                    }
                    $lampiran = $this->upload->data('file_name');
               } else {
                    $this->session->set_flashdata('error', $this->upload->display_errors());
                    redirect('informasi/edit/' . $id);
               }
          }

          $data = [
               'jenis' => $this->input->post('jenis'),
               'judul' => $this->input->post('judul'),
               'isi' => $this->input->post('isi'),
               'tanggal_mulai' => $this->input->post('tanggal_mulai') ?: null,
               'tanggal_selesai' => $this->input->post('tanggal_selesai') ?: null,
               'ditampilkan_mulai' => $this->input->post('ditampilkan_mulai'),
               'ditampilkan_sampai' => $this->input->post('ditampilkan_sampai') ?: null,
               'lampiran' => $lampiran,
               'is_aktif' => $this->input->post('is_aktif') ? 1 : 0,
          ];

          $this->Informasi_model->update($id, $data);
          redirect('administrator/informasi');
     }

     public function delete($id)
     {
          $file_info = $this->Informasi_model->get_by_id($id);
          if ($file_info->lampiran && file_exists('./uploads/lampiran/' . $file_info->lampiran)) {
               unlink('./uploads/lampiran/' . $file_info->lampiran);
          }
          $this->Informasi_model->delete($id);
          redirect('administrator/informasi');
     }

     public function download($id)
     {
          $file_info = $this->Informasi_model->get_by_id($id);

          if (!$file_info || !$file_info->lampiran) {
               $this->session->set_flashdata('error', 'File tidak ditemukan');
               redirect('administrator/informasi');
          }

          $file_path = './uploads/lampiran/' . $file_info->lampiran;

          if (!file_exists($file_path)) {
               $this->session->set_flashdata('error', 'File tidak tersedia di server');
               redirect('administrator/informasi');
          }

          force_download($file_path, NULL);
     }
}
