<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pengguna extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Model_pengguna');
        if ($this->session->userdata('role_id') != '1') {
            redirect('auth/login');
        }
    }

    public function index()
    {
        $data['total_pengguna'] = $this->db->count_all('tb_user');
        $data['total_admin'] = $this->db->where('role_id', 1)->count_all_results('tb_user');
        $data['total_siswa'] = $this->db->where('role_id', 2)->count_all_results('tb_user');

        // Ambil opsi jurusan & angkatan dari database
        $data['list_jurusan'] = $this->db->get('tb_jurusan')->result();
        $data['list_angkatan'] = $this->db->get('tb_angkatan')->result();
        $this->load->view('templates_admin/header');
        $this->load->view('templates_admin/sidebar');
        $this->load->view('admin/list_pengguna', $data); // kirim data list_jurusan & list_angkatan
        $this->load->view('templates_admin/footer');
    }


    public function get_data()
    {
        $search = $this->input->post('search')['value'];
        $limit  = $this->input->post('length');
        $start  = $this->input->post('start');
        $order_index = $this->input->post('order')[0]['column'];
        $order_field = $this->input->post('columns')[$order_index]['data'];
        $order_sort  = $this->input->post('order')[0]['dir'];
        $draw        = $this->input->post('draw');

        $data  = $this->Model_pengguna->get_users($search, $limit, $start, $order_field, $order_sort);
        $total = $this->Model_pengguna->count_all_users();
        $filter = $this->Model_pengguna->count_filtered_users($search);

        echo json_encode([
            'draw' => intval($draw),
            'recordsTotal' => $total,
            'recordsFiltered' => $filter,
            'data' => $data
        ]);
    }

    public function hapus($id)
    {
        if ($this->Model_pengguna->delete_user($id)) {
            $this->session->set_flashdata('swal', [
                'type' => 'success',
                'title' => 'Berhasil',
                'text' => 'Data pengguna berhasil dihapus!'
            ]);
        } else {
            $this->session->set_flashdata('swal', [
                'type' => 'error',
                'title' => 'Gagal',
                'text' => 'Terjadi kesalahan saat menghapus pengguna.'
            ]);
        }

        redirect('pengguna');
    }

    public function update()
    {
        $id       = $this->input->post('id');
        $data     = [
            'email'     => $this->input->post('email', true),
            'nama'      => $this->input->post('nama', true),
            'jurusan'   => $this->input->post('jurusan', true),
            'angkatan'  => $this->input->post('angkatan', true),
            'role_id'   => $this->input->post('role_id', true),
        ];

        $this->load->model('Model_pengguna');
        $update = $this->Model_pengguna->update_user($id, $data);

        if ($update) {
            $this->session->set_flashdata('swal', [
                'type' => 'success',
                'title' => 'Berhasil Diperbarui',
                'text' => 'Data pengguna berhasil diubah.'
            ]);
        } else {
            $this->session->set_flashdata('swal', [
                'type' => 'error',
                'title' => 'Gagal Memperbarui',
                'text' => 'Terjadi kesalahan saat memperbarui data.'
            ]);
        }

        redirect('pengguna');
    }

    public function get_by_id()
    {
        $id = $this->input->post('id');
        $user = $this->Model_pengguna->get_by_id($id);

        echo json_encode($user);
    }
}
