<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Agenda extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->model('Model_agenda');
        $this->load->model('Model_obat');
        if ($this->session->userdata('role_id') != '2') {
            redirect('auth/login');
        }
    }

    public function index()
    {
        $q = $this->input->get('q');

        if (!empty($q)) {
            $this->db->like('kegiatan', $q); // bisa ganti ke kolom lain jika mau
        }
        $id_user = $this->session->userdata('user_id');
        $data['jumlah_pesanan'] = $this->Model_obat->jumlah_pesanan_user($id_user);
        $data['agenda'] = $this->Model_agenda->getAll(); // ✅ Benar
        $this->load->view('templates/header');
        $this->load->view('templates/sidebar', $data);
        $this->load->view('agenda/user_view', $data);
        $this->load->view('templates/footer');
    }
}
