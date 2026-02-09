<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dokumentasi_luar_agenda_model extends CI_Model {

    // Menyimpan dokumentasi luar agenda baru
    public function insert_dokumentasi($data)
    {
        return $this->db->insert('dokumentasi_luar_agenda', $data);
    }

    // Mengambil semua dokumentasi luar agenda
    public function get_all_dokumentasi()
    {
        return $this->db->get('dokumentasi_luar_agenda')->result();
    }

    // Mengambil dokumentasi berdasarkan ID
    // public function get_dokumentasi_by_id($id)
    // {
    //     return $this->db->get_where('dokumentasi_luar_agenda', ['id' => $id])->row();
    // }

    // Mengupdate dokumentasi luar agenda
    public function update_dokumentasi($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('dokumentasi_luar_agenda', $data);
    }

    

    // Menghapus dokumentasi luar agenda
    public function delete_dokumentasi($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('dokumentasi_luar_agenda');
    }

    // Mengambil dokumentasi berdasarkan ID
public function get_dokumentasi_by_id($id)
{
    $this->db->where('id', $id);
    $query = $this->db->get('dokumentasi_luar_agenda');
    return $query->row(); // Mengembalikan satu baris data
}

}
