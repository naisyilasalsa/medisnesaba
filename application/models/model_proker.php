<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Model_proker extends CI_Model
{

    public function get_proker()
    {
        return $this->db->select('id_proker, id_sekbid, nama_kegiatan, tanggal, pelaksana, indikator, tempat, status')
            ->from('proker2')
            ->get()
            ->result();
    }

    public function get_by_id($id_proker)
    {
        return $this->db->get_where('proker2', ['id_proker' => $id_proker])->row();
    }

    public function update_proker($id_proker, $id_sekbid, $nama_kegiatan, $tanggal, $pelaksana, $indikator, $tempat, $status)
    {
        $data = [
            'id_sekbid'     => $id_sekbid,
            'nama_kegiatan' => $nama_kegiatan,
            'tanggal'       => $tanggal,
            'pelaksana'     => $pelaksana,
            'indikator'     => $indikator,
            'tempat'        => $tempat,
            'status'        => $status
        ];
        $this->db->where('id_proker', $id_proker);
        return $this->db->update('proker2', $data);
    }

    public function tambah_proker($data, $table)
    {
        $this->db->insert($table, $data);
    }

    public function hapus_proker($where, $table)
    {
        $this->db->where($where);
        $this->db->delete($table);
    }

    public function get_proker_by_sekbid($id_sekbid)
    {
        return $this->db->get_where('proker2', ['id_sekbid' => $id_sekbid])->result();
    }

    public function f_hapus_proker_m($id_proker)
    {
        $mSql = "DELETE FROM proker2 WHERE id_proker = '$id_proker'";

        $result = $this->db->query($mSql);
        return $this->db->affected_rows();
    }

    public function f_update_proker_m($id_proker, $nama_kegiatan, $tanggal, $pelaksana, $indikator, $tempat, $status)
    {
        $sql = "UPDATE proker2
        SET nama_kegiatan = '$nama_kegiatan', tanggal = '$tanggal', pelaksana = '$pelaksana', indikator = '$indikator', tempat = '$tempat', status = '$status'
        WHERE id_proker = '$id_proker'";
        $result = $this->db->query($sql);

        return $this->db->affected_rows();
    }

    public function f_tambah_proker_m($id_sekbid, $nama_kegiatan, $tanggal, $pelaksana, $indikator, $tempat, $status)
    {
        $sql = "INSERT INTO proker2 (id_sekbid, nama_kegiatan, tanggal, pelaksana, indikator, tempat, status)
        VALUES ('$id_sekbid', '$nama_kegiatan', '$tanggal', '$pelaksana', '$indikator', '$tempat', '$status')";
        $result = $this->db->query($sql);

        return $this->db->affected_rows();
    }
}
