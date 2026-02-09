<div class="container-fluid">
  <div class="card mt-3 mb-4 shadow">
    <div class="card-body" style="background-color:rgba(255, 255, 255, 0.59);">
      <h3>Riwayat Pengambilan Obat</h3>

      <?php if (!empty($invoices)) : ?>
        <!-- Pilih metode filter -->
        <div class="mb-3">
          <form method="get" action="<?= base_url('admin/invoice'); ?>" class="row g-3 mb-4">

            <div class="col-md-8">
              <label class="form-label">Filter Tanggal</label>
              <div class="input-group">
                <input type="date" class="form-control" name="tanggal_mulai" value="<?= htmlspecialchars($filter['tanggal_mulai'] ?? '') ?>">
                <span class="input-group-text">hingga</span>
                <input type="date" class="form-control" name="tanggal_selesai" value="<?= htmlspecialchars($filter['tanggal_selesai'] ?? '') ?>">
              </div>
            </div>

            <div class="col-md-4 d-flex align-items-end">
              <button type="submit" class="btn me-2" style="background-color: rgb(135, 180, 215); color:white;">Filter</button>
              <a href="<?= base_url('admin/invoice'); ?>" class="btn btn-secondary">Reset</a>
            </div>

          </form>




          <a href="<?= base_url('admin/invoice/export_excel?' . http_build_query($filter)) ?>" class="btn btn-success btn-sm">
            <i class="fas fa-file-excel"></i> Export Excel
          </a>
          <a href="<?= base_url('admin/invoice/export_pdf?' . http_build_query($filter)) ?>" class="btn btn-danger btn-sm" target="_blank">
            <i class="fa fa-file-pdf"></i> Export PDF
          </a>
        </div>
    </div>
  </div>
  <div class="card mt-3 mb-4 shadow">
    <div class="card-body" style="background-color:rgba(255, 255, 255, 0.59);">
      <!-- Tabel invoice (sama seperti sebelumnya) -->
      <table id="tabel_invoice" class="table text-center table-striped table-bordered table-hover">
        <thead class="thead-light">
          <tr>
            <th scope="col">TANGGAL</th>
            <th scope="col">NAMA SISWA</th>
            <th scope="col">ANGKATAN</th>
            <th scope="col">JURUSAN</th>
            <th scope="col">KEPERLUAN</th>
            <th scope="col" style="width:120px;">AKSI</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($invoices as $invoice): ?>
            <tr>
              <td><?= date('d M Y', strtotime($invoice->tanggal)) ?></td>
              <td><?= htmlspecialchars($invoice->nama) ?></td>
              <td><?= htmlspecialchars($invoice->angkatan) ?></td>
              <td><?= htmlspecialchars($invoice->jurusan) ?></td>
              <td><?= htmlspecialchars($invoice->keperluan) ?></td>
              <td>
                <a href="<?= base_url('admin/invoice/detail/' . $invoice->id_invoice) ?>" class="btn btn-sm" style="background-color: #547792; color:white;">Detail</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
<?php else : ?>
  <div class="alert alert-dark" role="alert">
    Belum ada pengambilan obat.
  </div>
<?php endif; ?>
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


  const filterSelect = document.getElementById('filter_by');
  const formTanggal = document.getElementById('form_tanggal');
  const formNama = document.getElementById('form_nama');
  const formAngkatan = document.getElementById('form_angkatan');
  const formJurusan = document.getElementById('form_jurusan');

  function toggleForms() {
    const val = filterSelect.value;
    formTanggal.style.display = val === 'tanggal' ? 'flex' : 'none';
    formNama.style.display = val === 'nama' ? 'flex' : 'none';
    formAngkatan.style.display = val === 'angkatan' ? 'flex' : 'none';
    formJurusan.style.display = val === 'jurusan' ? 'flex' : 'none';
  }

  filterSelect.addEventListener('change', toggleForms);

  window.onload = () => {
    const selected = filterSelect.getAttribute('data-selected');
    if (selected) {
      filterSelect.value = selected;
    }
    toggleForms();
  };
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