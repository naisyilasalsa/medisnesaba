<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Profile extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('model_profile');
        $this->load->model('Model_obat');
        $this->load->library('session');
        $this->load->library('form_validation');
        if ($this->session->userdata('role_id') != '2') {
            redirect('auth/login');
        }
    }

    public function index()
    {
        $id_user = $this->session->userdata('user_id');
        $data['angkatan'] = $this->db->get('tb_angkatan')->result(); // untuk dropdown
        $data['jurusan'] = $this->db->get('tb_jurusan')->result();   // untuk dropdown
        $data['user'] = $this->db->get_where('tb_user', ['id' => $id_user])->row();
        $data['jumlah_pesanan'] = $this->Model_obat->jumlah_pesanan_user($id_user);
        $data['profile'] = $this->model_profile->get_profile($id_user);
        $this->load->view('templates/header');
        $this->load->view('templates/sidebar', $data);
        $this->load->view('profile', $data);
        $this->load->view('templates/footer');
    }

    public function tambah_angkatan_jurusan()
    {
        $id_user = $this->session->userdata('user_id');
        $angkatan = $this->input->post('angkatan');
        $jurusan = $this->input->post('jurusan');

        $this->db->where('id', $id_user);
        $this->db->update('tb_user', [
            'angkatan' => $angkatan,
            'jurusan' => $jurusan
        ]);

        $this->session->set_flashdata('status', 'berhasil_tambah_angkatan_jurusan');
        redirect('profile');
    }

    // public function update()
    // {
    // $id_user = $this->session->userdata('user_id');

    // $data = [
    //     'username'     => $this->input->post('username'),
    //     'nama'         => $this->input->post('nama'),
    //     'angkatan'     => $this->input->post('angkatan'),
    //     'jurusan'      => $this->input->post('jurusan'),
    // ];

    // $this->db->where('id', $id_user);
    // $this->db->update('tb_user', $data);

    // $this->session->set_flashdata('status', 'berhasil_edit_profil');
    // redirect('profile');

    // }

    public function update()
    {
        $id_user = $this->session->userdata('user_id');

        // Validasi form
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email|callback_check_email_unique');
        $this->form_validation->set_rules('nama', 'Nama', 'required');
        $this->form_validation->set_rules('angkatan', 'Angkatan', 'required');
        $this->form_validation->set_rules('jurusan', 'Jurusan', 'required');

        if ($this->form_validation->run() == FALSE) {
            // Jika validasi gagal
            $this->session->set_flashdata('swal', [
                'type'  => 'error',
                'title' => 'Update Gagal',
                'text'  => strip_tags(validation_errors(' ', ' '))
            ]);
            redirect('profile');
        }

        // Ambil input
        $data = [
            'email'     => $this->input->post('email', true),
            'nama'      => $this->input->post('nama', true),
            'angkatan'  => $this->input->post('angkatan', true),
            'jurusan'   => $this->input->post('jurusan', true),
        ];

        // Update ke database
        $this->db->where('id', $id_user);
        $this->db->update('tb_user', $data);

        // Update session juga jika nama/email berubah
        $this->session->set_userdata([
            'nama'  => $data['nama'],
            'email' => $data['email']
        ]);

        // Tampilkan SweetAlert
        $this->session->set_flashdata('swal', [
            'type'  => 'success',
            'title' => 'Profil Diperbarui',
            'text'  => 'Data profil berhasil diperbarui.'
        ]);
        redirect('profile');
    }

    public function check_email_unique($email)
    {
        $id_user = $this->session->userdata('user_id');
        $this->db->where('email', $email);
        $this->db->where('id !=', $id_user);
        $user = $this->db->get('tb_user')->row();

        if ($user) {
            $this->form_validation->set_message('check_email_unique', 'Email sudah digunakan oleh akun lain!');
            return FALSE;
        }
        return TRUE;
    }
}
