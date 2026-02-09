<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dokumentasi_piket_model extends CI_Model
{

    // Menyimpan dokumentasi piket baru
    public function insert_dokumentasi($data)
    {
        return $this->db->insert('dokumentasi_piket', $data);
    }

    // Mengambil semua dokumentasi piket
    public function get_all_dokumentasi()
    {
        return $this->db->get('dokumentasi_piket')->result();
    }

    public function update($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('dokumentasi_piket', $data);
    }

    // Menghapus dokumentasi piket
    public function delete($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('dokumentasi_piket');
    }

    public function getById($id)
    {
        return $this->db->get_where('dokumentasi_piket', ['id' => $id])->row();
    }
}
