<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Jadwal_piket extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->model('try_jadwal_model');
        $this->load->model('Model_obat');
        if ($this->session->userdata('role_id') != '2') {
            redirect('auth/login');
        }
    }

    public function index()
    {
        $this->try_jadwal_model->initializeJadwal(); // inisialisasi default
        $data['users'] = $this->try_jadwal_model->getAvailableAnggota(); // hanya yang belum digunakan
        $data['jadwal'] = $this->try_jadwal_model->get_all_jadwal1();
        $id_user = $this->session->userdata('user_id');
        $data['jumlah_pesanan'] = $this->Model_obat->jumlah_pesanan_user($id_user);
        $this->load->view('templates/header');
        $this->load->view('templates/sidebar', $data);
        $this->load->view('jadwal_piket', $data);
        $this->load->view('templates/footer');
    }
}
