<link href="<?= base_url('assets/lightbox2/css/lightbox.min.css') ?>" rel="stylesheet">

<div class="container-fluid">
  <div class="card mt-3 mb-4 shadow">
    <div class="card-body" style="background-color:rgba(255, 255, 255, 0.59);">
      <h3>Manajemen Agenda</h3>
      <button class="btn btn-sm" style="background-color: #547792; color: white;"
        data-bs-toggle="modal" data-bs-target="#modalTambahAgenda"><i class="fas fa-plus fa-sm"></i> Tambah Agenda</button>
    </div>
  </div>

  <div class="card mt-3 mb-4 shadow">
    <div class="card-body" style="background-color:rgba(255, 255, 255, 0.59);">
      <?php if (!empty($agenda)) : ?>
        <div class="mt-2">
          <table id="tabelAgenda" class="table table-striped table-bordered table-hover text-center">
            <thead class="thead-light">
              <tr style="background-color: #79bfe8;">
                <th class="text-center">NO</th>
                <th class="text-center">TANGGAL</th>
                <th class="text-center">WAKTU</th>
                <th class="text-center">KEGIATAN</th>
                <th class="text-center">TEMPAT</th>
                <th class="text-center">MATERI</th>
                <th class="text-center">AKSI</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1;
              foreach ($agenda as $row): ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td><?= $row['tanggal'] ?></td>
                  <?php
                  $waktu = explode(' - ', $row['waktu']);
                  if (count($waktu) == 2) {
                    $mulai = date('H.i', strtotime($waktu[0]));
                    $selesai = date('H.i', strtotime($waktu[1]));
                    $waktu_format = $mulai . ' - ' . $selesai;
                  } else {
                    $waktu_format = $row['waktu']; // fallback
                  }
                  ?>
                  <td><?= $waktu_format ?></td>
                  <td><?= $row['kegiatan'] ?></td>
                  <td><?= $row['tempat'] ?></td>
                  <td><button class="btn" style="background-color:rgb(36, 105, 158); color: white;"
                      onclick="f_open_materi(<?= $row['id_agenda'] ?>)">Lihat Materi</button></td>
                  <td>
                    <a onclick="f_open_edit(<?= $row['id_agenda'] ?>)" style="background-color: #FFCF50;"
                      class="btn btn-sm"><i class="fas fa-edit text-white"></i></a>
                    <a href="#"
                      onclick="hapusAgenda(<?= $row['id_agenda'] ?>)"
                      class="btn btn-sm" style="background-color: #D84040; color: white;">
                      <i class="fas fa-trash"></i>

                    </a>

                  </td>

                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        <?php else : ?>
          <div class="alert alert-dark" role="alert">
            Belum ada agenda yang terdaftar.
          </div>
        <?php endif; ?>
        </div>
    </div>
  </div>
  <?php if (!empty($agenda)): ?>
    <?php foreach ($agenda as $row): ?>
      <div class="modal fade" id="modalGambar<?= $row['id_agenda'] ?>" tabindex="-1" role="dialog" aria-labelledby="modalLabel<?= $row['id_agenda'] ?>" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
          <div class="modal-content">
            <div class="modal-header" style="background-color: #547792; color: white;">
              <h5 class="modal-title" id="modalLabel<?= $row['id_agenda'] ?>">Materi: <?= $row['kegiatan'] ?></h5>
              <button type="button" class="close" data-bs-dismiss="modal" aria-label="Tutup">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <?php
              $materi = $row['materi'];
              $materi_files = explode(',', $materi);
              ?>

              <?php if (!empty($materi_files[0])): ?>
                <div class="row">
                  <?php foreach ($materi_files as $file): ?>
                    <?php
                    $file_ext = pathinfo($file, PATHINFO_EXTENSION);
                    $is_gambar = in_array(strtolower($file_ext), ['jpg', 'jpeg', 'png', 'gif']);
                    $is_video = in_array(strtolower($file_ext), ['mp4', 'webm', 'ogg']);
                    $is_ppt   = in_array(strtolower($file_ext), ['ppt', 'pptx']);
                    ?>

                    <div class="col-md-4 mb-3">
                      <?php if ($is_gambar): ?>
                        <a href="<?= base_url('uploads/' . $file) ?>" data-lightbox="materi<?= $row['id_agenda'] ?>">
                          <img src="<?= base_url('uploads/' . $file) ?>" class="img-fluid rounded shadow-sm" style="width: 100%; height: auto;">
                        </a>

                      <?php elseif ($is_video): ?>
                        <video class="w-100 rounded shadow-sm" controls>
                          <source src="<?= base_url('uploads/' . $file) ?>" type="video/<?= $file_ext ?>">
                          Browser tidak mendukung tag video.
                        </video>

                      <?php elseif ($is_ppt): ?>
                        <a href="<?= base_url('uploads/' . $file) ?>" class="btn btn-info w-100" target="_blank">Lihat Materi PPT</a>

                      <?php else: ?>
                        <p class="text-muted small">File <strong><?= $file ?></strong> tidak didukung.</p>
                      <?php endif; ?>
                    </div>

                  <?php endforeach; ?>
                </div>

              <?php else: ?>
                <p class="text-muted">Tidak ada file materi diunggah.</p>
              <?php endif; ?>

            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  <?php else: ?>
  <?php endif; ?>
  <?php foreach ($agenda as $row): ?>
    <div class="modal fade" id="modaledit<?= $row['id_agenda'] ?>" tabindex="-1">
      <div class="modal-dialog">
        <div class="modal-content">
          <form action="<?= base_url('admin/agenda/update/' . $row['id_agenda']) ?>" method="POST" enctype="multipart/form-data">
            <div class="modal-header" style="background-color: #547792; color: white;">
              <h5 class="modal-title">EDIT AGENDA</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">

              <input type="hidden" name="id_agenda" id="id_agenda" value="<?= $row['id_agenda'] ?>">

              <div class="mb-3">
                <label for="tanggal" class="form-label">Tanggal</label>
                <input type="date" class="form-control" name="tanggal" value="<?= $row['tanggal'] ?>" required>
              </div>

              <?php
              $waktu = explode(' - ', $row['waktu']);
              $waktu_mulai = isset($waktu[0]) ? $waktu[0] : '';
              $waktu_selesai = isset($waktu[1]) ? $waktu[1] : '';
              ?>
              <div class="mb-3">
                <label class="form-label">Waktu</label>
                <div class="d-flex gap-2">
                  <input type="time" class="form-control" name="waktu_mulai" value="<?= $waktu_mulai ?>" required>
                  <span class="align-self-center">-</span>
                  <input type="time" class="form-control" name="waktu_selesai" value="<?= $waktu_selesai ?>" required>
                </div>
              </div>

              <div class="mb-3">
                <label for="kegiatan" class="form-label">Kegiatan</label>
                <input type="text" class="form-control" name="kegiatan" value="<?= $row['kegiatan'] ?>" required>
              </div>

              <div class="mb-3">
                <label for="tempat" class="form-label">Tempat</label>
                <input type="text" class="form-control" name="tempat" value="<?= $row['tempat'] ?>" required>
              </div>

              <div class="mb-3">
                <label for="materi" class="form-label">Materi</label>

                <?php
                $materi = $row['materi'];
                $file_ext = pathinfo($materi, PATHINFO_EXTENSION);
                $is_gambar = in_array(strtolower($file_ext), ['jpg', 'jpeg', 'png', 'gif']);
                $is_video = in_array(strtolower($file_ext), ['mp4', 'webm', 'ogg']);
                $is_ppt = in_array(strtolower($file_ext), ['ppt', 'pptx']);
                ?>

                <?php if ($materi): ?>
                  <?php if ($is_gambar): ?>
                    <!-- Preview Gambar -->
                    <div class="mb-2" id="materi-preview" style="position: relative;">
                      <img src="<?= base_url('uploads/' . $materi) ?>" alt="Preview Materi" class="img-fluid" style="max-width: 80%; height: auto;">
                    </div>
                  <?php elseif ($is_video): ?>
                    <!-- Preview Video -->
                    <div class="mb-2" id="materi-preview" style="position: relative;">
                      <video class="w-100" controls style="max-width: 80%; height: auto;">
                        <source src="<?= base_url('uploads/' . $materi) ?>" type="video/<?= $file_ext ?>">
                        Browser tidak mendukung tag video.
                      </video>
                    </div>
                  <?php elseif ($is_ppt): ?>
                    <!-- Preview PPT -->
                    <div class="mb-2" id="materi-preview">
                      <a href="<?= base_url('uploads/' . $materi) ?>" class="btn btn-info" target="_blank">Lihat Materi PPT</a>
                    </div>
                  <?php else: ?>
                    <p class="text-muted">Format file tidak didukung untuk ditampilkan.</p>
                  <?php endif; ?>
                <?php else: ?>
                  <p class="text-muted">Belum ada materi yang diupload.</p>
                <?php endif; ?>

                <!-- Input untuk upload ulang materi -->
                <input type="file" name="materi[]" class="form-control" multiple>
              </div>



            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
              <button type="submit" class="btn" style="background-color: #547792; color: white;">Simpan</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  <?php endforeach; ?>

  <?php if ($this->session->flashdata('sukses')): ?>
    <script>
      Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: '<?= $this->session->flashdata("sukses") ?>',
        timer: 2000,
        showConfirmButton: false
      });
    </script>
  <?php elseif ($this->session->flashdata('gagal')): ?>
    <script>
      Swal.fire({
        icon: 'error',
        title: 'Gagal!',
        text: '<?= $this->session->flashdata("gagal") ?>',
        timer: 2000,
        showConfirmButton: false
      });
    </script>
  <?php endif; ?>

  <!-- Modal -->
  <div class="modal fade" id="modalTambahAgenda" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content">
        <form id="formAgenda" action="<?= base_url('admin/agenda/tambah') ?>" method="POST" enctype="multipart/form-data">
          <div class="modal-header" style="background-color: #547792; color: white;">
            <h5 class="modal-title">TAMBAH AGENDA</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
              <label for="tanggal" class="form-label">Tanggal</label>
              <input type="date" class="form-control" name="tanggal" required>
            </div>
            <!-- <div class="mb-3">
            <label for="waktu" class="form-label">Waktu</label>
            <input type="text" class="form-control" name="waktu" required>
          </div> -->
            <div class="mb-3">
              <label class="form-label">Waktu</label>
              <div class="d-flex gap-2">
                <input type="time" class="form-control" name="waktu_mulai" required>
                <span class="align-self-center">-</span>
                <input type="time" class="form-control" name="waktu_selesai" required>
              </div>
            </div>

            <div class="mb-3">
              <label for="kegiatan" class="form-label">Kegiatan</label>
              <input type="text" class="form-control" name="kegiatan" required>
            </div>
            <div class="mb-3">
              <label for="tempat" class="form-label">Tempat</label>
              <input type="text" class="form-control" name="tempat" required>
            </div>
            <div class="mb-3">
              <label for="materi" class="form-label">Upload Materi</label>
              <input type="file" class="form-control" name="materi[]" id="materi" multiple>
              <div id="file-preview" class="mt-3"></div>
            </div>

          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn" style="background-color: #547792; color: white;">Simpan</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script>
    document.getElementById('materi').addEventListener('change', function(event) {
      var fileList = event.target.files;
      var previewContainer = document.getElementById('file-preview');

      // Clear previous preview
      previewContainer.innerHTML = '';

      // Loop untuk setiap file yang dipilih
      for (var i = 0; i < fileList.length; i++) {
        var file = fileList[i];
        var fileReader = new FileReader();

        // Preview untuk gambar
        fileReader.onload = function(e) {
          var previewDiv = document.createElement('div');
          previewDiv.classList.add('file-preview-item');

          var fileUrl = e.target.result;
          var fileName = file.name;

          // Menampilkan gambar dengan tombol X
          previewDiv.innerHTML = `
                    <div class="preview-image">
                        <img src="${fileUrl}" class="img-thumbnail" style="max-width: 100px; max-height: 100px;">
                        <button type="button" class="btn btn-danger btn-sm close-btn">X</button>
                    </div>
                    <p>${fileName}</p>
                `;

          // Tambahkan preview gambar ke kontainer preview
          previewContainer.appendChild(previewDiv);

          // Menambahkan event listener untuk tombol X
          previewDiv.querySelector('.close-btn').addEventListener('click', function() {
            previewDiv.remove(); // Menghapus preview gambar
          });
        };

        // Membaca file gambar
        fileReader.readAsDataURL(file);
      }
    });
  </script>
  <script src="<?= base_url('assets/lightbox2/js/lightbox.min.js') ?>"></script>

  <style>
    .file-preview-item {
      display: inline-block;
      margin-right: 10px;
      margin-bottom: 10px;
      position: relative;
    }

    .file-preview-item .close-btn {
      position: absolute;
      top: -5px;
      right: -5px;
      background-color: red;
      color: white;
      border: none;
      border-radius: 50%;
      width: 20px;
      height: 20px;
      font-size: 12px;
      padding: 0;
    }
  </style>
  <script>
    // Menghapus gambar
    document.getElementById('remove-image-btn')?.addEventListener('click', function() {
      document.getElementById('materi-preview').innerHTML = '';
    });

    // Menghapus video
    document.getElementById('remove-video-btn')?.addEventListener('click', function() {
      document.getElementById('materi-preview').innerHTML = '';
    });

    // Menghapus PPT
    document.getElementById('remove-ppt-btn')?.addEventListener('click', function() {
      document.getElementById('materi-preview').innerHTML = '';
    });

    function hapusAgenda(id) {
      Swal.fire({
        title: 'Yakin ingin menghapus?',
        text: "Agenda yang dihapus tidak dapat dikembalikan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
      }).then((result) => {
        if (result.isConfirmed) {
          // Redirect ke controller hapus
          window.location.href = "<?= base_url('admin/agenda/hapus/') ?>" + id;
        }
      });
    }
  </script>


  <!-- Script Bootstrap & JavaScript -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <script>
    $(document).ready(function() {
      $('#tabelAgenda').DataTable({
        lengthMenu: [
          [10, 25, 50, -1],
          [10, 25, 50, "Semua"]
        ],
        language: {
          lengthMenu: "Tampilkan _MENU_ data per halaman",
          zeroRecords: "Data tidak ditemukan",
          info: "Menampilkan _START_ hingga _END_ dari _TOTAL_ data",
          infoEmpty: "Tidak ada data tersedia",
          infoFiltered: "(difilter dari _MAX_ total data)",
          search: "Cari:",
          paginate: {
            first: "Pertama",
            last: "Terakhir",
            next: "Berikutnya",
            previous: "Sebelumnya"
          },
        },
        responsive: true,
        autoWidth: false,
        columnDefs: [{
          targets: '_all',
          className: 'text-center align-middle'
        }]
      });
    });

    function f_open_edit(id_agenda) {
      $("#modaledit" + id_agenda).modal("show");
    }

    function f_open_materi(id_agenda) {
      $("#modalGambar" + id_agenda).modal("show");
    }

    <?php if ($this->session->flashdata('success')): ?>
      Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: '<?= $this->session->flashdata('success') ?>',
        timer: 2500,
        showConfirmButton: false
      });
    <?php elseif ($this->session->flashdata('error')): ?>
      Swal.fire({
        icon: 'error',
        title: 'Gagal!',
        text: '<?= $this->session->flashdata('error') ?>',
        timer: 2500,
        showConfirmButton: false
      });
    <?php endif; ?>
  </script>
  <style>
    /* Umum: Semua tombol pagination */
    .dataTables_wrapper .dataTables_paginate .paginate_button {
      background-color: #547792 !important;
      color: #fff !important;
      border: none !important;
      border-radius: 4px;
      margin: 0 2px;
      padding: 6px 12px;
      font-weight: 500;
    }

    /* Hover effect */
    .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
      background-color: #415d70 !important;
      color: #fff !important;
    }

    /* Aktif (halaman sekarang) */
    .dataTables_wrapper .dataTables_paginate .paginate_button.current {
      background-color: #2f4c63 !important;
      color: #fff !important;
    }

    /* Khusus "Sebelumnya" dan "Berikutnya" */
    .dataTables_wrapper .dataTables_paginate .paginate_button.previous,
    .dataTables_wrapper .dataTables_paginate .paginate_button.next {
      background-color: #547792 !important;
      color: #fff !important;
    }

    /* Hover untuk "Sebelumnya" dan "Berikutnya" */
    .dataTables_wrapper .dataTables_paginate .paginate_button.previous:hover,
    .dataTables_wrapper .dataTables_paginate .paginate_button.next:hover {
      background-color: #415d70 !important;
      color: #fff !important;
    }
  </style>


  </body>

  </html>