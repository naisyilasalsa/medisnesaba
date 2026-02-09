<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Profil_model extends CI_Model
{
    public function get_user_by_id($id)
    {
        return $this->db->get_where('tb_user', ['id' => $id])->row();
    }

    // public function update_user($id, $nama, $username)
    // {
    //     $this->db->where('id', $id);
    //     $this->db->update('tb_user', [
    //         'nama' => $nama,
    //         'username' => $username
    //     ]);
    // }        
    public function update_user($id_user, $nama, $email)
    {
        $this->db->set('nama', $nama);
        $this->db->set('email', $email);
        $this->db->where('id', $id_user);
        $this->db->update('tb_user');
    }

    public function update_password($id, $password_hash)
    {
        $this->db->where('id', $id);
        $this->db->update('tb_user', [
            'password' => $password_hash
        ]);
    }
}
