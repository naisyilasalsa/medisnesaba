<body style="background-color: #9FB3DF;">

    <div class="container">

        <!-- Outer Row -->
        <div class="row justify-content-center">

            <div class="col-xl-5 col-lg-12 col-md-9">

                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">
                        <!-- Nested Row within Card Body -->
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="p-5">
                                    <div class="text-center">
                                        <h1 class="h4  mb-4" style="color: #9FB3DF;">Form Login</h1>
                                    </div>
                                    <?php echo $this->session->flashdata('pesan') ?>
                                    <form method="post" action="<?php echo base_url('auth/process_login') ?>" class="user">
                                        <div class="form-group">
                                            <input type="email" class="form-control form-control-user" id="exampleInputEmail"
                                                aria-describedby="emailHelp" placeholder="Masukkan Email Anda" name="email" value="<?= set_value('email'); ?>">
                                            <?= form_error('email', '<div class="text-danger small ml-2 mt-1">', '</div>'); ?>
                                        </div>

                                        <div class="form-group position-relative">
                                            <input type="password" class="form-control form-control-user" id="passwordField"
                                                placeholder="Masukkan Password Anda" name="password">
                                            <span toggle="#passwordField" class="fa fa-fw fa-eye field-icon toggle-password"
                                                style="position:absolute; top:35%; right:15px; cursor:pointer;"></span>
                                            <?= form_error('password', '<div class="text-danger small ml-2 mt-1">', '</div>'); ?>
                                        </div>



                                        <button type="submit" class="btn form-control" style="background-color: #9FB3DF; color: white;">Login</button>

                                    </form>
                                    <hr>
                                    <div class="row">
                                        <div class="col text-left">
                                            <a style="color: #9FB3DF;" class="small" href="<?php echo base_url('registrasi/index'); ?>">Belum Punya Akun? Daftar!</a>
                                        </div>
                                        <div class="col text-right">
                                            <a style="color: #9FB3DF;" class="small" href="<?php echo base_url('auth/reset'); ?>">Lupa Password?</a>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const togglePassword = document.querySelector('.toggle-password');
            const passwordField = document.querySelector('#passwordField');

            if (togglePassword && passwordField) {
                togglePassword.addEventListener('click', function() {
                    const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
                    passwordField.setAttribute('type', type);
                    this.classList.toggle('fa-eye');
                    this.classList.toggle('fa-eye-slash');
                });
            }
        });
    </script>

    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        <?php if ($this->session->flashdata('swal')) :
            $swal = $this->session->flashdata('swal'); ?>
            Swal.fire({
                icon: '<?= $swal['type'] ?>',
                title: '<?= $swal['title'] ?>',
                text: '<?= $swal['text'] ?>',
                confirmButtonColor: '#3085d6',
            });
        <?php endif; ?>
    </script>

</body>

</html>