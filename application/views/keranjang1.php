<div class="container-fluid">
<h2>Keranjang Obat</h2>
<table class="table">
    <tr>
        <th>Nama Obat</th>
        <th>Jumlah</th>
        <th>Aksi</th>
    </tr>
    <?php foreach ($this->cart->contents() as $o) : ?>
        <tr>
            <td><?= $o['name'] ?></td>
            <td>
                <!-- <button class="btn btn-sm btn-danger ubah-jumlah" data-rowid="<?= $o['rowid'] ?>" data-qty="<?= $o['qty'] - 1 ?>">-</button> -->
                <span id="qty-<?= $o['rowid'] ?>"><?= $o['qty'] ?></span>
                <!-- <button class="btn btn-sm btn-success ubah-jumlah" data-rowid="<?= $o['rowid'] ?>" data-qty="<?= $o['qty'] + 1 ?>">+</button> -->
            </td>
            <td>
                <button class="btn btn-sm btn-warning ubah-jumlah" data-rowid="<?= $o['rowid'] ?>" data-qty="0">Hapus</button>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
</div>