	<table class="table table-bordered">
		<tr>
			<th>NO</th>
			<th>NAMA ANGGOTA</th>
			<th>KELAS dan JURUSAN</th>
			<th colspan="3">AKSI</th>
		</tr>

		<?php
		$no=1;
		foreach($anggota as $agt) : ?>

			<tr>
				<td><?php echo $no++ ?></td>
				<td><?php echo $agt->nama_agt ?></td>b
				<td><?php echo $agt->kelasdanjurusan ?></td>
				<td><div class="btn btn-success btn-sm"><i class="fas fa-search-plus"></i></div></td>
				<td><?php echo anchor('data_anggota/edit/' .$agt->id_agt, '<div class="btn btn-primary btn-sm"><i class="fa fa-edit"></i></div>') ?></td>
				<td><?php echo anchor('data_anggota/hapus/' .$agt->id_agt, '<div class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></div>') ?></td>

			</tr>

		<?php endforeach; ?>

	</table>
</div>