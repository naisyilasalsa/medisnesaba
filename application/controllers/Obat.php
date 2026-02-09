<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Obat extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->model('Model_obat');
        $this->load->model('model_invoice');
        if ($this->session->userdata('role_id') != '2') {
            redirect('auth/login');
        }
    }

    public function index()
    {
        $q = $this->input->get('q');

        if (!empty($q)) {
            $this->db->like('nama_obat', $q); // bisa ganti ke kolom lain jika mau
        }
        $id_user = $this->session->userdata('user_id');
        $data['jumlah_pesanan'] = $this->Model_obat->jumlah_pesanan_user($id_user);
        $data['obat'] = $this->Model_obat->get_all_obat();
        $this->load->view('templates/header');
        $this->load->view('templates/sidebar', $data);
        $this->load->view('obat/index', $data);
        $this->load->view('templates/footer');
    }

    public function detail_keranjang()
    {
        $id_user = $this->session->userdata('user_id');
        $data['jumlah_pesanan'] = $this->Model_obat->jumlah_pesanan_user($id_user);
        $data['pesanan'] = $this->cart->contents(); // ganti dari keranjang obat ke cart
        $this->load->view('templates/header');
        $this->load->view('templates/sidebar', $data);
        $this->load->view('detail_keranjang', $data);
        $this->load->view('templates/footer');
    }

    public function selesai()
    {
        $data['keranjang'] = $this->cart->contents();

        $this->load->view('templates/header');
        $this->load->view('templates/sidebar');
        $this->load->view('form_pengambilan', $data);
        $this->load->view('templates/footer');
    }

    public function proses_pesanan()
    {
        $is_processed = $this->model_invoice->index();
        if ($is_processed) {
            $this->cart->destroy();
            $this->load->view('templates/header');
            $this->load->view('templates/sidebar');
            $this->load->view('proses_pesanan');
            $this->load->view('templates/footer');
        } else {
            echo "Maaf, Pesanan Anda Gagal diproses!";
        }
    }

    //6,2,2025

    public function tambah_ke_keranjang($id_obat)
    {
        $id_user = $this->session->userdata('user_id');
        $obat = $this->Model_obat->find($id_obat);
        // $user_id = $this->session->userdata('user_id');
        // $data['jumlah_pesanan'] = $this->Model_obat->jumlah_pesanan_user($id_user);

        $data = [
            'id_user'   => $id_user,
            'id_obat'   => $obat->id,
            'nama_obat' => $obat->nama_obat,
            'jumlah'    => 1
        ];

        $this->Model_obat->tambah_ke_keranjang($data);
        redirect('obat/index');
    }

    // Tampilkan halaman keranjang
    public function keranjang()
    {
        $id_user = $this->session->userdata('user_id');
        $data['keranjang'] = $this->Model_obat->get_keranjang($id_user);
        // var_dump($this->session->userdata('user_id'));

        $this->load->view('templates/header');
        $this->load->view('templates/sidebar', $data);
        $this->load->view('keranjang', $data);
        $this->load->view('templates/footer');
    }

    // Update jumlah
    // public function update_jumlah($id_pesanan, $jumlah)
    // {
    //     if ($jumlah < 1) {
    //         $this->Model_obat->hapus_dari_keranjang($id_pesanan);
    //     } else {
    //         $this->Model_obat->update_jumlah($id_pesanan, $jumlah);
    //     }
    //     redirect('obat/keranjang');
    // }

    public function update_jumlah($id_pesanan)
    {
        $jumlah = (int) $this->input->post('jumlah');

        if ($jumlah < 1) {
            $this->Model_obat->hapus_dari_keranjang($id_pesanan);
        } else {
            $this->Model_obat->update_jumlah($id_pesanan, $jumlah);
        }

        redirect('obat/keranjang');
    }


    // Form untuk isi keperluan pengambilan
    // public function ambil_obat()
    // {
    //     $id_user = $this->session->userdata('user_id');
    //     $data['keranjang'] = $this->Model_obat->get_keranjang($id_user);
    //     $data['user'] = $this->db->get_where('tb_user', ['id' => $id_user])->row();
    //     $id_user = $this->session->userdata('user_id');
    //     $data['jumlah_pesanan'] = $this->Model_obat->jumlah_pesanan_user($id_user);
    //     $this->load->view('templates/header');
    //     $this->load->view('templates/sidebar', $data);
    //     $this->load->view('form_pengambilan', $data);
    //     $this->load->view('templates/footer');
    // }

    public function ambil_obat()
    {
        $id_user = $this->session->userdata('user_id');
        $keranjang = $this->Model_obat->get_keranjang($id_user);

        foreach ($keranjang as $item) {
            $obat = $this->Model_obat->find($item->id_obat); // ambil data stok

            if ($item->jumlah > $obat->stok) {
                $this->session->set_flashdata('error_stok', 'Jumlah obat "' . $item->nama_obat . '" yang diambil melebihi stok!');
                redirect('obat/keranjang'); // kembali ke keranjang
                return;
            }
        }

        // jika aman
        $data['keranjang'] = $keranjang;
        $data['user'] = $this->db->get_where('tb_user', ['id' => $id_user])->row();
        $data['jumlah_pesanan'] = $this->Model_obat->jumlah_pesanan_user($id_user);

        $this->load->view('templates/header');
        $this->load->view('templates/sidebar', $data);
        $this->load->view('form_pengambilan', $data);
        $this->load->view('templates/footer');
    }


    // Simpan invoice + detail
    public function simpan_pengambilan()
    {
        $id_user = $this->session->userdata('user_id');
        $keperluan = $this->input->post('keperluan');
        $this->Model_obat->simpan_invoice($id_user, $keperluan);

        // Kirim notifikasi via SweetAlert (redirect dengan flashdata)
        $this->session->set_flashdata('success', 'Pengambilan obat berhasil!');
        redirect('obat/riwayat');
    }

    // Riwayat pengambilan
    public function riwayat()
    {
        // $nama = $this->session->userdata('nama');
        $id_user = $this->session->userdata('user_id');
        $data['user'] = $this->db->get_where('tb_user', ['id' => $id_user])->row();
        $filter_by = $this->input->get('filter_by');
        $keyword = $this->input->get('keyword');

        $data['riwayat'] = $this->Model_obat->get_riwayat($id_user, $filter_by, $keyword);
        $data['jumlah_pesanan'] = $this->Model_obat->jumlah_pesanan_user($id_user);
        $this->load->view('templates/header');
        $this->load->view('templates/sidebar', $data);
        $this->load->view('riwayat', $data);
        $this->load->view('templates/footer');
    }

    public function detail($id_invoice)
    {
        $id_user = $this->session->userdata('user_id');

        // Ambil data invoice berdasarkan ID
        $data['invoice'] = $this->db->get_where('tb_invoice', ['id_invoice' => $id_invoice])->row();

        // Ambil detail obat
        $data['detail'] = $this->Model_obat->get_detail_invoice($id_invoice);

        // Hitung jumlah pesanan user
        $data['jumlah_pesanan'] = $this->Model_obat->jumlah_pesanan_user($id_user);

        // Tampilkan view
        $this->load->view('templates/header');
        $this->load->view('templates/sidebar', $data);
        $this->load->view('detail_invoice', $data);
        $this->load->view('templates/footer');
    }
}
