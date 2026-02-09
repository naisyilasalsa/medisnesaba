<?php

class Registrasi extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->model('model_auth');
        $this->load->library('form_validation'); // Load form validation
        $this->load->database(); // Load database
    }

    // public function index()
    // {
    //     // Validasi form
    //     $this->form_validation->set_rules('nama', 'Nama Lengkap', 'required', [
    //         'required' => 'Nama Lengkap wajib diisi!'
    //     ]);
    //     $this->form_validation->set_rules('username', 'Username', 'required|is_unique[tb_user.username]', [
    //         'required' => 'Username wajib diisi!',
    //         'is_unique' => 'Username sudah digunakan!'
    //     ]);

    //     if ($this->form_validation->run() == FALSE) {
    //         $this->load->view('templates/header');
    //         $this->load->view('registrasi', $data);
    //         $this->load->view('templates/footer');
    //     } else {
    //         $data = array(
    //             'nama'          => $this->input->post('nama', true),
    //             'username'      => $this->input->post('username', true),
    //             'password'      => password_hash('pmrnesaba', PASSWORD_DEFAULT),
    //             'role_id'       => 2
    //         );

    //         $this->db->insert('tb_user', $data);

    //         $this->session->set_flashdata('message', '<div class="alert alert-success">Registrasi berhasil! Password default adalah "pmrnesaba". Silakan login.</div>');
    //         redirect('auth/login');
    //     }
    // }

    // public function index()
    // {
    //     // Validasi form
    //     $this->form_validation->set_rules('nama', 'Nama Lengkap', 'required', [
    //         'required' => 'Nama Lengkap wajib diisi!'
    //     ]);
    //     $this->form_validation->set_rules('username', 'Username', 'required|is_unique[tb_user.username]', [
    //         'required' => 'Username wajib diisi!',
    //         'is_unique' => 'Username sudah digunakan!'
    //     ]);

    //     if ($this->form_validation->run() == FALSE) {
    //         $this->load->view('templates/header');
    //         $this->load->view('registrasi');
    //         $this->load->view('templates/footer');
    //     } else {
    //         $data = array(
    //             'nama'      => $this->input->post('nama', true),
    //             'username'  => $this->input->post('username', true),
    //             'password'  => password_hash('pmrnesaba', PASSWORD_DEFAULT),
    //             'role_id'   => 2
    //         );

    //         $this->db->insert('tb_user', $data);

    //         // SweetAlert flashdata
    //         $this->session->set_flashdata('swal', [
    //             'type' => 'success',
    //             'title' => 'Registrasi Berhasil',
    //             'text' => 'Akun berhasil dibuat. Password default adalah "pmrnesaba". Silakan login.',
    //             'redirect' => base_url('auth/login')
    //         ]);

    //         redirect('auth/success');
    //     }
    // }

    public function index()
    {
        if ($this->input->method() === 'post') {
            // Validasi form input
            $this->form_validation->set_rules('nama', 'Nama Lengkap', 'required|trim', [
                'required' => 'Nama Lengkap wajib diisi!'
            ]);

            $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]', [
                'required' => 'Password wajib diisi!',
                'min_length' => 'Password minimal 6 karakter!'
            ]);

            $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[tb_user.email]', [
                'required' => 'Email wajib diisi!',
                'valid_email' => 'Format email tidak valid!',
                'is_unique' => 'Email sudah terdaftar!'
            ]);

            if ($this->form_validation->run() == FALSE) {
                // Simpan input sementara
                $this->session->set_flashdata('input_nama', $this->input->post('nama'));
                $this->session->set_flashdata('input_email', $this->input->post('email'));

                $this->session->set_flashdata('swal', [
                    'type'  => 'error',
                    'title' => 'Registrasi Gagal',
                    'text'  => strip_tags(validation_errors(' ', ' ')),
                    'from'  => 'registrasi'
                ]);

                redirect('registrasi');
            } else {
                $data = [
                    'nama'     => $this->input->post('nama', true),
                    'email'    => $this->input->post('email', true),
                    'password' => password_hash($this->input->post('password', true), PASSWORD_DEFAULT),
                    'role_id'  => 2
                ];

                $this->db->insert('tb_user', $data);

                $this->session->set_flashdata('swal', [
                    'type'    => 'success',
                    'title'   => 'Registrasi Berhasil',
                    'text'    => 'Akun berhasil dibuat. Silakan login menggunakan email dan password Anda.',
                    'from'    => 'login'
                ]);

                redirect('auth/login');
            }
        } else {
            // Tampilkan form registrasi saat akses GET
            $this->load->view('templates/header');
            $this->load->view('registrasi');
            $this->load->view('templates/footer');
        }
    }
}
