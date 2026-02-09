<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" />
  <!-- Lightbox CSS -->
  <!-- <link href="https://cdn.jsdelivr.net/npm/lightbox2@2.11.3/dist/css/lightbox.min.css" rel="stylesheet"> -->
  <!-- Lightbox2 CSS -->
  <link href="<?= base_url('assets/lightbox2/css/lightbox.min.css') ?>" rel="stylesheet">


</head>

<body>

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


  <div class="container">
    <h2>Dokumentasi Piket</h2>

    <!-- Button untuk membuka modal upload -->
    <!-- Tombol membuka modal -->
    <button type="button" class="btn" data-toggle="modal" data-target="#uploadModal" style="background-color: #547792; color: #FFF1D5;">
      Upload Dokumentasi
    </button>
    <br>
    <br>
<?php if (!empty($dokumentasi)) : ?>
    <table class="table table-bordered">
      <thead class="thead-light">
        <tr>
          <!-- <th>No</th> -->
          <th>Hari</th>
          <th>Tanggal</th>
          <th>Nama Petugas</th>
          <th>Keterangan</th>
          <th>Lihat Dokumentasi</th>
          <!-- <th>Video</th> -->
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($dokumentasi as $doc): ?>
          <tr>
            <td><?= $doc->hari ?></td>
            <td><?= $doc->tanggal ?></td>
            <td><?= $doc->nama_petugas ?></td>
            <td><?= $doc->keterangan ?></td>
            <td>
              <!-- Tombol untuk membuka modal -->
              <button class="btn" style="background-color:rgb(60, 85, 105); color: #FFF1D5;"
                data-toggle="modal" data-target="#modalGambar<?= $doc->id ?>">Lihat Dokumentasi</button>
            </td>
            <td>
              <!-- Button Edit -->
              <button class="btn" style="background-color: #FFCF50;"
                data-toggle="modal" data-target="#editModal<?= $doc->id ?>">Edit</button>

              <!-- Button Delete -->
              <a href="<?= base_url('admin/dokumentasi_piket/delete/' . $doc->id) ?>" class="btn" style="background-color: #D84040; color: #FFF1D5;">Delete</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
<?php else : ?>
        <div class="alert alert-dark" role="alert">
            Belum ada dokumentasi piket.
        </div>
    <?php endif; ?>
  </div>

  <!-- Modal Edit (Dibuat per ID) -->
  <div class="modal fade" id="editModal<?= $doc->id ?>" tabindex="-1" role="dialog" aria-labelledby="editModalLabel<?= $doc->id ?>" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <form action="<?= base_url('admin/dokumentasi_piket/update') ?>" method="post" enctype="multipart/form-data">

          <div class="modal-header" style="background-color: #547792; color: #FFF1D5;">
            <h5 class="modal-title">Edit Dokumentasi</h5>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
          </div>
          <div class="modal-body">
            <input type="hidden" name="id" id="edit_id" value="<?= $doc->id ?>">


            <div class="form-group">
              <label>Hari</label>
              <input type="text" class="form-control" name="hari" value="<?= $doc->hari ?>" required>
            </div>
            <div class="form-group">
              <label>Tanggal</label>
              <input type="text" class="form-control" name="tanggal" value="<?= $doc->tanggal ?>" required>
            </div>
            <div class="form-group">
              <label>Nama Petugas</label>
              <input type="text" class="form-control" name="nama_petugas" value="<?= $doc->nama_petugas ?>" required>
            </div>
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
            <button type="submit" class="btn" style="background-color: #547792; color: #FFF1D5;">Update</button>
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
          </div>
        </form>
      </div>
    </div>
  </div>



  <!-- Modal untuk Menampilkan Gambar -->
  <?php foreach ($dokumentasi as $doc): ?>
    <div class="modal fade" id="modalGambar<?= $doc->id ?>" tabindex="-1" role="dialog" aria-labelledby="modalGambarLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
          <div class="modal-header">

            <h5 class="modal-title">Dokumentasi: <?= $doc->hari ?></h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="row">
              <?php
              $gambar = explode(',', $doc->gambar);
              foreach ($gambar as $img):
              ?>
                <div class="col-md-3 col-sm-6 mb-3 text-center">
                  <a href="<?= base_url('uploads/' . $img); ?>" data-lightbox="gallery-<?= $doc->id; ?>" data-title="Gambar <?= $img; ?>">
                    <img src="<?= base_url('uploads/' . $img); ?>" alt="Gambar" class="img-thumbnail" style="height: 150px; object-fit: cover;">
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

  <button id="btn-close-lightbox" style="display: none;">&times;</button>

  <?php foreach ($dokumentasi as $doc): ?>
    <div class="modal fade" id="modalGambar<?= $doc->id ?>" tabindex="-1" role="dialog" aria-labelledby="modalGambarLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
          <div class="modal-header" style="background-color: #547792; color: #FFF1D5;">
            <h5 class="modal-title">Dokumentasi: <?= $doc->hari ?></h5>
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


              // Menampilkan video
              // $video = explode(',', $doc->video);
              // foreach ($video as $vid):

              <td>
                <?php
                $videos = explode(',', $doc->video);
                foreach ($videos as $vid):
                ?>
                  <!-- <video width="100" controls>
                    <source src="<?= base_url('uploads/' . $vid); ?>" type="video/mp4">
                    Browser Anda tidak mendukung video.
                  </video><br> -->
                <?php endforeach; ?>
              </td>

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


    <div class="modal fade" id="uploadModal" tabindex="-1" role="dialog" aria-labelledby="uploadModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">


          <!-- <form id="iFormUpload" enctype="multipart/form-data"> -->
            <form id="iFormUpload" action="<?= base_url('admin/dokumentasi_piket/upload_dokumentasi') ?>" method="POST" enctype="multipart/form-data">


            <div class="modal-header" style="background-color: #547792; color: #FFF1D5;">
              <h5 class="modal-title">Upload Dokumentasi</h5>
              <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <div class="modal-body">


              <div class="form-group">
                <label>Hari</label>
                <input type="text" name="hari" class="form-control" required>
              </div>

              <div class="form-group">
                <label>Tanggal</label>
                <input type="date" name="tanggal" class="form-control" required>
              </div>

              <div class="form-group">
                <label>Nama Petugas</label>
                <input type="text" name="nama_petugas" class="form-control" required>
              </div>

              <div class="form-group">
                <label>Keterangan</label>
                <textarea name="keterangan" class="form-control" required></textarea>
              </div>


              <div>
               <input type="file" id="ifileUpload" name="gambar[]" multiple style="display:none" onchange="document.getElementById('filename').value=this.value" />
                <input type="button" value="Pilih file FOTO" onclick="document.getElementById('ifileUpload').click()">
                <input type="text" id="filename" style="width: 40%;" disabled>
                <!-- <input type="submit" name="importSubmit" onclick="" value="Upload"> -->
              </div>

            </div>

            <div class="modal-footer">
              <button type="submit" name="importSubmit" value="Upload" class="btn" style="background-color: #547792; color: #FFF1D5;">Upload</button>
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
            </div>


          </form>

        </div>
      </div>
    </div>

     
    <script>
      $(document).ready(function() {

        console.log("TEST!")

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


        // $("#iFormUpload").on('submit', function(e) {

        //   console.log('OK')

        //   e.preventDefault();
        //   $.ajax({
        //     type: 'POST',
        //     url: "<?php echo base_url(); ?>admin/Dokumentasi_piket/f_upload_foto",
        //     data: new FormData(this),
        //     dataType: 'json',
        //     contentType: false,
        //     cache: false,
        //     processData: false,
        //     beforeSend: function() {},
        //     success: function(response) {
        //       console.log(response);

        //     }
        //   });

        $('#iFormUpload').on('submit', function(e) {
  e.preventDefault(); // penting agar tidak reload halaman

  var formData = new FormData(this);

  $.ajax({
    url: '<?= base_url("admin/dokumentasi_piket/upload") ?>',
    type: 'POST',
    data: formData,
    processData: false,
    contentType: false,
    success: function(response) {
      alert('Upload berhasil');
      // bisa reload atau tampilkan data
    },
    error: function(xhr, status, error) {
      console.error(error);
    }
  });
});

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
      // function removeOldImage(btn) {
      //     const wrapper = btn.closest('.img-wrapper');
      //     const filename = wrapper.dataset.filename;
      //     const hidden = wrapper.closest('.form-group').querySelector('input[type=hidden]');
      //     const vals = hidden.value ? hidden.value.split(',') : [];
      //     vals.push(filename);
      //     hidden.value = vals.join(',');
      //     wrapper.remove();
      // }

      function removeOldImage(btn) {
        const wrapper = btn.closest('.img-wrapper');
        const filename = wrapper.dataset.filename;
        const id = wrapper.closest('[id^="gambar-preview-"]').id.split('-').pop();
        const hiddenInput = document.getElementById('gambar_dihapus_' + id);

        // Tambahkan nama file ke input hidden (pisah koma)
        const currentVal = hiddenInput.value;
        hiddenInput.value = currentVal ? currentVal + ',' + filename : filename;

        // Hapus dari tampilan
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

      // function handleFileInput(event) {
      //     const files = Array.from(event.target.files);
      //     selectedFiles = selectedFiles.concat(files);
      //     updateInputFiles();
      //     previewImages();
      //     updateFileInfo();
      // }

      function handleFileInput(event) {
        const container = document.getElementById('preview-container');
        container.innerHTML = '';
        const files = event.target.files;

        for (let file of files) {
          const reader = new FileReader();
          reader.onload = function(e) {
            const ext = file.name.split('.').pop().toLowerCase();
            const wrapper = document.createElement('div');
            wrapper.classList.add('m-1');
            wrapper.style.width = '120px';

            if (['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(ext)) {
              wrapper.innerHTML = <img src="${e.target.result}" class="img-thumbnail" style="width: 100px; height: 100px; object-fit: cover;">;
            } else if (['mp4', 'webm', 'ogg'].includes(ext)) {
              wrapper.innerHTML = <video src="${e.target.result}" controls class="img-thumbnail" style="width: 100px; height: 100px;"></video>;
            }

            container.appendChild(wrapper);
          };
          reader.readAsDataURL(file);
        }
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
          info.textContent = ${selectedFiles.length} file dipilih;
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




</body>

</html>
