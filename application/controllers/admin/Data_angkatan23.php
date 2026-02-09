<?php
defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * @property Model_angkatan23 $Model_angkatan23
 */
class Data_angkatan23 extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Model_angkatan23');
    }

    public function index() {
        $data['angkatan'] = $this->Model_angkatan23->getAngkatan(); // Ambil data dari model

        // Load view dengan data yang benar
        $this->load->view('templates_admin/header');
        $this->load->view('templates_admin/sidebar');
        $this->load->view('admin/data_angkatan23', $data);
        $this->load->view('templates_admin/footer');
    }
}

//     public function tambah_aksi() {
//         $nama_agt = $this->input->post('nama_agt');
//         $kelasdanjurusan = $this->input->post('kelasdanjurusan');

//         $data = array(
//             'nama_agt' => $nama_agt,
//             'kelasdanjurusan' => $kelasdanjurusan
//         );

//         $this->Model_angkatan23->tambah_anggota($data, 'tb_data_angkatan23'); // Simpan ke database
//         redirect('admin/data_angkatan23/index');
//     }

//     public function edit($id) {
//         $where = array('id_agt' => $id);
//         $data['anggota'] = $this->Model_angkatan23->edit_anggota($where, 'tb_data_angkatan23')->result();
        
//         $this->load->view('templates_admin/header');
//         $this->load->view('templates_admin/sidebar');
//         $this->load->view('admin/edit_anggota', $data);
//         $this->load->view('templates_admin/footer');
//     }

//     public function update() {
//         $id = $this->input->post('id_agt');
//         $nama_agt = $this->input->post('nama_agt');
//         $kelasdanjurusan = $this->input->post('kelasdanjurusan');

//         $data = array(
//             'nama_agt' => $nama_agt,
//             'kelasdanjurusan' => $kelasdanjurusan,
//         );

//         $where = array('id_agt' => $id);
//         $this->Model_angkatan23->update_data($where, $data, 'tb_data_angkatan23');

//         redirect('admin/data_angkatan23/index');
//     }

//     public function hapus($id) {
//         $where = array('id_agt' => $id);
//         $this->Model_angkatan23->hapus_data($where, 'tb_data_angkatan23');
//         redirect('admin/data_angkatan23/index');
//     }