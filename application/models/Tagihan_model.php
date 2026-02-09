<?php
// application/models/Tagihan_model.php
class Tagihan_model extends CI_Model
{

    public function get_all_tagihan()
    {
        return $this->db->get('tagihan_kas')->result_array();
    }

    public function getSiswaBelumBayar($id_tagihan)
    {
        // Ambil angkatan dari tagihan
        $angkatan = $this->db->get_where('tagihan_kas', ['id_tagihan' => $id_tagihan])->row()->angkatan;

        $this->db->select('a.nama_lengkap AS nama, a.jurusan');
        $this->db->from('tb_anggota a');
        $this->db->where('a.angkatan', $angkatan);
        $this->db->where("a.id_anggota NOT IN (
        SELECT p.id_anggota FROM pembayaran_kas p WHERE p.id_tagihan = $id_tagihan
    )");
        return $this->db->get()->result_array();
    }


    public function tambah_tagihan($judul, $tanggal, $angkatan, $jumlah, $keterangan)
    {
        $data = [
            'judul' => $judul,
            'tanggal' => $tanggal,
            'angkatan' => $angkatan,
            'jumlah' => $jumlah,
            'keterangan' => $keterangan
        ];
        $this->db->insert('tagihan_kas', $data);
    }

    public function tambah_pembayaran($id_tagihan, $id_anggota)
    {
        $data = [
            'id_tagihan' => $id_tagihan,
            'id_anggota' => $id_anggota,
            'status' => 'Belum',
            'tanggal_bayar' => null
        ];
        return $this->db->insert('pembayaran_kas', $data);
    }


    public function get_tagihan_by_id($id)
    {
        return $this->db->get_where('tagihan_kas', ['id_tagihan' => $id])->row_array();
    }

    public function get_pembayaran_by_tagihan($id_tagihan)
    {
        $this->db->select('p.*, a.nama_lengkap, a.jurusan');
        $this->db->from('pembayaran_kas p');
        $this->db->join('tb_anggota a', 'a.id_anggota = p.id_anggota');
        $this->db->where('p.id_tagihan', $id_tagihan);
        return $this->db->get()->result_array();
    }

    public function tambah_pembayaran_otomatis($id_tagihan, $angkatan)
    {
        $anggota = $this->Model_anggota->get_anggota_by_angkatan($angkatan);
        foreach ($anggota as $a) {
            $this->db->insert('pembayaran_kas', [
                'id_tagihan' => $id_tagihan,
                'id_anggota' => $a['id_anggota'],
                'status' => 'Belum'
            ]);
        }
    }

    public function get_pembayaran()
    {
        // Mengambil seluruh data pembayaran dari tabel pembayaran_kas
        $this->db->select('p.*, a.nama_lengkap, a.jurusan');
        $this->db->from('pembayaran_kas p');
        $this->db->join('tb_anggota a', 'a.id_anggota = p.id_anggota');
        return $this->db->get()->result_array();
    }

    public function get_tagihan_anggota($id_anggota)
    {
        $this->db->select('t.*, 
        (SELECT status FROM pembayaran_kas 
         WHERE id_tagihan = t.id_tagihan 
         AND id_anggota = ' . $this->db->escape($id_anggota) . ' LIMIT 1) AS status_bayar');
        $this->db->from('tagihan_kas t');
        $this->db->order_by('t.tanggal', 'DESC');
        return $this->db->get()->result_array();
    }
}
