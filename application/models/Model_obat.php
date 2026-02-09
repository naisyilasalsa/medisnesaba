<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Model_obat extends CI_Model
{

    public function get_all_obat()
    {
        return $this->db->get('tb_obat')->result();
    }

    public function insert_obat($data)
    {
        return $this->db->insert('tb_obat', $data);
    }

    public function find($id)
    {
        $result = $this->db->where('id', $id)
            ->limit(1)
            ->get('tb_obat');
        if ($result->num_rows() > 0) {
            return $result->row();
        } else {
            return array();
        }
    }

    public function update_obat($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('tb_obat', $data);
    }


    public function hapus_data($where, $table)
    {
        $this->db->where($where);
        $this->db->delete($table);
    }

    // public function get_data_m()
    // {
    //     return $this->db->query("SELECT * FROM tb_obat WHERE 1 ;");
    // }


    // public function get_data_m($search, $limit, $start, $order_index, $order_field, $order_ascdesc, $draw, $angkatan)
    // {
    //     // Total seluruh data (tanpa filter)
    //     $recordsTotal = $this->db->count_all('tb_obat');

    //     // Total data setelah filter pencarian
    //     $query_filtered_count = "SELECT 
    //                             COUNT(*) AS total_filtered
    //                          FROM tb_obat
    //                          WHERE 
    //                             nama_obat LIKE '%$search%' OR 
    //                             fungsi LIKE '%$search%' OR 
    //                             stok LIKE '%$search%' OR 
    //                             tanggal_masuk LIKE '%$search%' OR 
    //                             tanggal_kadaluarsa LIKE '%$search%' ;";

    //     $recordsFiltered = $this->db->query($query_filtered_count)->row()->total_filtered;

    //     // Ambil data untuk halaman ini
    //     $query_get_data = "SELECT 
    //                       * 
    //                    FROM tb_obat 
    //                    WHERE 
    //                       nama_obat LIKE '%$search%' OR 
    //                       fungsi LIKE '%$search%' OR 
    //                       stok LIKE '%$search%' OR 
    //                       tanggal_masuk LIKE '%$search%' OR 
    //                       tanggal_kadaluarsa LIKE '%$search%' 
    //                    ORDER BY $order_field $order_ascdesc 
    //                    LIMIT $start, $limit";

    //     $result_data = $this->db->query($query_get_data)->result_array();

    //     // Format output untuk DataTables
    //     $output = [
    //         "draw" => intval($draw),
    //         "recordsTotal" => $recordsTotal,
    //         "recordsFiltered" => $recordsFiltered,
    //         "data" => $result_data
    //     ];

    //     return $output;
    // }

    public function get_data_m($search, $limit, $start, $order_index, $order_field, $order_ascdesc, $draw)
    {
        // Total semua data tanpa filter
        $recordsTotal = $this->db->count_all('tb_obat');

        // Total data setelah filter
        $query_filtered_count = "SELECT 
                                COUNT(*) AS total_filtered
                             FROM tb_obat
                             WHERE 
                                nama_obat LIKE '%$search%' OR 
                                fungsi LIKE '%$search%' OR 
                                stok LIKE '%$search%' OR 
                                tanggal_masuk LIKE '%$search%' OR 
                                tanggal_kadaluarsa LIKE '%$search%'";

        $recordsFiltered = $this->db->query($query_filtered_count)->row()->total_filtered;

        // Ambil data terbatas (untuk halaman saat ini)
        $query_get_data = "SELECT * 
                       FROM tb_obat 
                       WHERE 
                          nama_obat LIKE '%$search%' OR 
                          fungsi LIKE '%$search%' OR 
                          stok LIKE '%$search%' OR 
                          tanggal_masuk LIKE '%$search%' OR 
                          tanggal_kadaluarsa LIKE '%$search%' 
                       ORDER BY $order_field $order_ascdesc 
                       LIMIT $start, $limit";

        $result_data = $this->db->query($query_get_data)->result_array();

        return [
            'draw' => intval($draw),
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $result_data
        ];
    }



    public function delete_obat_m($id)
    {
        $this->db->query("DELETE FROM tb_obat WHERE id = '$id';");
        return $this->db->affected_rows();
    }

    public function edit_obat_m($id, array $data)
    {
        $this->db->where('id', $id);
        $this->db->update('tb_obat', $data);
        return $this->db->affected_rows();
    }

    public function get_by_id($id)
    {
        return $this->db->get_where('tb_obat', ['id' => $id])->row();
    }

    public function tambah_ke_keranjang($data)
    {
        //cek krnjg
        $cek = $this->db->get_where('tb_pesanan', [
            'id_user' => $data['id_user'],
            'id_obat' => $data['id_obat']
        ])->row();

        if ($cek) {
            //update jumlah
            $this->db->set('jumlah', 'jumlah + 1', FALSE);
            $this->db->where(['id_user' => $data['id_user'], 'id_obat' => $data['id_obat']]);
            $this->db->update('tb_pesanan');
        } else {
            $this->db->insert('tb_pesanan', $data);
        }
    }

    public function get_keranjang($id_user)
    {
        return $this->db->get_where('tb_pesanan', ['id_user' => $id_user])->result();
    }

    // public function get_keranjang($id_user)
    // {
    //     $this->db->select('tb_pesanan.*, tb_obat.nama_obat, tb_obat.stok');
    //     $this->db->from('tb_pesanan');
    //     $this->db->join('tb_obat', 'tb_obat.id = tb_pesanan.id_obat');
    //     $this->db->where('tb_pesanan.id_user', $id_user);
    //     return $this->db->get()->result();
    // }


    public function update_jumlah($id_pesanan, $jumlah)
    {
        $this->db->where('id', $id_pesanan);
        $this->db->update('tb_pesanan', ['jumlah' => $jumlah]);
    }

    public function hapus_dari_keranjang($id_pesanan)
    {
        $this->db->delete('tb_pesanan', ['id' => $id_pesanan]);
    }

    public function simpan_invoice($id_user, $keperluan)
    {
        $user = $this->db->get_where('tb_user', ['id' => $id_user])->row();

        // Simpan ke tb_invoice
        $invoice = [
            'id_user' => $id_user,
            'tanggal' => date('Y-m-d'),
            'nama'    => $user->nama,
            'angkatan' => $user->angkatan,
            'jurusan' => $user->jurusan,
            'keperluan'  => $keperluan
        ];
        $this->db->insert('tb_invoice', $invoice);
        $id_invoice = $this->db->insert_id();

        // Ambil isi keranjang
        $keranjang = $this->get_keranjang($id_user);

        // Simpan ke detail_invoice dan kurangi stok
        foreach ($keranjang as $item) {
            // Simpan detail
            $detail = [
                'id_invoice' => $id_invoice,
                'id_obat'    => $item->id_obat,
                'nama_obat'  => $item->nama_obat,
                'jumlah'     => $item->jumlah
            ];
            $this->db->insert('detail_invoice', $detail);

            // Kurangi stok
            $this->db->set('stok', 'stok - ' . (int)$item->jumlah, false);
            $this->db->where('id', $item->id_obat);
            $this->db->update('tb_obat');
        }

        // Kosongkan keranjang
        $this->db->delete('tb_pesanan', ['id_user' => $id_user]);
    }



    // Ambil riwayat invoice berdasarkan user
    public function get_riwayat($id_user, $filter_by = null, $keyword = null)
    {
        if (!empty($filter_by) && !empty($keyword)) {
            if ($filter_by == 'tanggal') {
                $this->db->like('tanggal', $keyword);
            } elseif ($filter_by == 'keperluan') {
                $this->db->like('keperluan', $keyword);
            }
        }
        return $this->db->get_where('tb_invoice', ['id_user' => $id_user])->result();
    }

    // Ambil detail invoice berdasarkan ID invoice
    public function get_detail_invoice($id_invoice)
    {
        return $this->db->get_where('detail_invoice', ['id_invoice' => $id_invoice])->result();
    }

    public function jumlah_pesanan_user($id_user)
    {
        return $this->db->where('id_user', $id_user)
            ->count_all_results('tb_pesanan');
    }
}
