<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_sekbid extends CI_Model {

    public function get_sekbid() {
        return $this->db->select('id, nama_sekbid, co, nama_anggota')
                        ->from('tb_sekbid')
                        ->get()
                        ->result();
    }

    public function get_by_id($id) {
        return $this->db->get_where('sekbid2', ['id' => $id])->row();
    }

    // public function update_sekbid($id, $nama_sekbid, $co, $nama_siswa) {
    //     $data = [
    //         'nama_sekbid'   => $nama_sekbid,
    //         'co'            => $co,
    //         'nama_anggota'  => $nama_anggota
    //     ];
    //     $this->db->where('id', $id);
    //     return $this->db->update('sekbid2', $data);
    // }

    public function update_sekbid($id, $nama_sekbid, $co, $nama_anggota) {
    $data = [
        'nama_sekbid'   => $nama_sekbid,
        'co'            => $co,
        'nama_anggota'  => $nama_anggota
    ];
    $this->db->where('id', $id);
    return $this->db->update('sekbid2', $data);
}


    public function tambah_sekbid($data,$table)
    {
        $this->db->insert($table,$data);
    }

    public function hapus_sekbid($where, $table)
    {
        $this->db->where($where);
        $this->db->delete($table);
    }
}
