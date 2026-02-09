<link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">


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
</head>

<body>

    <div class="container-fluid">
        <div class="card mt-3 mb-4 shadow">
            <div class="card-body" style="background-color:rgba(255, 255, 255, 0.59);">
                <h3>Daftar Tagihan</h3>
                <button class="btn btn-sm" style="background-color: #547792; color: white"
                    data-toggle="modal" data-target="#modalTambahTagihan"><i class="fas fa-plus fa-sm"></i> Tambah Tagihan</button>
            </div>
        </div>
        <?php if (!empty($tagihan)) : ?>
            <div class="card mt-3 mb-4 shadow">
                <div class="card-body" style="background-color:rgba(255, 255, 255, 0.59);">
                    <table id="tabel_invoice" class="table table-bordered table-striped table-hover text-center mt-2">

                        <thead class="thead-light">
                            <tr>
                                <th>NO</th>
                                <th>JUDUL TAGIHAN</th>
                                <th>TANGGAL</th>
                                <th>ANGKATAN</th>
                                <th>JUMLAH (Rp)</th>
                                <th>KETERANGAN</th>
                                <!-- <th>Jumlah Bayar</th> -->
                                <th>AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1;
                            foreach ($tagihan as $data) { ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= $data['judul'] ?></td>
                                    <td><?= $data['tanggal'] ?></td>
                                    <td><?= $data['angkatan'] ?></td>
                                    <td><?= number_format($data['jumlah'], 0, ',', '.') ?></td>
                                    <td><?= $data['keterangan'] ?></td>
                                    <!-- <td><?= $data['jumlah_bayar'] ?>/<?= $data['total_anggota'] ?></td> -->
                                    <!-- <td>
                            <?= isset($data['jumlah_bayar']) && $data['jumlah_bayar'] > 0 ? number_format($data['jumlah_bayar'], 0, ',', '.') : 'Belum Dibayar' ?>
                            /<?= isset($data['total_anggota']) && $data['total_anggota'] > 0 ? $data['total_anggota'] : 0 ?>
                        </td> -->

                                    <td>
                                        <a href="<?= site_url('admin/tagihan/detail/' . $data['id_tagihan']) ?>" class="btn btn-sm" style="background-color:rgb(54, 92, 121); color: white">Detail</a>
                                        <a href="#" class="btn btn-sm" style="background-color: #D84040; color: white"
                                            onclick="hapusTagihan(<?= $data['id_tagihan'] ?>)"><i class="fas fa-trash"></i></a>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                <?php else : ?>
                    <div class="alert alert-dark" role="alert">
                        Belum ada tagihan.
                    </div>
                <?php endif; ?>
                </div>
            </div>
    </div>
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


    <div class="modal fade" id="modalTambahTagihan" tabindex="-1" role="dialog" aria-labelledby="modalTambahTagihanLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header" style="background-color: #547792; color: white">
                    <h5 class="modal-title" id="modalTambahTagihanLabel">TAMBAH TAGIHAN</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="<?= site_url('admin/tagihan/tambah') ?>" method="POST">
                        <div class="form-group">
                            <label for="judul">Judul Tagihan</label>
                            <input type="text" class="form-control" id="judul" name="judul" required>
                        </div>
                        <div class="form-group">
                            <label for="tanggal">Tanggal Tagihan</label>
                            <input type="date" class="form-control" id="tanggal" name="tanggal" required>
                        </div>
                        <div class="form-group">
                            <label for="angkatan">Angkatan</label>
                            <select class="form-control" id="angkatan" name="angkatan" required>
                                <option value="">Pilih Angkatan</option>
                                <?php foreach ($angkatan as $a) { ?>
                                    <option value="<?= $a['angkatan'] ?>"><?= $a['angkatan'] ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="jumlah">Jumlah (Rp)</label>
                            <input type="number" class="form-control" id="jumlah" name="jumlah" required>
                        </div>
                        <div class="form-group">
                            <label for="keterangan">Keterangan</label>
                            <textarea class="form-control" id="keterangan" name="keterangan" rows="3" required></textarea>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                            <button type="submit" class="btn" style="background-color: #547792; color: white">Simpan Tagihan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>

<script>
    function hapusTagihan(id_tagihan) {
        Swal.fire({
            title: 'Yakin ingin menghapus?',
            text: "Tagihan yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                // Redirect ke controller hapus
                window.location.href = "<?= base_url('admin/tagihan/hapus/') ?>" + id_tagihan;
            }
        });
    }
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


</html>