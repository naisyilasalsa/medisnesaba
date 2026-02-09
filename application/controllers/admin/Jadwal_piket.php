<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jadwal_piket extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Model_jadwal_piket');
        $this->load->model('Model_anggota'); // Ambil data anggota
        if ($this->session->userdata('role_id') != '1') {
      redirect('auth/login');
    }
    }

    public function index() {
    $data['anggota'] = $this->db->get('tb_anggota')->result();
    $data['jadwal'] = $this->db->get('jadwal_piket1')->result(); // Ambil data jadwal

    // $this->load->view('templates_admin/header');
    // $this->load->view('templates_admin/sidebar');
    $this->load->view('admin/jadwal_piket', $data);
    // $this->load->view('templates_admin/footer');
}

public function get_by_id($id) {
        $jadwal = $this->Model_jadwal_piket->get_by_id($id);
        echo json_encode($jadwal);
    }


    public function tambah() {
        $hari = $this->input->post('hari');
        $nama_siswa = implode("\n", $this->input->post('nama_siswa'));

        // Cek apakah nama_siswa kosong
        if (empty($nama_siswa)) {
            $this->session->set_flashdata('error', 'Pilih minimal satu siswa!');
            redirect('admin/jadwal_piket');
        }

        // $nama_siswa = implode(",", $nama_siswa); // Gabungkan dengan koma

        // Cek apakah hari sudah ada
        $cek_hari = $this->db->get_where('jadwal_piket1', ['hari' => $hari])->row();

        if ($cek_hari) {
            $this->session->set_flashdata('error', 'Hari sudah ada dalam jadwal!');
        } else {
            $data = [
                'hari' => $hari,
                'nama_siswa' => $nama_siswa
            ];
            $this->Model_jadwal_piket->insert($data);
            $this->session->set_flashdata('success', 'Jadwal berhasil ditambahkan!');
        }

        redirect('admin/jadwal_piket');
    }

    // public function update() {
    //     $id = $this->input->post('id_jadwal');
    //     $nama_siswa = $this->input->post('nama_siswa');

    //     // Cek apakah nama_siswa kosong
    //     if (empty($nama_siswa)) {
    //         $this->session->set_flashdata('error', 'Pilih minimal satu siswa!');
    //         redirect('admin/jadwal_piket');
    //     }

//     public function update() {
//     $id_jadwal = $this->input->post('id_jadwal');
//     $nama_siswa = $this->input->post('nama_siswa'); // Array dari Select2

//     // Ubah array nama_siswa menjadi string (dipisahkan dengan koma)
//     $nama_siswa_str = implode(", ", $nama_siswa);

//     $data = [
//         'nama_siswa' => $nama_siswa_str
//     ];

//     $this->db->where('id_jadwal', $id_jadwal);
//     $this->db->update('jadwal_piket1', $data);

//     redirect('admin/jadwal_piket');
// }

    public function update()
{
    $id_jadwal = $this->input->post('id_jadwal');
    $nama_siswa = implode("\n", $this->input->post('nama_siswa')); // Ambil data dari form

    // Pastikan $nama_siswa tidak kosong
    // if (!empty($nama_siswa)) {
    //     $nama_siswa_str = implode(", ", $nama_siswa); // Gabungkan nama dengan koma
    // } else {
    //     $nama_siswa_str = ""; // Kosongkan jika tidak ada data
    // }

    

    $data = [
        'nama_siswa' => $nama_siswa, // Simpan sebagai string dalam database
    ];

    $this->db->where('id_jadwal', $id_jadwal);
    $this->db->update('jadwal_piket1', $data);

    // Redirect kembali ke halaman jadwal piket
    redirect('admin/jadwal_piket');
}



//         $nama_siswa = implode(",", $nama_siswa) { // Gabungkan dengan koma

//         $data = [
//             'nama_siswa' => $nama_siswa
//         ];

//         $this->Model_jadwal_piket->update($id, $data);
//         $this->session->set_flashdata('success', 'Jadwal berhasil diperbarui!');
//         redirect('admin/jadwal_piket');
//     }
// }

public function simpan() {
    $nama_siswa = $this->input->post('nama_siswa'); // ✔ Letakkan di dalam function
    
    $this->Model_jadwal_piket->update($id, $data);
    $this->session->set_flashdata('success', 'Jadwal berhasil diperbarui!');
    redirect('admin/jadwal_piket');
}
}