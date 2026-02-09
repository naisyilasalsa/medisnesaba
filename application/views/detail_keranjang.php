 <?php if (!empty($pesanan)): ?>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Obat</th>
            <th>Jumlah</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
       
            <?php $no = 1; foreach ($pesanan as $item): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $item['name'] ?></td>
                    <td><?= $item['qty'] ?></td>
                    <td>
                        <a href="<?= base_url('obat/hapus_item_keranjang/' . $item['id']) ?>"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Yakin ingin menghapus item ini?')">
                            Hapus
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="4">Keranjang kosong.</td></tr>
        <?php endif; ?>
    </tbody>
</table>
