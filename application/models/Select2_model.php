<?php
class Select2_model extends CI_Model {
    public function getUsers() {
        return $this->db->get('tb_users')->result();
    }

    public function getJadwal() {
        return $this->db->get('jadwal')->result();
    }

    public function addJadwal($data) {
        return $this->db->insert('jadwal', $data);
    }

    public function getJadwalById($id) {
        return $this->db->get_where('jadwal', ['id_jadwal' => $id])->row();
    }

    public function updateJadwal($id, $data) {
        $this->db->where('id_jadwal', $id);
        return $this->db->update('jadwal', $data);
    }
}
?>
