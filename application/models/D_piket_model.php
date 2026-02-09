<?php
defined('BASEPATH') or exit('No direct script access allowed');

class D_piket_model extends CI_Model
{

    // Menyimpan dokumentasi agenda baru
    public function insert_dokumentasi($data)
    {
        return $this->db->insert('dokumentasi_piket', $data);
    }

    public function get_all_dokumentasi($tanggal_mulai = null, $tanggal_selesai = null, $nama_siswa = null)
    {
        // return $this->db->get('dokumentasi_piket')->result();
        $this->db->select('*');
        $this->db->from('dokumentasi_piket');

        if (!empty($tanggal_mulai)) {
            $this->db->where('tanggal >=', $tanggal_mulai);
        }
        if (!empty($tanggal_selesai)) {
            $this->db->where('tanggal <=', $tanggal_selesai);
        }
        if (!empty($nama_siswa)) {
            $this->db->like('nama_petugas', $nama_siswa);
        }
        $this->db->order_by('tanggal', 'DESC');
        $query = $this->db->get();

        return $query->result();
    }
    // Mengupdate dokumentasi piket
     public function update_dokumentasi($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('dokumentasi_piket', $data);
    }

    // Menghapus dokumentasi piket
    public function delete_dokumentasi($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('dokumentasi_piket');
    }

    // Mengambil dokumentasi berdasarkan ID
    public function get_dokumentasi_by_id($id)
    {
        $this->db->where('id', $id);
        $query = $this->db->get('dokumentasi_piket');
        return $query->row(); // Mengembalikan satu baris data
    }

    public function get_all_hari() {
        $this->db->distinct();
        $this->db->select('hari');
        return $this->db->get('jadwal_view')->result();
    }

    public function get_nama_siswa_by_hari($hari) {
        $this->db->select('nama_siswa');
        $this->db->where('hari', $hari);
        return $this->db->get('jadwal_view')->result();
    }
}
