<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Select2 extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Select2_model');
    }

    public function index() {
        $data['users'] = $this->Select2_model->getUsers();
        $data['jadwal'] = $this->Select2_model->getJadwal();
        $this->load->view('templates_admin/header');
        $this->load->view('templates_admin/sidebar');
        $this->load->view('select2_view', $data);
        $this->load->view('templates_admin/footer2');
    }

    public function addJadwal() {
        $hari = $this->input->post('hari');
        $nama_siswa = implode("\n", $this->input->post('nama_siswa'));

        $data = [
            'hari' => $hari,
            'nama_siswa' => $nama_siswa
        ];

        $this->Select2_model->addJadwal($data);
        redirect('select2');
    }

    public function getJadwalById($id) {
        $jadwal = $this->Select2_model->getJadwalById($id);
        echo json_encode($jadwal);
    }

    public function updateJadwal() {
        $id_jadwal = $this->input->post('id_jadwal');
        $hari = $this->input->post('hari');
        $nama_siswa = implode("\n", $this->input->post('nama_siswa'));

        $data = [
            'hari' => $hari,
            'nama_siswa' => $nama_siswa
        ];

        $this->Select2_model->updateJadwal($id_jadwal, $data);
        redirect('select2');
    }
}
?>
