<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Jadwal Piket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet">
    <style>
        .badge-container {
            margin-top: 10px;
        }

        .badge {
            margin: 3px;
        }
    </style>
</head>

<body>
    <div class="container-fluid">
        <div class="card mt-3 mb-4 shadow">
            <div class="card-body" style="background-color:rgba(255, 255, 255, 0.59);">
                <h3>Jadwal Piket</h3>
                <?php if (!empty($jadwal)) : ?>
                    <div class="mt-3">
                        <table class="table table-bordered table-striped table-hover">
                            <thead class="thead-light text-center">
                                <tr>
                                    <th class="text-center">NO</th>
                                    <th class="text-center">HARI</th>
                                    <th class="text-center">NAMA SISWA</th>
                                    <th class="text-center">AKSI</th>
                                </tr>
                            </thead>
                            <tbody id="iTbJadwal">

                            </tbody>


                        </table>
                    </div>
                <?php else : ?>
                    <div class="alert alert-dark" role="alert">
                        Belum ada jadwal piket.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Modal Tambah -->
    <div class="modal fade" id="addModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="<?= base_url('try_jadwal/addJadwal'); ?>" method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title"></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <label>Hari:</label>
                        <select name="hari" class="form-control" required>
                            <option>Senin</option>
                            <option>Selasa</option>
                            <option>Rabu</option>
                            <option>Kamis</option>
                            <option>Jumat</option>
                            <option>Sabtu</option>
                        </select>

                        <label class="mt-3">Nama Siswa:</label>
                        <select id="modalSelectUser" name="nama_siswa[]" class="form-control" multiple required>
                            <?php foreach ($users as $user): ?>
                                <option value="<?= $user->name; ?>"><?= $user->name; ?></option>
                            <?php endforeach; ?>
                        </select>

                        <div id="selectedUsers" class="badge-container"></div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success">Simpan</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Edit -->
    <div class="modal fade" id="editModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="<?= base_url('try_jadwal/updateJadwal'); ?>" method="POST">
                    <div class="modal-header" style="background-color: #547792; color:white">
                        <h5 class="modal-title">TAMBAH SISWA</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="iID_JADWAL" name="id_jadwal">
                        <input type="hidden" id="anggota_saat_ini">
                        <label class="mt-3">Nama Siswa:</label>
                        <select id="edit_nama_siswa" name="nama_siswa[]" class="form-control" multiple required>
                            <?php foreach ($users as $user): ?>
                                <option value="<?= $user->id_anggota; ?>"><?= $user->name; ?></option>
                            <?php endforeach; ?>
                        </select>

                        <!-- <div id="edit_selectedUsers" class="badge-container"></div> -->
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="button" class="btn" style="background-color: #547792; color:white" onclick="f_update_jadwal()">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {

            $('#modalSelectUser').select2({
                dropdownParent: $('#addModal'),
                placeholder: "Pilih nama siswa...",
                width: '100%',
                allowClear: true
            });

            $('#edit_nama_siswa').select2({
                dropdownParent: $('#editModal'),
                placeholder: "Pilih nama siswa...",
                width: '100%',
                allowClear: true
            });


            $('#modalSelectUser').on('change', function() {
                let selected = $(this).val();
                let container = $('#selectedUsers').html('');
                selected?.forEach(name => {
                    container.append('<span class=nama_siswa_x"badge bg-primary">' + name + '</span>');
                });
            });

            $('#edit_nama_siswa').on('change', function() {
                let selected = $(this).val();
                let container = $('#edit_selectedUsers').html('');
                selected?.forEach(name => {
                    container.append('<span class="badge bg-warning text-dark">' + name + '</span>');
                });
            });
            f_get_data();

        });

        function f_get_data() {
            $.ajax({
                type: 'POST',
                url: '<?php echo base_url("try_jadwal/get_data_c") ?>',
                data: {},
                dataType: 'json',
                success: function(response) {
                    console.log(response);

                    if (response.length > 0) {
                        var eTable = ``;
                        var mNo = 1
                        var nama_siswa;
                        var nama_siswa_x;

                        for (var i in response) {

                            var BTN_TAMBAH = `<button class="btn btn-warning btn-sm" onclick="f_get_data_edit(` + response[i].id_jadwal + `)"><i class="fas fa-plus fa-sm text-white"></i></button>`;
                            var BTN_KOSONGKAN = `<button class="btn btn-danger btn-sm" onclick="f_kosongkan_jadwal(` + response[i].id_jadwal + `)">Kosongkan Jadwal</button>`



                            eTable +=
                                `<tr style="cursor: pointer;">
                                    <td class="text-center">` + mNo + `</td>
                                    <td class="text-center">` + response[i].hari + `</td>
                                    <td>` + response[i].nama_siswa + `</td>
                                    <td class="text-center"> ` + BTN_TAMBAH + ` ` + BTN_KOSONGKAN + `</td>
                                </tr>   `;


                            mNo++;
                        }

                    }

                    $("#iTbJadwal").html(eTable);

                }
            });
        }

        function f_kosongkan_jadwal(id_jadwal) {
            console.log(id_jadwal);
            // var id_jadwal = $("#iID_JADWAL").val() ;
            Swal.fire({
                title: 'Apakah kamu yakin?',
                text: "Nama siswa akan dikosongkan dari jadwal ini.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, kosongkan!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: 'POST',
                        url: '<?php echo base_url("try_jadwal/f_kosongkan_jadwal_c") ?>',
                        data: {
                            id_jadwal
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


        // function f_get_data_edit(edit_id_jadwal) {


        //     $("#iID_JADWAL").val(edit_id_jadwal);
        //     $.ajax({
        //         type: 'POST',
        //         url: '<?php echo base_url("try_jadwal/f_get_data_edit_c") ?>',
        //         data: {
        //             edit_id_jadwal
        //         },
        //         dataType: 'json',
        //         success: function(response) {
        //             console.log(response[0].id_anggota)

        //             var id_anggota = $("#edit_nama_siswa").val();

        //             var test = `$('#edit_nama_siswa').val([` + response[0].id_anggota + `]).trigger('change');`
        //             eval(test)
        //             $("#editModal").modal("show")
        //         }
        //     });
        // }

        function f_get_data_edit(edit_id_jadwal) {
            $("#iID_JADWAL").val(edit_id_jadwal);
            $.ajax({
                type: 'POST',
                url: '<?php echo base_url("try_jadwal/f_get_data_edit_c") ?>',
                data: {
                    edit_id_jadwal
                },
                dataType: 'json',
                success: function(response) {
                    console.log("Raw Response:", response);
                    console.log("Length:", response.length);

                    // Pengecekan lebih aman
                    if (!response || response.length === 0 || (response.length === 1 && !response[0].id_anggota)) {
                        // Tidak ada data anggota -> tampilkan modal edit
                        $("#edit_nama_siswa").val([]).trigger('change');
                        $("#editModal").modal("show");
                    } else {
                        // Masih ada anggota -> tampilkan SweetAlert
                        Swal.fire({
                            title: 'Masih ada nama anggota!',
                            text: "Kosongkan terlebih dahulu sebelum mengubah.",
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonText: 'Kosongkan',
                            cancelButtonText: 'Batal'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                f_kosongkan_jadwal(edit_id_jadwal);
                            }
                        });
                    }
                },
                error: function(xhr) {
                    console.error(xhr.responseText);
                }
            });
        }




        function f_update_jadwal() {
            var id_jadwal = $("#iID_JADWAL").val();
            var id_anggota = $("#edit_nama_siswa").val(); // array karena multiple select

            if (!id_anggota || id_anggota.length === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Tidak ada siswa dipilih!',
                    text: 'Silakan pilih minimal satu nama siswa.'
                });
                return;
            }

            $.ajax({
                type: 'POST',
                url: '<?php echo base_url("try_jadwal/f_update_jadwal_c") ?>',
                data: {
                    id_jadwal: id_jadwal,
                    id_anggota: id_anggota
                },
                dataType: 'json',
                success: function(response) {
                    if (response.status == true) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: 'Jadwal berhasil diperbarui.'
                        });
                        $("#editModal").modal("hide");
                        f_get_data(); // reload datanya
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: 'Jadwal gagal diperbarui.'
                        });
                    }
                },
                error: function(xhr) {
                    console.error(xhr.responseText);
                }
            });
        }
    </script>
</body>
<!-- </html> -->