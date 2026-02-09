<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Jadwal Piket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet">
    <style>
        .badge-container {
            margin-top: 10px;
        }

        .badge {
            margin: 3px;
        }
    </style>
</head>
<div class="container-fluid">
    <h2 class="text-center">SEKSI BIDANG (SEKBID)</h2>
    <div class="d-flex justify-content-end">
        <button class="btn btn-sm btn-primary mb-3" data-toggle="modal" data-target="#tambah_barang">
            <i class="fas fa-plus fa-sm"></i> Tambah Sekbid
        </button>
    </div>

    <table class="table table-bordered text-center">
        <thead class="thead-dark">
            <tr>
                <th>No</th>
                <th>Nama Sekbid</th>
                <th>CO</th>
                <th>Anggota</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach ($sekbid as $item): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $item->nama_sekbid ?></td>
                    <td><?= $item->co ?></td>
                    <td>
                        <?php 
                            $nama_anggota = explode("\n", trim($item->nama_anggota));
                            echo implode('<br>', $nama_anggota);
                        ?>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-warning edit-sekbid" 
                            data-id="<?= $item->id ?>"
                            data-nama="<?= $item->nama_sekbid ?>"
                            data-co="<?= $item->co ?>"
                            data-anggota="<?= $item->nama_anggota ?>"
                            data-toggle="modal" 
                            data-target="#editSekbidModal">
                            Edit
                        </button>
                        <a href="<?= base_url('admin/proker/index/'.$item->id) ?>" class="btn btn-sm btn-info">Lihat Proker</a>
                        <button class="btn btn-sm btn-danger btn-hapus" data-id="<?= $item->id ?>">Hapus</button>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Modal Edit Sekbid -->
<div class="modal fade" id="editSekbidModal" tabindex="-1" aria-labelledby="editSekbidLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editSekbidLabel">Edit Sekbid</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="formEditSekbid" method="POST" action="<?= base_url('admin/sekbid/update') ?>">
                <div class="modal-body">
                    <input type="hidden" id="edit_id" name="id">
                    <div class="form-group">
                        <label>Nama Sekbid</label>
                        <input type="text" class="form-control" id="edit_nama" name="nama_sekbid" required>
                    </div>
                    <div class="form-group">
                        <label>CO</label>
                        <input type="text" class="form-control" id="edit_co" name="co" required>
                    </div>
                    <div class="form-group">
                        <label>Anggota</label>
                        <select class="form-control js-anggota-edit" id="edit_anggota" name="nama_anggota[]" multiple="multiple" style="width: 100%;">
                        </select>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    // Mengisi data di modal edit saat tombol edit ditekan
    $(document).on("click", ".edit-sekbid", function() {
        $("#edit_id").val($(this).data("id"));
        $("#edit_nama").val($(this).data("nama"));
        $("#edit_co").val($(this).data("co"));
        $("#edit_anggota").val($(this).data("anggota"));
    });

    // Konfirmasi hapus
    $(document).on("click", ".btn-hapus", function() {
        var id = $(this).data("id");
        if (confirm("Apakah Anda yakin ingin menghapus sekbid ini?")) {
            $.post("<?= base_url('admin/sekbid/hapus') ?>", { id: id }, function(response) {
                if (response == "success") {
                    alert("Data berhasil dihapus");
                    location.reload();
                } else {
                    alert("Gagal menghapus data");
                }
            });
        }
    });
</script>

<!-- <script>
    $(document).ready(function() {
        $('.select2').select2({
            dropdownParent: $('#editSekbidModal').hasClass('show') ? $('#editSekbidModal') : $('#tambahSekbidModal'),
            width: '100%'
        });
    });

    // Isi data modal edit
    $(document).on("click", ".edit-sekbid", function() {
        var anggota = $(this).data("anggota").split("\n");
        $("#edit_id").val($(this).data("id"));
        $("#edit_nama").val($(this).data("nama"));
        $("#edit_co").val($(this).data("co"));
        $("#edit_anggota").val(anggota).trigger('change');
    });

    // Hapus sekbid
    $(document).on("click", ".btn-hapus", function() {
        var id = $(this).data("id");
        if (confirm("Apakah Anda yakin ingin menghapus sekbid ini?")) {
            $.post("<?= base_url('admin/sekbid/hapus') ?>", { id: id }, function(response) {
                if (response == "success") {
                    alert("Data berhasil dihapus");
                    location.reload();
                } else {
                    alert("Gagal menghapus data");
                }
            });
        }
    });
</script> -->