  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <div class="container-fluid">
      <div class="row justify-content-center">
          <div class="col-xl-6 col-md-8">
              <div class="card shadow-lg">
                  <div class="card-body">
                      <h4 class="card-title text-center" style="color: #547792;">PROFIL SAYA</h4>
                      <hr>
                      <p><strong>Nama Lengkap:</strong> <?= $user->nama ?></p>
                      <p><strong>Email:</strong> <?= $user->email ?></p>
                      <p><strong>Angkatan:</strong> <?= $user->angkatan ?? '<em>Belum diisi</em>' ?></p>
                      <p><strong>Jurusan:</strong> <?= $user->jurusan ?? '<em>Belum diisi</em>' ?></p>
                      <div class="text-center">
                          <?php if (empty($user->angkatan) || empty($user->jurusan)): ?>
                              <button class="btn btn-sm" style="background-color: #9FB3DF; color:white" data-toggle="modal" data-target="#modalTambahAJ">
                                  Tambah Angkatan & Jurusan
                              </button>
                          <?php endif; ?>
                          <button class="btn btn-sm" style="background-color: #547792; color:white" data-toggle="modal" data-target="#modalEditProfil">
                              Edit Profil
                          </button>
                      </div>
                  </div>
              </div>
          </div>
      </div>
  </div>

  <!-- Modal Tambah Angkatan & Jurusan -->
  <div class="modal fade" id="modalTambahAJ" tabindex="-1" role="dialog" aria-labelledby="modalTambahLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
          <form action="<?= base_url('profile/tambah_angkatan_jurusan') ?>" method="post">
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
          <form action="<?= base_url('profile/update') ?>" method="post">
              <div class="modal-content">
                  <div class="modal-header" style="background-color: #547792; color:white">
                      <h5 class="modal-title">EDIT PROFIL</h5>
                      <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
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

                      <?php if (empty($user->angkatan) || empty($user->jurusan)): ?>
                          <div class="alert alert-warning">
                              Anda belum menambahkan angkatan dan jurusan.
                              <a href="#" data-toggle="modal" data-target="#modalTambahAJ" data-dismiss="modal">Tambahkan sekarang?</a>
                          </div>
                      <?php else: ?>
                          <div class="form-group">
                              <label>Angkatan</label>
                              <select name="angkatan" class="form-control" required>
                                  <?php foreach ($angkatan as $a): ?>
                                      <option value="<?= $a->angkatan ?>" <?= $a->angkatan == $user->angkatan ? 'selected' : '' ?>><?= $a->angkatan ?></option>
                                  <?php endforeach; ?>
                              </select>
                          </div>
                          <div class="form-group">
                              <label>Jurusan</label>
                              <select name="jurusan" class="form-control" required>
                                  <?php foreach ($jurusan as $j): ?>
                                      <option value="<?= $j->jurusan ?>" <?= $j->jurusan == $user->jurusan ? 'selected' : '' ?>><?= $j->jurusan ?></option>
                                  <?php endforeach; ?>
                              </select>
                          </div>
                      <?php endif; ?>
                  </div>
                  <div class="modal-footer">
                      <button class="btn btn-secondary" data-dismiss="modal">Batal</button>
                      <button type="submit" style="background-color: #547792; color:white" class="btn">Simpan Perubahan</button>
                  </div>
              </div>
          </form>
      </div>
  </div>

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


  <!-- SweetAlert -->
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

  <?php if ($this->session->flashdata('status') == 'berhasil_edit_profil'): ?>
      <script>
          Swal.fire({
              icon: 'success',
              title: 'Profil Diperbarui!',
              text: 'Data profil berhasil diperbarui.',
              confirmButtonColor: '#9FB3DF'
          });
      </script>
  <?php endif; ?>

  <!-- Bootstrap JS -->
  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>