<div class="container-fluid">
  <h2 class="text-center">Edit Pengurus</h2>
  <div class="mb-3">

    <input type="hidden" class="form-control" id="id" name="id" value="<?= $pengurus['id']; ?>">
    <label for="nama" class="form-label">Nama Lengkap</label>
    <input type="text" class="form-control" id="inama" name="nama" value="<?= $pengurus['nama']; ?>" required>
  </div>
  <div class="mb-3">
    <label for="kelas" class="form-label">Kelas</label>
    <input type="text" class="form-control" id="ikelas" name="kelas" value="<?= $pengurus['kelas']; ?>" required>
  </div>
  <div class="mb-3">
    <label for="masa_jabatan" class="form-label">Masa Jabatan</label>
    <input type="text" class="form-control" id="imasa" name="masa_jabatan" value="<?= $pengurus['masa_jabatan']; ?>" required>
  </div>
  <div class="mb-3">
    <label for="gambar" class="form-label">Foto</label>
    <input type="file" class="form-control" id="ifoto" name="gambar">
    <p class="text-muted">Kosongkan jika tidak ingin mengganti gambar.</p>
  </div>
  <a href="<?= base_url('admin/admin/index'); ?>" id="iBTN_CLOSE_MODAL" class="btn btn-secondary">Batal</a>

  <button type="button" class="btn btn-primary" onclick="f_simpan_edit()">Simpan Perubahan</button>
</div>

<script type="text/javascript">
  $(document).ready(function() {
    console.log('test')
  });

  function f_simpan_edit() {
    // console.log('f_simpan_edit')
    var id = $('#id').val();

    var nama = $("#inama").val()
    // console.log(nama)

    var kelas = $("#ikelas").val()
    // console.log(kelas)

    var masa = $("#imasa").val()
    // console.log(masa)

    // $.ajax({
    //    type    : 'post',
    //    url     : 'admin/admin/edit_pengurus_c',
    //    dataType : 'json',
    //    data    : {nama, kelas, masa},
    //    success : function(response){
    //        console.log(response)
    //    }
    // })

    $.ajax({
      type: 'POST',
      url: '<?php echo base_url("admin/admin/edit_pengurus_c") ?>',
      data: {
        id,
        nama,
        kelas,
        masa
      },
      dataType: 'json',
      success: function(response) {
        console.log(response);
        // window.location.href = '<?php echo base_url("admin/admin") ?>';

        if (response > 0) {
          // $("#modalEditAnggota" + id).modal("hide") ;
          $("#iBTN_CLOSE_MODAL").trigger("click");
          Swal.fire({
            title: "Sukses!",
            text: "Data berhasil di edit",
            icon: "success"
          });

          Swal.fire({
            title: "Sukses!",
            text: "Data berhasil di edit",
            icon: "success",
            showDenyButton: false,
            showCancelButton: false,
            confirmButtonText: "Ok",
          }).then((result) => {
            /* Read more about isConfirmed, isDenied below */
            if (result.isConfirmed) {
              window.location.href = '<?php echo base_url("admin/admin") ?>';

            } else if (result.isDenied) {
              Swal.fire("Changes are not saved", "", "info");
            }
          });

        } else {
          Swal.fire({
            title: "Gagal!",
            text: "Data gagal di edit",
            icon: "error"
          });

        }



      }
    });
  }

  function f_get_data() {
    $.ajax({
      type: 'POST',
      url: '<?php echo base_url("admin/admin/get_data_c") ?>',
      data: {},
      dataType: 'json',
      success: function(response) {
        console.log(response);


      }
    });
  }
</script>