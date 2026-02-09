<?php
class Model_presensi extends CI_Model
{

    // Ambil semua agenda
    public function getAgendas()
    {
        return $this->db->get('tb_agenda')->result();
    }

    public function get_agenda_by_id($id_agenda)
    {
        return $this->db->get_where('tb_agenda', ['id_agenda' => $id_agenda])->row();
    }


    // Ambil semua anggota
    public function getAnggota()
    {
        return $this->db->get('tb_anggota');
    }



    // Simpan presensi ke database
    // public function simpanPresensi($id_agenda, $status_presensi) {
    //     foreach ($status_presensi as $id_anggota => $status) {
    //         $data = [
    //             'id_agenda' => $id_agenda,
    //             'id_anggota' => $id_anggota,
    //             'status' => $status
    //         ];
    //         $this->db->insert('tb_presensi', $data);

    //     }
    // }

    public function simpanPresensi($id_agenda, $status_presensi)
    {
        foreach ($status_presensi as $id_anggota => $status) {
            $data = [
                'id_agenda' => $id_agenda,
                'id_anggota' => $id_anggota,
                'status' => $status
            ];
            $this->db->insert('tb_presensi', $data);
        }
    }


    // Ambil rekap presensi per agenda untuk ditampilkan di halaman user
    // public function getRekapPresensi() {
    //     $this->db->select('agenda.tanggal, agenda.nama_agenda,
    //         SUM(CASE WHEN presensi.status = "Hadir" THEN 1 ELSE 0 END) as hadir,
    //         SUM(CASE WHEN presensi.status = "Sakit" THEN 1 ELSE 0 END) as sakit,
    //         SUM(CASE WHEN presensi.status = "Izin" THEN 1 ELSE 0 END) as izin,
    //         SUM(CASE WHEN presensi.status = "Alpha" THEN 1 ELSE 0 END) as alpha');
    //     $this->db->from('agenda');
    //     $this->db->join('tb_presensi', 'tb_presensi.id_agenda = agenda.id_agenda');
    //     $this->db->group_by('agenda.id_agenda');
    //     return $this->db->get()->result();
    // }

    public function getRekapPresensi()
    {
        $this->db->select('agenda.tanggal, agenda.nama_agenda,
        SUM(CASE WHEN tb_presensi.status = "Hadir" THEN 1 ELSE 0 END) as hadir,
        SUM(CASE WHEN tb_presensi.status = "Sakit" THEN 1 ELSE 0 END) as sakit,
        SUM(CASE WHEN tb_presensi.status = "Izin" THEN 1 ELSE 0 END) as izin,
        SUM(CASE WHEN tb_presensi.status = "Alpha" THEN 1 ELSE 0 END) as alpha');
        $this->db->from('agenda');
        $this->db->join('tb_presensi', 'tb_presensi.id_agenda = agenda.id_agenda');
        $this->db->group_by('agenda.id_agenda');
        return $this->db->get()->result();
    }


    // (Opsional) Ambil detail presensi berdasarkan ID agenda
    public function getDetailPresensiByAgenda($id_agenda)
    {
        $this->db->select('tb_anggota.nama_lengkap, tb_presensi.id_presensi, tb_anggota.jurusan, tb_presensi.status');
        $this->db->from('tb_presensi');
        $this->db->join('tb_anggota', 'tb_anggota.id_anggota = tb_presensi.id_anggota');
        $this->db->where('tb_presensi.id_agenda', $id_agenda);
        return $this->db->get()->result();
    }

    //     public function getAllPresensiWithAgenda() {
    //     $this->db->select('a.tanggal, a.nama_agenda,
    //         SUM(CASE WHEN p.status = "Hadir" THEN 1 ELSE 0 END) as hadir,
    //         SUM(CASE WHEN p.status = "Sakit" THEN 1 ELSE 0 END) as sakit,
    //         SUM(CASE WHEN p.status = "Izin" THEN 1 ELSE 0 END) as izin,
    //         SUM(CASE WHEN p.status = "Alpha" THEN 1 ELSE 0 END) as alpha');
    //     $this->db->from('tb_agenda a');
    //     $this->db->join('tb_presensi p', 'p.id_agenda = a.id_agenda');
    //     $this->db->group_by('a.id_agenda');
    //     return $this->db->get()->result();
    // }

    public function get_all_agenda_with_rekap1()
    {
        return $this->getAllPresensiWithAgenda(); // panggil fungsi yang sudah kamu punya
    }


    public function getAllPresensiWithAgenda()
    {
        $this->db->select('agenda.tanggal, agenda.nama_agenda,
        SUM(CASE WHEN tb_presensi.status = "Hadir" THEN 1 ELSE 0 END) as hadir,
        SUM(CASE WHEN tb_presensi.status = "Sakit" THEN 1 ELSE 0 END) as sakit,
        SUM(CASE WHEN tb_presensi.status = "Izin" THEN 1 ELSE 0 END) as izin,
        SUM(CASE WHEN tb_presensi.status = "Alpha" THEN 1 ELSE 0 END) as alpha');
        $this->db->from('agenda');
        $this->db->join('tb_presensi', 'tb_presensi.id_agenda = agenda.id_agenda');
        $this->db->group_by('agenda.id_agenda');
        return $this->db->get()->result();
    }

    // public function getAllPresensiWithAgenda() {
    //     $this->db->select('tb_agenda.tanggal, tb_agenda.kegiatan AS nama_agenda,
    //         SUM(CASE WHEN tb_presensi.status = "Hadir" THEN 1 ELSE 0 END) as hadir,
    //         SUM(CASE WHEN tb_presensi.status = "Sakit" THEN 1 ELSE 0 END) as sakit,
    //         SUM(CASE WHEN tb_presensi.status = "Izin" THEN 1 ELSE 0 END) as izin,
    //         SUM(CASE WHEN tb_presensi.status = "Alpha" THEN 1 ELSE 0 END) as alpha');
    //     $this->db->from('tb_agenda');
    //     $this->db->join('tb_presensi', 'tb_presensi.id_agenda = tb_agenda.id_agenda');
    //     $this->db->group_by('tb_agenda.id_agenda');
    //     return $this->db->get()->result();
    // }

    public function getAllPresensiWithAgenda1()
    {
        $this->db->select('tb_agenda.id_agenda, tb_agenda.tanggal, tb_agenda.kegiatan AS nama_agenda,
        SUM(CASE WHEN tb_presensi.status = "Hadir" THEN 1 ELSE 0 END) as hadir,
        SUM(CASE WHEN tb_presensi.status = "Sakit" THEN 1 ELSE 0 END) as sakit,
        SUM(CASE WHEN tb_presensi.status = "Izin" THEN 1 ELSE 0 END) as izin,
        SUM(CASE WHEN tb_presensi.status = "Alpha" THEN 1 ELSE 0 END) as alpha');
        $this->db->from('tb_agenda');
        $this->db->join('tb_presensi', 'tb_presensi.id_agenda = tb_agenda.id_agenda');
        $this->db->group_by('tb_agenda.id_agenda');
        return $this->db->get()->result();
    }

    public function get_presensi_by_agenda1($id_agenda)
    {
        $this->db->select('tb_presensi.*, tb_anggota.nama_lengkap');
        $this->db->from('tb_presensi');
        $this->db->join('tb_anggota', 'tb_anggota.id_anggota = tb_presensi.id_anggota');
        $this->db->where('tb_presensi.id_agenda', $id_agenda);
        return $this->db->get()->result();
    }

    public function get_all_agenda_with_rekap()
    {
        $this->db->select('a.*, 
                           SUM(CASE WHEN p.status = "hadir" THEN 1 ELSE 0 END) AS hadir,
                           SUM(CASE WHEN p.status = "izin" THEN 1 ELSE 0 END) AS izin,
                           SUM(CASE WHEN p.status = "sakit" THEN 1 ELSE 0 END) AS sakit,
                           SUM(CASE WHEN p.status = "alpa" THEN 1 ELSE 0 END) AS alpa');
        $this->db->from('tb_agenda a');
        $this->db->join('tb_presensi p', 'a.id_agenda = p.id_agenda', 'left');
        $this->db->group_by('a.id_agenda');
        return $this->db->get()->result();
    }

    // Mendapatkan presensi berdasarkan agenda
    public function get_presensi_by_agenda($agenda_id)
    {
        $this->db->select('p.*, a.nama_lengkap, a.jurusan');
        $this->db->from('tb_presensi p');
        $this->db->join('tb_anggota a', 'p.id_anggota = a.id_anggota');
        $this->db->where('p.id_agenda', $agenda_id);
        return $this->db->get()->result();
    }

    // Mendapatkan agenda berdasarkan ID
    public function get_agenda_by_id1($agenda_id)
    {
        return $this->db->get_where('tb_agenda', ['id_agenda' => $agenda_id])->row();
    }

    // Mengupdate status kehadiran anggota
    public function update_status($presensi_id, $status)
    {
        $this->db->update('tb_presensi', ['status' => $status], ['id_presensi' => $presensi_id]);
    }
}
