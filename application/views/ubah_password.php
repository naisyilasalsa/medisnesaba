<!-- application/views/ubah_password.php -->
<!-- Jangan lupa Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
  .form-control-user {
    border-radius: 10rem;
    /* ✅ inilah yang bikin bulat! */
    padding: 1.5rem 1rem;
    font-size: 0.8rem;
  }
</style>

<body style="background-color: #9FB3DF;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-xl-5 col-lg-12 col-md-9">
        <div class="card o-hidden border-0 shadow-lg my-5">
          <div class="card-body p-0">
            <div class="p-5">
              <div class="text-center">
                <h1 class="h4 mb-4" style="color: #9FB3DF;">Buat Password Baru</h1>
              </div>

              <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger"><?= $this->session->flashdata('error'); ?></div>
              <?php endif; ?>

              <form method="post" action="<?= base_url('auth/update_password') ?>">

                <!-- Password Baru -->
                <!-- Password Baru -->
                <div class="form-group position-relative">
                  <input type="password" name="password" id="passwordField" class="form-control form-control-user" placeholder="Password Baru" required>
                  <span toggle="#passwordField" class="fa fa-fw fa-eye field-icon toggle-password"
                    style="position:absolute; top:35%; right:15px; cursor:pointer;"></span>
                  <?= form_error('password', '<div class="text-danger small mt-1">', '</div>'); ?>
                </div>

                <!-- Ulangi Password -->
                <div class="form-group position-relative">
                  <input type="password" name="password2" id="passwordField2" class="form-control form-control-user" placeholder="Ulangi Password Baru" required>
                  <span toggle="#passwordField2" class="fa fa-fw fa-eye field-icon toggle-password"
                    style="position:absolute; top:35%; right:15px; cursor:pointer;"></span>
                  <?= form_error('password2', '<div class="text-danger small mt-1">', '</div>'); ?>
                </div>


                <button type="submit" style="background-color: #9FB3DF; color: white;" class="btn btn-user btn-block">
                  Simpan Password
                </button>
              </form>

              <hr>
              <div class="text-center">
                <a style="color: #9FB3DF;" class="small" href="<?= base_url('auth/login'); ?>">Kembali ke Login</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>

<!-- Script toggle mata -->
<script>
  document.querySelectorAll(".toggle-password").forEach(function(el) {
    el.addEventListener("click", function() {
      const input = document.querySelector(this.getAttribute("toggle"));
      const type = input.getAttribute("type") === "password" ? "text" : "password";
      input.setAttribute("type", type);
      this.classList.toggle("fa-eye");
      this.classList.toggle("fa-eye-slash");
    });
  });
</script>