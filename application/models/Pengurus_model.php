<?php
class Pengurus_model extends CI_Model
{

    public function getPengurus()
    {
        return $this->db->get('pengurus2')->result_array(); // Ambil semua data pengurus
    }

    public function getPengurusByJabatan($jabatan)
    {
        return $this->db->get_where('pengurus2', ['jabatan' => $jabatan])->row_array();
    }

    public function updatePengurus($id, $data)
    {
        $this->db->where('id', $id);
        $this->db->update('pengurus2', $data);
    }

    // public function edit_pengurus_m($id, $nama, $kelas, $masa)
    // {
    //     // $this->db->where('id', $id);
    //     $this->db->query("UPDATE pengurus2
    //                         SET nama = '$nama', kelas = '$kelas', masa_jabatan = '$masa'
    //                         WHERE id = '$id';");
    //     return $this->db->affected_rows();
    // }

    public function edit_pengurus_m($id, $nama, $kelas, $masa, $gambar = null)
    {
        $data = [
            'nama'         => $nama,
            'kelas'        => $kelas,
            'masa_jabatan' => $masa
        ];

        if ($gambar !== null) {
            $data['gambar'] = $gambar;
        }

        $this->db->where('id', $id);
        $this->db->update('pengurus2', $data);

        return $this->db->affected_rows();
    }


    public function f_get_data_m()
    {
        return $this->db->query("SELECT * FROM pengurus2 WHERE id = 1");
    }
}
