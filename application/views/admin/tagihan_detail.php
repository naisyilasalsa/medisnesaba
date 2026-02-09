<div class="container-fluid">
    <div class="card mt-3 mb-4 shadow">
        <div class="card-body" style="background-color:rgba(255, 255, 255, 0.59);">
            <h4><?= $tagihan['judul'] ?></h4>
            <p class="card-text">
                <strong>Tanggal: <?= $tagihan['tanggal'] ?> <br>
                    Angkatan: <?= $tagihan['angkatan'] ?><br></strong>
            </p>
            <?php if (!$sudah_ada): ?>
                <form action="<?= site_url('admin/tagihan/tambah_pembayaran/' . $tagihan['id_tagihan']) ?>" method="post">
                    <button type="submit" class="btn" style="background-color: #547792; color: #FFF1D5;">Tambah Pembayaran</button>
                </form>
                <div class="alert alert-dark" role="alert">
                    Belum ada pembayaran.
                </div>
            <?php endif; ?>

            <a href="<?= base_url('admin/tagihan/export_pdf/' . $tagihan['id_tagihan']) ?>" class="btn btn-sm btn-danger"><i class="fas fa-file-pdf"> </i> Export PDF</a>

            <a href="<?= base_url('admin/tagihan/export_excel/' . $tagihan['id_tagihan']); ?>" class="btn btn-sm btn-success"><i class="fas fa-file-excel"></i>
                Export Excel
            </a>

        </div>
    </div>
    <?php if (!empty($pembayaran)) : ?>
        <div class="card mt-3 mb-4 shadow">
            <div class="card-body" style="background-color:rgba(255, 255, 255, 0.59);">
                <table id="tabel_invoice" class="table table-hover table-bordered table-striped mt-3">
                    <thead class="thead-light text-center">
                        <tr>
                            <th>NO</th>
                            <th>NAMA</th>
                            <th>JURUSAN</th>
                            <th>STATUS</th>
                            <!-- <th>Ubah Status</th> -->
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1;
                        foreach ($pembayaran as $row): ?>
                            <tr>
                                <td class="text-center"><?= $no++ ?></td>
                                <td><?= $row['nama_lengkap'] ?></td>
                                <td class="text-center"><?= $row['jurusan'] ?></td>
                                <td class="text-center">
                                    <form action="<?= site_url('admin/tagihan/ubah_status') ?>" method="post">
                                        <input type="hidden" name="id_pembayaran" value="<?= $row['id_pembayaran'] ?>">
                                        <select name="status" class="form-control form-control-sm" onchange="this.form.submit()">
                                            <option value="Belum" <?= $row['status'] == 'Belum' ? 'selected' : '' ?>>Belum</option>
                                            <option value="Lunas" <?= $row['status'] == 'Lunas' ? 'selected' : '' ?>>Lunas</option>
                                        </select>
                                    </form>
                                </td>

                            </tr>
                        <?php endforeach ?>

                        <?php if (!empty($belum_bayar)): ?>
                            <h5 class="mt-5">Belum Membayar</h5>
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama</th>
                                        <th>Jurusan</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1;
                                    foreach ($belum_bayar as $row): ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td><?= $row['nama'] ?></td>
                                            <td><?= $row['jurusan'] ?></td>
                                            <td><span class="badge badge-danger">Belum</span></td>
                                        </tr>
                                    <?php endforeach ?>
                                </tbody>
                            </table>
                        <?php endif; ?>

                    </tbody>
                </table>
            <?php endif ?>
            <a class="btn btn-sm btn-secondary" href="<?= base_url('admin/tagihan/index') ?>">Kembali</a>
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