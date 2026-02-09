<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Model_pengguna extends CI_Model
{
    public function get_users($search, $limit, $start, $order_field, $order_sort)
    {
        $this->db->like('email', $search);
        $this->db->or_like('nama', $search);
        $this->db->or_like('jurusan', $search);
        $this->db->or_like('angkatan', $search);
        $this->db->limit($limit, $start);
        $this->db->order_by($order_field, $order_sort);
        return $this->db->get('tb_user')->result();
    }

    public function count_all_users()
    {
        return $this->db->count_all('tb_user');
    }

    public function update_user($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('tb_user', $data);
    }
    public function get_by_id($id)
    {
        return $this->db->get_where('tb_user', ['id' => $id])->row_array();
    }


    public function count_filtered_users($search)
    {
        $this->db->like('email', $search);
        $this->db->or_like('nama', $search);
        $this->db->or_like('jurusan', $search);
        $this->db->or_like('angkatan', $search);
        return $this->db->get('tb_user')->num_rows();
    }

    public function delete_user($id)
    {
        return $this->db->delete('tb_user', ['id' => $id]);
    }
}
