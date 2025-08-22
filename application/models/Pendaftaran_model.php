<?php
class Pendaftaran_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function get_all_programs()
    {
        return $this->db->where('status', 'Aktif')->get('program')->result_array();
    }

    public function get_program($id)
    {
        return $this->db->where('id', $id)->get('program')->row_array();
    }

    public function save_pendaftaran($data)
    {
        $this->db->insert('pendaftaran', $data);
        return $this->db->insert_id();
    }

    public function get_all_pendaftaran()
    {
        $this->db->select('pendaftaran.*, program.nama as nama_program');
        $this->db->from('pendaftaran');
        $this->db->join('program', 'program.id = pendaftaran.program_id', 'left');
        return $this->db->get()->result_array();
    }

    public function get_pendaftaran($id)
    {
        $this->db->select('pendaftaran.*, program.nama as nama_program');
        $this->db->from('pendaftaran');
        $this->db->join('program', 'program.id = pendaftaran.program_id', 'left');
        $this->db->where('pendaftaran.id', $id);
        return $this->db->get()->row_array();
    }

    public function count_pendaftaran($status = null)
    {
        if ($status) {
            $this->db->where('status', $status);
        }
        return $this->db->count_all_results('pendaftaran');
    }

    public function update_pendaftaran($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('pendaftaran', $data);
    }

    public function delete_pendaftaran($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('pendaftaran');
    }

    public function upload_file($field_name, $path)
    {
        $config['upload_path'] = $path;
        $config['allowed_types'] = 'jpg|jpeg|png|pdf';
        $config['max_size'] = 2048;
        $config['encrypt_name'] = TRUE;

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload($field_name)) {
            return array('error' => $this->upload->display_errors());
        } else {
            return array('upload_data' => $this->upload->data());
        }
    }

    public function get_pendaftaran_by_id_with_program($id)
    {
        $this->db->select('pendaftaran.*, program.nama as nama_program, program.tahun_ajaran, program.spp_bulanan, program.biaya_pendaftaran');
        $this->db->from('pendaftaran');
        $this->db->join('program', 'program.id = pendaftaran.program_id', 'left');
        $this->db->where('pendaftaran.id', $id);
        return $this->db->get()->row_array();
    }

    public function count_filtered_pendaftaran($keyword = null, $status = null)
    {
        $this->db->from('pendaftaran');
        $this->db->join('program', 'program.id = pendaftaran.program_id', 'left');

        if ($keyword) {
            $this->db->group_start()
                ->like('pendaftaran.nama', $keyword)
                ->or_like('pendaftaran.nik', $keyword)
                ->group_end();
        }

        if ($status && $status !== 'Semua') {
            $this->db->where('pendaftaran.status', $status);
        }

        return $this->db->count_all_results();
    }


    public function get_filtered_pendaftaran($limit, $start, $keyword = null, $status = null)
    {
        $this->db->select('pendaftaran.*, program.nama as nama_program');
        $this->db->from('pendaftaran');
        $this->db->join('program', 'program.id = pendaftaran.program_id', 'left');

        if ($keyword) {
            $this->db->group_start()
                ->like('pendaftaran.nama', $keyword)
                ->or_like('pendaftaran.nik', $keyword)
                ->group_end();
        }

        if ($status && $status !== 'Semua') {
            $this->db->where('pendaftaran.status', $status);
        }

        $this->db->order_by('pendaftaran.created_at', 'DESC');
        $this->db->limit($limit, $start);

        return $this->db->get()->result_array();
    }


}
