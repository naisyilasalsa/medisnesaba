<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Proker extends CI_Controller
{

    public function __construct()
    { 
        parent::__construct();
        $this->load->model('model_proker');
        if ($this->session->userdata('role_id') != '1') {
      redirect('auth/login');
    }
    }

    public function index($id_sekbid)
    {

        $data['id_sekbid'] = $id_sekbid ;

        $data['proker'] = $this->model_proker->get_proker_by_sekbid($id_sekbid);
        $this->load->view('templates_admin/header');
        $this->load->view('templates_admin/sidebar');
        $this->load->view('admin/proker', $data);
        $this->load->view('templates_admin/footer');
    }

    public function edit($id_proker)
    {
        $data['proker'] = $this->model_proker->get_by_id($id_proker);
        $this->load->view('templates_admin/header');
        $this->load->view('templates_admin/sidebar');
        $this->load->view('admin/edit_proker', $data);
        $this->load->view('templates_admin/footer');
    }

    public function update()
    {
        $id_proker             = $this->input->post('id_proker');
        $nama_proker    = $this->input->post('nama_proker');
        $co             = $this->input->post('co');
        $nama_anggota   = $this->input->post('nama_anggota');

        $this->model_proker->update_proker($id_proker, $nama_proker, $co, $nama_anggota);

        redirect('admin/jadwal_piket');
    }

    public function tambah_aksi()
    {
        $nama_proker       = $this->input->post('nama_proker');
        $co                = $this->input->post('co');
        $nama_anggota      = $this->input->post('nama_anggota');

        $data = array(
            'nama_proker'   => $nama_proker,
            'co'            => $nama_siswa,
            'nama_anggota'  => $nama_anggota
        );

        $this->model_proker->tambah_proker($data, 'proker2');
        redirect('admin/proker/index');
    }

    public function hapus($id)
    {
        $where = array('id' => $id);
        $this->model_proker->hapus_proker($where, 'proker2');
        redirect('admin/proker/index');
    }

    public function f_tambah_proker_c()
    {
        $id_sekbid = $this->input->post("id_sekbid");
        $nama_kegiatan = $this->input->post("nama_kegiatan");
        $tanggal = $this->input->post("tanggal");
        $pelaksana = $this->input->post("pelaksana");
        $indikator = $this->input->post("indikator");
        $tempat = $this->input->post("tempat");
        $status = $this->input->post("status");

        $sql_data = $this->model_proker->f_tambah_proker_m($id_sekbid, $nama_kegiatan, $tanggal, $pelaksana, $indikator, $tempat, $status);

        if ($sql_data > 0) {
            echo json_encode(["status" => true]);
        } else {
            echo json_encode(["status" => false]);
        }
    }

    public function get_data_c()
    {
        $id_sekbid = $this->input->post("id_sekbid");

        $sqldata = $this->model_proker->get_proker_by_sekbid($id_sekbid);
        echo json_encode($sqldata);
    }

    public function f_hapus_proker_c()
    {
        $id_proker = $this->input->post("id_proker");

        $sqldata = $this->model_proker->f_hapus_proker_m($id_proker);

        echo json_encode($sqldata);
    }

    public function f_update_proker_c()
    {
        $id_proker = $this->input->post("id_proker");
        $nama_kegiatan = $this->input->post("nama_kegiatan");
        $tanggal = $this->input->post("tanggal");
        $pelaksana = $this->input->post("pelaksana");
        $indikator = $this->input->post("indikator");
        $tempat = $this->input->post("tempat");
        $status = $this->input->post("status");

        $sql_data = $this->model_proker->f_update_proker_m($id_proker, $nama_kegiatan, $tanggal, $pelaksana, $indikator, $tempat, $status);

        if ($sql_data > 0) {
            echo json_encode(["status" => true]);
        } else {
            echo json_encode(["status" => false]);
        }
    }
}
