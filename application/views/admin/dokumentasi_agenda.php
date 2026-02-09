<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
<link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" />
<link href="<?= base_url('assets/lightbox2/css/lightbox.min.css') ?>" rel="stylesheet">

  <style>
    #btn-close-lightbox {
      position: fixed;
      top: 20px;
      right: 30px;
      z-index: 9999;
      background: red;
      color: white;
      border: none;
      border-radius: 50%;
      width: 35px;
      height: 35px;
      font-size: 24px;
      cursor: pointer;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
    }
  </style>



  <div class="container-fluid">
    <div class="card mt-3 mb-4 shadow">
      <div class="card-body" style="background-color:rgba(255, 255, 255, 0.59);">
        <h3>Dokumentasi Agenda</h3>

        <button type="button" class="btn btn-sm" style="background-color: #547792; color: white;"
          data-toggle="modal" data-target="#uploadModal">
          <i class="fas fa-plus fa-sm"> </i> Upload Dokumentasi
        </button>
      </div>
    </div>



    <!-- Tabel Riwayat Dokumentasi -->
    <!-- Menampilkan tabel riwayat upload -->
    <?php if (!empty($dokumentasi)) : ?>
      <div class="card mt-3 mb-4 shadow">
        <div class="card-body" style="background-color:rgba(255, 255, 255, 0.59);">
          <table id="tabel_invoice" class="table table-bordered table-striped text-center table-hover mt-2">
            <thead class="thead-light">
              <tr>
                <th>NAMA KEGIATAN</th>
                <th>TEMPAT</th>
                <th>TANGGAL</th>
                <th>KETERANGAN</th>
                <th>GAMBAR</th>
                <th>AKSI</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($dokumentasi as $doc): ?>
                <tr>
                  <td><?= $doc->nama_kegiatan ?></td>
                  <td><?= $doc->tempat ?></td>
                  <td><?= $doc->tanggal ?></td>
                  <td><?= $doc->keterangan ?></td>
                  <td>
                    <!-- Tombol untuk membuka modal -->
                    <button class="btn btn-sm" style="background-color:rgb(52, 72, 87); color: white;"
                      data-toggle="modal" data-target="#modalGambar<?= $doc->id ?>">Lihat Dokumentasi</button>
                  </td>
                  <td>
                    <!-- Button Edit -->
                    <button class="btn btn-sm" style="background-color: #FFCF50;"
                      data-toggle="modal" data-target="#editModal<?= $doc->id ?>"><i class="fas fa-edit text-white"></i></button>

                    <!-- Button Delete -->
                    <a href="#" onclick="hapusDagenda(<?= $doc->id ?>)" class="btn btn-sm" style="background-color: #D84040; color: white;"><i class="fas fa-trash"></i></a>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        <?php else : ?>
          <div class="alert alert-dark" role="alert">
            Belum ada dokumentasi.
          </div>
        <?php endif; ?>
        </div>
      </div>
  </div>

  <!-- Modal Edit (Dibuat per ID) -->
  <?php foreach ($dokumentasi as $doc): ?>
    <div class="modal fade" id="editModal<?= $doc->id ?>" tabindex="-1" role="dialog" aria-labelledby="editModalLabel<?= $doc->id ?>" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <form action="<?= base_url('admin/dokumentasi_agenda/update') ?>" method="post" enctype="multipart/form-data">

            <div class="modal-header" style="background-color: #547792; color: white;">
              <h5 class="modal-title">EDIT DOKUMENTASI</h5>
              <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
              <input type="hidden" name="id" id="edit_id" value="<?= $doc->id ?>">


              <div class="form-group">
                <label>Nama Kegiatan</label>
                <input type="text" class="form-control" name="nama_kegiatan" value="<?= $doc->nama_kegiatan ?>" readonly required>
              </div>
              <?php foreach ($agenda as $a): ?>
                <input type="hidden" name="tempat" value="<?= $a['tempat'] ?>">
                <input type="hidden" name="tanggal" value="<?= $a['tanggal'] ?>">
              <?php endforeach; ?>

              <div class="form-group">
                <label>Keterangan</label>
                <textarea class="form-control" name="keterangan" required><?= $doc->keterangan ?></textarea>
              </div>

              <div class="form-group">
                <label>Upload Gambar Baru (boleh pilih banyak)</label>
                <input type="file" class="form-control-file" name="gambar[]" multiple accept="image/*"
                  onchange="previewNewImages(this)">
              </div>

              <!-- Preview gambar lama dengan tombol hapus -->
              <div class="form-group">
                <label>Gambar Saat Ini</label><br>
                <div id="gambar-preview-<?= $doc->id ?>">
                  <?php foreach (explode(',', $doc->gambar) as $img): ?>
                    <div class="img-wrapper d-inline-block position-relative m-1" data-filename="<?= $img ?>">
                      <img src="<?= base_url('uploads/' . $img) ?>" width="80" height="80">
                      <button type="button" class="btn btn-sm btn-danger position-absolute" style="top:0;right:0" onclick="removeOldImage(this)">×</button>
                    </div>
                  <?php endforeach; ?>
                </div>
                <input type="hidden" name="gambar_dihapus" id="gambar_dihapus_<?= $doc->id ?>" value="">
              </div>
              <!-- Preview gambar baru -->
              <div class="form-group">
                <label>Gambar Baru:</label><br>
                <div class="preview-new-images d-flex flex-wrap"></div>
              </div>



            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
              <button type="submit" class="btn" style="background-color: #547792; color: white;">Update</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  <?php endforeach; ?>

  <?php foreach ($dokumentasi as $doc): ?>
    <div class="modal fade" id="modalGambar<?= $doc->id ?>" tabindex="-1" role="dialog" aria-labelledby="modalGambarLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
          <div class="modal-header" style="background-color: #547792; color: white;">
            <h5 class="modal-title">Dokumentasi: <?= $doc->nama_kegiatan ?></h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="row">
              <?php
              // Menampilkan gambar
              $gambar = explode(',', $doc->gambar);
              foreach ($gambar as $img):
              ?>
                <div class="col-md-3 col-sm-6 mb-3 text-center">
                  <a href="<?= base_url('uploads/' . $img); ?>" data-lightbox="gallery-<?= $doc->id; ?>" data-title="Gambar <?= $img; ?>">
                    <img src="<?= base_url('uploads/' . $img); ?>" alt="Gambar" class="img-thumbnail" style="height: 150px; object-fit: cover;">
                  </a>
                </div>
              <?php endforeach; ?>

              <?php
              // Menampilkan video
              $video = explode(',', $doc->video);
              foreach ($video as $vid):
              ?>
                <div class="col-md-3 col-sm-6 mb-3 text-center">
                  <a href="<?= base_url('uploads/' . $vid); ?>" data-lightbox="gallery-<?= $doc->id; ?>" data-title="Video <?= $vid; ?>">
                    <video controls width="100%" class="img-thumbnail">
                      <source src="<?= base_url('uploads/' . $vid); ?>" type="video/mp4">
                      Your browser does not support the video tag.
                    </video>
                  </a>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
          </div>
        </div>
      </div>
    </div>
  <?php endforeach; ?>


  <!-- Modal Upload -->
  <div class="modal fade" id="uploadModal" tabindex="-1" role="dialog" aria-labelledby="uploadModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <form method="POST" action="<?= base_url('admin/dokumentasi_agenda/upload_dokumentasi') ?>" enctype="multipart/form-data">
          <div class="modal-header" style="background-color: #547792; color: white;">
            <h5 class="modal-title">UPLOAD DOKUMENTASI</h5>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
          </div>

          <div class="modal-body">

            <div class="form-group">
              <label>Nama Kegiatan</label>
              <select name="nama_kegiatan" id="nama_kegiatan" class="form-control" required>
                <option value="">-- Pilih Agenda --</option>
                <?php foreach ($agenda as $a): ?>
                  <option value="<?= $a['id_agenda'] ?>"><?= $a['kegiatan'] ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <!-- Hidden fields -->
            <input type="hidden" name="tempat" id="tempat">
            <input type="hidden" name="tanggal" id="tanggal">


            <div class="form-group">
              <label>Keterangan</label>
              <textarea name="keterangan" class="form-control" required></textarea>
            </div>


            <div class="form-group">
              <label for="gambar">Pilih Gambar (multiple)</label>
              <input type="file" class="form-control-file" name="gambar[]" id="gambar" multiple accept="image/*,video/*" onchange="handleFileInput(event)">
              <small id="file-info" class="text-muted">Belum ada file dipilih</small>
            </div>


            <!-- Preview akan ditampilkan di sini -->
            <div id="preview-container" class="d-flex flex-wrap gap-2 mb-3"></div>
          </div>

          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
            <button type="submit" class="btn" style="background-color: #547792; color: white;">Upload</button>
          </div>
        </form>
      </div>
    </div>
  </div>





  <script>
    $(document).ready(function() {
      $('.btn-remove-img').on('click', function() {
        var wrapper = $(this).closest('.img-wrapper');
        var filename = wrapper.data('filename');
        var hiddenInput = wrapper.parent().siblings('input[type=hidden]');

        // Tambahkan nama gambar ke hidden input (pisah koma)
        var currentVal = hiddenInput.val();
        var newVal = currentVal ? currentVal + ',' + filename : filename;
        hiddenInput.val(newVal);

        // Sembunyikan preview gambar
        wrapper.remove();
      });
    });

    document.addEventListener('DOMContentLoaded', function() {
      const status = '<?= $this->session->flashdata("status") ?>';
      const message = '<?= $this->session->flashdata("message") ?>';

      if (status) {
        Swal.fire({
          icon: status, // 'success' atau 'error'
          title: status === 'success' ? 'Sukses!' : 'Gagal!',
          text: message,
          timer: 2000,
          showConfirmButton: false
        });
      }
    });

    // Menampilkan preview gambar yang baru dipilih
    function previewNewImages(input) {
      const files = Array.from(input.files);
      const previewContainer = input.closest('.modal-body')
        .querySelector('.preview-new-images');
      previewContainer.innerHTML = '';

      files.forEach((file, idx) => {
        const reader = new FileReader();
        reader.onload = e => {
          const div = document.createElement('div');
          div.classList.add('position-relative', 'm-1');
          div.style.width = '100px';
          div.innerHTML = `
        <img src="${e.target.result}"
             class="img-thumbnail"
             style="width:100px; height:100px; object-fit:cover;">
        <button type="button"
                class="btn btn-danger btn-sm position-absolute"
                style="top:0; right:0;"
                onclick="removeNewImage(this, ${idx})">&times;</button>
      `;
          previewContainer.appendChild(div);
        };
        reader.readAsDataURL(file);
      });
    }

    function removeNewImage(button, index) {
      const input = button.closest('.modal-body')
        .querySelector('input[type="file"]');
      const dt = new DataTransfer();
      Array.from(input.files)
        .filter((_, i) => i !== index)
        .forEach(file => dt.items.add(file));
      input.files = dt.files;
      previewNewImages(input);
    }
    // Menghapus gambar lama yang sudah ada
    function removeOldImage(btn) {
      const wrapper = btn.closest('.img-wrapper');
      const filename = wrapper.dataset.filename;
      const hidden = wrapper.closest('.form-group').querySelector('input[type=hidden]');
      const vals = hidden.value ? hidden.value.split(',') : [];
      vals.push(filename);
      hidden.value = vals.join(',');
      wrapper.remove();
    }


    //     function removeOldImage(btn) {
    //   const wrapper = btn.closest('.img-wrapper');
    //   const filename = wrapper.dataset.filename;
    //   const hidden = wrapper.closest('.form-group').querySelector('input[type=hidden]');
    //   const vals = hidden.value ? hidden.value.split(',') : [];
    //   vals.push(filename);
    //   hidden.value = vals.join(',');
    //   wrapper.remove();
    // }

    let selectedFiles = [];

    function handleFileInput(event) {
      const files = Array.from(event.target.files);
      selectedFiles = selectedFiles.concat(files);
      updateInputFiles();
      previewImages();
      updateFileInfo();
    }

    function previewImages() {
      const previewContainer = document.getElementById('preview-container');
      previewContainer.innerHTML = '';

      selectedFiles.forEach((file, index) => {
        const reader = new FileReader();
        reader.onload = function(e) {
          const div = document.createElement('div');
          div.classList.add('position-relative', 'm-2');
          div.style.width = '100px';

          div.innerHTML = `
                <img src="${e.target.result}" class="img-thumbnail" style="width:100px; height:100px; object-fit:cover;">
                <button type="button" class="btn btn-danger btn-sm position-absolute" style="top:0; right:0;" onclick="removeImage(${index})">&times;</button>
            `;
          previewContainer.appendChild(div);
        };
        reader.readAsDataURL(file);
      });
    }

    function removeImage(index) {
      selectedFiles.splice(index, 1);
      updateInputFiles();
      previewImages();
      updateFileInfo();
    }

    function updateInputFiles() {
      const dataTransfer = new DataTransfer();
      selectedFiles.forEach(file => dataTransfer.items.add(file));
      document.getElementById('gambar').files = dataTransfer.files;
    }

    function updateFileInfo() {
      const info = document.getElementById('file-info');
      if (selectedFiles.length === 0) {
        info.textContent = 'Belum ada file dipilih';
      } else {
        info.textContent = `${selectedFiles.length} file dipilih`;
      }
    }
    lightbox.option({
      'resizeDuration': 200,
      'wrapAround': true,
      'fadeDuration': 300,
      'imageFadeDuration': 300,
      'alwaysShowNavOnTouchDevices': true
    });

    document.addEventListener("DOMContentLoaded", function() {
      const closeBtn = document.getElementById("btn-close-lightbox");

      // Saat gambar di klik untuk Lightbox
      document.querySelectorAll('a[data-lightbox]').forEach(link => {
        link.addEventListener('click', () => {
          setTimeout(() => {
            closeBtn.style.display = "block";
          }, 200); // tunggu sampai lightbox tampil
        });
      });

      // Saat tombol X diklik
      closeBtn.addEventListener("click", function() {
        document.querySelector("#lightboxOverlay").click(); // Tutup Lightbox
        closeBtn.style.display = "none";

        // Tampilkan kembali modal dokumentasi
        setTimeout(() => {
          $('.modal.show').modal('show'); // munculkan kembali modal yang tadi terbuka
        }, 300);
      });

      // Sembunyikan tombol saat lightbox ditutup
      document.querySelector("#lightboxOverlay").addEventListener("click", function() {
        closeBtn.style.display = "none";
      });
    });

    lightbox.option({
      'resizeDuration': 200,
      'wrapAround': true
    });

    function hapusDagenda(id) {
      Swal.fire({
        title: 'Yakin ingin menghapus?',
        text: "Dokumentasi yang dihapus tidak dapat dikembalikan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
      }).then((result) => {
        if (result.isConfirmed) {
          // Redirect ke controller hapus
          window.location.href = "<?= base_url('admin/dokumentasi_agenda/delete/') ?>" + id;
        }
      });
    }
  </script>



  <!-- SweetAlert2 CDN -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.2/dist/umd/popper.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>
  <!-- Lightbox JS -->
  <!-- <script src="https://cdn.jsdelivr.net/npm/lightbox2@2.11.3/dist/js/lightbox.min.js"></script> -->
  <!-- Lightbox2 JS -->
  <script src="<?= base_url('assets/lightbox2/js/lightbox.min.js') ?>"></script>
  <script>
    function handleAgendaChange() {
      var idAgenda = document.getElementById('nama_kegiatan').value;

      if (idAgenda) {
        fetch("<?= base_url('admin/dokumentasi_agenda/get_agenda/') ?>" + idAgenda)
          .then(response => response.json())
          .then(data => {
            document.getElementById('tempat').value = data.tempat;
            document.getElementById('tanggal').value = data.tanggal;
          })
          .catch(error => {
            console.error('Gagal ambil data agenda:', error);
          });
      }
    }

    document.getElementById('nama_kegiatan').addEventListener('change', handleAgendaChange);
  </script>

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
  <script>
    $(document).ready(function() {
      $('#tabel_invoice').DataTable({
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
          }
        },
        responsive: true,
        autoWidth: false,
        columnDefs: [{
          targets: '_all',
          className: 'text-center align-middle'
        }]
      });
    });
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