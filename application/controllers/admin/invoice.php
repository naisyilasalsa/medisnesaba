<?php

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Invoice extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('model_invoice');
        if ($this->session->userdata('role_id') != '1') {
            redirect('auth/login');
        }
    }

    public function index()
    {
        $data['angkatan_list'] = $this->db->get('tb_angkatan')->result();
        $data['jurusan_list'] = $this->db->get('tb_jurusan')->result();
        $tanggal_mulai = $this->input->get('tanggal_mulai');
        $tanggal_selesai = $this->input->get('tanggal_selesai');
        $nama_siswa = $this->input->get('nama_siswa');
        $angkatan = $this->input->get('angkatan');
        $jurusan = $this->input->get('jurusan');
        $filter_by = $this->input->get('filter_by'); // Tambahkan ini

        $data['invoices'] = $this->model_invoice->get_invoices($tanggal_mulai, $tanggal_selesai, $nama_siswa, $angkatan, $jurusan);
        $data['filter'] = [
            'tanggal_mulai' => $tanggal_mulai,
            'tanggal_selesai' => $tanggal_selesai,
            'nama_siswa' => $nama_siswa,
            'angkatan' => $angkatan,
            'jurusan' => $jurusan
        ];
        $data['filter_by'] = $filter_by; // Tambahkan ini

        $this->load->view('templates_admin/header');
        $this->load->view('templates_admin/sidebar');
        $this->load->view('admin/invoice_list', $data);
        $this->load->view('templates_admin/footer');
    }

    public function detail($id_invoice)
    {

        $data['invoice'] = $this->db->get_where('tb_invoice', ['id_invoice' => $id_invoice])->row();
        $data['detail'] = $this->model_invoice->get_detail_invoice($id_invoice);
        $this->load->view('templates_admin/header');
        $this->load->view('templates_admin/sidebar');
        $this->load->view('admin/detail_invoice', $data);
        $this->load->view('templates_admin/footer');
    }

    public function export_excel()
    {
        $this->load->model('Model_invoice');

        // Ambil filter dari GET
        $tanggal_mulai = $this->input->get('tanggal_mulai');
        $tanggal_selesai = $this->input->get('tanggal_selesai');
        $nama_siswa = $this->input->get('nama_siswa');
        $angkatan = $this->input->get('angkatan');
        $jurusan = $this->input->get('jurusan');

        $invoices = $this->model_invoice->get_invoices($tanggal_mulai, $tanggal_selesai, $nama_siswa, $angkatan, $jurusan);

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Judul & filter
        $judul = 'LAPORAN PENGAMBILAN OBAT';
        $filter_text = 'Periode: ' . ($tanggal_mulai ? date('d-m-Y', strtotime($tanggal_mulai)) : '-') .
            ' s.d. ' . ($tanggal_selesai ? date('d-m-Y', strtotime($tanggal_selesai)) : '-') .
            ' | Nama: ' . ($nama_siswa ?: '-') .
            ' | Angkatan: ' . ($angkatan ?: '-') .
            ' | Jurusan: ' . ($jurusan ?: '-');

        $sheet->setCellValue('A1', $judul);
        $sheet->setCellValue('A2', $filter_text);
        $sheet->mergeCells('A1:H1');
        $sheet->mergeCells('A2:H2');
        $sheet->getStyle('A1:A2')->getFont()->setBold(true);

        // Header tabel
        $header = ['No', 'Tanggal', 'Nama Siswa', 'Angkatan', 'Jurusan', 'Keperluan', 'Nama Obat', 'Jumlah'];
        $sheet->fromArray($header, null, 'A4');

        // Styling header
        $headerStyle = [
            'font' => ['bold' => true],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'D9D9D9'],
            ],
            'borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]]
        ];
        $sheet->getStyle('A4:H4')->applyFromArray($headerStyle);

        // Isi data
        $row = 5;
        $no = 1;
        $total_obat = 0;

        foreach ($invoices as $invoice) {
            $detail = $this->model_invoice->get_detail_invoice($invoice->id_invoice);

            // Gabungkan nama obat dan jumlahnya
            $detail_obat = [];
            $jumlah_obat = 0;
            foreach ($detail as $d) {
                $detail_obat[] = $d->nama_obat . ' (' . $d->jumlah . ')';
                $jumlah_obat += $d->jumlah;
            }

            $sheet->setCellValue('A' . $row, $no++);
            $sheet->setCellValue('B' . $row, date('d-m-Y', strtotime($invoice->tanggal)));
            $sheet->setCellValue('C' . $row, $invoice->nama);
            $sheet->setCellValue('D' . $row, $invoice->angkatan);
            $sheet->setCellValue('E' . $row, $invoice->jurusan);
            $sheet->setCellValue('F' . $row, $invoice->keperluan);
            $sheet->setCellValue('G' . $row, implode(', ', $detail_obat));
            $sheet->setCellValue('H' . $row, $jumlah_obat);

            $sheet->getStyle('A' . $row . ':H' . $row)->getBorders()->getAllBorders()->setBorderStyle(
                \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN
            );

            $total_obat += $jumlah_obat;
            $row++;
        }

        // Total obat keseluruhan
        $sheet->setCellValue('G' . $row, 'Total Obat:');
        $sheet->setCellValue('H' . $row, $total_obat);
        $sheet->getStyle('G' . $row . ':H' . $row)->getFont()->setBold(true);

        // Auto width kolom
        foreach (range('A', 'H') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Output Excel
        $filename = 'Laporan_Pengambilan_Obat_' . date('YmdHis') . '.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"$filename\"");
        header('Cache-Control: max-age=0');

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    public function export_pdf()
    {
        $this->load->library('Dompdf_gen');

        $tanggal_mulai = $this->input->get('tanggal_mulai');
        $tanggal_selesai = $this->input->get('tanggal_selesai');
        $nama_siswa = $this->input->get('nama_siswa');
        $angkatan = $this->input->get('angkatan');
        $jurusan = $this->input->get('jurusan');

        $data['invoices'] = $this->model_invoice->get_invoices($tanggal_mulai, $tanggal_selesai, $nama_siswa, $angkatan, $jurusan);
        $data['filter'] = [
            'tanggal_mulai' => $tanggal_mulai,
            'tanggal_selesai' => $tanggal_selesai,
            'nama_siswa' => $nama_siswa,
            'angkatan' => $angkatan,
            'jurusan' => $jurusan
        ];

        $data['judul'] = 'Laporan Invoice Pengambilan Obat';

        $total_obat = 0;
        foreach ($data['invoices'] as $invoice) {
            $detail = $this->model_invoice->get_detail_invoice($invoice->id_invoice);
            $jumlah = 0;
            foreach ($detail as $d) {
                $jumlah += $d->jumlah;
            }
            $invoice->total_obat = $jumlah;
            $total_obat += $jumlah;
        }
        $data['total_obat'] = $total_obat;

        $html = $this->load->view('admin/pdf_invoice', $data, true);

        $this->dompdf_gen->createPDF($html, 'Laporan-Invoice', true, 'A4', 'landscape');
    }
}
