<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Model_profile extends CI_Model
{
    public function get_profile($id_user)
    {
        return $this->db->get_where('tb_user', ['id' => $id_user])->row();
    }
}