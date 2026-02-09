<?php
// application/controllers/Admin/Tagihan.php
require_once APPPATH . '../vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

class Tagihan extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Tagihan_model');
        $this->load->model('Model_anggota');
        $this->load->library('user_agent');
        if ($this->session->userdata('role_id') != '1') {
            redirect('auth/login');
        }
    }

    public function index()
    {
        $q = $this->input->get('q');

        if (!empty($q)) {
            $this->db->like('judul', $q); // bisa ganti ke kolom lain jika mau
        }
        $data['tagihan'] = $this->Tagihan_model->get_all_tagihan();
        $data['angkatan'] = $this->Model_anggota->get_angkatan();  // Ambil data angkatan
        foreach ($data['tagihan'] as &$tagihan) {
            // Menghitung jumlah anggota berdasarkan angkatan pada tagihan
            $tagihan['total_anggota'] = $this->Model_anggota->count_anggota_by_angkatan($tagihan['angkatan']);
            // Pastikan jumlah_bayar ada (misalnya set default jika tidak ada)
            $tagihan['jumlah_bayar'] = isset($tagihan['jumlah_bayar']) ? $tagihan['jumlah_bayar'] : 0;
        }

        $this->load->view('templates_admin/header');
        $this->load->view('templates_admin/sidebar');
        $this->load->view('admin/tagihan', $data);
        $this->load->view('templates_admin/footer');
    }

    public function ubah_status()
    {
        // $id_pembayaran = $this->request->getPost('id_pembayaran');
        $id_pembayaran = $this->input->post('id_pembayaran');
        // $status = $this->request->getPost('status');
        $this->input->post('status');


        $this->PembayaranModel->update($id_pembayaran, ['status' => $status]);

        session()->setFlashdata('success', 'Status pembayaran berhasil diperbarui.');
        return redirect()->back();
    }


    public function tambah()
    {
        $judul = $this->input->post('judul');
        $tanggal = $this->input->post('tanggal');
        $angkatan = $this->input->post('angkatan');
        $jumlah = $this->input->post('jumlah');
        $keterangan = $this->input->post('keterangan');

        // Simpan tagihan baru
        $this->Tagihan_model->tambah_tagihan($judul, $tanggal, $angkatan, $jumlah, $keterangan);

        // Ambil ID tagihan yang baru dibuat
        $id_tagihan = $this->db->insert_id();

        // Ambil data anggota berdasarkan angkatan
        $anggota = $this->Model_anggota->get_anggota_by_angkatan($angkatan);

        // Loop anggota dan simpan status pembayaran "Belum"
        $gagal = false;

        foreach ($anggota as $a) {
            $insert = $this->Tagihan_model->tambah_pembayaran($id_tagihan, $a['id_anggota']);
            if (!$insert) {
                $gagal = true;
            }
        }

        if ($gagal) {
            $this->session->set_flashdata('gagal', 'Tagihan gagal ditambahkan. Silahkan coba lagi!');
        } else {
            $this->session->set_flashdata('sukses', 'Tagihan berhasil ditambahkan!');
        }



        redirect('admin/tagihan');
    }

    public function detail($id_tagihan)
    {
        $data['tagihan'] = $this->Tagihan_model->get_tagihan_by_id($id_tagihan);
        $data['pembayaran'] = $this->Tagihan_model->get_pembayaran_by_tagihan($id_tagihan);
        $data['sudah_ada'] = count($data['pembayaran']) > 0;

        $this->load->view('templates_admin/header');
        $this->load->view('templates_admin/sidebar');
        $this->load->view('admin/tagihan_detail', $data);
        $this->load->view('templates_admin/footer');
    }


    public function hapus($id_tagihan)
    {
        // Hapus pembayaran terkait tagihan
        $this->db->where('id_tagihan', $id_tagihan);
        $this->db->delete('pembayaran_kas');

        // Hapus tagihan utamanya
        $this->db->where('id_tagihan', $id_tagihan);
        $deleted = $this->db->delete('tagihan_kas');

        if ($deleted) {
            $this->session->set_flashdata('sukses', 'Tagihan berhasil dihapus!');
        } else {
            $this->session->set_flashdata('gagal', 'Gagal menghapus tagihan.');
        }
        redirect('admin/tagihan');
    }

    public function tambah_pembayaran($id_tagihan)
    {
        $tagihan = $this->Tagihan_model->get_tagihan_by_id($id_tagihan);
        $this->Tagihan_model->tambah_pembayaran_otomatis($id_tagihan, $tagihan['angkatan']);
        redirect('admin/tagihan/detail/' . $id_tagihan);
    }

    public function ubah_status1()
    {
        $id = $this->input->post('id_pembayaran');
        $status = $this->input->post('status');
        $this->db->update('pembayaran_kas', ['status' => $status], ['id_pembayaran' => $id]);
        redirect($this->agent->referrer());
    }

    //     public function export_pdf()
    // {
    //     $data['tagihan'] = $this->Tagihan_model->get_all_tagihan();
    //     $html = $this->load->view('admin/tagihan_pdf', $data, true);

    //     $options = new Options();
    //     $options->set('isHtml5ParserEnabled', true);
    //     $options->set('isRemoteEnabled', true);

    //     $this->dompdf = new Dompdf($options); // ← INISIALISASI DI SINI
    //     $this->dompdf->loadHtml($html);
    //     $this->dompdf->setPaper('A4', 'portrait');
    //     $this->dompdf->render();
    //     $this->dompdf->stream("data_tagihan.pdf", array("Attachment" => false));
    // }

    // public function export_pdf()
    // {
    //     // Ambil semua tagihan
    //     $tagihan_data = $this->Tagihan_model->get_all_tagihan();

    //     // Pilih satu tagihan dari data yang diambil, misalnya tagihan pertama
    //     if (isset($tagihan_data[0])) {
    //         $data['tagihan'] = $tagihan_data[0]; // Ambil tagihan pertama
    //     } else {
    //         // Jika tidak ada tagihan, set data kosong atau beri pesan error
    //         $data['tagihan'] = [];
    //     }

    //     // Ambil data pembayaran
    //     $data['pembayaran'] = $this->Tagihan_model->get_pembayaran();

    //     // Render view untuk PDF
    //     $html = $this->load->view('admin/tagihan_pdf', $data, true);

    //     // Konfigurasi Dompdf
    //     $options = new Options();
    //     $options->set('isHtml5ParserEnabled', true);
    //     $options->set('isRemoteEnabled', true);

    //     $this->dompdf = new Dompdf($options); // ← INISIALISASI DI SINI
    //     $this->dompdf->loadHtml($html);
    //     $this->dompdf->setPaper('A4', 'portrait');
    //     $this->dompdf->render();
    //     $this->dompdf->stream("data_tagihan.pdf", array("Attachment" => false));
    // }

    public function export_pdf($id_tagihan)
    {
        // Ambil data tagihan
        $tagihan_data = $this->Tagihan_model->get_all_tagihan();

        // Pilih satu tagihan, misalnya tagihan pertama
        if (isset($tagihan_data[0])) {
            $data['tagihan'] = $tagihan_data[0]; // Ambil tagihan pertama
        } else {
            // Jika tidak ada tagihan, set data kosong atau beri pesan error
            $data['tagihan'] = [];
        }

        // Ambil data pembayaran
        $data['pembayaran'] = $this->Tagihan_model->get_pembayaran_by_tagihan($id_tagihan);

        // Render view untuk PDF
        $html = $this->load->view('admin/tagihan_pdf', $data, true);

        // Konfigurasi Dompdf
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);

        $this->dompdf = new Dompdf($options);
        $this->dompdf->loadHtml($html);
        $this->dompdf->setPaper('A4', 'portrait');
        $this->dompdf->render();
        $this->dompdf->stream("data_tagihan.pdf", array("Attachment" => false));
    }



    public function export_excel($id_tagihan)
    {
        $this->load->model('Tagihan_model');

        $tagihan = $this->Tagihan_model->get_tagihan_by_id($id_tagihan);
        $pembayaran = $this->Tagihan_model->get_pembayaran_by_tagihan($id_tagihan);

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Judul
        $sheet->setCellValue('A1', 'Data Pembayaran Kas');
        $sheet->setCellValue('A2', 'Judul: ' . $tagihan['judul']);
        $sheet->setCellValue('A3', 'Tanggal: ' . date('d-m-Y', strtotime($tagihan['tanggal'])));
        $sheet->setCellValue('A4', 'Angkatan: ' . $tagihan['angkatan']);
        $sheet->setCellValue('A5', 'Jumlah Tagihan: Rp' . number_format($tagihan['jumlah'], 0, ',', '.'));

        // Header tabel
        $sheet->setCellValue('A7', 'No');
        $sheet->setCellValue('B7', 'Nama');
        $sheet->setCellValue('C7', 'Jurusan');
        $sheet->setCellValue('D7', 'Status');

        // Isi data
        $row = 8;
        $no = 1;
        $total_lunas = 0;
        $total_belum = 0;

        foreach ($pembayaran as $data) {
            $sheet->setCellValue('A' . $row, $no++);
            $sheet->setCellValue('B' . $row, $data['nama_lengkap']);
            $sheet->setCellValue('C' . $row, $data['jurusan']);
            $sheet->setCellValue('D' . $row, ucfirst($data['status']));

            // Warna merah untuk belum lunas
            if (strtolower($data['status']) !== 'lunas') {
                $sheet->getStyle('A' . $row . ':D' . $row)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('FFCCCC');
                $total_belum++;
            } else {
                $total_lunas++;
            }

            $row++;
        }

        // Footer / ringkasan
        $sheet->setCellValue('A' . $row, 'Total Lunas: ' . $total_lunas);
        $sheet->setCellValue('B' . $row, 'Belum Lunas: ' . $total_belum);
        $sheet->setCellValue('C' . $row, 'Total Pemasukan: Rp' . number_format($total_lunas * $tagihan['jumlah'], 0, ',', '.'));

        // Tambahkan border
        $sheet->getStyle('A7:D' . ($row - 1))->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

        // Output file
        $filename = 'Pembayaran_Kas_' . date('Ymd_His') . '.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment;filename=\"$filename\"");
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }
}
