
<?php

class Model_auth extends CI_Model
{

    public function cek_login($username, $password)
    {
        $this->db->where('username', $username);
        $query = $this->db->get('tb_user');

        if ($query->num_rows() == 1) {
            $user = $query->row(); // Ambil data user

            if (password_verify($password, $user->password)) {
                return $user; // Login berhasil
            } else {
                return false; // Password salah
            }
        } else {
            return false; // Username tidak ditemukan
        }
    }

    public function get_angkatan()
    {
        return $this->db->get('tb_angkatan')->result();
    }

    public function get_jurusan()
    {
        return $this->db->get('tb_jurusan')->result();
    }

    public function insert_admin($data)
    {
        return $this->db->insert('tb_user', $data);
    }

    // public function cek_username($username)
    // {
    //     return $this->db->get_where('tb_user', ['username' => $username])->num_rows() > 0;
    // }

    public function cek_email($email)
    {
        return $this->db->get_where('tb_user', ['email' => $email])->row();
    }
}
