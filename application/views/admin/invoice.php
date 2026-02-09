<div class="container-fluid">
	<h3>Riwayat Pengambilan Obat</h3>
	<br>

	<table class="table table-bordered table-hover table-striped">
		<table id="tabel_invoice"
		<tr>
			<th>Id Invoice</th>
			<th>Nama Siswa</th>
			<th>Kelas/Jurusan</th>
			<th>Tanggal Pengambilan</th>
			<th>Aksi</th>
		</tr>

		<?php foreach ($invoice as $inv): ?>
		<tr>
			<td><?php echo $inv->id ?></td>
			<td><?php echo $inv->nama ?></td>
			<td><?php echo $inv->kelas ?></td>
			<td><?php echo $inv->tgl_ambil ?></td>
			<td><?php echo anchor('admin/invoice/detail/'.$inv->id, '<div class="btn btn-sm " style="background-color: #547792; color: #FFF1D5;"
>Detail</div>') ?></td>
		</tr>

	<?php endforeach; ?>

	</table>
</div>