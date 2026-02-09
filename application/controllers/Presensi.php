<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Presensi extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->model('Model_presensi');
        $this->load->model('Model_obat');
        if ($this->session->userdata('role_id') != '2') {
            redirect('auth/login');
        }
    }

    public function index()
    {
        $data['agenda_presensi'] = $this->Model_presensi->get_all_agenda_with_rekap();
        $id_user = $this->session->userdata('user_id');
        $data['jumlah_pesanan'] = $this->Model_obat->jumlah_pesanan_user($id_user);
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('presensi', $data); // Ubah jika path-nya berbeda
        $this->load->view('templates/footer', $data);
    }

    public function detail($id_agenda)
    {
        $data['presensi'] = $this->Model_presensi->getDetailPresensiByAgenda($id_agenda);
        $data['agenda'] = $this->Model_presensi->get_agenda_by_id($id_agenda);
        $id_user = $this->session->userdata('user_id');
        $data['jumlah_pesanan'] = $this->Model_obat->jumlah_pesanan_user($id_user);
        $this->load->view('templates/header');
        $this->load->view('templates/sidebar', $data);
        $this->load->view('user_detail_presensi', $data);
        $this->load->view('templates/footer');
    }
}
