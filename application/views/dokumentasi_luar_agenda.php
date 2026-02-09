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
    box-shadow: 0 0 10px rgba(0,0,0,0.5);
  }
</style>



    <div class="container-fluid">
        <h2 class="text-center">DOKUMENTASI KEGIATAN LUAR AGENDA</h2>



        <!-- Tabel Riwayat Dokumentasi -->
        <!-- Menampilkan tabel riwayat upload -->
         <?php if (empty($dokumentasi)) : ?>
        <div class="alert alert-dark">Belum ada dokumentasi kegiatan yang tersedia.</div>
    <?php else : ?>
      <form method="get" action="<?= base_url('dokumentasi_luar_agenda'); ?>" class="mb-3">
      <div class="input-group">
        <input type="text" name="q" class="form-control" placeholder="Cari dokumentasi luar agenda..." value="<?= htmlspecialchars($this->input->get('q')) ?>">
        <div class="input-group-append">
          <button class="btn" style="background-color:rgba(84, 119, 146, 0.62); color: white" type="submit">Cari</button>

          <?php if (!empty($this->input->get('q'))): ?>
            <button type="button" class="btn btn-secondary" onclick="window.location.href='<?= base_url('dokumentasi_luar_agenda'); ?>'">Reset</button>
          <?php endif; ?>
        </div>
      </div>
    </form>
        <div class="row justify-content-center">
            <?php foreach ($dokumentasi as $doc): ?>
                <div class="card m-3 shadow" style="width: 18rem; background-color: rgba(148, 180, 193, 0.59);">
                    <div class="card-body text-center">
                        <h5 class="card-title"><?= $doc->nama_kegiatan ?></h5>
                        <p><strong>Tempat:</strong> <?= $doc->tempat ?></p>
                        <p><strong>Tanggal:</strong> <?= date('d/m/Y', strtotime($doc->tanggal)) ?></p>
                        <p><strong>Keterangan:</strong> <?= $doc->keterangan ?></p>
                        <button class="btn btn-sm mt-2" style="background-color:rgb(57, 82, 100); color: white;"
                            data-toggle="modal" data-target="#modalGambar<?= $doc->id ?>">Lihat Dokumentasi</button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    </div>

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

    document.addEventListener("DOMContentLoaded", function () {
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
    closeBtn.addEventListener("click", function () {
      document.querySelector("#lightboxOverlay").click(); // Tutup Lightbox
      closeBtn.style.display = "none";

      // Tampilkan kembali modal dokumentasi
      setTimeout(() => {
        $('.modal.show').modal('show'); // munculkan kembali modal yang tadi terbuka
      }, 300);
    });

    // Sembunyikan tombol saat lightbox ditutup
    document.querySelector("#lightboxOverlay").addEventListener("click", function () {
      closeBtn.style.display = "none";
    });
  });

  lightbox.option({
      'resizeDuration': 200,
      'wrapAround': true
    });

</script>



<!-- SweetAlert2 CDN -->
 <script src="<?= base_url('assets/lightbox2/js/lightbox.min.js') ?>"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>
<!-- Lightbox JS -->
<!-- <script src="https://cdn.jsdelivr.net/npm/lightbox2@2.11.3/dist/js/lightbox.min.js"></script> -->
<!-- Lightbox2 JS -->
</body>

</html>