<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Profil extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        // Pastikan sudah login
        // if (!$this->session->userdata('user_id')) {
        //     redirect('auth');
        // }
        $this->load->model('Profil_model');
        $this->load->library('form_validation');
        if ($this->session->userdata('role_id') != '1') {
            redirect('auth/login');
        }
    }

    public function index()
    {
        $id_user = $this->session->userdata('user_id');
        $data['user'] = $this->Profil_model->get_user_by_id($id_user);
        $data['angkatan'] = $this->db->get('tb_angkatan')->result(); // untuk dropdown
        $data['jurusan'] = $this->db->get('tb_jurusan')->result();   // untuk dropdown
        $this->load->view('templates_admin/header');
        $this->load->view('templates_admin/sidebar');
        $this->load->view('admin/profil', $data);
        $this->load->view('templates_admin/footer');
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

    public function check_email_unique($email)
    {
        $id_user = $this->session->userdata('user_id');
        $this->db->where('email', $email);
        $this->db->where('id !=', $id_user); // email tidak boleh sama milik user lain
        $user = $this->db->get('tb_user')->row();

        if ($user) {
            $this->form_validation->set_message('check_email_unique', 'Email sudah digunakan oleh akun lain!');
            return FALSE;
        } else {
            return TRUE;
        }
    }


    // public function update()
    // {
    //     $id_user = $this->session->userdata('user_id');
    //     $nama = $this->input->post('nama', true);
    //     $username = $this->input->post('username', true);

    //     $this->Profil_model->update_user($id_user, $nama, $username);

    //     $this->session->set_flashdata('status', 'berhasil_update');
    //     redirect('admin/profil');
    // }

    public function update()
    {
        $id_user = $this->session->userdata('user_id');
        $nama    = $this->input->post('nama', true);
        $email   = $this->input->post('email', true);

        // Validasi email unik selain miliknya sendiri
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email|callback_check_email_unique');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('swal', [
                'type' => 'error',
                'title' => 'Update Gagal',
                'text' => strip_tags(validation_errors(' ', ' '))
            ]);
            redirect('admin/profil');
        } else {
            $this->Profil_model->update_user($id_user, $nama, $email);

            // Perbarui session juga jika nama/email diubah
            $this->session->set_userdata([
                'nama'  => $nama,
                'email' => $email
            ]);

            $this->session->set_flashdata('swal', [
                'type' => 'success',
                'title' => 'Berhasil',
                'text' => 'Profil berhasil diperbarui.'
            ]);
            redirect('admin/profil');
        }
    }


    // public function tambah_admin()
    // {
    //     $this->load->model('Model_auth');

    //     $nama = $this->input->post('nama');
    //     $username = $this->input->post('username');
    //     $password_default = 'pmrnesaba';

    //     // Cek jika username sudah ada
    //     if ($this->Model_auth->cek_username($username)) {
    //         $this->session->set_flashdata('status', 'username_terpakai');
    //         redirect('admin/profil');
    //     }

    //     $data = [
    //         'nama' => $nama,
    //         'username' => $username,
    //         'password' => password_hash($password_default, PASSWORD_DEFAULT),
    //         'role_id' => 1 // admin
    //     ];

    //     $this->Model_auth->insert_admin($data);
    //     $this->session->set_flashdata('status', 'berhasil_tambah_admin');
    //     redirect('admin/profil');
    // }

    public function tambah_admin()
    {
        $this->load->model('Model_auth');

        $nama   = $this->input->post('nama', true);
        $email  = $this->input->post('email', true);
        $default_password = 'pmrnesaba';

        // Validasi email unik
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[tb_user.email]', [
            'required' => 'Email wajib diisi!',
            'valid_email' => 'Format email tidak valid!',
            'is_unique' => 'Email sudah terdaftar!'
        ]);

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('swal', [
                'type' => 'error',
                'title' => 'Gagal Menambah Admin',
                'text' => strip_tags(validation_errors(' ', ' '))
            ]);
            redirect('pengguna');
        }

        // Simpan ke database
        $data = [
            'nama'     => $nama,
            'email'    => $email,
            'password' => password_hash($default_password, PASSWORD_DEFAULT),
            'role_id'  => 1 // admin
        ];

        $this->Model_auth->insert_admin($data);

        $this->session->set_flashdata('swal', [
            'type'    => 'success',
            'title'   => 'Berhasil',
            'text'    => 'Akun admin berhasil ditambahkan. Password default adalah "pmrnesaba".'
        ]);
        redirect('pengguna');
    }


    public function ganti_password()
    {
        $id_user = $this->session->userdata('user_id');
        $user = $this->Profil_model->get_user_by_id($id_user);

        $password_lama = $this->input->post('password_lama');
        $password_baru = $this->input->post('password_baru');
        $konfirmasi = $this->input->post('konfirmasi_password');

        if (!password_verify($password_lama, $user->password)) {
            $this->session->set_flashdata('status', 'password_salah');
        } elseif ($password_baru !== $konfirmasi) {
            $this->session->set_flashdata('status', 'password_tidak_sama');
        } else {
            $password_hash = password_hash($password_baru, PASSWORD_DEFAULT);
            $this->Profil_model->update_password($id_user, $password_hash);
            $this->session->set_flashdata('status', 'password_berhasil');
        }

        redirect('admin/profil');
    }
}
