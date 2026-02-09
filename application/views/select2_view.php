<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Piket</title>
    
    <!-- Bootstrap & Select2 CSS -->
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
<body>
<div class="container mt-5">
    <h2 class="text-center">Jadwal Piket</h2>
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addModal">Tambah Jadwal</button>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Hari</th>
                <th>Nama Siswa</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($jadwal as $j): ?>
                <tr>
                    <td><?= $j->hari; ?></td>
                    <td><pre><?= $j->nama_siswa; ?></pre></td>
                    <td>
                        <button class="btn btn-warning btn-edit" 
                                data-id="<?= $j->id_jadwal; ?>" 
                                data-hari="<?= $j->hari; ?>" 
                                data-nama="<?= htmlspecialchars($j->nama_siswa); ?>" 
                                data-bs-toggle="modal" 
                                data-bs-target="#editModal">Edit</button>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="addModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?= base_url('select2/addJadwal'); ?>" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Jadwal</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <label>Hari:</label>
                    <select name="hari" class="form-control" required>
                        <option>Senin</option><option>Selasa</option><option>Rabu</option>
                        <option>Kamis</option><option>Jumat</option><option>Sabtu</option>
                    </select>

                    <label class="mt-3">Nama Siswa:</label>
                    <select id="modalSelectUser" name="nama_siswa[]" class="form-control" multiple required>
                        <?php foreach ($users as $user): ?>
                            <option value="<?= $user->name; ?>"><?= $user->name; ?></option>
                        <?php endforeach; ?>
                    </select>

                    <div id="selectedUsers" class="badge-container"></div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Simpan</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="editModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?= base_url('select2/updateJadwal'); ?>" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Jadwal</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="edit_id_jadwal" name="id_jadwal">

                    <label>Hari:</label>
                    <select id="edit_hari" name="hari" class="form-control" required>
                        <option>Senin</option><option>Selasa</option><option>Rabu</option>
                        <option>Kamis</option><option>Jumat</option><option>Sabtu</option>
                    </select>

                    <label class="mt-3">Nama Siswa:</label>
                    <select id="edit_nama_siswa" name="nama_siswa[]" class="form-control" multiple required>
                        <?php foreach ($users as $user): ?>
                            <option value="<?= $user->name; ?>"><?= $user->name; ?></option>
                        <?php endforeach; ?>
                    </select>

                    <div id="edit_selectedUsers" class="badge-container"></div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {
    // Inisialisasi Select2
    $('#modalSelectUser, #edit_nama_siswa').select2({
        dropdownParent: $('#addModal, #editModal'),
        placeholder: "Pilih nama siswa...",
        allowClear: true
    });

    // Tampilkan nama siswa yang dipilih sebagai badge di modal Tambah
    $('#modalSelectUser').on('change', function() {
        let selected = $(this).val();
        let container = $('#selectedUsers');
        container.html('');
        if (selected) {
            selected.forEach(name => {
                container.append('<span class="badge bg-primary">' + name + '</span>');
            });
        }
    });

    // Tampilkan nama siswa yang dipilih sebagai badge di modal Edit
    $('#edit_nama_siswa').on('change', function() {
        let selected = $(this).val();
        let container = $('#edit_selectedUsers');
        container.html('');
        if (selected) {
            selected.forEach(name => {
                container.append('<span class="badge bg-warning text-dark">' + name + '</span>');
            });
        }
    });

    // Isi data di modal Edit saat tombol Edit diklik
    $('.btn-edit').on('click', function() {
        let id = $(this).data('id');
        let hari = $(this).data('hari');
        let nama_siswa = $(this).data('nama').split("\n");

        $('#edit_id_jadwal').val(id);
        $('#edit_hari').val(hari);
        $('#edit_nama_siswa').val(nama_siswa).trigger('change');

        // Tampilkan badge di modal Edit
        let container = $('#edit_selectedUsers');
        container.html('');
        nama_siswa.forEach(name => {
            container.append('<span class="badge bg-warning text-dark">' + name + '</span>');
        });
    });

    console.log("OK.")
});
</script>

</body>
</html>
