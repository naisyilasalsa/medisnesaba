<div class="container-fluid">
    <h3 class="mb-4">Keranjang Obat</h3>

    <?php if (!empty($keranjang)) : ?>
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-light">
                    <tr>
                        <th>Nama Obat</th>
                        <th class="text-center">Jumlah</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $total = 0;
                    foreach ($keranjang as $item):
                        $total += $item->jumlah;
                    ?>
                        <tr>
                            <td><?= $item->nama_obat ?></td>
                            <!-- <td class="text-center">
                                <a href="<?= base_url('obat/update_jumlah/' . $item->id . '/' . ($item->jumlah - 1)) ?>" class="btn btn-sm" style="background-color:rgb(52, 79, 100); color:white;">-</a>
                                <span class="mx-2"><?= $item->jumlah ?></span>
                                <a href="<?= base_url('obat/update_jumlah/' . $item->id . '/' . ($item->jumlah + 1)) ?>" class="btn btn-sm" style="background-color:rgb(126, 172, 207); color:white;">+</a>

                            </td> -->
                            <td class="text-center">
                                <form action="<?= base_url('obat/update_jumlah/' . $item->id) ?>" method="post" style="display: inline-block;">
                                    <input type="number"
                                        name="jumlah"
                                        value="<?= $item->jumlah ?>"
                                        min="1"
                                        class="form-control form-control-sm text-center"
                                        style="width: 80px;"
                                        onchange="this.form.submit()">
                                </form>
                            </td>

                            <td class="text-center">
                                <a href="<?= base_url('obat/update_jumlah/' . $item->id . '/0') ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus item ini?')"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-3">
            <p class="mb-0"><strong>Total Jumlah Obat:</strong> <?= $total ?></p>
            <a href="<?= base_url('obat/ambil_obat') ?>" class="btn" style="background-color:rgb(52, 79, 100); color:white;">Ambil Obat</a>
        </div>
    <?php else: ?>
        <div class="alert alert-dark">Keranjang kosong.</div>
    <?php endif; ?>
</div>

<?php if ($this->session->flashdata('error_stok')): ?>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Stok Tidak Cukup',
            text: '<?= $this->session->flashdata('error_stok') ?>'
        });
    </script>
<?php endif; ?>
<script>
function ubahJumlah(button, delta) {
    const form = button.closest('form');
    const input = form.querySelector('input[name="jumlah"]');
    let nilai = parseInt(input.value) || 1;

    nilai += delta;
    if (nilai < 1) nilai = 1;
    input.value = nilai;

    form.submit();
}
</script>
