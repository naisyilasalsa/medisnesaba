 <?php
    defined('BASEPATH') or exit('No direct script access allowed');

    class Anggota extends CI_Controller
    {

        public function __construct()
        {
            parent::__construct();
            $this->load->model('Model_anggota');
            $this->load->library('upload');
            $this->load->library('session');
            $this->load->library('excel'); // Pastikan PHPSpreadsheet sudah terinstall
            if ($this->session->userdata('role_id') != '1') {
                redirect('auth/login');
            }
        }

        // Tampilkan halaman data anggota
        public function index()
        {
            $angkatan = $this->input->get('angkatan');

            if ($angkatan) {
                $data['anggota'] = $this->Model_anggota->get_anggota_by_angkatan($angkatan);
            } else {
                $data['anggota'] = $this->Model_anggota->get_all_anggota();
            }

            $data['angkatan_terpilih'] = $angkatan;

            $data['jurusan'] = [
                "TK",
                "TEI",
                "OTO",
                "MEKA",
                "TJKT",
                "DKV",
                "PPLG",
                "BP",
                "BB"
            ];


            $data['angkatan'] = $this->Model_anggota->get_angkatan();
            $this->load->view('templates_admin/header');
            $this->load->view('templates_admin/sidebar');
            $this->load->view('admin/anggota', $data);
            $this->load->view('templates_admin/footer');
        }

        public function edit_agt_c()
        {
            $id                 = $this->input->post('id_anggota');
            $nama_lengkap       = $this->input->post('nama_lengkap');
            $jurusan            = $this->input->post('jurusan');
            $angkatan           = $this->input->post('angkatan');

            $sqldata = $this->Model_anggota->edit_anggota_m($id, $nama_lengkap, $jurusan, $angkatan);
            echo json_encode($sqldata);
        }

        // public function get_data_c() {
        //     $sqldata = $this->Model_anggota->get_all_anggota();
        //     echo json_encode($sqldata);
        // }

        public function get_data_c()
        {
            $angkatan = $this->input->post('angkatan');

            // Sesuaikan logika query
            if (!empty($angkatan)) {
                $this->db->where('angkatan', $angkatan);
            }
            $search         = $_POST['search']['value'];
            $limit          = $_POST['length'];
            $start          = $_POST['start'];
            $order_index    = $_POST['order'][0]['column'];
            $order_field    = $_POST['columns'][$order_index]['data'];
            $order_ascdesc  = $_POST['order'][0]['dir'];
            $draw              = $_POST['draw'];

            $sql_data = $this->Model_anggota->get_data_m($search, $limit, $start, $order_index, $order_field, $order_ascdesc, $draw, $angkatan);

            echo json_encode($sql_data);
        }

        // public function get_data_c()
        // {
        //     $angkatan = $this->input->post('angkatan');

        //     if (!empty($angkatan)) {
        //         $sqldata = $this->Model_anggota->get_anggota_by_angkatan($angkatan);
        //     } else {
        //         $sqldata = $this->Model_anggota->get_all_anggota();
        //     }

        //     echo json_encode($sqldata);
        // }



        // Tambah angkatan baru dan import file Excel
        public function tambah_angkatan()
        {
            $tahun_angkatan = $this->input->post('tahun_angkatan');

            // Cek apakah angkatan sudah ada
            if ($this->Model_anggota->cek_angkatan($tahun_angkatan)) {
                echo json_encode(['status' => 'error', 'message' => 'Angkatan sudah ada.']);
                return;
            }

            // Upload file Excel
            $config['upload_path']   = './uploads/';
            $config['allowed_types'] = 'xls|xlsx';
            $config['max_size']      = 2048;
            $this->load->library('upload', $config);

            if (!$this->upload->do_upload('file_excel')) {
                echo json_encode(['status' => 'error', 'message' => $this->upload->display_errors('', '')]);
                return;
            }

            $file_path = './uploads/' . $this->upload->data('file_name');

            // Load spreadsheet
            try {
                $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file_path);
                $sheet = $spreadsheet->getActiveSheet()->toArray();

                foreach ($sheet as $index => $row) {
                    if ($index == 0) continue;
                    $data = [
                        'nama_lengkap' => $row[0],
                        'jurusan'      => $row[1],
                        'angkatan'     => $tahun_angkatan
                    ];
                    $this->Model_anggota->insert_anggota($data);
                }

                // Tambahkan tahun angkatan
                $this->Model_anggota->insert_angkatan($tahun_angkatan);

                echo json_encode(['status' => 'success', 'message' => 'Angkatan dan anggota berhasil ditambahkan.']);
            } catch (Exception $e) {
                echo json_encode(['status' => 'error', 'message' => 'File Excel tidak valid.']);
            }
        }


        // Edit anggota
        // public function edit($id) {
        //     $data['anggota'] = $this->Model_anggota->get_by_id($id);
        //     $this->load->view('admin/edit_anggota', $data);
        // }

        // Proses update data anggota
        public function update()
        {
            $id = $this->input->post('id_anggota');
            $data = [
                'nama_lengkap' => $this->input->post('nama_lengkap'),
                'jurusan'      => $this->input->post('jurusan'),
                'angkatan'     => $this->input->post('angkatan')
            ];

            $this->Model_anggota->update_anggota($id, $data);
            $this->session->set_flashdata('success', 'Data anggota berhasil diperbarui.');
            redirect('admin/anggota');
        }
        public function update_anggota()
        {
            $id_anggota     = $this->input->post('id_anggota');
            $nama_lengkap   = $this->input->post('nama_lengkap');
            $jurusan        = $this->input->post('jurusan');
            $angkatan       = $this->input->post('angkatan');

            $data = [
                'nama_lengkap' => $nama_lengkap,
                'jurusan'      => $jurusan,
                'angkatan'     => $angkatan
            ];

            $this->db->where('id_anggota', $id_anggota);
            $update = $this->db->update('tb_anggota', $data);

            if ($update) {
                echo json_encode(['status' => 'success']);
            } else {
                echo json_encode(['status' => 'error']);
            }
        }



        // Hapus anggota
        public function hapus($id)
        {
            $this->Model_anggota->delete_anggota($id);
            $this->session->set_flashdata('success', 'Anggota berhasil dihapus.');
            redirect('admin/anggota');
        }

        public function tambah_anggota()
        {
            $data = [
                'nama_lengkap' => $this->input->post('nama_lengkap'),
                'jurusan' => $this->input->post('jurusan'),
                'angkatan' => $this->input->post('angkatan')
            ];

            if ($this->Model_anggota->insert_anggota($data)) {
                redirect('admin/anggota?status=success');
            } else {
                redirect('admin/anggota?status=error');
            }
        }

        public function edit($id)
        {
            $data['anggota'] = $this->Model_anggota->getById($id);
            $this->load->view('admin/edit_jadwal_piket', $data);
        }

        public function f_get_data_edit_c()
        {

            $id_anggota = $this->input->post("id_anggota");

            $sql_data = $this->Model_anggota->f_get_data_edit_m($id_anggota)->result();

            echo json_encode($sql_data);
        }

        public function f_get_data_selector_c()
        {
            $sql_data = $this->Model_anggota->f_get_data_selector_m();

            echo json_encode($sql_data);
        }

        public function f_hapus_anggota_c()
        {
            $id_anggota = $this->input->post("id_anggota");

            $sqldata = $this->Model_anggota->f_hapus_anggota_m($id_anggota);

            echo json_encode($sqldata);
        }

        public function hapus_angkatan($angkatan)
        {
            // Validasi: angkatan harus ada
            $cek = $this->db->get_where('tb_anggota', ['angkatan' => $angkatan])->row();
            if (!$cek) {
                $this->session->set_flashdata('error', 'Angkatan tidak ditemukan.');
                redirect('admin/Anggota');
                return;
            }

            // Hapus semua anggota di angkatan tersebut
            $this->db->delete('tb_anggota', ['angkatan' => $angkatan]);

            // Redirect ke angkatan lain (misalnya angkatan terbaru)
            $angkatan_terakhir = $this->db->select('angkatan')->from('tb_anggota')->order_by('angkatan', 'DESC')->limit(1)->get()->row();

            if ($angkatan_terakhir) {
                $next = $angkatan_terakhir->angkatan;
                $this->session->set_flashdata('success', "Angkatan $angkatan berhasil dihapus.");
                redirect('admin/Anggota?angkatan=' . $next);
            } else {
                $this->session->set_flashdata('success', "Angkatan $angkatan berhasil dihapus.");
                redirect('admin/Anggota');
            }
        }
    }
