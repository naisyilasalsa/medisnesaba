<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Sekbid extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->model('Model_obat');
        $this->load->model('Model_sekbid1');
        if ($this->session->userdata('role_id') != '2') {
            redirect('auth/login');
        }
    }

    public function index()
    {
        $q = $this->input->get('q');

        if (!empty($q)) {
            $this->db->like('nama_sekbid', $q); // bisa ganti ke kolom lain jika mau
        }
        $data['sekbid'] = $this->Model_sekbid1->get_all_sekbid();
        $data['anggota'] = $this->Model_sekbid1->get_anggota();
        $id_user = $this->session->userdata('user_id');
        $data['jumlah_pesanan'] = $this->Model_obat->jumlah_pesanan_user($id_user);
        $this->load->view('templates/header');
        $this->load->view('templates/sidebar', $data);
        $this->load->view('sekbid', $data);
        $this->load->view('templates/footer');
    }
}
