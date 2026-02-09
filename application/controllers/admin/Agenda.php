<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Agenda extends CI_Controller
{

  public function __construct()
  {
    parent::__construct();
    $this->load->model('Model_agenda');
    if ($this->session->userdata('role_id') != '1') {
      redirect('auth/login');
    }
  }

  public function index()
  {
    $q = $this->input->get('q');

    if (!empty($q)) {
      $this->db->like('kegiatan', $q); // bisa ganti ke kolom lain jika mau
    }
    $data['title'] = 'Manajemen Agenda';
    $data['agenda'] = $this->Model_agenda->getAll();
    $this->load->view('templates_admin/header');
    $this->load->view('templates_admin/sidebar');
    $this->load->view('admin/agenda', $data);
    $this->load->view('templates_admin/footer');
  }

  public function tambah()
  {
    // Ambil data form
    $materi_files = [];
    if (!empty($_FILES['materi']['name'][0])) {
      $files_count = count($_FILES['materi']['name']);

      // Proses upload untuk setiap file
      $this->load->library('upload');

      for ($i = 0; $i < $files_count; $i++) {
        $_FILES['file']['name'] = $_FILES['materi']['name'][$i];
        $_FILES['file']['type'] = $_FILES['materi']['type'][$i];
        $_FILES['file']['tmp_name'] = $_FILES['materi']['tmp_name'][$i];
        $_FILES['file']['error'] = $_FILES['materi']['error'][$i];
        $_FILES['file']['size'] = $_FILES['materi']['size'][$i];

        $config['upload_path'] = './uploads/';
        $config['allowed_types'] = 'jpg|jpeg|png|gif|pdf|ppt|pptx|mp4|avi';
        $config['max_size'] = 20480; // max 20MB
        $config['encrypt_name'] = TRUE; // untuk hindari nama ganda

        // Set ulang konfigurasi
        $this->upload->initialize($config);

        if ($this->upload->do_upload('file')) {
          $uploaded_data = $this->upload->data();
          $materi_files[] = $uploaded_data['file_name'];
        } else {
          $this->session->set_flashdata('error', 'Gagal mengupload materi: ' . $this->upload->display_errors());
          redirect('admin/agenda');
        }
      }

      // Simpan data agenda ke database
      $data = [
        'tanggal' => $this->input->post('tanggal'),
        'waktu' => $this->input->post('waktu_mulai') . ' - ' . $this->input->post('waktu_selesai'),
        'kegiatan' => $this->input->post('kegiatan'),
        'tempat' => $this->input->post('tempat'),
        'materi' => implode(',', $materi_files)  // Simpan nama file sebagai string terpisah dengan koma
      ];

      $this->Model_agenda->insert($data);
      $this->session->set_flashdata('success', 'Agenda berhasil ditambahkan!');
      redirect('admin/agenda');
    }
  }


  public function edit($id)
  {
    $data['title'] = 'Edit Agenda';
    $data['agenda'] = $this->db->get_where('tb_agenda', ['id_agenda' => $id])->row_array();

    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar');
    $this->load->view('admin/edit_agenda', $data);
    $this->load->view('templates/footer');
  }


  // public function update()
  // {
  //   $id = $this->input->post('id_agenda'); // Ambil dari input form

  //   $waktu = $this->input->post('waktu_mulai') . ' - ' . $this->input->post('waktu_selesai');

  //   $data = [
  //     'tanggal' => $this->input->post('tanggal'),
  //     'waktu' => $waktu,
  //     'kegiatan' => $this->input->post('kegiatan'),
  //     'tempat' => $this->input->post('tempat'),
  //     'materi' => $this->input->post('materi'),
  //   ];

  //   $this->db->where('id_agenda', $id);
  //   $update = $this->db->update('tb_agenda', $data);

  //   if ($update) {
  //     $this->session->set_flashdata('sukses', 'Agenda berhasil diperbarui!');
  //   } else {
  //     $this->session->set_flashdata('gagal', 'Gagal memperbarui agenda. Silakan coba lagi.');
  //   }
  //   redirect('admin/agenda');
  // }

  public function update()
  {
    $id = $this->input->post('id_agenda');
    $waktu = $this->input->post('waktu_mulai') . ' - ' . $this->input->post('waktu_selesai');
    $materi_files = [];

    // Cek apakah ada file baru yang diunggah
    if (!empty($_FILES['materi']['name'][0])) {
      $this->load->library('upload');
      $files_count = count($_FILES['materi']['name']);

      for ($i = 0; $i < $files_count; $i++) {
        $_FILES['file']['name']     = $_FILES['materi']['name'][$i];
        $_FILES['file']['type']     = $_FILES['materi']['type'][$i];
        $_FILES['file']['tmp_name'] = $_FILES['materi']['tmp_name'][$i];
        $_FILES['file']['error']    = $_FILES['materi']['error'][$i];
        $_FILES['file']['size']     = $_FILES['materi']['size'][$i];

        $config['upload_path']   = './uploads/';
        $config['allowed_types'] = 'jpg|jpeg|png|gif|pdf|ppt|pptx|mp4|avi|webm|ogg';
        $config['max_size']      = 20480; // 20MB
        $config['encrypt_name']  = TRUE;

        $this->upload->initialize($config);

        if ($this->upload->do_upload('file')) {
          $uploaded_data = $this->upload->data();
          $materi_files[] = $uploaded_data['file_name'];
        } else {
          $this->session->set_flashdata('gagal', 'Upload gagal: ' . $this->upload->display_errors());
          redirect('admin/agenda');
          return;
        }
      }

      // Gabungkan semua nama file jadi satu string
      $materi_str = implode(',', $materi_files);
    } else {
      // Tidak ada upload baru, ambil materi lama dari database
      $existing = $this->db->get_where('tb_agenda', ['id_agenda' => $id])->row();
      $materi_str = $existing->materi;
    }

    // Data untuk update
    $data = [
      'tanggal'  => $this->input->post('tanggal'),
      'waktu'    => $waktu,
      'kegiatan' => $this->input->post('kegiatan'),
      'tempat'   => $this->input->post('tempat'),
      'materi'   => $materi_str
    ];

    $this->db->where('id_agenda', $id);
    $update = $this->db->update('tb_agenda', $data);

    if ($update) {
      $this->session->set_flashdata('sukses', 'Agenda berhasil diperbarui!');
    } else {
      $this->session->set_flashdata('gagal', 'Gagal memperbarui agenda.');
    }

    redirect('admin/agenda');
  }





  public function hapus($id)
  {
    $this->load->model('Model_agenda'); // pastikan model sudah diload
    $deleted = $this->Model_agenda->hapus($id); // pastikan fungsi ini return true/false

    if ($deleted) {
      $this->session->set_flashdata('sukses', 'Agenda berhasil dihapus!');
    } else {
      $this->session->set_flashdata('gagal', 'Gagal menghapus agenda.');
    }
    redirect('admin/agenda');
  }
}
