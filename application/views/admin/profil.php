<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg">
                <div class="card-body">
                    <h4 class="card-title text-center" style="color: #547792;">PROFIL SAYA</h4>
                    <hr>
                    <p><strong>Nama:</strong> <?= $user->nama ?></p>
                    <p><strong>Email:</strong> <?= $user->email ?></p>
                    <p><strong>Angkatan:</strong> <?= $user->angkatan ?? '<em>Belum diisi</em>' ?></p>
                    <p><strong>Jurusan:</strong> <?= $user->jurusan ?? '<em>Belum diisi</em>' ?></p>
                    <div class="text-center">

                    </div>

                    <div class="text-center mt-4">
                        <button class="btn btn-sm" style="background-color:rgba(84, 119, 146, 0.4); color:white;" data-toggle="modal" data-target="#modalEditProfil">
                            Edit Profil
                        </button>
                        <button class="btn btn-sm" style="background-color:rgba(111, 152, 184, 0.94); color:white;" data-toggle="modal" data-target="#modalGantiPassword">
                            Ganti Password
                        </button>
                        <?php if (empty($user->angkatan) || empty($user->jurusan)): ?>
                            <button class="btn btn-sm" style="background-color:rgb(0, 38, 119); color:white" data-toggle="modal" data-target="#modalTambahAJ">
                                Tambah Angkatan & Jurusan
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambahAJ" tabindex="-1" role="dialog" aria-labelledby="modalTambahLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form action="<?= base_url('admin/profil/tambah_angkatan_jurusan') ?>" method="post">
            <div class="modal-content">
                <div class="modal-header" style="background-color: #547792; color:white">
                    <h5 class="modal-title">TAMBAH ANGKATAN & JURUSAN</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="angkatan">Angkatan</label>
                        <select name="angkatan" class="form-control" required>
                            <option value="" disabled selected>Pilih angkatan</option>
                            <?php foreach ($angkatan as $a): ?>
                                <option value="<?= $a->angkatan ?>"><?= $a->angkatan ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="jurusan">Jurusan</label>
                        <select name="jurusan" class="form-control" required>
                            <option value="" disabled selected>Pilih jurusan</option>
                            <?php foreach ($jurusan as $j): ?>
                                <option value="<?= $j->jurusan ?>"><?= $j->jurusan ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn" style="background-color: #547792; color:white">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Profil -->
<div class="modal fade" id="modalEditProfil" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <form action="<?= base_url('admin/profil/update') ?>" method="post">
            <div class="modal-content">
                <div class="modal-header" style="background-color: #547792; color:white">
                    <h5 class="modal-title">EDIT PROFIL</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" value="<?= $user->nama ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" value="<?= $user->email ?>" required>
                    </div>

                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn" style="background-color: #547792; color:white">Simpan Perubahan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal Ganti Password -->
<div class="modal fade" id="modalGantiPassword" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <form action="<?= base_url('admin/profil/ganti_password') ?>" method="post">
            <div class="modal-content">
                <div class="modal-header" style="background-color: #547792; color:white">
                    <h5 class="modal-title">GANTI PASSWORD</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group position-relative">
                        <label>Password Lama</label>
                        <input type="password" name="password_lama" class="form-control" id="passwordLama" required>
                        <span class="toggle-password" toggle="#passwordLama" style="position:absolute; top:38px; right:15px; cursor:pointer;">
                            <i class="fa fa-eye-slash"></i>
                        </span>

                        <div class="mt-1">
                            <a href="<?= base_url('auth/reset_password') ?>" class="small" style="color: #547792;">Lupa password?</a>
                        </div>
                    </div>

                    <div class="form-group position-relative">
                        <label>Password Baru</label>
                        <input type="password" name="password_baru" class="form-control" id="passwordBaru" required>
                        <span class="toggle-password" toggle="#passwordBaru" style="position:absolute; top:38px; right:15px; cursor:pointer;">
                            <i class="fa fa-eye-slash"></i>
                        </span>
                    </div>

                    <div class="form-group position-relative">
                        <label>Konfirmasi Password Baru</label>
                        <input type="password" name="konfirmasi_password" class="form-control" id="konfirmasiPassword" required>
                        <span class="toggle-password" toggle="#konfirmasiPassword" style="position:absolute; top:38px; right:15px; cursor:pointer;">
                            <i class="fa fa-eye-slash"></i>
                        </span>
                    </div>

                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn" style="background-color: #547792; color:white">Ganti Password</button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php if ($this->session->flashdata('status') == 'berhasil_tambah_angkatan_jurusan'): ?>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Angkatan dan jurusan berhasil ditambahkan.',
            confirmButtonColor: '#9FB3DF'
        });
    </script>
<?php endif; ?>

<?php if ($this->session->flashdata('swal')) :
    $swal = $this->session->flashdata('swal'); ?>
    <script>
        Swal.fire({
            icon: '<?= $swal['type'] ?>',
            title: '<?= $swal['title'] ?>',
            text: '<?= $swal['text'] ?>'
        });
    </script>
<?php endif; ?>




<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<script>
    $(document).on('click', '.toggle-password', function() {
        let input = $($(this).attr('toggle'));
        let icon = $(this).find('i');

        if (input.attr('type') == 'password') {
            input.attr('type', 'text');
            icon.removeClass('fa-eye-slash').addClass('fa-eye');
        } else {
            input.attr('type', 'password');
            icon.removeClass('fa-eye').addClass('fa-eye-slash');
        }
    });
</script>

<!-- SweetAlert -->
<?php if ($this->session->flashdata('status') == 'berhasil_update'): ?>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Profil berhasil diperbarui.',
            confirmButtonColor: '#3085d6'
        });
    </script>
<?php elseif ($this->session->flashdata('status') == 'password_salah'): ?>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: 'Password lama salah.',
            confirmButtonColor: '#d33'
        });
    </script>
<?php elseif ($this->session->flashdata('status') == 'password_tidak_sama'): ?>

    <script>
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: 'Konfirmasi password tidak cocok.',
            confirmButtonColor: '#d33'
        });
    </script>
<?php elseif ($this->session->flashdata('status') == 'password_berhasil'): ?>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Password berhasil diganti.',
            confirmButtonColor: '#3085d6'
        });
    </script>
<?php endif; ?>

<!-- JS Bootstrap -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>