<?php
defined('BASEPATH') or exit('No direct script access allowed');

class try_jadwal extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->model('try_jadwal_model');
        if ($this->session->userdata('role_id') != '1') {
            redirect('auth/login');
        }
    }

    public function index()
    {
        // $data['available_anggota'] = $this->try_jadwal_model->getAvailableAnggota();
        $this->try_jadwal_model->initializeJadwal(); // inisialisasi default
        $data['users'] = $this->try_jadwal_model->getAvailableAnggota(); // hanya yang belum digunakan
        $data['jadwal'] = $this->try_jadwal_model->getJadwal();
        $this->load->view('templates_admin/header');
        $this->load->view('templates_admin/sidebar');
        $this->load->view('try_jadwal_view', $data);
        $this->load->view('templates_admin/footer2');
    }

    public function addJadwal()
    {
        $hari = $this->input->post('hari');
        $nama_siswa = implode("\n", $this->input->post('nama_siswa'));

        $data = [
            'hari' => $hari,
            'nama_siswa' => $nama_siswa
        ];

        $this->try_jadwal_model->addJadwal($data);
        redirect('try_jadwal');
    }

    public function getJadwalById($id)
    {
        $jadwal = $this->try_jadwal_model->getJadwalById($id);
        echo json_encode($jadwal);
    }

    public function updateJadwal()
    {
        $id_jadwal = $this->input->post('id_jadwal');
        $hari = $this->input->post('hari');
        $nama_siswa = implode("\n", $this->input->post('nama_siswa'));

        $data = [
            'hari' => $hari,
            'nama_siswa' => $nama_siswa
        ];

        $this->try_jadwal_model->updateJadwal($id_jadwal, $data);
        redirect('try_jadwal');
    }

    public function get_data_c()
    {
        $sqldata = $this->try_jadwal_model->get_all_jadwal()->result_array();
        echo json_encode($sqldata);
    }

    public function f_get_data_edit_c()
    {
        $edit_id_jadwal = $this->input->post("edit_id_jadwal");

        if (empty($edit_id_jadwal)) {
            echo json_encode([]);
            return;
        }

        // Log sementara
        log_message('error', 'Mencari jadwal_detail untuk ID: ' . $edit_id_jadwal);

        $sql_data = $this->try_jadwal_model->f_get_data_edit_m($edit_id_jadwal)->result();
        echo json_encode($sql_data);
    }


    public function f_update_jadwal_c()
    {
        $id_jadwal = $this->input->post("id_jadwal");
        $id_anggota = $this->input->post("id_anggota");

        // Kosongkan dulu yang lama
        $this->db->where('id_jadwal', $id_jadwal)->delete('jadwal_detail');

        $data = [];
        foreach ($id_anggota as $id) {
            $data[] = [
                'id_jadwal'  => $id_jadwal,
                'id_anggota' => $id
            ];
        }

        // Insert batch
        if (!empty($data)) {
            $this->db->insert_batch('jadwal_detail', $data);
        }

        // Kirim response JSON
        echo json_encode([
            'status' => true,
            'pesan' => 'Jadwal berhasil diperbarui.'
        ]);
    }


    public function f_kosongkan_jadwal_c()
    {
        $id_jadwal = $this->input->post("id_jadwal");

        $sqldata = $this->try_jadwal_model->f_kosongkan_jadwal_m($id_jadwal);

        echo json_encode($sqldata);
    }

    public function f_get_detail_jadwal()
    {
        $id = $this->input->post('id_jadwal');
        $data = $this->try_jadwal_model->get_detail_jadwal($id);
        echo json_encode($data);
    }
}
