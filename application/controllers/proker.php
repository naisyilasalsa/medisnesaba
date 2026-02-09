<?php
defined('BASEPATH') or exit('No direct script access allowed');

class proker extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->model('Model_obat');
        $this->load->model('model_proker');
        if ($this->session->userdata('role_id') != '2') {
            redirect('auth/login');
        }
    }

    public function index($id_sekbid)
    {
        $q = $this->input->get('q');

        if (!empty($q)) {
            $this->db->like('nama_kegiatan', $q); // bisa ganti ke kolom lain jika mau
        }
        $data['id_sekbid'] = $id_sekbid;

        $data['proker'] = $this->model_proker->get_proker_by_sekbid($id_sekbid);

        $id_user = $this->session->userdata('user_id');
        $data['jumlah_pesanan'] = $this->Model_obat->jumlah_pesanan_user($id_user);
        $this->load->view('templates/header');
        $this->load->view('templates/sidebar', $data);
        $this->load->view('proker', $data);
        $this->load->view('templates/footer');
    }
}
