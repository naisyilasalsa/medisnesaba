<?php
defined('BASEPATH') or exit('No direct script access allowed');
/**
 * @property CI_Input $input
 * @property CI_Loader $load
 * @property CI_Upload $upload
 * @property CI_Form_validation $form_validation
 * @property CI_DB_query_builder $db
 * @property Model_obat $Model_obat
 */
ini_set('display_errors', 1);
error_reporting(E_ALL);

class Obat extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Model_obat');
        $this->load->library('form_validation');
        if ($this->session->userdata('role_id') != '1') {
            redirect('auth/login');
        }
    }

    public function index()
    {
        $data['obat'] = $this->Model_obat->get_all_obat();
        $this->load->view('templates_admin/header');
        $this->load->view('templates_admin/sidebar');
        $this->load->view('admin/master_obat', $data);
        $this->load->view('templates_admin/footer');
    }

    // public function get_data_c()
    // {
    //     $sqldata = $this->Model_obat->get_data_m()->result();
    //     echo json_encode($sqldata);
    // }

    public function get_data_c()
    {
        $search         = $this->input->post('search')['value'];
        $limit          = $this->input->post('length');
        $start          = $this->input->post('start');
        $order_index    = $this->input->post('order')[0]['column'];
        $order_field    = $this->input->post('columns')[$order_index]['data'];
        $order_ascdesc  = $this->input->post('order')[0]['dir'];
        $draw           = $this->input->post('draw');

        // Ambil data dari model
        $data_obat = $this->Model_obat->get_data_m($search, $limit, $start, $order_index, $order_field, $order_ascdesc, $draw);

        // Kembalikan hasil sesuai format DataTables
        $callback = array(
            'draw' => intval($draw),
            'recordsTotal' => $data_obat['recordsTotal'],
            'recordsFiltered' => $data_obat['recordsFiltered'],
            'data' => $data_obat['data']
        );

        echo json_encode($callback);
    }



    public function delete_obat_c()
    {
        $id = $this->input->post('id');
        $deleted = $this->Model_obat->delete_obat_m($id); // sesuaikan dengan model kamu

        if ($deleted) {
            echo json_encode([
                'status' => 'success',
                'message' => 'Obat berhasil dihapus.'
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Gagal menghapus obat.'
            ]);
        }
    }


    public function tambah_aksi()
    {
        $this->load->library('upload');
        $config['upload_path']   = './uploads/';
        $config['allowed_types'] = 'jpg|jpeg|png|gif';
        $config['max_size']      = 2048;

        $this->upload->initialize($config);

        $gambar = 'default.png'; // default

        if (!empty($_FILES['gambar']['name'])) {
            if ($this->upload->do_upload('gambar')) {
                $file_data = $this->upload->data();
                $gambar = $file_data['file_name'];
            } else {
                $this->session->set_flashdata('error', $this->upload->display_errors('', ''));
                redirect('admin/obat'); // atau ganti sesuai kebutuhan
            }
        }
        $data = [
            'nama_obat'           => $this->input->post('nama_obat'),
            'fungsi'              => $this->input->post('fungsi'),
            'stok'                => $this->input->post('stok'),
            'tanggal_masuk'       => $this->input->post('tanggal_masuk'),
            'tanggal_kadaluarsa'  => $this->input->post('tanggal_kadaluarsa'),
            'gambar'              => $gambar
        ];

        // Simpan ke database
        if ($this->Model_obat->insert_obat($data)) {
            $this->session->set_flashdata('sukses', 'Obat berhasil ditambahkan!');
        } else {
            $this->session->set_flashdata('gagal', 'Gagal menambahkan obat ke database.');
        }

        // Flashdata dan redirect
        // $this->session->set_flashdata('success', 'Obat berhasil ditambahkan!');
        redirect('admin/obat');
    }

    public function edit_obat($id)
    {

        // echo "string";

        $data['obat'] = $this->db->get_where('tb_obat', ['id' => $id])->row_array();

        $this->form_validation->set_rules('nama_obat', 'Nama Obat', 'required');
        $this->form_validation->set_rules('fungsi', 'Fungsi', 'required');
        $this->form_validation->set_rules('stok', 'Stok', 'required');
        $this->form_validation->set_rules('tanggal_masuk', 'Tanggal Masuk', 'required');
        $this->form_validation->set_rules('tanggal_kadaluarsa', 'Tanggal Kadaluarsa', 'required');

        if ($this->form_validation->run() == FALSE) {

            // echo "False";

            $this->load->view('templates_admin/header');
            $this->load->view('templates_admin/sidebar');
            $this->load->view('admin/edit_obat', $data);
            $this->load->view('templates_admin/footer');
        } else {

            // echo "True";
            $update_data = [
                'nama_obat' => $this->input->post('nama_obat'),
                'fungsi' => $this->input->post('fungsi'),
                'stok' => $this->input->post('stok'),
                'tanggal_kadaluarsa' => $this->input->post('tanggal_kadaluarsa')
            ];

            // Upload gambar jika ada perubahan
            if (!empty($_FILES['gambar']['name'])) {
                $config['upload_path'] = './uploads/';
                $config['allowed_types'] = 'jpg|jpeg|png';
                $this->load->library('upload', $config);

                if ($this->upload->do_upload('gambar')) {
                    $update_data['gambar'] = $this->upload->data('file_name');
                }
            }

            $this->Model_obat->update_obat($id, $update_data);
            redirect('admin/obat/index');
            // redirect('admin/dashboard');
        }
    }

    public function hapus($id)
    {
        $where = array('id' => $id);
        $this->Model_obat->hapus_data($where, 'tb_obat');
        redirect('admin/obat/index');
    }
    public function f_get_data_edit_c()
    {
        $id = $this->input->post('id');
        $row = $this->Model_obat->get_by_id($id);
        // kirim array untuk konsistensi dengan response[0].xxx
        echo json_encode([$row]);
    }

    // Simpan perubahan data obat + upload gambar (AJAX)
    public function edit_obat_c()
    {
        $id             = $this->input->post('id');
        $nama_obat      = $this->input->post('nama_obat');
        $fungsi         = $this->input->post('fungsi');
        $stok           = $this->input->post('stok');
        $tanggal_masuk  = $this->input->post('tanggal_masuk');
        $tanggal_exp    = $this->input->post('tanggal_kadaluarsa');

        // siapkan data dasar
        $data = [
            'nama_obat'          => $nama_obat,
            'fungsi'             => $fungsi,
            'stok'               => $stok,
            'tanggal_masuk'      => $tanggal_masuk,
            'tanggal_kadaluarsa' => $tanggal_exp,
        ];

        // jika ada gambar baru
        if (!empty($_FILES['gambar']['name'])) {
            $config['upload_path']   = './uploads/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['max_size']      = 2048;
            $config['file_name']     = 'obat_' . $id . '_' . time();

            $this->upload->initialize($config);
            if ($this->upload->do_upload('gambar')) {
                // hapus gambar lama
                $old = $this->Model_obat->get_by_id($id);
                if ($old && !empty($old->gambar) && file_exists('./uploads/obat/' . $old->gambar)) {
                    unlink('./uploads/obat/' . $old->gambar);
                }
                // simpan nama file baru
                $data['gambar'] = $this->upload->data('file_name');
            } else {
                echo json_encode(['status' => 'error', 'message' => $this->upload->display_errors()]);
                return;
            }
        }

        // update
        $updated = $this->Model_obat->edit_obat_m($id, $data);
        echo json_encode($updated > 0 ? 1 : 0);
    }
}
