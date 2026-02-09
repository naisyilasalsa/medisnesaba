<div class="container-fluid">
    <h2 class="mb-4">
        RIWAYAT PENGAMBILAN OBAT
        <span class="badge" style="background-color:rgb(52, 79, 100); color:white;"><?= $user->nama ?></span>
    </h2>
    <?php if (!empty($riwayat)) : ?>
        <form method="get" class="row mb-4">
            <div class="col-md-3">
                <select name="filter_by" class="form-control" id="filter_by" required>
                    <option value="">Cari Berdasarkan</option>
                    <option value="tanggal" <?= set_select('filter_by', 'tanggal', $this->input->get('filter_by') == 'tanggal') ?>>Tanggal</option>
                    <option value="keperluan" <?= set_select('filter_by', 'keperluan', $this->input->get('filter_by') == 'keperluan') ?>>Keperluan</option>
                </select>
            </div>
            <div class="col-md-5">
                <input type="text" name="keyword" id="keyword_input" class="form-control" placeholder="Masukkan keyword" value="<?= htmlspecialchars($this->input->get('keyword')) ?>">
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn" style="background-color:rgb(174, 205, 230); color:white">Cari</button>
                <a href="<?= base_url('obat/riwayat'); ?>" class="btn btn-secondary">Reset</a>
            </div>
        </form>

        <?php if ($this->session->flashdata('success')): ?>
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: '<?= $this->session->flashdata("success") ?>',
                    showConfirmButton: false,
                    timer: 2000
                });
            </script>
        <?php endif; ?>
        <div class="row justify-content-center">
            <?php foreach ($riwayat as $r): ?>
                <div class="card ml-3 mb-3" style="width: 16rem; text-align: center; background-color: rgba(148, 180, 193, 0.59);">
                    <div class="card-body">
                        <h5 class="card-title">Tanggal: <?= date('d M Y', strtotime($r->tanggal)) ?></h5>
                        <p class="card-text">
                            <strong>Keperluan:</strong> <?= $r->keperluan ?>
                        </p>

                        <?php
                        // Ambil detail invoice untuk setiap item
                        $detail = $this->Model_obat->get_detail_invoice($r->id_invoice);
                        ?>

                        <?php if (!empty($detail)) : ?>
                            <hr style="border-top: 0 8px solid gray; margin: 8px 0;">
                            <p><strong>Obat yang Diambil:</strong>
                                <?php
                                $daftar_obat = [];
                                foreach ($detail as $item) {
                                    $daftar_obat[] = $item->nama_obat . ' (' . $item->jumlah . ')';
                                }
                                echo implode(', ', $daftar_obat);
                                ?>
                            </p>
                        <?php else: ?>
                            <p><strong>Obat yang Diambil:</strong> Tidak ada.</p>
                        <?php endif; ?>
                    </div>
                </div>

            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-dark">Belum ada pengambilan obat.</div>
    <?php endif; ?>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const filterBy = document.getElementById('filter_by');
        const keywordInput = document.getElementById('keyword_input');

        filterBy.addEventListener('change', function() {
            if (this.value === 'tanggal') {
                keywordInput.type = 'date';
                keywordInput.placeholder = 'Pilih tanggal';
            } else {
                keywordInput.type = 'text';
                keywordInput.placeholder = 'Masukkan keperluan';
            }
        });

        // Initial set on page load
        if (filterBy.value === 'tanggal') {
            keywordInput.type = 'date';
        }
    });
</script>