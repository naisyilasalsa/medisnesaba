<div class="container-fluid">
  <h2 class="text-center">Edit Obat</h2>
  <form id="iFormUpload1" enctype="multipart/form-data">
    <div class="mb-3">
      <label for="nama_obat" class="form-label">Nama Obat</label>
      <input type="text" class="form-control" id="nama_obat" name="nama_obat" value="<?= $obat['nama_obat']; ?>" required>
    </div>
    <div class="mb-3">
      <label for="fungsi" class="form-label">Fungsi</label>
      <textarea class="form-control" name="fungsi" id="fungsi" required> <?= $obat['fungsi']; ?> </textarea>
    </div>

    <div class="mb-3">
      <label for="stok" class="form-label">Stok</label>
      <input type="number" class="form-control" id="stok" name="stok" value="<?= $obat['stok']; ?>" required>
    </div>
    <div class="mb-3">
      <label for="tanggal_kadaluarsa" class="form-label">Tanggal Kadaluarsa</label>
      <input type="date" class="form-control" id="tanggal_kadaluarsa" name="tanggal_kadaluarsa" value="<?= $obat['tanggal_kadaluarsa']; ?>" required>
    </div>
    <div class="mb-3">
      <label for="gambar" class="form-label">Foto</label>
      <input type="file" accept=".jpg" id="ifileUpload1" name="nfileUpload1" style="display:none" onchange="document.getElementById('filename1').value=this.value" />
      <input type="button" value="Pilih file" onclick="document.getElementById('ifileUpload1').click()">
      <input type="text" id="filename1" style="width: 40%;" disabled>
      <input type="submit" name="importSubmit1" onclick="" value="Upload">
      <a href="#" onclick="deleteFile1($('#id').val()+'_foto1.jpg');" title="Hapus file">
        <div class="btn btn-danger btn-xs"><i class="fa fa-trash"></i></div>
      </a>
      <!-- <input type="file" class="form-control" id="gambar" name="gambar"> -->
      <p class="text-muted">Kosongkan jika tidak ingin mengganti gambar.</p>
    </div>
    <button type="button" class="btn btn-primary" onclick="f_simpan_edit()">Simpan Perubahan</button>
</div>
</form>

<script type="text/javascript">
  $(document).ready(function() {
    console.log('test')
  });

  function f_simpan_edit() {

    var id = "<?= $obat['id']; ?>"

    console.log(id)

    var nama_obat = $("#nama_obat").val()

    var fungsi = $("#fungsi").val()

    var stok = $("#stok").val()

    var tanggal_kadaluarsa = $("#tanggal_kadaluarsa").val()


    $.ajax({
      type: 'POST',
      url: '<?php echo base_url("admin/obat/edit_obat_c") ?>',
      data: {
        id,
        nama_obat,
        fungsi,
        stok,
        tanggal_kadaluarsa
      },
      dataType: 'json',
      success: function(response) {
        console.log(response);

        if (response > 0) {
          // $("#modalEditAnggota" + id).modal("hide") ;
          $("#iBTN_CLOSE_MODAL").trigger("click");
          Swal.fire({
            title: "Sukses!",
            text: "Data berhasil di edit",
            icon: "success"
          });
        }

        f_get_data();


      }
    });
  }

  function f_get_data() {

    var id = "<?= $obat['id']; ?>"


    $.ajax({
      type: 'POST',
      url: '<?php echo base_url("admin/obat/get_data_c") ?>',
      data: {
        id
      },
      dataType: 'json',
      success: function(response) {
        console.log(response);


      }
    });
  }

  $("#iFormUpload1").on('submit', function(e) {
      $("#iImagesFoto1").attr("src", "#");
      e.preventDefault();
      var formData = new FormData(this);
      formData.append('id', $("#id").val());
      $.ajax({
         type: 'POST',
         url: "<?php echo base_url(); ?>admin/obat/importfoto1_c",
         data: formData,
         dataType: 'json',
         contentType: false,
         cache: false,
         processData: false,
         beforeSend: function() {},
         success: function(response) {
            console.log(response);
            if (response.result == "failed") {
               Swal.fire({
                  title: "Gagal!",
                  html: response.error,
                  icon: "error"
               });
   
            } else {
   
               Swal.fire({
                  title: "Sukses!",
                  html: response.file.file_name,
                  icon: "success"
               });
   
               $("#iImagesFoto1").attr("src", "<?php echo base_url() . 'folder-support/' . strtolower($this->session->userdata('DATABASE') . '/produk') . '/'; ?>" + $("#id").val() + '_foto1.jpg?' + new Date().getTime());
   
            }
         }
      });
   });
</script>

