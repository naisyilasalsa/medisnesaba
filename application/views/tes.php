<!DOCTYPE html>
<html>

<head>
    <title><?= $title ?></title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        .select2-container {
            width: 100% !important;
        }
    </style>
</head>

<body>
    <div class="container-fluid">
        <h3>Data Sekbid</h3>
        <button class="btn btn-sm btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalTambah">+ Tambah Sekbid</button>


        <div class="table-responsive">
            <table class="table table-bordered text-center">
                <thead class="thead-dark">
                    <tr style="background-color: #79bfe8;">
                        <th class="text-center">NO</th>
                        <th class="text-center">NAMA SEKBID</th>
                        <th class="text-center">CO</th>
                        <th class="text-center">ANGGOTA</th>
                        <th class="text-center">AKSI</th>
                    </tr>
                </thead>
                <tbody id="iTbSekbid">

                </tbody>


            </table>
        </div>
    </div>

    <!-- <table class="table table-bordered">
    <tr>
        <th>No</th>
        <th>Nama Sekbid</th>
        <th>CO</th>
        <th>Anggota</th>
        <th>Aksi</th>
    </tr>
    <?php $no = 1;
    foreach ($sekbid as $s): ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= $s->nama_sekbid ?></td>
        <td><?= $s->co ?></td>
        <td>
            <?php
            $anggotaList = json_decode($s->anggota);
            echo implode('<br>', $anggotaList);
            ?>
        </td>
        <td>
            <div class="dropdown">
            <button class="btn btn-sm btn-secondary dropdown-toggle" data-bs-toggle="dropdown">
              Aksi
            </button>

                <ul class="dropdown-menu">
                  <li><button 
                    class="dropdown-item btn btn-warning btn-sm btn-edit" 
                    data-bs-toggle="modal" 
                    data-bs-target="#modalEdit" 
                    data-id="<?= $s->id_sekbid ?>"
                    data-nama="<?= $s->nama_sekbid ?>"
                    data-co="<?= $s->co ?>"
                    data-anggota='<?= htmlspecialchars($s->anggota, ENT_QUOTES, 'UTF-8') ?>'
                    onclick="return confirm('Sebelum menambah anggota/co, kosongkan terlebih dahulu!')"
                >Tambah Anggota/CO</button></li>
                  <li><a class="dropdown-item btn btn-danger btn-sm" href="<?= base_url('admin/sekbid1/hapus/' . $s->id_sekbid) ?>" onclick="return confirm('Hapus data ini?')">Hapus Sekbid</a></li>
                  <li><button class="dropdown-item btn btn-danger btn-sm">Kosongkan Anggota/CO</button></li>
                  <li><button class="dropdown-item btn btn-info btn-sm">Lihat Proker</button></li>
                </ul>    
            </div>
        </td>

        <td>



            <div class="dropdown">
                <button class="btn btn-sm btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton<?= $s->id_sekbid ?>" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    Aksi
                </button>
                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton<?= $s->id_sekbid ?>">
                    <li><button class="dropdown-item">Kosongkan Anggota/CO</button></li>
                    <li><button 
                        class="dropdown-item" 
                        data-bs-toggle="modal"
                        data-bs-target="#modalEdit" 
                        data-id="<?= $s->id_sekbid ?>"
                        data-nama="<?= $s->nama_sekbid ?>"
                        data-co="<?= $s->co ?>"
                        data-anggota='<?= htmlspecialchars($s->anggota, ENT_QUOTES, 'UTF-8') ?>'
                        onclick="return confirm('Sebelum menambah anggota/co, kosongkan terlebih dahulu!')"
                    >Tambah Anggota/CO</button></li>
                    <li><a class="dropdown-item" href="<?= base_url('admin/sekbid1/hapus/' . $s->id_sekbid) ?>" onclick="return confirm('Hapus data ini?')">Hapus Sekbid</a></li>
                    <li><button class="dropdown-item">Lihat Proker</button></li>
                </ul>
            </div>
        </td>
    </tr>
    <?php endforeach; ?>
</table> -->

    <!-- Modal Tambah Sekbid -->
    <div class="modal fade" id="modalTambah">
        <div class="modal-dialog">
            <div class="modal-content">
                <!-- <form action="<?= base_url('admin/sekbid1/simpan') ?>" method="post"> -->
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Sekbid</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="i_nama_sekbid" name="id_sekbid">
                    <label>Nama Sekbid</label>
                    <input type="text" name="nama_sekbid" class="form-control" required>
                   
                
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" onclick="f_tambah_sekbid();">Simpan</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
                <!-- </form> -->
            </div>
        </div>
    </div>

    <!-- Modal Edit Sekbid -->
    <div class="modal fade" id="modalEdit">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="<?= base_url('admin/sekbid1/update') ?>" method="post">
                    <input type="hidden" name="id_sekbid" id="edit-id">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Sekbid</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <input type="hidden" id="iID_SEKBID" name="id_sekbid">
                    <div class="modal-body">
                        <!-- <label>Nama Sekbid</label>
                    <input type="text" name="nama_sekbid" id="edit-nama" class="form-control" required><br -->>

                        <label>CO</label>
                        <select class="form-control select2" name="co" id="edit-co" required>
                            <option value="">-- Pilih CO --</option>
                            <?php foreach ($anggota as $a): ?>
                                <option value="<?= $a->nama_lengkap ?>"><?= $a->nama_lengkap ?></option>
                            <?php endforeach; ?>
                        </select><br>

                        <label>Anggota</label>
                        <select class="form-control select2" name="anggota[]" id="edit-anggota" multiple required>
                            <?php foreach ($anggota as $a): ?>
                                <option value="<?= $a->nama_lengkap ?>"><?= $a->nama_lengkap ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success">Update</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- JS CDN -->
    <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {
    $('.select2').select2({
        dropdownParent: $('#modalTambah, #modalEdit')
    });

    // Untuk Tambah - CO tidak boleh dipilih jadi anggota
    $('#select-co').on('change', function() {
        var co = $(this).val();
        $('#select-anggota option').prop('disabled', false);
        $('#select-anggota option[value="' + co + '"]').prop('disabled', true);
        $('#select-anggota').val(null).trigger('change');
    });

    // Modal Edit - isi data otomatis
    $('.btn-edit').on('click', function() {
        var id = $(this).data('id');
        var nama = $(this).data('nama');
        var co = $(this).data('co');
        var anggota = JSON.parse($(this).data('anggota'));

        $('#edit-id').val(id);
        $('#edit-nama').val(nama);
        $('#edit-co').val(co).trigger('change');
        $('#edit-anggota').val(anggota).trigger('change');

        // disable CO dari daftar anggota
        $('#edit-anggota option').prop('disabled', false);
        $('#edit-anggota option[value="' + co + '"]').prop('disabled', true);
    });

    $('#edit-co').on('change', function() {
        var co = $(this).val();
        $('#edit-anggota option').prop('disabled', false);
        $('#edit-anggota option[value="' + co + '"]').prop('disabled', true);
        $('#edit-anggota').val(null).trigger('change');
    });
});
</script> -->
    <!-- <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        $(document).ready(function() {
            // ==== SELECT2: Modal Tambah ====
            // $('#select-co').select2({
            //     dropdownParent: $('#modalTambah'),
            //     closeOnSelect: true,
            //     placeholder: "Pilih CO"
            // });

            // $('#select-anggota').select2({
            //     dropdownParent: $('#modalTambah'),
            //     closeOnSelect: false,
            //     placeholder: "Pilih Anggota"
            // });

            // // ==== SELECT2: Modal Edit ====
            // $('#edit-co').select2({
            //     dropdownParent: $('#modalEdit'),
            //     closeOnSelect: true,
            //     placeholder: "Pilih CO"
            // });

            // $('#edit-anggota').select2({
            //     dropdownParent: $('#modalEdit'),
            //     closeOnSelect: false,
            //     placeholder: "Pilih Anggota"
            // });

            // ==== Logic: Tambah - Disable CO dari daftar anggota ====
            // $('#select-co').on('change', function() {
            //     var co = $(this).val();
            //     $('#select-anggota option').prop('disabled', false);
            //     $('#select-anggota option[value="' + co + '"]').prop('disabled', true);
            //     $('#select-anggota').val(null).trigger('change');
            // });

            // ==== Logic: Edit - Isi data dan disable CO dari anggota ====
            // $('.btn-edit').on('click', function() {
            //     var id = $(this).data('id');
            //     var nama = $(this).data('nama');
            //     var co = $(this).data('co');
            //     var anggota = JSON.parse($(this).data('anggota'));

            //     $('#edit-id').val(id);
            //     $('#edit-nama').val(nama);
            //     $('#edit-co').val(co).trigger('change');
            //     $('#edit-anggota').val(anggota).trigger('change');

            //     // Disable CO dari daftar anggota
            //     $('#edit-anggota option').prop('disabled', false);
            //     $('#edit-anggota option[value="' + co + '"]').prop('disabled', true);
            // });

            // ==== Logic: Edit - Ganti CO, reset pilihan anggota ====
            // $('#edit-co').on('change', function() {
            //     var co = $(this).val();
            //     $('#edit-anggota option').prop('disabled', false);
            //     $('#edit-anggota option[value="' + co + '"]').prop('disabled', true);
            //     $('#edit-anggota').val(null).trigger('change');
            // });

            f_get_data();
        });

        function f_tambah_sekbid() {
            var nama_sekbid = $("#i_nama_sekbid").val() ;

            $.ajax({
                type    : "POST",
                url : "<?php echo base_url('admin/sekbid1/f_tambah_sekbid_c') ?>",
                data: {nama_sekbid},
                dataType: 'json',
                success : function(data) {
                    console.log(data) ;
                }
            })
        }

        function f_get_data() {
            $.ajax({
                type: 'POST',
                url: '<?php echo base_url("admin/sekbid1/get_data_c") ?>',
                data: {},
                dataType: 'json',
                success: function(response) {
                    console.log(response);

                    if (response.length > 0) {
                        var eTable = ``;
                        var mNo = 1
                        var anggota;
                        var anggota_x;

                        for (var i in response) {

                            // var BTN_TAMBAH = `<button class="btn btn-warning btn-sm" onclick="f_get_data_edit(` + response[i].id_jadwal + `)">Tambah Siswa</button>` ;
                            // var BTN_KOSONGKAN = `<button class="btn btn-danger btn-sm" onclick="f_kosongkan_jadwal(` + response[i].id_jadwal + `)">Kosongkan Jadwal</button>`

                            if (response[i].anggota != '-') {
                                anggota = response[i].anggota;


                                // var anggota = "[John,Doe,Jane]";
                                var anggota_x = anggota.replace(/[\[\]"]/g, "").replace(/,/g, "<br>");

                                // console.log(formatted);


                                // anggota_x = anggota.replace(",", "<br>")
                                // console.log(nama_siswa_x) ;
                            } else {

                                anggota_x = '-';
                            }


                            eTable +=
                                `<tr style="cursor: pointer;">
                                    <td class="text-center">` + mNo + `</td>
                                    <td class="text-center">` + response[i].nama_sekbid + `</td>
                                    <td class="text-center">` + response[i].co + `</td>
                                    <td class="text-center">` + anggota_x + `</td>
                                    <td class="text-center"><button class="btn btn-sm btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Aksi</button>
                                        <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                            <li><button class="dropdown-item" onclick="f_kosongkan_agt(` + response[i].id_sekbid + `)">Kosongkan Anggota/CO</button></li>
                                            <li><button 
                                                class="dropdown-item" 
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalEdit"
                                                onclick="return confirm('Sebelum menambah anggota/co, kosongkan terlebih dahulu!')"
                                            >Tambah Anggota/CO</button></li>
                                            <li><a class="dropdown-item" onclick="f_hapus_sekbid">Hapus Sekbid</a></li>
                                            <li><button class="dropdown-item">Lihat Proker</button></li>
                                        </ul></td>
                                </tr>   `;


                            mNo++;
                        }

                    }

                    $("#iTbSekbid").html(eTable);

                }
            });
        }

        function f_kosongkan_agt(id_sekbid) {
            console.log(id_sekbid);
            // var id_jadwal = $("#iID_JADWAL").val() ;
            Swal.fire({
                title: 'Apakah kamu yakin?',
                text: "Nama anggota dan CO akan dikosongkan dari sekbid ini.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, kosongkan!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: 'POST',
                        url: '<?php echo base_url("admin/sekbid1/f_kosongkan_sekbid_c") ?>',
                        data: {
                            id_sekbid
                        },
                        dataType: 'json',
                        success: function(res) {
                            if (res > 0) {
                                Swal.fire(
                                    'Berhasil!',
                                    res.pesan,
                                    'success'
                                );
                                // table.ajax.reload();
                                f_get_data();
                            } else {
                                Swal.fire(
                                    'Gagal!',
                                    res.pesan,
                                    'error'
                                );
                            }
                        }
                    });
                }
            });
        }

        function f_hapus_sekbid(id_sekbid) {
            console.log(id_sekbid);
            // var id_jadwal = $("#iID_JADWAL").val() ;
            Swal.fire({
                title: 'Apakah kamu yakin?',
                text: "Sekbid akan dihapus dari daftar ini.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Hapus!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: 'POST',
                        url: '<?php echo base_url("admin/sekbid1/f_hapus_sekbid_c") ?>',
                        data: {
                            id_sekbid
                        },
                        dataType: 'json',
                        success: function(res) {
                            if (res > 0) {
                                Swal.fire(
                                    'Berhasil!',
                                    res.pesan,
                                    'success'
                                );
                                // table.ajax.reload();
                                f_get_data();
                            } else {
                                Swal.fire(
                                    'Gagal!',
                                    res.pesan,
                                    'error'
                                );
                            }
                        }
                    });
                }
            });
        }

        function f_update_sekbid() {
            var id_sekbid = $("#iID_SEKBID").val();
            var id_co = $("#select-co").val();
            var id_anggota = $("#select-anggota").val();

            console.log(id_sekbid, id_co, id_anggota)

            $.ajax({
                type: 'POST',
                url: '<?php echo base_url("admin/sekbid1/f_update_sekbid_c") ?>',
                data: {
                    id_sekbid,
                    id_co,
                    id_anggota
                },
                dataType: 'json',
                success: function(response) {
                    console.log(response);

                    if (response > 0) {
                        $("#modalTambah").modal("hide");
                        f_get_data();
                    }
                }
            });
        }
    </script>


</body>

</html>