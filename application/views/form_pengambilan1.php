<div class="container-fluid">
    <h2>Form Pengambilan Obat</h2>
    <form method="post" action="<?php echo base_url('obat/proses_pesanan') ?>">
        <label>Tanggal:</label>
        <input type="date" name="tanggal" value="<?= date('Y-m-d') ?>" class="form-control" readonly>

        <label>Nama:</label>
        <input type="text" name="nama" value="<?= $this->session->userdata('nama') ?>" class="form-control">

        <label>Kelas/Jurusan:</label>
        <input type="text" name="kelas" class="form-control">

        <label>Obat:</label>
        <ul>
            <?php foreach ($keranjang as $o): ?>
                <li><?= $o['name'] ?> - <input type="number" name="qty[<?= $o['id'] ?>]" value="<?= $o['qty'] ?>" min="1"></li>
            <?php endforeach; ?>
        </ul>

        <label>Keperluan:</label>
        <textarea name="keperluan" class="form-control"></textarea>
        <br>

        <button type="submit" class="btn btn-primary">Ambil Obat</button>
    </form>
</div>
