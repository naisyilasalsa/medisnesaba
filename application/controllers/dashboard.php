<?php

class Dashboard extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->model('Pengurus_model');
        $this->load->model('Model_obat');
        if ($this->session->userdata('role_id') != '2') {
            redirect('auth/login');
        }
    }

    public function index()
    {
        $id_user = $this->session->userdata('user_id');
        $data['jumlah_pesanan'] = $this->Model_obat->jumlah_pesanan_user($id_user);
        $data['pembina'] = $this->Pengurus_model->getPengurusByJabatan('Pembina');
        $data['penanggung_jawab'] = $this->Pengurus_model->getPengurusByJabatan('Penanggung Jawab');
        $data['ketua'] = $this->Pengurus_model->getPengurusByJabatan('Ketua');
        $data['wakil'] = $this->Pengurus_model->getPengurusByJabatan('Wakil Ketua');
        $data['sekretaris1'] = $this->Pengurus_model->getPengurusByJabatan('Sekretaris 1');
        $data['sekretaris2'] = $this->Pengurus_model->getPengurusByJabatan('Sekretaris 2');
        $data['bendahara1'] = $this->Pengurus_model->getPengurusByJabatan('Bendahara 1');
        $data['bendahara2'] = $this->Pengurus_model->getPengurusByJabatan('Bendahara 2');

        $this->load->view('templates/header');
        $this->load->view('templates/sidebar', $data);
        $this->load->view('dashboard', $data);
        $this->load->view('templates/footer');
    }
}
