<?php

class Model_invoice extends CI_Model
{

    public function get_invoices($tanggal_mulai = null, $tanggal_selesai = null, $nama_siswa = null, $angkatan = null, $jurusan = null)
    {
        $this->db->select('*');
        $this->db->from('tb_invoice');

        if (!empty($tanggal_mulai)) {
            $this->db->where('tanggal >=', $tanggal_mulai);
        }
        if (!empty($tanggal_selesai)) {
            $this->db->where('tanggal <=', $tanggal_selesai);
        }
        if (!empty($nama_siswa)) {
            $this->db->like('nama', $nama_siswa);
        }
        if (!empty($angkatan)) {
            $this->db->where('angkatan', $angkatan);
        }
        if (!empty($jurusan)) {
            $this->db->where('jurusan', $jurusan);
        }

        $this->db->order_by('tanggal', 'DESC');
        $query = $this->db->get();

        return $query->result();
    }

    public function get_detail_invoice($id_invoice)
    {
        return $this->db->get_where('detail_invoice', ['id_invoice' => $id_invoice])->result();
    }
}
