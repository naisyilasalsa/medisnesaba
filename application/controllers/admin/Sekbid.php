<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sekbid extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('model_sekbid');
        if ($this->session->userdata('role_id') != '1') {
      redirect('auth/login');
    }
    }

    public function index() {
        $data['sekbid'] = $this->model_sekbid->get_sekbid();
        $this->load->view('templates_admin/header');
        $this->load->view('templates_admin/sidebar');
        $this->load->view('admin/sekbid', $data);
        $this->load->view('templates_admin/footer');
    }

    public function edit($id) {
        $data['sekbid'] = $this->model_sekbid->get_by_id($id);
        $this->load->view('templates_admin/header');
        $this->load->view('templates_admin/sidebar');
        $this->load->view('admin/edit_sekbid', $data);
        $this->load->view('templates_admin/footer');
    }

    public function update() {
    $this->form_validation->set_rules('nama_sekbid', 'Nama Sekbid', 'required');
    $this->form_validation->set_rules('co', 'CO', 'required');

    if ($this->form_validation->run() == FALSE) {
        $this->session->set_flashdata('error', validation_errors());
    } else {
        $id             = $this->input->post('id');
        $nama_sekbid    = $this->input->post('nama_sekbid');
        $co             = $this->input->post('co');
        $nama_anggota   = $this->input->post('nama_anggota');

        $this->model_sekbid->update_sekbid($id, $nama_sekbid, $co, $nama_anggota);
        $this->session->set_flashdata('success', 'Sekbid berhasil diperbarui');
    }
    
    redirect('admin/sekbid');
    }

    public function hapus() {
        $id = $this->input->post('id');

        if (!$this->model_sekbid->get_by_id($id)) {
            echo "failed";
            return;
        }

        $this->model_sekbid->hapus_sekbid(['id' => $id], 'sekbid2');
        echo "success";
    }


    public function tambah_aksi()
    {
        $nama_sekbid       = $this->input->post('nama_sekbid');
        $co                = $this->input->post('co');
        $nama_anggota      = $this->input->post('nama_anggota');

        $data = array (
            'nama_sekbid'   => $nama_sekbid,
            'co'            => $co,
            'nama_anggota'  => $nama_anggota
        );

        $this->model_sekbid->tambah_sekbid($data, 'sekbid2');
        redirect('admin/sekbid/index');
    }

    // public function hapus ($id)
    // {
    //     $where = array('id' => $id);
    //     $this->model_sekbid->hapus_sekbid($where, 'sekbid2');
    //     redirect('admin/sekbid/index');
    // }
}
