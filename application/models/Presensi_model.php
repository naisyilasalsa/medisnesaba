<?php 
class Presensi_model extends CI_Model {

    // Mendapatkan semua agenda beserta rekap presensinya
    public function get_all_agenda_with_rekap() {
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
    public function get_presensi_by_agenda($agenda_id) {
        $this->db->select('p.*, a.nama_lengkap, a.jurusan');
        $this->db->from('tb_presensi p');
        $this->db->join('tb_anggota a', 'p.id_anggota = a.id_anggota');
        $this->db->where('p.id_agenda', $agenda_id);
        return $this->db->get()->result();
    }

    // Mendapatkan agenda berdasarkan ID
    public function get_agenda_by_id($agenda_id) {
        return $this->db->get_where('tb_agenda', ['id_agenda' => $agenda_id])->row();
    }

    // Mengupdate status kehadiran anggota
    public function update_status($presensi_id, $status) {
        $this->db->update('tb_presensi', ['status' => $status], ['id_presensi' => $presensi_id]);
    }
}