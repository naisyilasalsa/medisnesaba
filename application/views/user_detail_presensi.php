<div class="container-fluid">


    <div class="card mt-3 mb-4 shadow">
        <div class="card-body" style="background-color:rgba(255, 255, 255, 0.59);">
            <h4 class="card-title"><?= $agenda->kegiatan ?></h4>
            <p class="card-text">
                <strong>Tanggal:</strong> <?= date('d-m-Y', strtotime($agenda->tanggal)) ?><br>
                <strong>Waktu:</strong> <?= $agenda->waktu ?><br>
                <strong>Tempat:</strong> <?= $agenda->tempat ?><br>
            </p>

            <?php if (!empty($presensi)): ?>

            <?php else: ?>
                <p><strong>Belum ada data presensi.</strong></p>
            <?php endif; ?>
        </div>
    </div>

    <?php if (empty($presensi)): ?>
        <div class="alert alert-dark">Belum ada data presensi untuk agenda ini.</div>
    <?php else: ?>
        <div class="card mt-3 mb-4 shadow">
            <div class="card-body" style="background-color:rgba(255, 255, 255, 0.59);">
                <table id="tabel_invoice" class="table table-hover table-striped table-bordered text-center shadow-sm">
                    <thead class="thead-light">
                        <tr>
                            <th>NO</th>
                            <th>NAMA LENGKAP</th>
                            <th>JURUSAN</th>
                            <th>STATUS KEHADIRAN</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1;
                        foreach ($presensi as $p): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $p->nama_lengkap ?></td>
                                <td><?= $p->jurusan ?></td>
                                <td><?= $p->status ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
    <a href="<?= base_url('presensi/index') ?>" class="btn btn-sm btn-secondary">Kembali</a>

</div>

<script>
    document.querySelectorAll('.status-dropdown').forEach(function(select) {
        select.addEventListener('change', function() {
            const form = this.closest('form');
            const formData = new FormData(form);

            fetch(form.action, {
                    method: 'POST',
                    body: formData
                }).then(response => response.text())
                .then(result => {
                    alert('Status kehadiran berhasil diubah.');
                });
        });
    });
</script>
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