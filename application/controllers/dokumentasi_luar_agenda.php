<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dokumentasi_luar_agenda extends CI_Controller
{

  public function __construct()
  {
    parent::__construct();
    $this->load->library('session');
    $this->load->helper('url');

    if ($this->session->userdata('role_id') != '2') {
      redirect('auth/login');
    }
    $this->load->model('Dokumentasi_luar_agenda_model');
    $this->load->model('Model_obat');
  }

  // Menampilkan halaman dengan riwayat dokumentasi
  public function index()
  {
    $q = $this->input->get('q');

    if (!empty($q)) {
      $this->db->like('nama_kegiatan', $q); // bisa ganti ke kolom lain jika mau
    }
    $id_user = $this->session->userdata('user_id');
    $data['jumlah_pesanan'] = $this->Model_obat->jumlah_pesanan_user($id_user);
    $data['dokumentasi'] = $this->Dokumentasi_luar_agenda_model->get_all_dokumentasi();
    $this->load->view('templates/header');
    $this->load->view('templates/sidebar', $data);
    $this->load->view('dokumentasi_luar_agenda', $data);
    $this->load->view('templates/footer');
  }
}
