<div class="container-fluid">
    <div class="card mt-3 mb-4 shadow">
        <div class="card-body" style="background-color:rgba(255, 255, 255, 0.59);">
            <h3>Presensi Agenda</h3>
            <?php if ($this->session->flashdata('success')): ?>
                <div class="alert alert-success"><?= $this->session->flashdata('success'); ?></div>
            <?php endif; ?>

            <?php if (empty($agenda_presensi)): ?>
                <div class="alert alert-dark">Belum ada data presensi yang tersedia.</div>
            <?php else: ?>
        </div>
    </div>


    <div class="card mt-3 mb-4 shadow">
        <div class="card-body" style="background-color:rgba(255, 255, 255, 0.59);">
            <table id="tabel_invoice" class="table table-bordered table-striped table-hover shadow-sm text-center">
                <thead class="thead-light">
                    <tr>
                        <th>TANGGAL</th>
                        <th>AGENDA</th>
                        <th>HADIR</th>
                        <th>SAKIT</th>
                        <th>IZIN</th>
                        <th>ALPHA</th>
                        <th>AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($agenda_presensi as $p): ?>
                        <tr>
                            <td><?= date('d/m/Y', strtotime($p->tanggal)) ?></td>
                            <td><?= $p->kegiatan ?></td>
                            <td><span class="badge bg-success"><?= $p->hadir ?></span></td>
                            <td><span class="badge bg-warning text-dark"><?= $p->sakit ?></span></td>
                            <td><span class="badge bg-info text-dark"><?= $p->izin ?></span></td>
                            <td><span class="badge bg-danger"><?= $p->alpa ?></span></td>
                            <td>
                                <a style="background-color: #547792; color: white;"
                                    href="<?= base_url('admin/presensi/detail/' . $p->id_agenda) ?>" class="btn btn-sm btn-info">Detail</a>

                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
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
        },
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