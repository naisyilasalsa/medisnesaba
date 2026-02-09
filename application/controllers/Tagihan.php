<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Tagihan extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Tagihan_model');
        // if (!$this->session->userdata('id_anggota')) {
        //     redirect('auth/login'); // Sesuaikan jika ada halaman login
        // }
    }

    public function index() {
        $id_anggota = $this->session->userdata('id_anggota');
        $data['tagihan'] = $this->Tagihan_model->get_tagihan_anggota($id_anggota);

        $this->load->view('templates/header');
        $this->load->view('templates/sidebar');
        $this->load->view('tagihan/index', $data);
        $this->load->view('templates/footer');
    }

    public function detail($id_tagihan) {
        $data['tagihan'] = $this->Tagihan_model->get_tagihan_by_id($id_tagihan);
        $data['pembayaran'] = $this->Tagihan_model->get_pembayaran_by_tagihan($id_tagihan);
        $data['sudah_ada'] = count($data['pembayaran']) > 0;
    
        $this->load->view('templates_admin/header');
        $this->load->view('templates_admin/sidebar');
        $this->load->view('admin/tagihan_detail', $data);
        $this->load->view('templates_admin/footer');
    }
}
