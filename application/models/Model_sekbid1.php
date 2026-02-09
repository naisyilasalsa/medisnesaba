<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Model_sekbid1 extends CI_Model
{

    public function f_tambah_sekbid_m($nama_sekbid) {
        $mSql = "INSERT INTO tb_sekbid (nama_sekbid) VALUES ('$nama_sekbid');" ;

        $result = $this->db->query($mSql) ;

        return $this->db->affected_rows() ;

    }
    public function get_all_sekbid()
    {
        return $this->db->get('sekbid_view')->result();
    }

    public function get_anggota()
    {
        return $this->db->get('tb_anggota')->result();
    }

    public function insert_sekbid($data)
    {
        return $this->db->insert('tb_sekbid', $data);
    }

    public function update_sekbid($id, $data)
    {
        return $this->db->where('id_sekbid', $id)->update('tb_sekbid', $data);
    }

    public function delete_sekbid($id)
    {
        return $this->db->where('id_sekbid', $id)->delete('tb_sekbid');
    }

    public function get_by_id($id)
    {
        return $this->db->get_where('tb_sekbid', ['id_sekbid' => $id])->row();
    }

    public function update($id_sekbid, $data)
    {
        $this->db->where('id_sekbid', $id_sekbid);
        $this->db->update('sekbid1', $data);
    }

    public function f_kosongkan_sekbid_m($id_sekbid)
    {
        $mSql = "DELETE FROM sekbid_detail WHERE id_sekbid = $id_sekbid";

        $result = $this->db->query($mSql);
        return $this->db->affected_rows();
    }

    public function f_hapus_sekbid_m($id_sekbid)
    {
        $mSql = "DELETE FROM tb_sekbid WHERE id_sekbid = $id_sekbid";

        $result = $this->db->query($mSql);
        return $this->db->affected_rows();
    }

    public function f_update_sekbid_m($data)
    {
        $this->db->insert_batch('sekbid_detail', $data);

        return $this->db->affected_rows();
    }
}
