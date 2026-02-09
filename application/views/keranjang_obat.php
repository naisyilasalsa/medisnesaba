<div class="container-fluid">
    <h4>Keranjang Obat</h4>

    <table class="table table-bordered table-striped table-hover"></table>
    <tr>
        <th>Nama Obat</th>
        <th>Jumlah</th>
        <!-- <th>Aksi</th> -->
    </tr>

    <?php
    $no=0;
    foreach ($this->cart->contents() as $items) : ?>

    <tr>
        <td><?php echo $no++ ?></td>
        <td><?php echo $items['name'] ?></td>
        <td><?php echo $items['qty'] ?></td>
        <!-- <td><?php echo $items['aksi'] ?></td> -->

    </tr>

    <?php endforeach; ?>
</div>