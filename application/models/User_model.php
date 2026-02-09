<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    // Fungsi untuk memeriksa login user
    public function check_login($username, $password) {
        $this->db->where('username', $username);
        $query = $this->db->get('tb_user');

        if ($query->num_rows() == 1) {
            $user = $query->row();
            if (password_verify($password, $user->password)) {
                return $user;
            }
        }
        return false;
    }

    // Fungsi registrasi user baru
    public function register($data) {
        // Cek apakah nama lengkap ada di tabel data_anggota_pmr
        $this->db->where('nama_lengkap', $data['nama_lengkap']);
        $query = $this->db->get('data_anggota_pmr');

        if ($query->num_rows() == 1) {
            $anggota = $query->row();

            // Set angkatan dan jurusan otomatis dari tabel data_anggota_pmr
            $data['angkatan'] = $anggota->angkatan;
            $data['jurusan'] = $anggota->jurusan;

            return $this->db->insert('tb_user', $data);
        } else {
            return false; // Nama tidak ditemukan dalam data anggota PMR
        }
    }

}
