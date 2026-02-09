<?php
class try_jadwal_model extends CI_Model
{
    public function getJadwal()
    {
        return $this->db->get('jadwal')->result();
    }

    public function addJadwal($data)
    {
        return $this->db->insert('jadwal', $data);
    }

    public function getJadwalById($id)
    {
        return $this->db->get_where('jadwal', ['id_jadwal' => $id])->row();
    }

    public function updateJadwal($id, $data)
    {
        $this->db->where('id_jadwal', $id);
        return $this->db->update('jadwal', $data);
    }

    // public function getAvailableAnggota() {
    //     $this->db->select('nama_lengkap');
    //     $anggota = $this->db->get('tb_anggota')->result_array();

    //     $digunakan = $this->db->select('nama_siswa')->get('jadwal')->result_array();
    //     $used_names = [];

    //     foreach ($digunakan as $row) {
    //         $names = explode("\n", $row['nama_siswa']);
    //         foreach ($names as $n) {
    //             $used_names[] = trim($n);
    //         }
    //     }

    //     $result = [];
    //     foreach ($anggota as $a) {
    //         if (!in_array($a['nama_lengkap'], $used_names)) {
    //             $result[] = (object) ['name' => $a['nama_lengkap']];
    //         }
    //     }

    //     return $result;
    // }

    public function getAvailableAnggota()
    {
        // Ambil semua anggota
        $this->db->select('id_anggota');
        $this->db->select('nama_lengkap');
        $anggota = $this->db->get('tb_anggota')->result_array();

        // Ambil nama yang sudah terpakai di jadwal
        $used_names = [];
        $this->db->select('nama_siswa');
        $digunakan = $this->db->get('jadwal')->result_array();

        foreach ($digunakan as $row) {
            // Pisahkan nama-nama yang ada di jadwal
            $names = explode("\n", $row['nama_siswa']);
            foreach ($names as $n) {
                $used_names[] = trim($n);
            }
        }

        // Filter nama anggota yang belum dipakai di jadwal
        $result = [];
        foreach ($anggota as $a) {
            if (!in_array($a['nama_lengkap'], $used_names)) {
                $result[] = (object) ['name' => $a['nama_lengkap'], 'id_anggota' => $a['id_anggota']];
            }
        }

        return $result;
    }


    public function initializeJadwal()
    {
        $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];

        foreach ($days as $day) {
            // Cek apakah hari sudah ada
            $exists = $this->db->get_where('jadwal', ['hari' => $day])->row();
            if (!$exists) {
                $this->db->insert('jadwal', ['hari' => $day, 'nama_siswa' => '']);
            }
        }
    }
    public function get_all_jadwal1()
    {
        return $this->db->get('jadwal_view')->result();
    }
    public function get_all_jadwal()
    {
        return $this->db->query("SELECT 
                                    id_jadwal,
                                    hari,
                                    IFNULL(nama_siswa, '-') AS nama_siswa,
                                    IFNULL(id_anggota, '-') AS id_anggota
                                FROM jadwal_view
                                WHERE 1 ;
                                ");
        // return $this->db->get('jadwal_view')->result_array();
    }

    public function f_get_data_edit_m($edit_id_jadwal)
    {
        $mSql = "SELECT * FROM jadwal_view WHERE id_jadwal = $edit_id_jadwal";

        return $this->db->query($mSql);
    }

    public function f_update_jadwal_m($data)
    {
        $this->db->insert_batch('jadwal_detail', $data);

        return $this->db->affected_rows();
    }

    public function f_kosongkan_jadwal_m($id_jadwal)
    {
        $mSql = "DELETE FROM jadwal_detail WHERE id_jadwal = $id_jadwal";

        $result = $this->db->query($mSql);
        return $this->db->affected_rows();
    }

    public function get_detail_jadwal($id_jadwal)
    {
        $this->db->select('id_anggota');
        $this->db->from('jadwal_detail');
        $this->db->where('id_jadwal', $id_jadwal);
        return $this->db->get()->result();
    }
}
