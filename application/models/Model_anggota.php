<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Model_anggota extends CI_Model
{

    // Ambil semua data anggota
    public function getAll_anggota()
    {
        return $this->db->get('tb_anggota')->result_array();
    }

    public function get_all_anggota()
    {
        return $this->db->get('tb_anggota')->result_array();
    }

    public function get_angkatan()
    {
        $this->db->distinct();
        $this->db->select('angkatan');
        $this->db->from('tb_angkatan'); // Pastikan ambil dari tabel tb_angkatan
        $this->db->order_by('angkatan', 'ASC'); // Urutkan dari yang terkecil
        return $this->db->get()->result_array();
    }

    public function insert_angkatan($tahun)
    {
        return $this->db->insert('tb_angkatan', ['angkatan' => $tahun]);
    }


    // Cek apakah angkatan sudah ada
    public function cek_angkatan($tahun)
    {
        $this->db->where('angkatan', $tahun);
        return $this->db->get('tb_anggota')->num_rows() > 0;
    }

    // Tambah angkatan baru
    // public function insert_angkatan($tahun) {
    //     $this->db->insert('tb_angkatan', ['angkatan' => $tahun]);
    // }

    // Tambah anggota baru
    public function insert_anggota($data)
    {
        return $this->db->insert('tb_anggota', $data);
    }

    // Ambil data anggota berdasarkan ID
    public function get_by_id($id)
    {
        return $this->db->get_where('tb_anggota', ['id_anggota' => $id])->row_array();
    }

    // Update data anggota
    public function update_anggota($id, $data)
    {
        $this->db->where('id_anggota', $id);
        return $this->db->update('tb_anggota', $data);
    }


    // Hapus anggota
    public function delete_anggota($id)
    {
        return $this->db->delete('tb_anggota', ['id_anggota' => $id]);
    }

    public function get_anggota_by_angkatan($angkatan)
    {
        return $this->db->get_where('tb_anggota', ['angkatan' => $angkatan])->result_array();
    }


    // public function get_data_m($search, $limit, $start, $order_index, $order_field, $order_ascdesc, $draw, $angkatan)
    // {
    //     $run_recordsTotal = $this->db->count_all('tb_anggota');

    //     // Total records after filtering (without limit)
    //     $query_filtered_count = "SELECT 
    //                                 COUNT(*) AS total_filtered
    //                             FROM tb_anggota
    //                             WHERE 
    //                                 id_anggota = '$search' OR
    //                                 nama_lengkap LIKE '%$search%' OR 
    //                                 jurusan LIKE '%$search%' OR 
    //                                 angkatan LIKE '%$search%' ;";

    //     $run_filtered = $this->db->query($query_filtered_count)->row()->total_filtered;

    //     // Data for current page (with limit)
    //     $query_get_data_anggota = "  SELECT 
    //                                     * 
    //                                 FROM tb_anggota 
    //                                 WHERE 
    //                                     id_anggota = '$search' OR
    //                                     nama_lengkap LIKE '%$search%' OR 
    //                                     jurusan LIKE '%$search%' OR 
    //                                     angkatan LIKE '%$search%' 
    //                                 ORDER BY $order_field $order_ascdesc 
    //                                 LIMIT $start, $limit";
    //     $run_query_get_data_anggota = $this->db->query($query_get_data_anggota);


    //     $output = [
    //         "draw" => intval($draw),
    //         "recordsTotal" => $run_recordsTotal,
    //         "recordsFiltered" => $run_filtered,
    //         "data" => $run_query_get_data_anggota->result_array()
    //     ];



    //     return $output;
    // }

    public function get_data_m($search, $limit, $start, $order_index, $order_field, $order_ascdesc, $draw, $angkatan)
{
    $run_recordsTotal = $this->db->count_all('tb_anggota');

    // Tambahkan kondisi WHERE angkatan
    $where_angkatan = "";
    if (!empty($angkatan)) {
        $angkatan = $this->db->escape_like_str($angkatan); // Hindari SQL Injection
        $where_angkatan = " AND angkatan = '$angkatan' ";
    }

    // Total records after filtering
    $search = $this->db->escape_like_str($search);
    $query_filtered_count = "
        SELECT COUNT(*) AS total_filtered
        FROM tb_anggota
        WHERE (
            id_anggota = '$search' OR
            nama_lengkap LIKE '%$search%' OR 
            jurusan LIKE '%$search%' OR 
            angkatan LIKE '%$search%'
        )
        $where_angkatan
    ";
    $run_filtered = $this->db->query($query_filtered_count)->row()->total_filtered;

    // Data untuk halaman saat ini
    $query_get_data_anggota = "
        SELECT * 
        FROM tb_anggota 
        WHERE (
            id_anggota = '$search' OR
            nama_lengkap LIKE '%$search%' OR 
            jurusan LIKE '%$search%' OR 
            angkatan LIKE '%$search%'
        )
        $where_angkatan
        ORDER BY $order_field $order_ascdesc 
        LIMIT $start, $limit
    ";
    $run_query_get_data_anggota = $this->db->query($query_get_data_anggota);

    $output = [
        "draw" => intval($draw),
        "recordsTotal" => $run_recordsTotal,
        "recordsFiltered" => $run_filtered,
        "data" => $run_query_get_data_anggota->result_array()
    ];

    return $output;
}
 



    // public function get_data_m($id)
    // {
    //     return $this->db->query("SELECT * FROM tb_anggota WHERE id_anggota = '$id';");
    // }

    public function edit_anggota_m($id, $nama_lengkap, $jurusan, $angkatan)
    {
        // $this->db->where('id', $id);
        $this->db->query("UPDATE tb_anggota
    SET nama_lengkap = '$nama_lengkap', jurusan = '$jurusan', angkatan = '$angkatan'
    WHERE id_anggota = '$id';");
        return $this->db->affected_rows();
    }

    public function f_get_data_edit_m($id_anggota)
    {
        $mSql = "SELECT * FROM tb_anggota WHERE id_anggota = $id_anggota";

        return $this->db->query($mSql);
    }

    public function f_get_data_selector_m()
    {
        $get_jurusan = $this->db->query("SELECT * FROM tb_jurusan")->result_array();

        $count_jurusan       = count($get_jurusan);

        // $jurusan = array();
        $jurusan = [];

        if ($count_jurusan > 0) {
            foreach ($get_jurusan as $ROW) {
                $row_jurusan["id"]             = $ROW['id'];
                $row_jurusan["jurusan"]        = $ROW['jurusan'];

                array_push($jurusan, $row_jurusan);
            }
        }





        $get_angkatan = $this->db->query("SELECT * FROM tb_angkatan")->result_array();


        $count_angkatan       = count($get_angkatan);

        // $jurusan = array();
        $angkatan = [];

        if ($count_angkatan > 0) {
            foreach ($get_angkatan as $ROW) {
                $row_angkatan["id"]              = $ROW['id'];
                $row_angkatan["angkatan"]        = $ROW['angkatan'];

                array_push($angkatan, $row_angkatan);
            }
        }


        $selector = array("JURUSAN" => $jurusan, "ANGKATAN" => $angkatan);


        return $selector;
    }

    // public function f_hapus_anggota_m($id_anggota)
    // {
    //     $mSql = "DELETE FROM tb_anggota WHERE id_anggota = '$id_anggota'";

    //     $result = $this->db->query($mSql);
    //     return $this->db->affected_rows();
    // }

    public function f_hapus_anggota_m($id_anggota)
{
    $this->db->where('id_anggota', $id_anggota);
    $this->db->delete('tb_anggota');
    return $this->db->affected_rows();
}


    public function count_anggota_by_angkatan($angkatan)
    {
        // Query untuk menghitung jumlah anggota berdasarkan angkatan
        $this->db->where('angkatan', $angkatan);
        $this->db->from('tb_anggota'); // Pastikan nama tabel sesuai
        return $this->db->count_all_results();
    }
}
