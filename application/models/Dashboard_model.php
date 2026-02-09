<?php
class Dashboard_model extends CI_Model {

    public function countUser() {
        return $this->db->where('role_id', 2)->count_all_results('tb_user');
    }

    public function countAdmin() {
        return $this->db->where('role_id', 1)->count_all_results('tb_user');
    }

    public function countAnggota() {
        return $this->db->count_all('tb_anggota');
    }

    public function getDokumentasiTerbaru($limit = 5) {
        return $this->db->order_by('created_at', 'DESC')
                        ->limit($limit)
                        ->get('dokumentasi_agenda')
                        ->result();
    }

    public function getAgendaBulanIni() {
        $bulan = date('m');
        $tahun = date('Y');
        return $this->db->where('MONTH(tanggal)', $bulan)
                        ->where('YEAR(tanggal)', $tahun)
                        ->order_by('tanggal', 'ASC')
                        ->get('tb_agenda')
                        ->result();
    }

    public function getLastLogin($email) {
        return $this->db->select('email, role_id, last_login')
                        ->where('email', $email)
                        ->get('tb_user')
                        ->row();
    }
}
