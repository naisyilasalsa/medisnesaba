<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dokumentasi_piket extends CI_Controller
{
  public function __construct()
  {
    parent::__construct();
    $this->load->library('session');
    $this->load->helper('url');
    $this->load->model('Dokumentasi_piket_model');
    if ($this->session->userdata('role_id') != '1') {
      redirect('auth/login');
    }
  }

  public function index()
  {
    $data['dokumentasi'] = $this->Dokumentasi_piket_model->get_all_dokumentasi();
    $this->load->view('templates_admin/header');
    $this->load->view('templates_admin/sidebar');
    $this->load->view('admin/dokumentasi_piket', $data);
    $this->load->view('templates_admin/footer');
    // print_r($data);
  }

  // public function upload_dokumentasi()
  // {
  //   $this->load->library('upload');
  //   $config['upload_path'] = './uploads/';
  //   $config['allowed_types'] = 'jpg|jpeg|png|gif|mp4|avi|mov';
  //   $config['max_size'] = 15000;

  //   $this->upload->initialize($config);

  //   $files = $_FILES['file'];
  //   $uploaded_gambar = [];
  //   $uploaded_video = [];

  //   $count = count($files['name']);
  //   for ($i = 0; $i < $count; $i++) {
  //     $_FILES['file_temp']['name'] = $files['name'][$i];
  //     $_FILES['file_temp']['type'] = $files['type'][$i];
  //     $_FILES['file_temp']['tmp_name'] = $files['tmp_name'][$i];
  //     $_FILES['file_temp']['error'] = $files['error'][$i];
  //     $_FILES['file_temp']['size'] = $files['size'][$i];

  //     if ($this->upload->do_upload('file_temp')) {
  //       $filename = $this->upload->data('file_name');
  //       $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
  //       if (in_array($ext, ['mp4', 'avi', 'mov'])) {
  //         $uploaded_video[] = $filename;
  //       } else {
  //         $uploaded_gambar[] = $filename;
  //       }
  //     }
  //   }

  //   public function upload_dokumentasi()
  // {
  //     // Pastikan form menggunakan enctype="multipart/form-data"
  //     if (!isset($_FILES['file']) || empty($_FILES['file']['name'][0])) {
  //         echo json_encode([
  //             'status' => 'error',
  //             'message' => 'Tidak ada file yang diupload.'
  //         ]);
  //         return;
  //     }

  //     $this->load->library('upload');

  //     $config['upload_path'] = './uploads/';
  //     $config['allowed_types'] = 'jpg|jpeg|png|gif|mp4|avi|mov';
  //     $config['max_size'] = 15000; // dalam KB

  //     $files = $_FILES['file'];
  //     $uploaded_gambar = [];
  //     $uploaded_video = [];
  //     $errors = [];

  //     $count = count($files['name']);

  //     for ($i = 0; $i < $count; $i++) {
  //         $_FILES['file_temp']['name'] = $files['name'][$i];
  //         $_FILES['file_temp']['type'] = $files['type'][$i];
  //         $_FILES['file_temp']['tmp_name'] = $files['tmp_name'][$i];
  //         $_FILES['file_temp']['error'] = $files['error'][$i];
  //         $_FILES['file_temp']['size'] = $files['size'][$i];

  //         $this->upload->initialize($config);

  //         if (!$this->upload->do_upload('file_temp')) {
  //             // Tangani error upload file ke-i
  //             $errors[] = [
  //                 'file' => $files['name'][$i],
  //                 'error' => $this->upload->display_errors('', '')
  //             ];
  //         } else {
  //             // Upload berhasil
  //             $data = $this->upload->data();
  //             $file_ext = strtolower(pathinfo($data['file_name'], PATHINFO_EXTENSION));

  //             if (in_array($file_ext, ['jpg', 'jpeg', 'png', 'gif'])) {
  //                 $uploaded_gambar[] = $data['file_name'];
  //             } elseif (in_array($file_ext, ['mp4', 'avi', 'mov'])) {
  //                 $uploaded_video[] = $data['file_name'];
  //             }
  //         }
  //     }

  //     // Kembalikan hasil
  //     echo json_encode([
  //         'status' => empty($errors) ? 'success' : 'partial_success',
  //         'uploaded_images' => $uploaded_gambar,
  //         'uploaded_videos' => $uploaded_video,
  //         'errors' => $errors
  //     ]);
  // }


  //     $data = [
  //       'hari' => $this->input->post('hari'),
  //       'tanggal' => $this->input->post('tanggal'),
  //       'nama_petugas' => $this->input->post('nama_petugas'),
  //       'keterangan' => $this->input->post('keterangan'),
  //       'gambar' => implode(',', $uploaded_gambar),
  //       'video' => implode(',', $uploaded_video)
  //     ];

  //     $this->Dokumentasi_piket_model->insert($data);
  //     {
  //         return $this->db->insert('dokumentasi_piket', $data);
  //         $this->session->set_flashdata('success', 'Dokumentasi piket berhasil diupload!');
  //         redirect('admin/dokumentasi_piket');
  //     }
  //   }

  public function upload_dokumentasi()
  {
    // Pastikan form menggunakan enctype="multipart/form-data"
    if (!isset($_FILES['file']) || empty($_FILES['file']['name'][0])) {
      $this->session->set_flashdata('error', 'Tidak ada file yang diupload.');
      redirect('admin/dokumentasi_piket');
      return;
    }



    $config['upload_path'] = FCPATH . './uploads/';
    $config['allowed_types'] = 'jpg|jpeg|png|gif|mp4|avi|mov';
    $config['max_size'] = 15000;

    $this->load->library('upload', $config);

    $this->upload->initialize($config);

    $files = $_FILES['gambar'];
    $uploaded_gambar = [];
    $uploaded_video = [];
    $errors = [];

    $count = count($files['name']);

    for ($i = 0; $i < $count; $i++) {
      $_FILES['upload']['name'] = $files['name'][$i];
      $_FILES['upload']['type'] = $files['type'][$i];
      $_FILES['upload']['tmp_name'] = $files['tmp_name'][$i];
      $_FILES['upload']['error'] = $files['error'][$i];
      $_FILES['upload']['size'] = $files['size'][$i];


      if (!$this->upload->do_upload('upload')) {
        $errors[] = [
          'file' => $files['name'][$i],
          'error' => $this->upload->display_errors('', '')
        ];
      } else {
        $data = $this->upload->data();
        $file_ext = strtolower(pathinfo($data['file_name'], PATHINFO_EXTENSION));

        if (in_array($file_ext, ['jpg', 'jpeg', 'png', 'gif'])) {
          $uploaded_gambar[] = $data['file_name'];
        } elseif (in_array($file_ext, ['mp4', 'avi', 'mov'])) {
          $uploaded_video[] = $data['file_name'];
        }
      }
    }

    // Siapkan data untuk disimpan ke database
    $data = [
      'hari' => $this->input->post('hari'),
      'tanggal' => $this->input->post('tanggal'),
      'nama_petugas' => $this->input->post('nama_petugas'),
      'keterangan' => $this->input->post('keterangan'),
      'gambar' => implode(',', $uploaded_gambar),
      'video' => implode(',', $uploaded_video)
    ];

    // Simpan ke database
    $this->Dokumentasi_piket_model->insert_dokumentasi($data);

    // Beri notifikasi ke user
    if (empty($errors)) {
      $this->session->set_flashdata('success', 'Dokumentasi piket berhasil diupload!');
    } else {
      $this->session->set_flashdata('warning', 'Beberapa file gagal diupload: ' . json_encode($errors));
    }

    redirect('admin/dokumentasi_piket');
  }

  public function f_upload_foto()
  {

    // echo json_encode($data) ;

    $path = FCPATH . "uploads/";

    $config['upload_path']      = $path;
    $config['allowed_types']    = 'jpg|jpeg|png';
    $config['max_size']         = 20000;
    // $config['file_name']        = 'filename.jpg';
    $config['overwrite']        = true;
    // $config['max_width']     = 1024;
    // $config['max_height']    = 768;

    $this->load->library('upload', $config);
    $this->upload->initialize($config);
    $this->upload->do_upload('nfileUpload');

    if ($this->upload->do_upload('nfileUpload')) {
      //Get uploaded file information
      $file      = $this->upload->data()['full_path'];
      $file_name = $this->upload->data()['file_name'];


      $data = [
        'hari' => $this->input->post('hari'),
        'tanggal' => $this->input->post('tanggal'),
        'nama_petugas' => $this->input->post('nama_petugas'),
        'keterangan' => $this->input->post('keterangan'),
        'gambar' => $file_name,
        'video' => $file_name
      ];

      // Udah ges.. tinggal nanti responsenya di view ntar disesuaikan yaa
      $this->Dokumentasi_piket_model->insert_dokumentasi($data);

      $return = array('result' => 'success', 'file' => $this->upload->data(), 'error' => '', 'nf' => $file);
      echo json_encode($return);
    } else {
      $return = array('result' => 'failed', 'file' => '', 'error' => $this->upload->display_errors());
      echo json_encode($return);
    }
  }

  public function delete($id)
  {
    $data = $this->Dokumentasi_piket_model->get_by_id($id);

    foreach (explode(',', $data->gambar) as $g) {
      if ($g) unlink('./uploads/' . $g);
    }

    foreach (explode(',', $data->video) as $v) {
      if ($v) unlink('./uploads/' . $v);
    }

    $this->Dokumentasi_piket_model->delete($id);
    $this->session->set_flashdata('success', 'Dokumentasi berhasil dihapus.');
    redirect('admin/dokumentasi_piket');
  }

  public function edit($id)
  {
    $data['dokumentasi'] = $this->Dokumentasi_piket_model->get_by_id($id);
    echo json_encode($data['dokumentasi']);
  }

  public function update()
{
    $id = $this->input->post('id');
    $old = $this->Dokumentasi_piket_model->getById($id); // Ambil data lama dari DB

    // Ambil gambar dan video lama sebagai array
    $gambar_lama = explode(',', $old->gambar);
    $video_lama = explode(',', $old->video);

    // Ambil nama-nama file yang akan dihapus dari form (jika ada)
    $hapus_gambar = isset($_POST['gambar_dihapus']) ? explode(',', $this->input->post('gambar_dihapus')) : [];
    $hapus_video = isset($_POST['video_dihapus']) ? explode(',', $this->input->post('video_dihapus')) : [];

    // Hapus file gambar dari server
    foreach ($hapus_gambar as $g) {
        if ($g && file_exists(FCPATH . 'uploads/' . $g)) {
            unlink(FCPATH . 'uploads/' . $g);
        }
    }

    // Hapus file video dari server
    foreach ($hapus_video as $v) {
        if ($v && file_exists(FCPATH . 'uploads/' . $v)) {
            unlink(FCPATH . 'uploads/' . $v);
        }
    }

    // Hapus file yang dihapus dari array lama
    $gambar_lama = array_diff($gambar_lama, $hapus_gambar);
    $video_lama = array_diff($video_lama, $hapus_video);

    // Siapkan konfigurasi upload
    $config['upload_path'] = './uploads/';
    $config['allowed_types'] = 'jpg|jpeg|png|gif|mp4|avi|mov';
    $config['encrypt_name'] = TRUE;
    $config['max_size'] = 15000;

    $this->load->library('upload', $config);

    $new_gambar = [];
    $new_video = [];

    // Proses file upload baru
    if (!empty($_FILES['file']['name'][0])) {
        $count = count($_FILES['file']['name']);
        for ($i = 0; $i < $count; $i++) {
            $_FILES['upload']['name'] = $_FILES['file']['name'][$i];
            $_FILES['upload']['type'] = $_FILES['file']['type'][$i];
            $_FILES['upload']['tmp_name'] = $_FILES['file']['tmp_name'][$i];
            $_FILES['upload']['error'] = $_FILES['file']['error'][$i];
            $_FILES['upload']['size'] = $_FILES['file']['size'][$i];

            $this->upload->initialize($config);
            if ($this->upload->do_upload('upload')) {
                $filename = $this->upload->data('file_name');
                $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
                if (in_array($ext, ['mp4', 'avi', 'mov'])) {
                    $new_video[] = $filename;
                } else {
                    $new_gambar[] = $filename;
                }
            }
        }
    }

    // Data yang akan diupdate
    $data = [
        'hari' => $this->input->post('hari'),
        'tanggal' => $this->input->post('tanggal'),
        'nama_petugas' => $this->input->post('nama_petugas'),
        'keterangan' => $this->input->post('keterangan'),
        'gambar' => implode(',', array_merge($gambar_lama, $new_gambar)),
        'video' => implode(',', array_merge($video_lama, $new_video))
    ];

    $this->Dokumentasi_piket_model->update($id, $data); // Pastikan method ini ada di model

    $this->session->set_flashdata('success', 'Dokumentasi berhasil diupdate.');
    redirect('admin/dokumentasi_piket');
}

}
