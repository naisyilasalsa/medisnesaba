<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dokumentasi_agenda extends CI_Controller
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
    $this->load->model('Dokumentasi_agenda_model');
  }

  // Menampilkan halaman dengan riwayat dokumentasi
  public function index()
  {
    $q = $this->input->get('q');

    if (!empty($q)) {
      $this->db->like('nama_kegiatan', $q); // bisa ganti ke kolom lain jika mau
    }
     $data['agenda'] = $this->db->get('tb_agenda')->result_array();
    $data['dokumentasi'] = $this->Dokumentasi_agenda_model->get_all_dokumentasi();
    $this->load->view('templates_admin/header');
    $this->load->view('templates_admin/sidebar');
    $this->load->view('admin/dokumentasi_agenda', $data);
    $this->load->view('templates_admin/footer');
  }


  public function upload_dokumentasi()
  {
    // Memuat library upload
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
      $id_agenda = $this->input->post('nama_kegiatan');
      $agenda = $this->db->get_where('tb_agenda', ['id_agenda' => $id_agenda])->row_array();

      $data = [
        'nama_kegiatan' => $agenda['kegiatan'], // nama kegiatan asli
        'tempat'        => $agenda['tempat'],
        'tanggal'       => $agenda['tanggal'],
        'keterangan'    => $this->input->post('keterangan'),
        'gambar'        => implode(',', $uploaded_gambar),
        'video'         => implode(',', $uploaded_video),
        'created_at'    => date('Y-m-d H:i:s'),
      ];


      // Insert data ke database
      $this->db->insert('dokumentasi_agenda', $data);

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
    redirect('admin/dokumentasi_agenda');
  }



  // Menghapus dokumentasi berdasarkan ID
  public function delete($id)
  {
    $dokumentasi = $this->Dokumentasi_agenda_model->get_dokumentasi_by_id($id);

    // Menghapus gambar dari folder
    $gambar_array = explode(',', $dokumentasi->gambar);
    foreach ($gambar_array as $g) {
      unlink('./uploads/' . $g); // Menghapus file gambar dari folder uploads
    }

    // Menghapus data dokumentasi dari database
    $ok = $this->Dokumentasi_agenda_model->delete_dokumentasi($id);
    if ($ok) {
      $this->session->set_flashdata('sukses', 'Dokumentasi berhasil dihapus!');
    } else {
      $this->session->set_flashdata('gagal', 'Gagal menghapus dokumentasi.');
    }
    redirect('admin/dokumentasi_agenda');
  }

  public function edit($id)
  {
    $data['dokumentasi'] = $this->Dokumentasi_agenda_model->get_dokumentasi_by_id($id);
    echo json_encode($data['dokumentasi']); // Mengembalikan data dokumentasi dalam format JSON
  }

  public function update()
  {

    $id = $this->input->post('id');
    $data = [
      'nama_kegiatan' => $this->input->post('nama_kegiatan'),
      'tempat' => $this->input->post('tempat'),
      'tanggal' => $this->input->post('tanggal'),
      'keterangan' => $this->input->post('keterangan')
    ];

    // Ambil data lama
    $gambar_lama = $this->Dokumentasi_agenda_model->get_dokumentasi_by_id($id);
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
    if ($this->Dokumentasi_agenda_model->update_dokumentasi($id, $data)) {
      $this->session->set_flashdata('sukses', 'Dokumentasi berhasil diupdate!');
    } else {
      $this->session->set_flashdata('gagal', 'Gagal update dokumentasi.');
    }
    redirect('admin/dokumentasi_agenda');
  }

  public function get_agenda($id)
{
    $agenda = $this->db->get_where('tb_agenda', ['id_agenda' => $id])->row_array();
    echo json_encode($agenda);
}

}
