<?php
defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . '../vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Border;


class Presensi extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Model_presensi');
        $this->load->model('Model_anggota');
        // $this->load->library('dompdf_lib'); // Pastikan DOMPDF di-load
        if ($this->session->userdata('role_id') != '1') {
            redirect('auth/login');
        }
    }

    // Menampilkan halaman dashboard presensi
    public function index()
    {
        $q = $this->input->get('q');

        if (!empty($q)) {
            $this->db->like('kegiatan', $q); // bisa ganti ke kolom lain jika mau
        }
        // $data['agenda'] = $this->Model_presensi->getAgendas();
        $data['agenda_presensi'] = $this->Model_presensi->get_all_agenda_with_rekap();
        $this->load->view('templates_admin/header');
        $this->load->view('templates_admin/sidebar');
        $this->load->view('admin/presensi', $data);
        $this->load->view('templates_admin/footer');
    }

    // Menampilkan detail presensi berdasarkan agenda
    public function detail($id_agenda)
    {
        $data['presensi'] = $this->Model_presensi->getDetailPresensiByAgenda($id_agenda);
        $data['agenda'] = $this->Model_presensi->get_agenda_by_id($id_agenda);
        $this->load->view('templates_admin/header');
        $this->load->view('templates_admin/sidebar');
        $this->load->view('admin/detail', $data);
        $this->load->view('templates_admin/footer');
    }

    // Export presensi agenda ke PDF

    public function rekap()
    {
        $data['rekap'] = $this->Model_presensi->getRekapPresensi();
        $this->load->view('admin/rekap_presensi', $data);
    }

    public function export_pdf($agenda_id)
    {
        // Mengambil data agenda dan presensi berdasarkan ID agenda
        $agenda = $this->Model_presensi->get_agenda_by_id($agenda_id);
        $presensi = $this->Model_presensi->get_presensi_by_agenda($agenda_id);

        // Setup DOMPDF options
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isPhpEnabled', true);
        $dompdf = new Dompdf($options);

        // Buat konten HTML untuk PDF
        $html_content = $this->load->view('admin/pdf_export', ['agenda' => $agenda, 'presensi' => $presensi], true);

        // Memuat konten HTML ke dalam DOMPDF
        $dompdf->loadHtml($html_content);

        // Set ukuran kertas dan orientasi
        $dompdf->setPaper('A4', 'portrait');

        // Render PDF (langkah pertama untuk menghasilkan file PDF)
        $dompdf->render();

        // Outputkan PDF ke browser
        $dompdf->stream("presensi.pdf", array("Attachment" => 0));
    }

    // Mengupdate status kehadiran anggota
    public function update_status1()
    {
        $presensi_id = $this->input->post('presensi_id');
        $status = $this->input->post('status');
        $this->Model_presensi->update_status($presensi_id, $status);
        echo json_encode(['status' => 'success']);
    }

    public function update_status()
    {
        $id_presensi = $this->input->post('id_presensi');
        $status = $this->input->post('status');

        $this->db->where('id_presensi', $id_presensi);
        $this->db->update('tb_presensi', ['status' => $status]);

        echo 'ok'; // Balasan AJAX
    }

    public function tambah_presensi_agenda($agenda_id)
    {
        $agenda = $this->Model_presensi->get_agenda_by_id($agenda_id);
        $anggota = $this->Model_anggota->get_all_anggota(); // Ambil semua anggota
        $data = [
            'agenda' => $agenda,
            'anggota' => $anggota
        ];
        $this->load->view('templates_admin/header');
        $this->load->view('templates_admin/sidebar');
        $this->load->view('admin/tambah_presensi', $data);
        $this->load->view('templates_admin/footer');
    }

    public function simpan_presensi_dari_agenda()
    {
        $id_agenda = $this->input->post('id_agenda');
        $id_anggota = $this->input->post('id_anggota');
        $status = $this->input->post('status');

        foreach ($id_anggota as $i => $id) {
            $this->db->insert('tb_presensi', [
                'id_agenda' => $id_agenda,
                'id_anggota' => $id,
                'status' => $status[$i]
            ]);
        }

        $this->session->set_flashdata('success', 'Presensi berhasil ditambahkan.');
        redirect('admin/presensi/detail/' . $id_agenda);
    }

    public function export_excel_presensi($id_agenda)
{
    $this->load->model('Model_presensi');

    $agenda = $this->Model_presensi->get_agenda_by_id($id_agenda);
    $presensi = $this->Model_presensi->getDetailPresensiByAgenda($id_agenda);

    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // Judul kegiatan (dimerge dan rata tengah)
    $sheet->mergeCells('A1:D1')->setCellValue('A1', 'Presensi Kegiatan');
    $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
    $sheet->getStyle('A1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

    // Informasi kegiatan
    $sheet->setCellValue('A2', 'Kegiatan:');
    $sheet->setCellValue('B2', $agenda->kegiatan);
    $sheet->setCellValue('A3', 'Tanggal:');
    $sheet->setCellValue('B3', date('d-m-Y', strtotime($agenda->tanggal)));
    $sheet->setCellValue('A4', 'Waktu:');
    $sheet->setCellValue('B4', $agenda->waktu);
    $sheet->setCellValue('A5', 'Tempat:');
    $sheet->setCellValue('B5', $agenda->tempat);

    // Header tabel
    $headerRow = 7;
    $sheet->setCellValue("A$headerRow", 'No');
    $sheet->setCellValue("B$headerRow", 'Nama Lengkap');
    $sheet->setCellValue("C$headerRow", 'Jurusan');
    $sheet->setCellValue("D$headerRow", 'Status Kehadiran');

    // Style header
    $sheet->getStyle("A$headerRow:D$headerRow")->getFill()
        ->setFillType(Fill::FILL_SOLID)
        ->getStartColor()->setRGB('D9E1F2');
    $sheet->getStyle("A$headerRow:D$headerRow")->getFont()->setBold(true);
    $sheet->getStyle("A$headerRow:D$headerRow")->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

    // Isi data
    $row = $headerRow + 1;
    $no = 1;
    $count = ['hadir' => 0, 'izin' => 0, 'sakit' => 0, 'alpa' => 0];

    foreach ($presensi as $data) {
        $status = strtolower($data->status);

        $sheet->setCellValue("A$row", $no++);
        $sheet->setCellValue("B$row", $data->nama_lengkap);
        $sheet->setCellValue("C$row", $data->jurusan);
        $sheet->setCellValue("D$row", ucfirst($status));

        // Warna merah jika alpa
        if ($status === 'alpa') {
            $sheet->getStyle("A$row:D$row")->getFill()
                ->setFillType(Fill::FILL_SOLID)
                ->getStartColor()->setRGB('FFCCCC');
        }

        $sheet->getStyle("A$row:D$row")->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        $count[$status]++;
        $row++;
    }

    // Baris total kehadiran
    $sheet->setCellValue("A$row", 'Total Hadir: ' . $count['hadir']);
    $sheet->setCellValue("B$row", 'Izin: ' . $count['izin']);
    $sheet->setCellValue("C$row", 'Sakit: ' . $count['sakit']);
    $sheet->setCellValue("D$row", 'Alpa: ' . $count['alpa']);
    $sheet->getStyle("A$row:D$row")->getFont()->setBold(true);
    $sheet->getStyle("A$row:D$row")->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

    // Auto-size kolom
    foreach (range('A', 'D') as $col) {
        $sheet->getColumnDimension($col)->setAutoSize(true);
    }

    // Output Excel
    $filename = 'Presensi_' . date('Ymd_His') . '.xlsx';
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header("Content-Disposition: attachment;filename=\"$filename\"");
    header('Cache-Control: max-age=0');

    $writer = new Xlsx($spreadsheet);
    $writer->save('php://output');
    exit;
}

}
