<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Santri_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function get_all_santri()
    {
        $this->db->select('
        s.*, 
        s.nama AS nama_lengkap, 
        p.nama AS nama_program, 
        k.nomor AS nomor_kamar
    ');
        $this->db->from('santri s');
        $this->db->join('program p', 's.program_id = p.id', 'left');
        $this->db->join('kamar k', 's.kamar_id = k.id', 'left');
        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_by_credentials($nis, $tanggal_lahir, $nama_ibu)
    {
        $this->db->select('
        santri.*, 
        program.nama as program_nama, 
        kamar.nomor as kamar_nomor, 
        asrama.nama as asrama_nama
    ');
        $this->db->from('santri');
        $this->db->join('program', 'program.id = santri.program_id', 'left');
        $this->db->join('kamar', 'kamar.id = santri.kamar_id', 'left');
        $this->db->join('asrama', 'asrama.id = kamar.asrama_id', 'left');
        $this->db->where('santri.nis', $nis);
        $this->db->where('santri.tanggal_lahir', $tanggal_lahir);
        $this->db->where('santri.nama_ibu', $nama_ibu);

        return $this->db->get()->row_array();
    }

    public function create_santri($upload_data)
    {
        $data = array(
            'nis' => $this->input->post('nis'),
            'nama' => $this->input->post('nama'),
            'tempat_lahir' => $this->input->post('tempat_lahir'),
            'tanggal_lahir' => $this->input->post('tanggal_lahir'),
            'jenis_kelamin' => $this->input->post('jenis_kelamin'),
            'foto' => isset($upload_data['foto']) ? $upload_data['foto'] : NULL,
            'nama_ayah' => $this->input->post('nama_ayah'),
            'pekerjaan_ayah' => $this->input->post('pekerjaan_ayah'),
            'nama_ibu' => $this->input->post('nama_ibu'),
            'pekerjaan_ibu' => $this->input->post('pekerjaan_ibu'),
            'alamat' => $this->input->post('alamat'),
            'no_hp_orang_tua' => $this->input->post('no_hp_orang_tua'),
            'program_id' => $this->input->post('program_id'),
            'kelas' => $this->input->post('kelas'),
            'pendidikan_terakhir' => $this->input->post('pendidikan_terakhir'),
            'asal_sekolah' => $this->input->post('asal_sekolah'),
            'tahun_lulus' => $this->input->post('tahun_lulus'),
            'kamar_id' => $this->input->post('kamar_id'),
            'status' => $this->input->post('status'),
            'kartu_keluarga' => isset($upload_data['kartu_keluarga']) ? $upload_data['kartu_keluarga'] : NULL,
            'akta_kelahiran' => isset($upload_data['akta_kelahiran']) ? $upload_data['akta_kelahiran'] : NULL,
            'ijazah_terakhir' => isset($upload_data['ijazah_terakhir']) ? $upload_data['ijazah_terakhir'] : NULL,
            'foto_3x4' => isset($upload_data['foto_3x4']) ? $upload_data['foto_3x4'] : NULL
        );

        return $this->db->insert('santri', $data);
    }

    public function get_santri($id)
    {
        $this->db->select('
        s.*, 
        s.nama AS nama_lengkap, 
        p.nama AS nama_program, 
        k.nomor AS nomor_kamar
    ');
        $this->db->from('santri s');
        $this->db->join('program p', 's.program_id = p.id', 'left');
        $this->db->join('kamar k', 's.kamar_id = k.id', 'left');
        $this->db->where('s.id', $id);
        $query = $this->db->get();
        return $query->row_array();
    }


    // public function update_santri($id)
    // {
    //     $data = array(
    //         'nis' => $this->input->post('nis'),
    //         'nama' => $this->input->post('nama'),
    //         'tempat_lahir' => $this->input->post('tempat_lahir'),
    //         'tanggal_lahir' => $this->input->post('tanggal_lahir'),
    //         'jenis_kelamin' => $this->input->post('jenis_kelamin'),
    //         'nama_ayah' => $this->input->post('nama_ayah'),
    //         'pekerjaan_ayah' => $this->input->post('pekerjaan_ayah'),
    //         'nama_ibu' => $this->input->post('nama_ibu'),
    //         'pekerjaan_ibu' => $this->input->post('pekerjaan_ibu'),
    //         'alamat' => $this->input->post('alamat'),
    //         'no_hp_orang_tua' => $this->input->post('no_hp_orang_tua'),
    //         'program_id' => $this->input->post('program_id'),
    //         'kelas' => $this->input->post('kelas'),
    //         'pendidikan_terakhir' => $this->input->post('pendidikan_terakhir'),
    //         'asal_sekolah' => $this->input->post('asal_sekolah'),
    //         'tahun_lulus' => $this->input->post('tahun_lulus'),
    //         'kamar_id' => $this->input->post('kamar_id'),
    //         'status' => $this->input->post('status')
    //     );

    //     $this->db->where('id', $id);
    //     return $this->db->update('santri', $data);
    // }

    public function delete_santri($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('santri');
    }

    public function get_santri_by_id_with_program($id)
    {
        $this->db->select('santri.*, program.nama as nama_program, program.tahun_ajaran, program.spp_bulanan, program.biaya_pendaftaran');
        $this->db->from('santri');
        $this->db->join('program', 'program.id = santri.program_id', 'left');
        $this->db->where('santri.id', $id);
        return $this->db->get()->row_array();
    }

    public function get_stats()
    {
        $stats = array();

        $stats['total'] = $this->db->count_all('santri');

        $this->db->where('jenis_kelamin', 'L');
        $stats['putra'] = $this->db->count_all_results('santri');

        $this->db->where('jenis_kelamin', 'P');
        $stats['putri'] = $this->db->count_all_results('santri');

        $stats['asrama_capacity'] = '87%';

        return $stats;
    }

    public function get_by_wali($wali_id)
    {
        $this->db->select('
        s.*, 
        s.nama AS nama_lengkap, 
        p.nama AS nama_program, 
        k.nomor AS nomor_kamar
    ');
        $this->db->from('santri s');
        $this->db->join('program p', 's.program_id = p.id', 'left');
        $this->db->join('kamar k', 's.kamar_id = k.id', 'left');
        $this->db->where('s.wali_id', $wali_id);
        return $this->db->get()->result_array();
    }

    public function get_by_pengajar($pengajar_id)
    {
        $this->db->select('
        s.*, 
        s.nama AS nama_lengkap, 
        p.nama AS nama_program, 
        k.nomor AS nomor_kamar
    ');
        $this->db->from('santri s');
        $this->db->join('program p', 's.program_id = p.id', 'left');
        $this->db->join('kamar k', 's.kamar_id = k.id', 'left');
        $this->db->where('s.pengajar_id', $pengajar_id);
        return $this->db->get()->result_array();
    }

    public function get_santri_with_kamar($id)
    {
        $this->db->select('santri.*, kamar.nomor as kamar_nomor, asrama.nama as asrama_nama, asrama.keterangan as keterangan');
        $this->db->from('santri');
        $this->db->join('kamar', 'kamar.id = santri.kamar_id', 'left');
        $this->db->join('asrama', 'asrama.id = kamar.asrama_id', 'left');
        $this->db->where('santri.id', $id);
        return $this->db->get()->row_array();
    }

    public function get_riwayat_kamar($santri_id)
    {
        $this->db->select('riwayat_kamar.*, kamar.nomor as kamar_nomor, asrama.nama as asrama_nama');
        $this->db->from('riwayat_kamar');
        $this->db->join('kamar', 'kamar.id = riwayat_kamar.kamar_id', 'left');
        $this->db->join('asrama', 'asrama.id = kamar.asrama_id', 'left');
        $this->db->where('riwayat_kamar.santri_id', $santri_id);
        $this->db->order_by('riwayat_kamar.tanggal_masuk', 'DESC');
        return $this->db->get()->result_array();
    }

    public function update_santri_by_kamar($kamar_id, $data)
    {
        $this->db->where('kamar_id', $kamar_id);
        return $this->db->update('santri', $data);
    }

    public function get_santri_with_relations($id)
    {
        $this->db->select('santri.*, program.nama as program_nama, kamar.nomor as kamar_nomor, asrama.nama as asrama_nama');
        $this->db->from('santri');
        $this->db->join('program', 'program.id = santri.program_id', 'left');
        $this->db->join('kamar', 'kamar.id = santri.kamar_id', 'left');
        $this->db->join('asrama', 'asrama.id = kamar.asrama_id', 'left');
        $this->db->where('santri.id', $id);
        return $this->db->get()->row_array();
    }

    public function update_santri($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('santri', $data);
    }

    public function add_riwayat_kamar($data)
    {
        if ($this->db->table_exists('riwayat_kamar')) {
            $this->db->insert('riwayat_kamar', $data);
            return $this->db->insert_id();
        }
        return false;
    }

    public function update_tanggal_keluar($santri_id, $kamar_id, $tanggal_keluar)
    {
        if ($this->db->table_exists('riwayat_kamar')) {
            $this->db->where('santri_id', $santri_id);
            $this->db->where('kamar_id', $kamar_id);
            $this->db->where('tanggal_keluar IS NULL', null, false);
            $this->db->update('riwayat_kamar', array('tanggal_keluar' => $tanggal_keluar));
            return $this->db->affected_rows();
        }
        return false;
    }

    public function count_all_santri()
    {
        return $this->db->count_all('santri');
    }

    public function get_last_nis()
    {
        $this->db->select_max('nis');
        $query = $this->db->get('santri');
        $last_nis = (int) str_replace('S', '', $query->row()->nis ?? 0);
        return $last_nis;
    }

    public function insert($data)
    {
        $this->db->insert('santri', $data);
        return $this->db->insert_id();
    }

    public function get_santri_aktif_dengan_program()
    {
        $this->db->select('santri.id as santri_id, santri.nama, program.spp_bulanan');
        $this->db->from('santri');
        $this->db->join('program', 'program.id = santri.program_id');
        $this->db->where('santri.status', 'Aktif');

        return $this->db->get()->result_array();
    }

    public function count_by_kamar($kamar_id)
    {
        return $this->db->where('kamar_id', $kamar_id)
            ->where('status', 'Aktif')
            ->count_all_results('santri');
    }

    public function get_by_id($id)
    {
        return $this->db->get_where('santri', ['id' => $id])->row_array();
    }


    public function get_by_nis_tanggal_lahir_nama_ibu($nis, $tanggal_lahir, $nama_ibu)
    {
        $this->db->where('nis', $nis);
        $this->db->where('tanggal_lahir', $tanggal_lahir);
        $this->db->where('LOWER(nama_ibu)', strtolower($nama_ibu));
        $this->db->where('status', 'Aktif');
        $query = $this->db->get('santri');
        return $query->row_array();
    }

    public function get_santri_by_wali($wali_id)
    {
        $this->db->select('id, nama, nis, program_id');
        $this->db->where('wali_id', $wali_id);
        $this->db->where('status', 'Aktif');
        return $this->db->get('santri')->result_array();
    }

    public function get_santri_by_id($id)
    {
        return $this->db->get_where('santri', ['id' => $id])->row_array();
    }

    public function count_filtered_santri($keyword = null, $asrama_id = null)
    {
        $this->db->from('santri')
            ->join('kamar', 'kamar.id = santri.kamar_id', 'left')
            ->join('asrama', 'asrama.id = kamar.asrama_id', 'left');

        if ($keyword) {
            $this->db->like('santri.nama', $keyword);
        }

        if ($asrama_id) {
            $this->db->where('asrama.id', $asrama_id);
        }

        return $this->db->count_all_results();
    }

    public function get_filtered_santri($limit, $offset, $keyword = null, $asrama_id = null)
    {
        $this->db->select('santri.*, kamar.nomor AS no_kamar, asrama.nama AS nama_asrama')
            ->from('santri')
            ->join('kamar', 'kamar.id = santri.kamar_id', 'left')
            ->join('asrama', 'asrama.id = kamar.asrama_id', 'left');

        if ($keyword) {
            $this->db->like('santri.nama', $keyword);
        }

        if ($asrama_id) {
            $this->db->where('asrama.id', $asrama_id);
        }

        $this->db->limit($limit, $offset);
        return $this->db->get()->result_array();
    }

    public function get_all_asrama()
    {
        return $this->db->get('asrama')->result_array();
    }

    public function get_all_santri_with_kamar()
    {
        return $this->db->select('santri.*, kamar.nomor AS nomor_kamar, asrama.nama AS nama_asrama')
            ->from('santri')
            ->join('kamar', 'kamar.id = santri.kamar_id', 'left')
            ->join('asrama', 'asrama.id = kamar.asrama_id', 'left')
            ->order_by('santri.nama', 'ASC')
            ->get()
            ->result_array();
    }



}
