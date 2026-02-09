<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Sekbid1 extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Model_sekbid1');
        if ($this->session->userdata('role_id') != '1') {
            redirect('auth/login');
        }
    }

    public function index()
    {
        // $data['title'] = 'Data Sekbid';
        $data['sekbid'] = $this->Model_sekbid1->get_all_sekbid();
        $data['anggota'] = $this->Model_sekbid1->get_anggota();
        $this->load->view('templates_admin/header');
        $this->load->view('templates_admin/sidebar');
        $this->load->view('admin/sekbid1', $data);
        $this->load->view('templates_admin/footer2');
    }

    public function tambah()
    {
        $nama_sekbid = $this->input->post('nama_sekbid');
        $id_co = $this->input->post('co');
        $anggota = $this->input->post('anggota');

        // Hindari duplikasi CO di daftar anggota
        $anggota = array_filter($anggota, function ($id) use ($id_co) {
            return $id != $id_co;
        });

        // Simpan ke tb_sekbid
        $this->db->insert('tb_sekbid', ['nama_sekbid' => $nama_sekbid]);
        $id_sekbid = $this->db->insert_id();

        if ($id_sekbid > 0) {
            // Simpan ke sekbid_detail
            $data = [];

            foreach ($anggota as $id) {
                $data[] = [
                    'id_sekbid' => $id_sekbid,
                    'id_co' => $id_co,
                    'id_anggota' => $id
                ];
            }

            $this->db->insert_batch('sekbid_detail', $data);

            $this->session->set_flashdata('success', 'Sekbid berhasil ditambahkan!');
        redirect('admin/sekbid1');
        }
    }


    public function edit()
    {
        $id_sekbid = $this->input->post('id_sekbid');
        $nama_sekbid = $this->input->post('nama_sekbid');
        $id_co = $this->input->post('co');
        $anggota = $this->input->post('anggota');

        // Pastikan CO tidak masuk sebagai anggota biasa
        $anggota = array_filter($anggota, fn($id) => $id != $id_co);

        // Update nama sekbid
        $this->db->update('tb_sekbid', ['nama_sekbid' => $nama_sekbid], ['id_sekbid' => $id_sekbid]);

        // Hapus semua entri lama
        $this->db->delete('sekbid_detail', ['id_sekbid' => $id_sekbid]);

        // Masukkan ulang anggota
        $data = [];
        foreach ($anggota as $id) {
            $data[] = [
                'id_sekbid' => $id_sekbid,
                'id_co' => $id_co,
                'id_anggota' => $id
            ];
        }
        if (!empty($data)) {
            $this->db->insert_batch('sekbid_detail', $data);
        }

        // Flashdata untuk pesan sukses
        $this->session->set_flashdata('success', 'Sekbid berhasil diperbarui!');
        redirect('admin/sekbid1');
    }




    public function f_tambah_sekbid_c()
    {
        $nama_sekbid = $this->input->post("nama_sekbid");

        $sql_data = $this->Model_sekbid1->f_tambah_sekbid_m($nama_sekbid);

        if ($sql_data > 0) {
            echo json_encode(["status" => true]);
        } else {
            echo json_encode(["status" => false]);
        }
    }


    public function simpan()
    {
        $data = [
            'nama_sekbid' => $this->input->post('nama_sekbid'),
            'co' => $this->input->post('co'),
            'anggota' => json_encode($this->input->post('anggota'))
        ];
        $this->Model_sekbid1->insert_sekbid($data);
        redirect('admin/sekbid1');
    }

    public function hapus($id)
    {
        $this->Model_sekbid1->delete_sekbid($id);
        redirect('admin/sekbid1');
    }

    public function update()
    {
        $id_sekbid = $this->input->post('id_sekbid');
        $nama_sekbid = $this->input->post('nama_sekbid');
        $co = $this->input->post('co');
        $anggota = $this->input->post('anggota');

        // Convert anggota array ke JSON
        $anggota_json = json_encode($anggota);

        $data = [
            'nama_sekbid' => $nama_sekbid,
            'co' => $co,
            'anggota' => $anggota_json
        ];

        $this->Model_sekbid1->update($id_sekbid, $data);
        $this->session->set_flashdata('success', 'Data sekbid berhasil diperbarui!');
        redirect('admin/sekbid1');
    }

    public function get_data_c()
    {
        $sqldata = $this->Model_sekbid1->get_all_sekbid();
        echo json_encode($sqldata);
    }

    public function f_kosongkan_sekbid_c()
    {
        $id_sekbid = $this->input->post("id_sekbid");

        $sqldata = $this->Model_sekbid1->f_kosongkan_sekbid_m($id_sekbid);

        echo json_encode($sqldata);
    }

    public function f_hapus_sekbid_c()
    {
        $id_sekbid = $this->input->post("id_sekbid");

        $sqldata = $this->Model_sekbid1->f_hapus_sekbid_m($id_sekbid);

        echo json_encode($sqldata);
    }

    public function f_update_sekbid_c()
    {
        $id_sekbid  = $this->input->post("id_sekbid");
        $id_co      = $this->input->post("id_co");
        $id_anggota = $this->input->post("id_anggota");

        $data = [];
        foreach ($id_anggota as $id) {
            $data[] = [
                'id_sekbid'  => $id_sekbid,
                'id_co'      => $id_co,
                'id_anggota' => $id
            ];
        }

        $sql_data = $this->Model_sekbid1->f_update_jadwal_m($data);


        echo json_encode($sql_data);
    }
}
