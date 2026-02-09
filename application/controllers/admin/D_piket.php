<?php
defined('BASEPATH') or exit('No direct script access allowed');

class D_piket extends CI_Controller
{

  public function __construct()
  {
    parent::__construct();
    $this->load->library('session');
    $this->load->helper('url');
    if ($this->session->userdata('role_id') != '1') {
      redirect('auth/login');
    }
    // }
    $this->load->model('D_piket_model');
  }

  public function index()
  {
    $tanggal_mulai = $this->input->get('tanggal_mulai');
    $tanggal_selesai = $this->input->get('tanggal_selesai');
    $nama_siswa = $this->input->get('nama_siswa');
    $filter_by = $this->input->get('filter_by');

    $data['dokumentasi'] = $this->D_piket_model->get_all_dokumentasi($tanggal_mulai, $tanggal_selesai, $nama_siswa);
    $data['filter'] = [
      'tanggal_mulai' => $tanggal_mulai,
      'tanggal_selesai' => $tanggal_selesai,
      'nama_siswa' => $nama_siswa
    ];
    $data['filter_by'] = $filter_by;
    $data['hari_list'] = $this->D_piket_model->get_all_hari();
    $this->load->view('templates_admin/header');
    $this->load->view('templates_admin/sidebar');
    $this->load->view('admin/d_piket', $data);
    $this->load->view('templates_admin/footer2');
  }


  public function upload_dokumentasi()
  {
    $this->load->library('upload');

    // Konfigurasi upload
    $config['upload_path']   = './uploads/';
    $config['allowed_types'] = 'jpg|jpeg|png|gif|mp4|avi|mov'; // Menambahkan format video
    $config['max_size']      = 15000; // 15MB, sesuaikan jika perlu

    // Inisialisasi konfigurasi upload
    $this->upload->initialize($config);

    // Menangani beberapa file gambar dan video
    $files      = $_FILES['gambar']; // from input name="gambar[]"
    $file_count = count($files['name']);
    $uploaded_gambar = [];
    $uploaded_video  = [];
    $errors = [];

    // Loop untuk mengupload semua file
    for ($i = 0; $i < $file_count; $i++) {
      // Siapkan kembali array $_FILES untuk tiap file
      $_FILES['upload']['name']     = $files['name'][$i];
      $_FILES['upload']['type']     = $files['type'][$i];
      $_FILES['upload']['tmp_name'] = $files['tmp_name'][$i];
      $_FILES['upload']['error']    = $files['error'][$i];
      $_FILES['upload']['size']     = $files['size'][$i];

      // Proses upload file
      if (! $this->upload->do_upload('upload')) {
        // Menyimpan error jika upload gagal
        $errors[] = $this->upload->display_errors('', '');
      } else {
        // Mengambil nama file yang berhasil diupload
        $file = $this->upload->data('file_name');
        $ext  = strtolower(pathinfo($file, PATHINFO_EXTENSION));

        // Tentukan apakah file gambar atau video
        if (in_array($ext, ['mp4', 'avi', 'mov'])) {
          $uploaded_video[] = $file;
        } else {
          $uploaded_gambar[] = $file;
        }
      }
    }

    // Menyimpan data ke database jika ada file yang berhasil diupload
    if (!empty($uploaded_gambar) || !empty($uploaded_video)) {
      // Menyiapkan data untuk insert ke database

      $nama_petugas_arr = $this->input->post('nama_petugas'); // array dari multi-select

      // Gabungkan array jadi string pisah koma
      $nama_petugas = is_array($nama_petugas_arr) ? implode(',', $nama_petugas_arr) : $nama_petugas_arr;

      $data = [
        'hari'          => $this->input->post('hari'),
        'tanggal'       => $this->input->post('tanggal'),
        'nama_petugas'  => $nama_petugas,
        'keterangan'    => $this->input->post('keterangan'),
        'gambar'        => implode(',', $uploaded_gambar),  // Menggabungkan file gambar
        'video'         => implode(',', $uploaded_video),   // Menggabungkan file video
        'created_at'    => date('Y-m-d H:i:s'),             // Tanggal dan waktu upload
      ];

      // Insert data ke database
      $this->db->insert('dokumentasi_piket', $data);

      // Set flashdata untuk sukses
      $this->session->set_flashdata('status', 'success');
      $this->session->set_flashdata('message', 'Dokumentasi berhasil diupload!');
    } else {
      // Jika tidak ada file yang diupload atau semua gagal
      $this->session->set_flashdata('status', 'error');
      $msg = $errors ? implode('<br>', $errors) : 'Tidak ada file yang diupload.';
      $this->session->set_flashdata('message', $msg);
    }

    // Redirect ke halaman dokumentasi agenda setelah upload
    redirect('admin/d_piket');
  }



  // Menghapus dokumentasi berdasarkan ID
  public function delete($id)
  {
    $dokumentasi = $this->D_piket_model->get_dokumentasi_by_id($id);

    // Menghapus gambar dari folder
    $gambar_array = explode(',', $dokumentasi->gambar);
    foreach ($gambar_array as $g) {
      unlink('./uploads/' . $g); // Menghapus file gambar dari folder uploads
    }

    // Menghapus data dokumentasi dari database
    $ok = $this->D_piket_model->delete_dokumentasi($id);
    if ($ok) {
      $this->session->set_flashdata('sukses', 'Dokumentasi berhasil dihapus!');
    } else {
      $this->session->set_flashdata('gagal', 'Gagal menghapus dokumentasi.');
    }
    redirect('admin/d_piket');
  }

  public function edit($id)
  {
    $data['dokumentasi'] = $this->D_piket_model->get_dokumentasi_by_id($id);
    echo json_encode($data['dokumentasi']); // Mengembalikan data dokumentasi dalam format JSON
  }

  public function update()
  {

    $id = $this->input->post('id');
    $nama_petugas_post = $this->input->post('nama_petugas');
    $nama_petugas = is_array($nama_petugas_post) ? implode(', ', $nama_petugas_post) : $nama_petugas_post;

    $data = [
      'hari' => $this->input->post('hari'),
      'tanggal' => $this->input->post('tanggal'),
      'nama_petugas' => $nama_petugas,
      'keterangan' => $this->input->post('keterangan')
    ];

    // Ambil data lama
    $gambar_lama = $this->D_piket_model->get_dokumentasi_by_id($id);
    $gambar_tersisa = [];

    if ($gambar_lama && $gambar_lama->gambar) {
      $gambar_tersisa = explode(',', $gambar_lama->gambar);
    }

    // Gambar yang dihapus
    $gambar_dihapus = explode(',', $this->input->post('gambar_dihapus'));
    foreach ($gambar_dihapus as $file) {
      $file = trim($file);
      if (($key = array_search($file, $gambar_tersisa)) !== false) {
        unset($gambar_tersisa[$key]);
        $path = FCPATH . 'uploads/' . $file;
        if (file_exists($path)) {
          unlink($path);
        }
      }
    }

    // Upload gambar baru
    $uploaded_files = $_FILES['gambar']['name'];
    $new_gambar = [];

    if (!empty($uploaded_files[0])) {
      $config['upload_path'] = './uploads/';
      $config['allowed_types'] = 'jpg|jpeg|png|gif';
      $config['encrypt_name'] = TRUE;

      $this->load->library('upload', $config);

      $files_count = count($_FILES['gambar']['name']);

      for ($i = 0; $i < $files_count; $i++) {
        $_FILES['file']['name']     = $_FILES['gambar']['name'][$i];
        $_FILES['file']['type']     = $_FILES['gambar']['type'][$i];
        $_FILES['file']['tmp_name'] = $_FILES['gambar']['tmp_name'][$i];
        $_FILES['file']['error']    = $_FILES['gambar']['error'][$i];
        $_FILES['file']['size']     = $_FILES['gambar']['size'][$i];

        $this->upload->initialize($config);

        if ($this->upload->do_upload('file')) {
          $upload_data = $this->upload->data();
          $new_gambar[] = $upload_data['file_name'];
        }
      }
    }

    // Gabungkan gambar tersisa + baru
    $final_gambar = array_merge($gambar_tersisa, $new_gambar);
    $data['gambar'] = implode(',', $final_gambar);

    // Update ke DB
    // $this->Dokumentasi_agenda_model->update_dokumentasi($id, $data);
    if ($this->D_piket_model->update_dokumentasi($id, $data)) {
      $this->session->set_flashdata('sukses', 'Dokumentasi berhasil diupdate!');
    } else {
      $this->session->set_flashdata('gagal', 'Gagal update dokumentasi.');
    }
    redirect('admin/d_piket');
  }

  public function get_nama_petugas_ajax()
  {
    $hari = $this->input->post('hari');

    // Ambil data dari view jadwal_view berdasarkan hari
    $this->db->where('hari', $hari);
    $row = $this->db->get('jadwal_view')->row();

    $namaList = [];
    if ($row) {
      // Pecah string nama_siswa yg dipisah <br> menjadi array
      $namaList = array_map('trim', explode('<br>', $row->nama_siswa));
    }

    // Kirim data nama petugas sebagai JSON
    echo json_encode($namaList);
  }
}
