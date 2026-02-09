<?php
defined('BASEPATH') or exit('No direct script access allowed');

require_once FCPATH . 'assets/vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

$spreadsheet = new Spreadsheet();
$writer = new Xlsx($spreadsheet);


class Admin extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Pengurus_model');
        $this->load->library('form_validation');
        $this->load->library('upload');
        if ($this->session->userdata('role_id') != '1') {
            redirect('auth/login');
        }
    }

    public function index()
    {
        // Mengambil data pengurus berdasarkan jabatan tertentu
        $data['pembina'] = $this->Pengurus_model->getPengurusByJabatan('Pembina');
        $data['penanggung_jawab'] = $this->Pengurus_model->getPengurusByJabatan('Penanggung Jawab');
        $data['ketua'] = $this->Pengurus_model->getPengurusByJabatan('Ketua');
        $data['wakil'] = $this->Pengurus_model->getPengurusByJabatan('Wakil Ketua');
        $data['sekretaris1'] = $this->Pengurus_model->getPengurusByJabatan('Sekretaris 1');
        $data['sekretaris2'] = $this->Pengurus_model->getPengurusByJabatan('Sekretaris 2');
        $data['bendahara1'] = $this->Pengurus_model->getPengurusByJabatan('Bendahara 1');
        $data['bendahara2'] = $this->Pengurus_model->getPengurusByJabatan('Bendahara 2');

         // Menampilkan halaman dashboard admin
        $this->load->view('templates_admin/header');
        $this->load->view('templates_admin/sidebar');
        $this->load->view('admin/dashboard', $data);
        $this->load->view('templates_admin/footer');
    }

    // public function index() {
    //     $data['pengurus'] = $this->Pengurus_model->getPengurus();
    //     $this->load->view('templates_admin/header');
    //     $this->load->view('templates_admin/sidebar');
    //     $this->load->view('admin/dashboard', $data);
    //     $this->load->view('templates_admin/footer');
    // }

    // public function dashboard() {
    //     $data['pengurus'] = $this->Pengurus_model->getPengurus();
    //     $this->load->view('templates_admin/header');
    //     $this->load->view('templates_admin/sidebar');
    //     $this->load->view('admin/dashboard', $data);
    //     $this->load->view('templates_admin/footer')
    // }

    // public function edit_pengurus_c(){
    //     $id = $this->input->post('id');
    //     $nama = $this->input->post('nama');
    //     $kelas = $this->input->post('kelas');
    //     $masa = $this->input->post('masa');

    //     $sqldata = $this->Pengurus_model->edit_pengurus_m($id, $nama, $kelas, $masa);
    //     echo json_encode($sqldata);
    //     // redirect('admin/admin');
    // }

    //     public function edit_pengurus_c()
    // {
    //     $id     = $this->input->post('id');
    //     $nama   = $this->input->post('nama');
    //     $kelas  = $this->input->post('kelas');
    //     $masa   = $this->input->post('masa_jabatan');

    //     // Cek apakah ada file gambar diunggah
    //     if (!empty($_FILES['gambar']['name'])) {
    //         $config['upload_path']   = './uploads/'; // pastikan folder ini ada dan writable
    //         $config['allowed_types'] = 'jpg|jpeg|png';
    //         $config['max_size']      = 2048; // 2MB
    //         $config['file_name']     = time() . '_' . $_FILES['gambar']['name'];

    //         $this->load->library('upload', $config);

    //         if ($this->upload->do_upload('gambar')) {
    //             $uploadData = $this->upload->data();
    //             $gambarBaru = $uploadData['file_name'];

    //             // update data termasuk gambar
    //             $this->Pengurus_model->edit_pengurus_m($id, $nama, $kelas, $masa, $gambarBaru);
    //         } else {
    //             // Upload gagal
    //             $this->session->set_flashdata('error', $this->upload->display_errors());
    //             redirect('admin/admin');
    //         }
    //     } else {
    //         // update data tanpa ganti gambar
    //         $this->Pengurus_model->edit_pengurus_m($id, $nama, $kelas, $masa);
    //     }

    //     $this->session->set_flashdata('success', 'Data berhasil diperbarui.');
    //     redirect('admin/admin');
    // }

    // public function edit_pengurus_c()
    // {
    //     $id     = $this->input->post('id');
    //     $nama   = $this->input->post('nama');
    //     $kelas  = $this->input->post('kelas');
    //     $masa   = $this->input->post('masa_jabatan');

    //     if (!empty($_FILES['gambar']['name'])) {
    //         $config['upload_path']   = './uploads/';
    //         $config['allowed_types'] = 'jpg|jpeg|png';
    //         $config['max_size']      = 2048;
    //         $config['file_name']     = time() . '_' . $_FILES['gambar']['name'];

    //         $this->load->library('upload', $config);

    //         if ($this->upload->do_upload('gambar')) {
    //             $uploadData = $this->upload->data();
    //             $gambarBaru = $uploadData['file_name'];

    //             $this->Pengurus_model->edit_pengurus_m($id, $nama, $kelas, $masa, $gambarBaru);
    //             $this->session->set_flashdata('swal', 'success');
    //         } else {
    //             $this->session->set_flashdata('swal', 'error');
    //             $this->session->set_flashdata('swal_message', $this->upload->display_errors());
    //         }
    //     } else {
    //         $this->Pengurus_model->edit_pengurus_m($id, $nama, $kelas, $masa);
    //         $this->session->set_flashdata('swal', 'success');
    //     }

    //     redirect('admin/admin');
    // }





    public function get_data_c()
    {
        // Mengambil semua data pengurus dan mengirim dalam format JSON (misal untuk DataTables)
        $sqldata = $this->Pengurus_model->f_get_data_m()->result();
        echo json_encode($sqldata);
    }

    // public function edit_pengurus_c()
    // {
    //     $id     = $this->input->post('id');
    //     $nama   = htmlspecialchars($this->input->post('nama'), ENT_QUOTES, 'UTF-8');
    //     $kelas  = htmlspecialchars($this->input->post('kelas'), ENT_QUOTES, 'UTF-8');
    //     $masa   = htmlspecialchars($this->input->post('masa_jabatan'), ENT_QUOTES, 'UTF-8');

    //     if (!empty($_FILES['gambar']['name'])) {
    //         $config['upload_path']   = './uploads/';
    //         $config['allowed_types'] = 'jpg|jpeg|png';
    //         $config['max_size']      = 2048;
    //         $config['file_name']     = time() . '_' . $_FILES['gambar']['name'];

    //         if (!is_dir($config['upload_path'])) {
    //             mkdir($config['upload_path'], 0755, true);
    //         }
    //         $this->load->library('upload', $config);

    //         if ($this->upload->do_upload('gambar')) {
    //             $uploadData = $this->upload->data();
    //             $gambarBaru = $uploadData['file_name'];

    //             $this->Pengurus_model->edit_pengurus_m($id, $nama, $kelas, $masa, $gambarBaru);
    //             $this->session->set_flashdata('swal', 'success');
    //         } else {
    //             log_message('error', $this->upload->display_errors()); // debug
    //             $this->session->set_flashdata('swal', 'error');
    //             $this->session->set_flashdata('swal_message', $this->upload->display_errors());
    //         }
    //     } else {
    //         $this->Pengurus_model->edit_pengurus_m($id, $nama, $kelas, $masa);
    //         $this->session->set_flashdata('swal', 'success');
    //     }

    //     redirect('admin/admin');
    // }

    public function edit_pengurus_c()
{
     // Mengambil data dari form POST dan mengamankan dengan htmlspecialchars
    $id     = $this->input->post('id');
    $nama   = htmlspecialchars($this->input->post('nama'), ENT_QUOTES, 'UTF-8');
    $kelas  = htmlspecialchars($this->input->post('kelas'), ENT_QUOTES, 'UTF-8');
    $masa   = htmlspecialchars($this->input->post('masa_jabatan'), ENT_QUOTES, 'UTF-8');

    // Mengecek apakah file gambar diupload
    if (!empty($_FILES['gambar']['name'])) {
        $config['upload_path']   = FCPATH . 'uploads/';
        $config['allowed_types'] = 'jpg|jpeg|png';
        $config['max_size']      = 2048;
        $config['file_name']     = time() . '_' . $_FILES['gambar']['name'];

        // Membuat folder upload jika belum ada
        if (!is_dir($config['upload_path'])) {
            mkdir($config['upload_path'], 0755, true);
        }

        // FIX di sini:
        // Inisialisasi konfigurasi upload
        $this->load->library('upload');
        $this->upload->initialize($config);

        if ($this->upload->do_upload('gambar')) {
            // Jika upload berhasil, ambil nama file dan update data termasuk gambar
            $uploadData = $this->upload->data();
            $gambarBaru = $uploadData['file_name'];

            $this->Pengurus_model->edit_pengurus_m($id, $nama, $kelas, $masa, $gambarBaru);
            $this->session->set_flashdata('swal', 'success'); // Untuk notifikasi swal
        } else {
            // Jika upload gagal, log error dan tampilkan notifikasi error
            $error = $this->upload->display_errors();
            log_message('error', 'Upload gagal: ' . $error);
            $this->session->set_flashdata('swal', 'error');
            $this->session->set_flashdata('swal_message', $error);
        }
    } else {
        // Jika tidak upload gambar, update tanpa mengganti gambar
        $this->Pengurus_model->edit_pengurus_m($id, $nama, $kelas, $masa);
        $this->session->set_flashdata('swal', 'success');
    }

    redirect('admin/admin'); // Redirect ke halaman admin setelah edit
}


    // public function edit_pengurus($id) {
    //     $data['pengurus'] = $this->db->get_where('pengurus', ['id' => $id])->row_array();

    //     $this->form_validation->set_rules('nama', 'Nama', 'required');
    //     $this->form_validation->set_rules('kelas', 'Kelas', 'required');
    //     $this->form_validation->set_rules('masa_jabatan', 'Masa Jabatan', 'required');

    //     if ($this->form_validation->run() == FALSE) {
    //         $this->load->view('templates_admin/header');
    //         $this->load->view('templates_admin/sidebar');
    //         $this->load->view('admin/edit_pengurus', $data);
    //          $this->load->view('templates_admin/footer');
    //     } else {
    //         $update_data = [
    //             'nama' => $this->input->post('nama'),
    //             'kelas' => $this->input->post('kelas'),
    //             'masa_jabatan' => $this->input->post('masa_jabatan')
    //         ];

    //         // Upload gambar jika ada perubahan
    //         if (!empty($_FILES['gambar']['name'])) {
    //             $config['upload_path'] = './uploads/';
    //             $config['allowed_types'] = 'jpg|jpeg|png';
    //             $this->load->library('upload', $config);

    //             if ($this->upload->do_upload('gambar')) {
    //                 $update_data['gambar'] = $this->upload->data('file_name');
    //             }
    //         }

    //         $this->Pengurus_model->updatePengurus($id, $update_data);
    //         redirect('admin/dashboard');
    //     }
    // }


    public function export_excel()
    {
        require_once FCPATH . 'assets/vendor/autoload.php'; // Tambahkan ini jika masih error
        // Pastikan autoload PhpSpreadsheet dimuat

        $spreadsheet = new Spreadsheet(); // Membuat objek spreadsheet baru
        $sheet = $spreadsheet->getActiveSheet(); // Mengambil sheet aktif
        $sheet->setCellValue('A1', 'Hello, World!'); // Menulis di sel A1

        $writer = new Xlsx($spreadsheet); // Menyiapkan writer untuk format Excel
        $filename = 'sample.xlsx'; // Nama file output

        // Mengatur header agar browser mendownload file sebagai Excel
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output'); // Menyimpan file ke output browser
        exit; // Menghentikan eksekusi script
    }
}
