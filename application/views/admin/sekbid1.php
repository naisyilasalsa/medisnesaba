<!DOCTYPE html>
<html>

<head>
    <title><?= $title ?></title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Select2 CSS -->
    <!-- <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" /> -->
    <!-- <link href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@1.5.2/dist/select2-bootstrap4.min.css" rel="stylesheet" /> -->
    <link href="<?= base_url('assets/select2/css/select2.min.css') ?>" rel="stylesheet" />


    <style>
        .select2-container {
            width: 100% !important;
        }

        .select2-selection--multiple {
            min-height: 38px;
            border-radius: 0.375rem;
            /* biar rapi seperti input bootstrap */
            padding: 0.375rem 0.75rem;
            border: 1px solid #ced4da;
        }
    </style>
</head>

<body>
    <div class="container-fluid">
        <div class="card mt-3 mb-4 shadow">
            <div class="card-body" style="background-color:rgba(255, 255, 255, 0.59);">
                <h3>Data Seksi Bidang</h3>

                <button style="background-color: #547792; color: white;"
                    class="btn btn-sm mb-3" data-bs-toggle="modal" onclick="f_open_tambah()"><i class="fas fa-plus fa-sm"></i> Tambah Sekbid</button>
            </div>
        </div>

        <div class="card mt-3 mb-4 shadow">
            <div class="card-body" style="background-color:rgba(255, 255, 255, 0.59);">
                <?php if (!empty($sekbid)) : ?>
                    <div>
                        <table id="tabelAnggota" class="table table-bordered table-striped table-hover">
                            <thead class="thead-light">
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
                <?php else : ?>
                    <div class="alert alert-dark" role="alert">
                        Belum ada sekbid yang tersedia.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>


    <!-- Modal Tambah Sekbid -->
    <div class="modal fade" id="modalTambah">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="<?= base_url('admin/sekbid1/tambah') ?>" method="post">
                    <div style="background-color: #547792; color: white;" class="modal-header">
                        <h5 class="modal-title">TAMBAH SEKBID</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <label>Nama Sekbid</label>
                        <input type="text" name="nama_sekbid" class="form-control" required>

                        <label>CO</label>
                        <select id="tambah-co" class="form-control select2" name="co" required>
                            <option value="">-- Pilih CO --</option>
                            <?php foreach ($anggota as $a): ?>
                                <option value="<?= $a->id_anggota ?>"><?= $a->nama_lengkap ?></option>
                            <?php endforeach; ?>
                        </select><br>

                        <label>Anggota</label>
                        <select id="tambah-anggota" class="form-control select2" name="anggota[]" multiple required>
                            <?php foreach ($anggota as $a): ?>
                                <option value="<?= $a->id_anggota ?>"><?= $a->nama_lengkap ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn" style="background-color: #547792; color: white;">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Edit Sekbid -->
    <?php foreach ($sekbid as $s): ?>
        <div class="modal fade" id="modalEdit<?= $s->id_sekbid ?>" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="<?= base_url('admin/sekbid1/edit') ?>" method="post">
                        <input type="hidden" name="id_sekbid" value="<?= $s->id_sekbid ?>">
                        <div style="background-color: #547792; color: white;" class="modal-header">
                            <h5 class="modal-title">EDIT SEKBID</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label>Nama Sekbid</label>
                                <input type="text" name="nama_sekbid" class="form-control" value="<?= $s->nama_sekbid ?>" required>
                            </div>
                            <div class="mb-3">
                                <label>CO</label>
                                <select id="edit-co" class="form-control select2" name="co" required>
                                    <?php foreach ($anggota as $a): ?>
                                        <option value="<?= $a->id_anggota ?>" <?= ($a->id_anggota == $s->id_co) ? 'selected' : '' ?>>
                                            <?= $a->nama_lengkap ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select><br>
                            </div>
                            <div class="mb-3">
                                <label>Anggota</label>
                                <select id="edit-anggota" class="form-control select2" name="anggota[]" multiple required>
                                    <?php
                                    $anggota_terpilih = explode(',', $s->id_anggota);
                                    foreach ($anggota as $a):
                                    ?>
                                        <option value="<?= $a->id_anggota ?>"
                                            <?= in_array($a->id_anggota, $anggota_terpilih) ? 'selected' : '' ?>>
                                            <?= $a->nama_lengkap ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type=" button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                            <button type="submit" class="btn" style="background-color: #547792; color: white;">
                                Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php endforeach; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script> -->
    <script src="<?= base_url('assets/select2/js/select2.min.js') ?>"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>

    <?php foreach ($sekbid as $s): ?>
        <script>
            $(document).ready(function() {
                $('#tambah-anggota').select2({
                    dropdownParent: $('#modalTambah'),
                    placeholder: '-- Pilih Anggota   --',
                    width: '100%'
                });
                $('#modalTambah .select2').select2({
                    dropdownParent: $('#modalTambah')
                });
                $('.select2').select2({
                    width: '100%'
                });
                // ==== SELECT2: Modal Tambah ====
                $('#select-co').select2({
                    dropdownParent: $('#modalTambah'),
                    closeOnSelect: true,
                    placeholder: "Pilih CO"
                });

                $('#select-anggota').select2({
                    dropdownParent: $('#modalTambah'),
                    closeOnSelect: false,
                    placeholder: "Pilih Anggota"
                });

                // ==== SELECT2: Modal Edit ====
                $('#edit-co').select2({
                    dropdownParent: $('#modalEdit'),
                    closeOnSelect: true,
                    placeholder: "Pilih CO"
                });

                $('#edit-anggota').select2({
                    dropdownParent: $('#modalEdit'),
                    closeOnSelect: false,
                    placeholder: "Pilih Anggota"
                });



                // ==== Logic: Tambah - Disable CO dari daftar anggota ====
                $('#select-co').on('change', function() {
                    var co = $(this).val();
                    $('#select-anggota option').prop('disabled', false);
                    $('#select-anggota option[value="' + co + '"]').prop('disabled', true);
                    $('#select-anggota').val(null).trigger('change');
                });

                // ==== Logic: Edit - Isi data dan disable CO dari anggota ====
                $('.btn-edit').on('click', function() {
                    var id = $(this).data('id');
                    var nama = $(this).data('nama');
                    var co = $(this).data('co');
                    var anggota = JSON.parse($(this).data('anggota'));

                    $('#edit-id').val(id);
                    $('#edit-nama').val(nama);
                    $('#edit-co').val(co).trigger('change');
                    $('#edit-anggota').val(anggota).trigger('change');

                    // Disable CO dari daftar anggota
                    $('#edit-anggota option').prop('disabled', false);
                    $('#edit-anggota option[value="' + co + '"]').prop('disabled', true);
                });

                // ==== Logic: Edit - Ganti CO, reset pilihan anggota ====
                $('#edit-co').on('change', function() {
                    var co = $(this).val();
                    $('#edit-anggota option').prop('disabled', false);
                    $('#edit-anggota option[value="' + co + '"]').prop('disabled', true);
                    $('#edit-anggota').val(null).trigger('change');
                });

                f_get_data();
            });

            function validasiTambah() {
                const co = $('#co-tambah').val();
                const anggota = $('#anggota-tambah').val();
                if (anggota.includes(co)) {
                    Swal.fire('Error', 'CO tidak boleh menjadi anggota.', 'error');
                    return false;
                }
                return true;
            }


            // Swal.fire({
            //     icon: 'success',
            //     title: 'Berhasil',
            //     text: '<?= $this->session->flashdata('success') ?>',
            //     timer: 2000,
            //     showConfirmButton: false
            // });

            function validasiEdit() {
                const co = $('#co-edit').val();
                const anggota = $('#anggota-edit').val();
                if (anggota.includes(co)) {
                    Swal.fire('Error', 'CO tidak boleh menjadi anggota.', 'error');
                    return false;
                }
                return true;
            }

            function f_tambah_sekbid() {
                var nama_sekbid = $("#nama_sekbid").val(); // fix ambil dari input yg benar

                if (nama_sekbid == "") {
                    alert("Nama Sekbid tidak boleh kosong!");
                    return;
                }

                $.ajax({
                    type: "POST",
                    url: "<?php echo base_url('admin/sekbid1/f_tambah_sekbid_c') ?>",
                    data: {
                        nama_sekbid: nama_sekbid
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status == true) {
                            $('#modalTambah').modal('hide');
                            $("#nama_sekbid").val('');
                            f_get_data(); // reload table
                            alert("Sekbid berhasil ditambahkan!");
                        } else {
                            alert("Gagal menambahkan Sekbid.");
                        }
                    },
                    error: function(xhr) {
                        console.error(xhr.responseText);
                    }
                });
            }



            function submitEditSekbid() {
                $('#formEditSekbid').submit();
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


                                eTable +=
                                    `<tr style="cursor: pointer;">
                                    <td class="text-center">` + mNo + `</td>
                                    <td>` + response[i].nama_sekbid + `</td>
                                    <td class="text-center">` + response[i].co + `</td>
                                    <td>` + response[i].anggota + `</td>
                                    <td class="text-center"><button class="btn btn-sm btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Aksi</button>
                                        <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                            <li><button type="button" class="dropdown-item" onclick="f_open_edit(` + response[i].id_sekbid + `)">Edit</button></li>
                                            <li><a class="dropdown-item" onclick="f_hapus_sekbid(` + response[i].id_sekbid + `)">Hapus Sekbid</a></li>
                                            <li><a class="dropdown-item" onclick="f_open_proker(` + response[i].id_sekbid + `)">Lihat Proker</a></li>
                                        </ul></td>
                                </tr>   `;


                                mNo++;
                            }

                        }

                        $("#iTbSekbid").html(eTable);
                        if ($.fn.DataTable.isDataTable('#tabelAnggota')) {
                            $('#tabelAnggota').DataTable().destroy();
                        }

                        $('#tabelAnggota').DataTable({
                            responsive: true,
                            autoWidth: false,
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
                                    next: "Selanjutnya",
                                    previous: "Sebelumnya"
                                }
                            },
                            columnDefs: [{
                                targets: '_all',
                                className: 'text-center'
                            }]
                        });


                    }
                });
            }


            function f_open_edit(id_sekbid) {
                const modal = $('#modalEdit' + id_sekbid);
                modal.modal('show');

                // Inisialisasi Select2 dengan dropdownParent yang benar
                modal.find('.select2').select2({
                    dropdownParent: modal
                });
            }

            function f_open_tambah() {
                const modal = $('#modalTambah');
                modal.modal('show');

                // Inisialisasi Select2 dengan dropdownParent yang benar
                modal.find('.select2').select2({
                    dropdownParent: modal
                });
            }



            var base_url = "<?php echo base_url(); ?>";

            function f_open_proker(id_sekbid) {
                window.location.href = base_url + "admin/proker/index/" + id_sekbid;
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
                var id_co = $("#edit-co").val();
                var id_anggota = $("#edit-anggota").val();

                console.log(id_sekbid, id_co, id_anggota);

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

                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: 'Data Sekbid berhasil diperbarui.',
                                timer: 2000,
                                showConfirmButton: false
                            }).then(() => {
                                f_get_data(); // reload tabel setelah alert
                            });

                            setTimeout(function() {
                                $("#modalEdit").modal("hide");
                                f_get_data(); // reload tabel
                            }, 2000); // setelah alert selesai baru tutup modal


                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal!',
                                text: 'Gagal memperbarui data Sekbid.',
                            });
                        }
                    },

                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'Terjadi kesalahan saat menghubungi server.',
                        });
                        console.error(xhr.responseText);
                    }
                });
            }
        </script>

    <?php endforeach; ?>

    <style>
        /* Warna latar dan teks untuk tombol pagination */
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            background-color: #547792 !important;
            color: white !important;
            border: none !important;
            border-radius: 4px;
            margin: 2px;
            padding: 6px 12px;
        }

        /* Tombol aktif */
        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background-color: #2c4e63 !important;
            color: white !important;
        }

        /* Hover */
        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background-color: #435f6f !important;
            color: white !important;
        }

        /* Perbaikan khusus untuk tombol teks "Sebelumnya" dan "Selanjutnya" */
        .dataTables_wrapper .dataTables_paginate .paginate_button.previous,
        .dataTables_wrapper .dataTables_paginate .paginate_button.next {
            color: white !important;
        }
    </style>


</body>

</html>