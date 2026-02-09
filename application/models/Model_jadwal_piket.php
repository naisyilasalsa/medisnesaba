<?php
class Model_jadwal_piket extends CI_Model {
    public function get_all() {
        return $this->db->get('jadwal_piket1')->result();
    }

    public function insert($data) {
        return $this->db->insert('jadwal_piket1', $data);
    }

    public function get_by_id($id) {
        return $this->db->get_where('jadwal_piket1', ['id_jadwal' => $id])->row();
    }

    public function update($id, $data) {
        $this->db->where('id_jadwal', $id);
        return $this->db->update('jadwal_piket1', $data);
    }

    public function get_all_anggota() {
        return $this->db->get('tb_anggota')->result();
    }
}
