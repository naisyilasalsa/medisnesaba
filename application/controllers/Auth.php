<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('model_auth');
        $this->load->library('session');
        $this->load->library('form_validation');
    }

    public function login()
    {
        $this->load->view('templates/header');
        $this->load->view('form_login');
        $this->load->view('templates/footer');
    }

    // public function process_login()
    // {
    //     $email = $this->input->post('email');

    //     $password = $this->input->post('password');

    //     if (empty($email) || empty($password)) {
    //         $this->session->set_flashdata('swal', [
    //             'type' => 'error',
    //             'title' => 'Login Gagal',
    //             'text' => 'Email dan password harus diisi!'
    //         ]);
    //         redirect('auth/login');
    //     }

    //     $user = $this->model_auth->cek_login($email, $password);

    //     if ($user) {
    //         $this->session->set_userdata([
    //             'user_id'   => $user->id,
    //             'nama'      => $user->nama,
    //             'email'     => $user->email,
    //             'role_id'   => $user->role_id,
    //             'logged_in' => true
    //         ]);

    //         // simpan data untuk redirect tujuan
    //         $target = ($user->role_id == 1) ? 'admin/profil' : 'profile';

    //         $this->session->set_flashdata('swal', [
    //             'type' => 'success',
    //             'title' => 'Login Berhasil',
    //             'text' => 'Selamat datang, ' . $user->nama . '!',
    //             'redirect' => base_url($target)
    //         ]);

    //         // redirect ke halaman penampil sweetalert
    //         redirect('auth/success');
    //     } else {
    //         $this->session->set_flashdata('swal', [
    //             'type' => 'error',
    //             'title' => 'Login Gagal',
    //             'text' => 'Email atau password salah!'
    //         ]);
    //         redirect('auth/login');
    //     }
    // }

    public function process_login()
    {
        // Validasi form input
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email', [
            'required' => 'Email wajib diisi!',
            'valid_email' => 'Format email tidak valid!'
        ]);
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]', [
            'required' => 'Password wajib diisi!',
            'min_length' => 'Password minimal 6 karakter!'
        ]);

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('swal', [
                'type' => 'error',
                'title' => 'Login Gagal',
                'text' => strip_tags(validation_errors(' ', ' '))
            ]);
            redirect('auth/login');
        }

        // Ambil data input
        $email = $this->input->post('email', true);
        $password = $this->input->post('password', true);

        // Cari user berdasarkan email
        $user = $this->db->get_where('tb_user', ['email' => $email])->row();

        if ($user) {
            // Cek kecocokan password
            if (password_verify($password, $user->password)) {
                // Set session
                $this->session->set_userdata([
                    'user_id'   => $user->id,
                    'nama'      => $user->nama,
                    'email'     => $user->email,
                    'role_id'   => $user->role_id,
                    'logged_in' => true
                ]);

                $this->db->where('id', $user->id);
                $this->db->update('tb_user', ['last_login' => date('Y-m-d H:i:s')]);

                // Redirect berdasarkan role
                $target = ($user->role_id == 1) ? 'admin/dashboard' : 'profile';

                // Kirim sweetalert
                $this->session->set_flashdata('swal', [
                    'type' => 'success',
                    'title' => 'Login Berhasil',
                    'text' => 'Selamat datang, ' . $user->nama . '!',
                    'redirect' => base_url($target)
                ]);

                redirect('auth/success');
            } else {
                // Password salah
                $this->session->set_flashdata('swal', [
                    'type' => 'error',
                    'title' => 'Login Gagal',
                    'text' => 'Password salah. Silakan coba lagi.'
                ]);
                redirect('auth/login');
            }
        } else {
            // Email tidak ditemukan
            $this->session->set_flashdata('swal', [
                'type' => 'error',
                'title' => 'Login Gagal',
                'text' => 'Email tidak terdaftar di sistem.'
            ]);
            redirect('auth/login');
        }
    }


    public function success()
    {
        $this->load->view('success');
    }


    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth/login');
    }

    public function register()
    {
        $this->load->view('register');
    }

    public function reset()
    {
        $this->load->view('templates/header');
        $this->load->view('reset'); // Buat view ini nanti
        $this->load->view('templates/footer');
    }
    // public function reset_password()
    // {
    //     $username = $this->input->post('username');
    //     $this->form_validation->set_rules('username', 'Username', 'required|trim');

    //     if ($this->form_validation->run() == FALSE) {
    //         $this->load->view('templates/header');
    //         $this->load->view('reset');
    //         $this->load->view('templates/footer');
    //     } else {
    //         $user = $this->db->get_where('tb_user', ['username' => $username])->row();

    //         if ($user) {
    //             $default_password = password_hash('pmrnesaba', PASSWORD_DEFAULT);
    //             $this->db->set('password', $default_password);
    //             $this->db->where('username', $username);
    //             $this->db->update('tb_user');

    //             // Ubah ke sweet alert
    //             $this->session->set_flashdata('swal', [
    //                 'type' => 'success',
    //                 'title' => 'Reset Berhasil',
    //                 'text' => 'Password direset ke "pmrnesaba", silakan login.',
    //                 'redirect' => base_url('auth/login')
    //             ]);
    //             redirect('auth/success');
    //         } else {
    //             $this->session->set_flashdata('swal', [
    //                 'type' => 'error',
    //                 'title' => 'Reset Gagal',
    //                 'text' => 'Username tidak ditemukan!'
    //             ]);
    //             redirect('auth/reset');
    //         }
    //     }
    // }

    // public function reset_password()
    // {
    //     $this->form_validation->set_rules('email', 'Email', 'required|valid_email|trim', [
    //         'required' => 'Email wajib diisi!',
    //         'valid_email' => 'Format email tidak valid!'
    //     ]);

    //     if ($this->form_validation->run() === FALSE) {
    //         // Jika validasi gagal, kembali ke halaman reset
    //         $this->load->view('templates/header');
    //         $this->load->view('reset');
    //         $this->load->view('templates/footer');
    //     } else {
    //         $email = $this->input->post('email', true);

    //         // Cari user berdasarkan email
    //         $user = $this->db->get_where('tb_user', ['email' => $email])->row();

    //         if ($user) {
    //             $default_password = password_hash('pmrnesaba', PASSWORD_DEFAULT);

    //             $this->db->set('password', $default_password);
    //             $this->db->where('email', $email);
    //             $this->db->update('tb_user');

    //             // SweetAlert sukses
    //             $this->session->set_flashdata('swal', [
    //                 'type' => 'success',
    //                 'title' => 'Reset Berhasil',
    //                 'text' => 'Password berhasil direset menjadi "pmrnesaba". Silakan login.',
    //                 'redirect' => base_url('auth/login')
    //             ]);
    //             redirect('auth/success');
    //         } else {
    //             // SweetAlert gagal - email tidak ditemukan
    //             $this->session->set_flashdata('swal', [
    //                 'type' => 'error',
    //                 'title' => 'Reset Gagal',
    //                 'text' => 'Email tidak ditemukan dalam sistem.'
    //             ]);
    //             redirect('auth/reset');
    //         }
    //     }
    // }

    // public function reset_password()
    // {
    //     $this->form_validation->set_rules('email', 'Email', 'required|valid_email|trim', [
    //         'required' => 'Email wajib diisi!',
    //         'valid_email' => 'Format email tidak valid!'
    //     ]);

    //     if ($this->form_validation->run() === FALSE) {
    //         $this->load->view('templates/header');
    //         $this->load->view('reset'); // tampilan form input email
    //         $this->load->view('templates/footer');
    //     } else {
    //         $email = $this->input->post('email', true);

    //         // Cek apakah email user ada
    //         $user = $this->db->get_where('tb_user', ['email' => $email])->row();
    //         if (!$user) {
    //             $this->session->set_flashdata('error', 'Email tidak ditemukan!');
    //             redirect('auth/reset_password');
    //         }

    //         // Generate OTP
    //         $otp = rand(100000, 999999);

    //         // Simpan OTP ke tabel reset_password
    //         $data = [
    //             'email' => $email,
    //             'otp_code' => $otp,
    //             'created_at' => date('Y-m-d H:i:s'),
    //             'expired_at' => date('Y-m-d H:i:s', strtotime('+10 minutes'))
    //         ];
    //         $this->db->insert('reset_password', $data);

    //         // Kirim email OTP
    //         $this->load->library('email');
    //         $this->email->from($this->config->item('smtp_user'), 'PMR Wira Nesaba');
    //         $this->email->to($email);
    //         $this->email->subject('Kode OTP Reset Password');
    //         $this->email->message('Kode OTP Anda adalah <b>' . $otp . '</b><br>Kode berlaku selama 10 menit.');

    //         if ($this->email->send()) {
    //             // Simpan session email
    //             $this->session->set_userdata('reset_email', $email);
    //             $this->session->set_flashdata('message', '<div class="alert alert-success">Kode OTP telah dikirim ke email Anda.</div>');
    //             redirect('auth/verify_otp');
    //         } else {
    //             $this->session->set_flashdata('error', 'Gagal mengirim email. Coba lagi nanti atau cek konfigurasi SMTP.');
    //             redirect('auth/reset_password');
    //         }
    //     }
    // }

    public function reset_password()
    {
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email|trim', [
            'required' => 'Email wajib diisi!',
            'valid_email' => 'Format email tidak valid!'
        ]);

        if ($this->form_validation->run() === FALSE) {
            $this->load->view('templates/header');
            $this->load->view('reset');
            $this->load->view('templates/footer');
        } else {
            $email = $this->input->post('email', true);

            $user = $this->db->get_where('tb_user', ['email' => $email])->row();
            if (!$user) {
                $this->session->set_flashdata('error', 'Email tidak ditemukan!');
                redirect('auth/reset_password');
            }

            // Hapus OTP lama
            $this->db->where('email', $email);
            $this->db->delete('reset_password');

            $otp = rand(100000, 999999);
            $data = [
                'email' => $email,
                'otp_code' => $otp,
                'created_at' => date('Y-m-d H:i:s'),
                'expired_at' => date('Y-m-d H:i:s', strtotime('+10 minutes'))
            ];
            $this->db->insert('reset_password', $data);

            $this->load->library('email');
            $this->email->from($this->config->item('smtp_user'), 'PMR Wira Nesaba');
            $this->email->to($email);
            $this->email->subject('Kode OTP Reset Password');

            $pesan = "
            <p>Kode OTP Anda adalah <strong>{$otp}</strong></p>
            <p>Kode ini berlaku selama 10 menit.</p>
        ";
            $this->email->message($pesan);

            if ($this->email->send()) {
                $this->session->set_userdata('reset_email', $email);
                $this->session->set_flashdata('message', '<div class="alert alert-success">Kode OTP telah dikirim ke email Anda.</div>');
                redirect('auth/verify_otp');
            } else {
                log_message('error', $this->email->print_debugger());
                $this->session->set_flashdata('error', 'Gagal mengirim email. Coba lagi nanti atau cek konfigurasi SMTP.');
                redirect('auth/reset_password');
            }
        }
    }

    // public function verify_otp()
    // {
    //     $email = $this->session->userdata('reset_email');
    //     $input_otp = $this->input->post('otp_code', true);

    //     if (!$email) {
    //         redirect('auth/reset_password');
    //     }

    //     if (!$input_otp) {
    //         // Pertama kali buka halaman
    //         $this->load->view('templates/header');
    //         $this->load->view('verify_otp');
    //         $this->load->view('templates/footer');
    //         return;
    //     }

    //     $otp = $this->db->get_where('reset_password', [
    //         'email' => $email,
    //         'otp_code' => $input_otp
    //     ])->row();

    //     if ($otp) {
    //         if (strtotime($otp->expired_at) >= time()) {
    //             $this->session->set_userdata('otp_verified', true);
    //             redirect('auth/ubah_password');
    //         } else {
    //             $this->session->set_flashdata('error', 'Kode OTP sudah kedaluwarsa!');
    //             redirect('auth/verify_otp');
    //         }
    //     } else {
    //         $this->session->set_flashdata('error', 'Kode OTP tidak valid!');
    //         redirect('auth/verify_otp');
    //     }
    // }


    public function verify_otp()
    {
        $email = $this->session->userdata('reset_email');
        $input_otp = $this->input->post('otp_code', true);

        // Cek apakah ada email dari session
        if (!$email) {
            redirect('auth/reset_password');
        }

        // Jika belum submit kode, tampilkan form
        if (!$input_otp) {
            $this->load->view('templates/header');
            $this->load->view('verify_otp');
            $this->load->view('templates/footer');
            return;
        }

        // Validasi format: 6 digit angka
        if (!preg_match('/^\d{6}$/', $input_otp)) {
            $this->session->set_flashdata('error', 'Kode OTP harus 6 digit angka.');
            redirect('auth/verify_otp');
        }

        // Cek OTP di database
        $otp = $this->db->get_where('reset_password', [
            'email' => $email,
            'otp_code' => $input_otp
        ])->row();

        if ($otp) {
            // Cek apakah masih berlaku
            if (strtotime($otp->expired_at) >= time()) {
                $this->session->set_userdata('otp_verified', true);

                // Hapus OTP agar tidak bisa dipakai ulang
                $this->db->delete('reset_password', ['email' => $email]);

                redirect('auth/ubah_password');
            } else {
                $this->session->set_flashdata('error', 'Kode OTP sudah kedaluwarsa!');
                redirect('auth/verify_otp');
            }
        } else {
            $this->session->set_flashdata('error', 'Kode OTP tidak valid!');
            redirect('auth/verify_otp');
        }
    }


    public function ubah_password()
    {
        if (!$this->session->userdata('otp_verified')) {
            redirect('auth/reset_password');
        }

        $this->load->view('templates/header');
        $this->load->view('ubah_password');
        $this->load->view('templates/footer');
    }

    public function update_password()
    {
        if (!$this->session->userdata('otp_verified')) {
            redirect('auth/reset_password');
        }

        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]', [
                'required' => 'Password wajib diisi!',
                'min_length' => 'Password minimal 6 karakter!'
            ]);
        $this->form_validation->set_rules('password2', 'Ulangi Password', 'required|matches[password]', [
            'matches' => 'Password tidak sama!'
        ]);

        if ($this->form_validation->run() === FALSE) {
            $this->load->view('templates/header');
            $this->load->view('ubah_password');
            $this->load->view('templates/footer');
        } else {
            $email = $this->session->userdata('reset_email');
            $new_password = password_hash($this->input->post('password'), PASSWORD_DEFAULT);

            $this->db->where('email', $email);
            $this->db->update('tb_user', ['password' => $new_password]);

            // Bersihkan OTP
            $this->db->delete('reset_password', ['email' => $email]);

            // Bersihkan session
            $this->session->unset_userdata(['reset_email', 'otp_verified']);

            // Sukses
            $this->session->set_flashdata('swal', [
                'type' => 'success',
                'title' => 'Berhasil',
                'text' => 'Password berhasil diubah. Silakan login.'
            ]);
            redirect('auth/login');
        }
    }
}
