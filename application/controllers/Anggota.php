<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Anggota extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->model('Model_anggota');
        $this->load->model('Model_obat');
        if ($this->session->userdata('role_id') != '2') {
            redirect('auth/login');
        }
    }

    public function index()
    {
        $q = $this->input->get('q');

        if (!empty($q)) {
            $this->db->like('nama_lengkap', $q); // bisa ganti ke kolom lain jika mau
        }
        $angkatan = $this->input->get('angkatan');

        if ($angkatan) {
            $data['anggota'] = $this->Model_anggota->get_anggota_by_angkatan($angkatan);
        } else {
            $data['anggota'] = $this->Model_anggota->get_all_anggota();
        }
        $id_user = $this->session->userdata('user_id');
        $data['jumlah_pesanan'] = $this->Model_obat->jumlah_pesanan_user($id_user);
        $data['angkatan_terpilih'] = $angkatan;


        $data['angkatan'] = $this->Model_anggota->get_angkatan();
        $this->load->view('templates/header');
        $this->load->view('templates/sidebar', $data);
        $this->load->view('anggota/index.php', $data);
        $this->load->view('templates/footer');
    }
}
