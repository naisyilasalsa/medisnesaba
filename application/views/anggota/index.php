<div class="container-fluid">
    <div class="card mt-3 mb-4 shadow">
        <div class="card-body" style="background-color:rgba(255, 255, 255, 0.59);">
            <h3>Data Anggota</h3>
            <!-- Dropdown Pilih Angkatan -->
            <?php if (!empty($anggota)) : ?>
                <div class="mb-3">
                    <label class="fw-bold">Pilih Angkatan:</label>
                    <select name="angkatan" id="pilihAngkatan" class="form-select">
                        <option value="">Semua</option>
                        <?php foreach ($angkatan as $row): ?>
                            <option value="<?= $row['angkatan']; ?>" <?= (isset($_GET['angkatan']) && $_GET['angkatan'] == $row['angkatan']) ? 'selected' : ''; ?>>
                                <?= $row['angkatan']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
        </div>
    </div>

    <div class="card mt-3 mb-4 shadow">
        <div class="card-body" style="background-color:rgba(255, 255, 255, 0.59);">
            <table id="tabel_invoice" class="table table-bordered table-striped table-hover mt-3">
                <thead class="thead-light text-center">
                    <tr>
                        <th>NO</th>
                        <th>NAMA</th>
                        <th>ANGKATAN</th>
                        <th>JURUSAN</th>
                    </tr>

                </thead>
                <tbody>
                    <?php $id = 1;
                    foreach ($anggota as $a): ?>
                        <tr>
                            <td class="text-center"><?= $id++; ?></td>
                            <td><?= htmlspecialchars($a['nama_lengkap']); ?></td>
                            <td class="text-center"><?= htmlspecialchars($a['angkatan']); ?></td>
                            <td class="text-center"><?= htmlspecialchars($a['jurusan']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

        <?php else : ?>
            <div class="alert alert-dark" role="alert">
                Belum ada data anggota.
            </div>
        <?php endif; ?>
        </div>
    </div>
</div>


<script type="text/javascript">
    console.log("Test!");

    // Event Listener untuk dropdown Pilih Angkatan
    document.getElementById("pilihAngkatan").addEventListener("change", function() {
        let selectedValue = this.value;
        if (selectedValue === "tambah_angkatan") {
            let modal = new bootstrap.Modal(document.getElementById("modalTambahAngkatan"));
            modal.show();
            this.value = ""; // Reset dropdown agar tidak terpilih lagi
        } else {
            window.location.href = "<?= base_url('anggota') ?>?angkatan=" + encodeURIComponent(selectedValue);
        }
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