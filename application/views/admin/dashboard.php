<div class="container-fluid">
    <h2 class="text-center">STRUKTUR ORGANISASI PMR WIRA SMK NEGERI 1 BANGIL</h2>

    <div class="row justify-content-center text-center mt-4">
        <div class="col-md-3 mb-3">
            <div class="card text-center">
                <img src="<?= base_url('uploads/' . $pembina['gambar']); ?>" class="card-img-top" alt="<?= $pembina['nama']; ?>">
                <div class="card-body">
                    <h6 class="card-subtitle mb-2 text-muted">Pembina</h6>
                    <h5 class="card-title"><?= $pembina['nama']; ?></h5>
                    <button class="btn btn-sm btn-warning" data-toggle="modal" data-target="#modalEdit<?= $pembina['id']; ?>">Edit</button>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card text-center">
                <img src="<?= base_url('uploads/' . $penanggung_jawab['gambar']); ?>" class="card-img-top" alt="<?= $penanggung_jawab['nama']; ?>">
                <div class="card-body">
                    <h6 class="card-subtitle mb-2 text-muted">Penanggung Jawab</h6>
                    <h5 class="card-title"><?= $penanggung_jawab['nama']; ?></h5>
                    <!-- <a href="<?= base_url('admin/admin/edit_pengurus/' . $penanggung_jawab['id']); ?>" class="btn btn-sm btn-warning">Edit</a> -->
                    <button class="btn btn-sm btn-warning" data-toggle="modal" data-target="#modalEdit<?= $penanggung_jawab['id']; ?>">Edit</button>
                </div>
            </div>
        </div>
    </div>

    <div class="row justify-content-center text-center mt-4">
        <div class="col-md-3 mb-3">
            <div class="card text-center">
                <img src="<?= base_url('uploads/' . $ketua['gambar']); ?>" class="card-img-top" alt="<?= $ketua['nama']; ?>">
                <div class="card-body">
                    <h6 class="card-subtitle mb-2 text-muted">Ketua</h6>
                    <h5 class="card-title"><?= $ketua['nama']; ?></h5>
                    <p class="card-text">Kelas: <?= $ketua['kelas']; ?></p>
                    <p class="card-text">Masa Jabatan: <?= $ketua['masa_jabatan']; ?></p>
                    <!-- <a href="<?= base_url('admin/admin/edit_pengurus/' . $ketua['id']); ?>" class="btn btn-sm btn-warning">Edit</a> -->
                    <button class="btn btn-sm btn-warning" data-toggle="modal" data-target="#modalEdit<?= $ketua['id']; ?>">Edit</button>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card text-center">
                <img src="<?= base_url('uploads/' . $wakil['gambar']); ?>" class="card-img-top" alt="<?= $wakil['nama']; ?>">
                <div class="card-body">
                    <h6 class="card-subtitle mb-2 text-muted">Wakil</h6>
                    <h5 class="card-title"><?= $wakil['nama']; ?></h5>
                    <p class="card-text">Kelas: <?= $wakil['kelas']; ?></p>
                    <p class="card-text">Masa Jabatan: <?= $wakil['masa_jabatan']; ?></p>
                    <!-- <a href="<?= base_url('admin/admin/edit_pengurus/' . $wakil['id']); ?>" class="btn btn-sm btn-warning">Edit</a> -->
                    <button class="btn btn-sm btn-warning" data-toggle="modal" data-target="#modalEdit<?= $wakil['id']; ?>">Edit</button>
                </div>
            </div>
        </div>
    </div>

    <div class="row justify-content-center text-center mt-4">
        <div class="col-md-3 mb-3">
            <div class="card text-center">
                <img src="<?= base_url('uploads/' . $sekretaris1['gambar']); ?>" class="card-img-top" alt="<?= $sekretaris1['nama']; ?>">
                <div class="card-body">
                    <h6 class="card-subtitle mb-2 text-muted">Sekretaris 1</h6>
                    <h5 class="card-title"><?= $sekretaris1['nama']; ?></h5>
                    <p class="card-text">Kelas: <?= $sekretaris1['kelas']; ?></p>
                    <p class="card-text">Masa Jabatan: <?= $sekretaris1['masa_jabatan']; ?></p>
                    <!-- <a href="<?= base_url('admin/admin/edit_pengurus/' . $sekretaris1['id']); ?>" class="btn btn-sm btn-warning">Edit</a> -->
                    <button class="btn btn-sm btn-warning" data-toggle="modal" data-target="#modalEdit<?= $sekretaris1['id']; ?>">Edit</button>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card text-center">
                <img src="<?= base_url('uploads/' . $sekretaris2['gambar']); ?>" class="card-img-top" alt="<?= $sekretaris2['nama']; ?>">
                <div class="card-body">
                    <h6 class="card-subtitle mb-2 text-muted">Sekretaris 2</h6>
                    <h5 class="card-title"><?= $sekretaris2['nama']; ?></h5>
                    <p class="card-text">Kelas: <?= $sekretaris2['kelas']; ?></p>
                    <p class="card-text">Masa Jabatan: <?= $sekretaris2['masa_jabatan']; ?></p>
                    <!-- <a href="<?= base_url('admin/admin/edit_pengurus/' . $sekretaris2['id']); ?>" class="btn btn-sm btn-warning">Edit</a> -->
                    <button class="btn btn-sm btn-warning" data-toggle="modal" data-target="#modalEdit<?= $sekretaris2['id']; ?>">Edit</button>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card text-center">
                <img src="<?= base_url('uploads/' . $bendahara1['gambar']); ?>" class="card-img-top" alt="<?= $bendahara1['nama']; ?>">
                <div class="card-body">
                    <h6 class="card-subtitle mb-2 text-muted">Bendahara 1</h6>
                    <h5 class="card-title"><?= $bendahara1['nama']; ?></h5>
                    <p class="card-text">Kelas: <?= $bendahara1['kelas']; ?></p>
                    <p class="card-text">Masa Jabatan: <?= $bendahara1['masa_jabatan']; ?></p>
                    <!-- <a href="<?= base_url('admin/admin/edit_pengurus/' . $bendahara1['id']); ?>" class="btn btn-sm btn-warning">Edit</a> -->
                    <button class="btn btn-sm btn-warning" data-toggle="modal" data-target="#modalEdit<?= $bendahara1['id']; ?>">Edit</button>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card text-center">
                <img src="<?= base_url('uploads/' . $bendahara2['gambar']); ?>" class="card-img-top" alt="<?= $bendahara2['nama']; ?>">
                <div class="card-body">
                    <h6 class="card-subtitle mb-2 text-muted">Bendahara 2</h6>
                    <h5 class="card-title"><?= $bendahara2['nama']; ?></h5>
                    <p class="card-text">Kelas: <?= $bendahara2['kelas']; ?></p>
                    <p class="card-text">Masa Jabatan: <?= $bendahara2['masa_jabatan']; ?></p>
                    <!-- <a href="<?= base_url('admin/admin/edit_pengurus/' . $bendahara2['id']); ?>" class="btn btn-sm btn-warning">Edit</a> -->
                    <button class="btn btn-sm btn-warning" data-toggle="modal" data-target="#modalEdit<?= $bendahara2['id']; ?>">Edit</button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalEdit<?= $pembina['id']; ?>" tabindex="-1" role="dialog" aria-labelledby="modalLabelEdit<?= $pembina['id']; ?>" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form action="<?= base_url('admin/admin/edit_pengurus_c'); ?>" method="post" enctype="multipart/form-data" class="modal-content">
            <div class="modal-header" style="background-color: #547792; color: white;">
                <h5 class="modal-title" id="modalLabelEdit<?= $pembina['id']; ?>">EDIT</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" value="<?= $pembina['id']; ?>">

                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" class="form-control" name="nama" value="<?= $pembina['nama']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Kelas</label>
                    <input type="text" class="form-control" name="kelas" value="<?= $pembina['kelas']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Masa Jabatan</label>
                    <input type="text" class="form-control" name="masa_jabatan" value="<?= $pembina['masa_jabatan']; ?>" required>
                </div>

                <!-- <div class="form-group">
                    <label>Ganti Foto</label>
                    <input type="file" class="form-control-file" name="gambar" onchange="previewFoto(this, 'previewImgPembina')">
                    <img id="previewImgPembina" src="<?= base_url('uploads/' . $pembina['gambar']); ?>" class="img-thumbnail mt-2" width="120">
                </div> -->
                <div class="form-group">
                    <label for="fotoInput<?= $pembina['id']; ?>">Ganti Foto</label>
                    <input type="file" class="form-control-file" name="gambar" id="fotoInput<?= $pembina['id']; ?>"
                        onchange="previewFotoBaru(this, 'previewImg<?= $pembina['id']; ?>')">

                    <!-- Preview Foto -->
                    <small class="form-text text-muted">Kosongkan jika tidak ingin mengganti.</small>
                    <img
                        id="previewImg<?= $pembina['id']; ?>"
                        src="<?= base_url('uploads/' . $pembina['gambar']); ?>"
                        alt="Preview Foto"
                        class="img-thumbnail mt-2"
                        width="120">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn" style="background-color: #547792; color: white;">Simpan</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="modalEdit<?= $penanggung_jawab['id']; ?>" tabindex="-1" role="dialog" aria-labelledby="modalLabelEdit<?= $penanggung_jawab['id']; ?>" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form action="<?= base_url('admin/admin/edit_pengurus_c'); ?>" method="post" enctype="multipart/form-data" class="modal-content">
            <div class="modal-header" style="background-color: #547792; color: white;">
                <h5 class="modal-title" id="modalLabelEdit<?= $penanggung_jawab['id']; ?>">EDIT</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" value="<?= $penanggung_jawab['id']; ?>">

                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" class="form-control" name="nama" value="<?= $penanggung_jawab['nama']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Kelas</label>
                    <input type="text" class="form-control" name="kelas" value="<?= $penanggung_jawab['kelas']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Masa Jabatan</label>
                    <input type="text" class="form-control" name="masa_jabatan" value="<?= $penanggung_jawab['masa_jabatan']; ?>" required>
                </div>

                <!-- <div class="form-group">
                    <label>Ganti Foto</label>
                    <input type="file" class="form-control-file" name="gambar" onchange="previewFoto(this, 'previewImgPenanggung_jawab')">
                    <img id="previewImgPenanggung_jawab" src="<?= base_url('uploads/' . $penanggung_jawab['gambar']); ?>" class="img-thumbnail mt-2" width="120">
                </div> -->
                <div class="form-group">
                    <label for="fotoInput<?= $penanggung_jawab['id']; ?>">Ganti Foto</label>
                    <input type="file" class="form-control-file" name="gambar" id="fotoInput<?= $penanggung_jawab['id']; ?>"
                        onchange="previewFotoBaru(this, 'previewImg<?= $penanggung_jawab['id']; ?>')">

                    <!-- Preview Foto -->
                    <small class="form-text text-muted">Kosongkan jika tidak ingin mengganti.</small>
                    <img
                        id="previewImg<?= $penanggung_jawab['id']; ?>"
                        src="<?= base_url('uploads/' . $penanggung_jawab['gambar']); ?>"
                        alt="Preview Foto"
                        class="img-thumbnail mt-2"
                        width="120">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn" style="background-color: #547792; color: white;">Simpan</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="modalEdit<?= $ketua['id']; ?>" tabindex="-1" role="dialog" aria-labelledby="modalLabelEdit<?= $ketua['id']; ?>" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form action="<?= base_url('admin/admin/edit_pengurus_c'); ?>" method="post" enctype="multipart/form-data" class="modal-content">
            <div class="modal-header" style="background-color: #547792; color: white;">
                <h5 class="modal-title" id="modalLabelEdit<?= $ketua['id']; ?>">EDIT</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" value="<?= $ketua['id']; ?>">

                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" class="form-control" name="nama" value="<?= $ketua['nama']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Kelas</label>
                    <input type="text" class="form-control" name="kelas" value="<?= $ketua['kelas']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Masa Jabatan</label>
                    <input type="text" class="form-control" name="masa_jabatan" value="<?= $ketua['masa_jabatan']; ?>" required>
                </div>

                <!-- <div class="form-group">
                    <label>Ganti Foto</label>
                    <input type="file" class="form-control-file" name="gambar" onchange="previewFoto(this, 'previewImgKetua')">
                    <img id="previewImgKetua" src="<?= base_url('uploads/' . $ketua['gambar']); ?>" class="img-thumbnail mt-2" width="120">
                </div> -->
                <div class="form-group">
                    <label for="fotoInput<?= $ketua['id']; ?>">Ganti Foto</label>
                    <input type="file" class="form-control-file" name="gambar" id="fotoInput<?= $ketua['id']; ?>"
                        onchange="previewFotoBaru(this, 'previewImg<?= $ketua['id']; ?>')">

                    <!-- Preview Foto -->
                    <small class="form-text text-muted">Kosongkan jika tidak ingin mengganti.</small>
                    <img
                        id="previewImg<?= $ketua['id']; ?>"
                        src="<?= base_url('uploads/' . $ketua['gambar']); ?>"
                        alt="Preview Foto"
                        class="img-thumbnail mt-2"
                        width="120">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn" style="background-color: #547792; color: white;">Simpan</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="modalEdit<?= $wakil['id']; ?>" tabindex="-1" role="dialog" aria-labelledby="modalLabelEdit<?= $wakil['id']; ?>" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form action="<?= base_url('admin/admin/edit_pengurus_c'); ?>" method="post" enctype="multipart/form-data" class="modal-content">
            <div class="modal-header" style="background-color: #547792; color: white;">
                <h5 class="modal-title" id="modalLabelEdit<?= $wakil['id']; ?>">EDIT</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" value="<?= $wakil['id']; ?>">

                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" class="form-control" name="nama" value="<?= $wakil['nama']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Kelas</label>
                    <input type="text" class="form-control" name="kelas" value="<?= $wakil['kelas']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Masa Jabatan</label>
                    <input type="text" class="form-control" name="masa_jabatan" value="<?= $wakil['masa_jabatan']; ?>" required>
                </div>

                <!-- <div class="form-group">
                    <label>Ganti Foto</label>
                    <input type="file" class="form-control-file" name="gambar" onchange="previewFoto(this, 'previewImgWakil')">
                    <img id="previewImgWakil" src="<?= base_url('uploads/' . $wakil['gambar']); ?>" class="img-thumbnail mt-2" width="120">
                </div> -->
                <div class="form-group">
                    <label for="fotoInput<?= $wakil['id']; ?>">Ganti Foto</label>
                    <input type="file" class="form-control-file" name="gambar" id="fotoInput<?= $wakil['id']; ?>"
                        onchange="previewFotoBaru(this, 'previewImg<?= $wakil['id']; ?>')">

                    <!-- Preview Foto -->
                    <small class="form-text text-muted">Kosongkan jika tidak ingin mengganti.</small>
                    <img
                        id="previewImg<?= $wakil['id']; ?>"
                        src="<?= base_url('uploads/' . $wakil['gambar']); ?>"
                        alt="Preview Foto"
                        class="img-thumbnail mt-2"
                        width="120">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn" style="background-color: #547792; color: white;">Simpan</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="modalEdit<?= $sekretaris1['id']; ?>" tabindex="-1" role="dialog" aria-labelledby="modalLabelEdit<?= $sekretaris1['id']; ?>" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form action="<?= base_url('admin/admin/edit_pengurus_c'); ?>" method="post" enctype="multipart/form-data" class="modal-content">
            <div class="modal-header" style="background-color: #547792; color: white;">
                <h5 class="modal-title" id="modalLabelEdit<?= $sekretaris1['id']; ?>">EDIT</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" value="<?= $sekretaris1['id']; ?>">

                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" class="form-control" name="nama" value="<?= $sekretaris1['nama']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Kelas</label>
                    <input type="text" class="form-control" name="kelas" value="<?= $sekretaris1['kelas']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Masa Jabatan</label>
                    <input type="text" class="form-control" name="masa_jabatan" value="<?= $sekretaris1['masa_jabatan']; ?>" required>
                </div>

                <!-- <div class="form-group">
                    <label>Ganti Foto</label>
                    <input type="file" class="form-control-file" name="gambar" onchange="previewFoto(this, 'previewImgSekretaris1')">
                    <img id="previewImgSekretaris1" src="<?= base_url('uploads/' . $sekretaris1['gambar']); ?>" class="img-thumbnail mt-2" width="120">
                </div> -->
                <div class="form-group">
                    <label for="fotoInput<?= $sekretaris1['id']; ?>">Ganti Foto</label>
                    <input type="file" class="form-control-file" name="gambar" id="fotoInput<?= $sekretaris1['id']; ?>"
                        onchange="previewFotoBaru(this, 'previewImg<?= $sekretaris1['id']; ?>')">

                    <!-- Preview Foto -->
                    <small class="form-text text-muted">Kosongkan jika tidak ingin mengganti.</small>
                    <img
                        id="previewImg<?= $sekretaris1['id']; ?>"
                        src="<?= base_url('uploads/' . $sekretaris1['gambar']); ?>"
                        alt="Preview Foto"
                        class="img-thumbnail mt-2"
                        width="120">
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn" style="background-color: #547792; color: white;">Simpan</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="modalEdit<?= $sekretaris2['id']; ?>" tabindex="-1" role="dialog" aria-labelledby="modalLabelEdit<?= $sekretaris2['id']; ?>" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form action="<?= base_url('admin/admin/edit_pengurus_c'); ?>" method="post" enctype="multipart/form-data" class="modal-content">
            <div class="modal-header" style="background-color: #547792; color: white;">
                <h5 class="modal-title" id="modalLabelEdit<?= $sekretaris2['id']; ?>">EDIT</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" value="<?= $sekretaris2['id']; ?>">

                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" class="form-control" name="nama" value="<?= $sekretaris2['nama']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Kelas</label>
                    <input type="text" class="form-control" name="kelas" value="<?= $sekretaris2['kelas']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Masa Jabatan</label>
                    <input type="text" class="form-control" name="masa_jabatan" value="<?= $sekretaris2['masa_jabatan']; ?>" required>
                </div>

                <!-- <div class="form-group">
                    <label>Ganti Foto</label>
                    <input type="file" class="form-control-file" name="gambar" onchange="previewFoto(this, 'previewImgSekretaris2')">
                    <img id="previewImgSekretaris2" src="<?= base_url('uploads/' . $sekretaris2['gambar']); ?>" class="img-thumbnail mt-2" width="120">
                </div> -->
                <div class="form-group">
                    <label for="fotoInput<?= $sekretaris2['id']; ?>">Ganti Foto</label>
                    <input type="file" class="form-control-file" name="gambar" id="fotoInput<?= $sekretaris2['id']; ?>"
                        onchange="previewFotoBaru(this, 'previewImg<?= $sekretaris2['id']; ?>')">

                    <!-- Preview Foto -->
                    <small class="form-text text-muted">Kosongkan jika tidak ingin mengganti.</small>
                    <img
                        id="previewImg<?= $sekretaris2['id']; ?>"
                        src="<?= base_url('uploads/' . $sekretaris2['gambar']); ?>"
                        alt="Preview Foto"
                        class="img-thumbnail mt-2"
                        width="120">
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn" style="background-color: #547792; color: white;">Simpan</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="modalEdit<?= $bendahara1['id']; ?>" tabindex="-1" role="dialog" aria-labelledby="modalLabelEdit<?= $bendahara1['id']; ?>" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form action="<?= base_url('admin/admin/edit_pengurus_c'); ?>" method="post" enctype="multipart/form-data" class="modal-content">
            <div class="modal-header" style="background-color: #547792; color: white;">
                <h5 class="modal-title" id="modalLabelEdit<?= $bendahara1['id']; ?>">EDIT</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" value="<?= $bendahara1['id']; ?>">

                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" class="form-control" name="nama" value="<?= $bendahara1['nama']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Kelas</label>
                    <input type="text" class="form-control" name="kelas" value="<?= $bendahara1['kelas']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Masa Jabatan</label>
                    <input type="text" class="form-control" name="masa_jabatan" value="<?= $bendahara1['masa_jabatan']; ?>" required>
                </div>

                <!-- <div class="form-group">
                    <label>Ganti Foto</label>
                    <input type="file" class="form-control-file" name="gambar" onchange="previewFoto(this, 'previewImgBendahara1')">
                    <img id="previewImgBendahara1" src="<?= base_url('uploads/' . $bendahara1['gambar']); ?>" class="img-thumbnail mt-2" width="120">
                </div> -->
                <div class="form-group">
                    <label for="fotoInput<?= $bendahara1['id']; ?>">Ganti Foto</label>
                    <input type="file" class="form-control-file" name="gambar" id="fotoInput<?= $bendahara1['id']; ?>"
                        onchange="previewFotoBaru(this, 'previewImg<?= $bendahara1['id']; ?>')">

                    <!-- Preview Foto -->
                    <small class="form-text text-muted">Kosongkan jika tidak ingin mengganti.</small>
                    <img
                        id="previewImg<?= $bendahara1['id']; ?>"
                        src="<?= base_url('uploads/' . $bendahara1['gambar']); ?>"
                        alt="Preview Foto"
                        class="img-thumbnail mt-2"
                        width="120">
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn" style="background-color: #547792; color: white;">Simpan</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="modalEdit<?= $bendahara2['id']; ?>" tabindex="-1" role="dialog" aria-labelledby="modalLabelEdit<?= $bendahara2['id']; ?>" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form action="<?= base_url('admin/admin/edit_pengurus_c'); ?>" method="post" enctype="multipart/form-data" class="modal-content">
            <div class="modal-header" style="background-color: #547792; color: white;">
                <h5 class="modal-title" id="modalLabelEdit<?= $bendahara2['id']; ?>">EDIT</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" value="<?= $bendahara2['id']; ?>">

                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" class="form-control" name="nama" value="<?= $bendahara2['nama']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Kelas</label>
                    <input type="text" class="form-control" name="kelas" value="<?= $bendahara2['kelas']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Masa Jabatan</label>
                    <input type="text" class="form-control" name="masa_jabatan" value="<?= $bendahara2['masa_jabatan']; ?>" required>
                </div>

                <!-- <div class="form-group">
                    <label>Ganti Foto</label>
                    <input type="file" class="form-control-file" name="gambar" onchange="previewFoto(this, 'previewImgBendahara2')">
                    <img id="previewImgBendahara2" src="<?= base_url('uploads/' . $bendahara2['gambar']); ?>" class="img-thumbnail mt-2" width="120">
                </div> -->
                <div class="form-group">
                    <label for="fotoInput<?= $bendahara2['id']; ?>">Ganti Foto</label>
                    <input type="file" class="form-control-file" name="gambar" id="fotoInput<?= $bendahara2['id']; ?>"
                        onchange="previewFotoBaru(this, 'previewImg<?= $bendahara2['id']; ?>')">

                    <!-- Preview Foto -->
                    <small class="form-text text-muted">Kosongkan jika tidak ingin mengganti.</small>
                    <img
                        id="previewImg<?= $bendahara2['id']; ?>"
                        src="<?= base_url('uploads/' . $bendahara2['gambar']); ?>"
                        alt="Preview Foto"
                        class="img-thumbnail mt-2"
                        width="120">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn" style="background-color: #547792; color: white;">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function previewFotoBaru(input, idPreview) {
        const file = input.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById(idPreview).src = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    }
</script>

<!-- CDN SweetAlert2 (jika belum ada) -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if ($this->session->flashdata('swal') == 'success'): ?>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Sukses!',
            text: 'Data berhasil diperbarui',
            confirmButtonColor: '#3085d6'
        });
    </script>
<?php elseif ($this->session->flashdata('swal') == 'error'): ?>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            html: `<?= $this->session->flashdata('swal_message'); ?>`,
            confirmButtonColor: '#d33'
        });
    </script>
<?php endif; ?>