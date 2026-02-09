<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Dashboard_model');
        
        if ($this->session->userdata('role_id') != '1') {
            redirect('auth/login');
        }
    }

    public function index() {
        
        $data['jumlah_user'] = $this->Dashboard_model->countUser();
        $data['jumlah_admin'] = $this->Dashboard_model->countAdmin();
        $data['jumlah_anggota'] = $this->Dashboard_model->countAnggota();
        $data['dokumentasi'] = $this->Dashboard_model->getDokumentasiTerbaru();
        $data['agenda_bulan_ini'] = $this->Dashboard_model->getAgendaBulanIni();
        $data['login_terakhir'] = $this->Dashboard_model->getLastLogin($this->session->userdata('email'));

        $this->load->view('templates_admin/header');
        $this->load->view('templates_admin/sidebar');
        $this->load->view('admin/dashboard1', $data);

        $this->load->view('templates_admin/footer');
    }
}
