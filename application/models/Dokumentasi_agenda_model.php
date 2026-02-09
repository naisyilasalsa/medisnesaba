<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dokumentasi_agenda_model extends CI_Model
{

    // Menyimpan dokumentasi agenda baru
    public function insert_dokumentasi($data)
    {
        return $this->db->insert('dokumentasi_agenda', $data);
    }

    public function get_all_dokumentasi()
    {
        return $this->db->get('dokumentasi_agenda')->result(); // gunakan result_array() agar jadi array
    }
    // Mengupdate dokumentasi agenda
    public function update_dokumentasi($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('dokumentasi_agenda', $data);
    }

    // Menghapus dokumentasi agenda
    public function delete_dokumentasi($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('dokumentasi_agenda');
    }

    // Mengambil dokumentasi berdasarkan ID
    public function get_dokumentasi_by_id($id)
    {
        $this->db->where('id', $id);
        $query = $this->db->get('dokumentasi_agenda');
        return $query->row(); // Mengembalikan satu baris data
    }
}
