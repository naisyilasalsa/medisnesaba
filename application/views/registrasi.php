<body style="background-color: #9FB3DF;">

    <div class="container">

        <div class="card o-hidden border-0 shadow-lg col-lg-6 my-5 mx-auto">
            <div class="card-body p-0">
                <!-- Nested Row within Card Body -->
                <div class="row">
                    <div class="col-lg">
                        <div class="p-5">
                            <div class="text-center">
                                <h1 class="h4 mb-4" style="color: #9FB3DF;">Registrasi</h1>
                            </div>
                            <form method="post" action="<?php echo base_url('registrasi/index') ?>" class="user">

                                <div class="form-group">
                                    <input type="text" class="form-control form-control-user" id="nama" placeholder="Nama Lengkap" name="nama" value="<?= set_value('nama') ?>">
                                    <?= form_error('nama', '<div class="text-danger small ml-2 mt-1">', '</div>'); ?>
                                </div>

                                <div class="form-group">
                                    <input type="email" class="form-control form-control-user" id="email" placeholder="Email" name="email" value="<?= set_value('email') ?>">
                                    <?= form_error('email', '<div class="text-danger small ml-2 mt-1">', '</div>'); ?>
                                </div>

                                <div class="form-group position-relative">
                                    <input type="password" class="form-control form-control-user" id="password" placeholder="Password" name="password">
                                    <span toggle="#password" class="fa fa-fw fa-eye field-icon toggle-password" style="position:absolute; top:35%; right:15px; cursor:pointer;"></span>
                                    <?= form_error('password', '<div class="text-danger small ml-2 mt-1">', '</div>'); ?>
                                </div>




                                <button type="submit" class="btn btn-user btn-block" style="background-color: #9FB3DF; color: white;">Daftar</button>

                            </form>
                            <hr>
                            <div class="text-center">
                                <a class="small" href="<?php echo base_url('auth/login') ?>" style="color: #9FB3DF;">Sudah Punya Akun? Silahkan Login!</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <?php if ($this->session->flashdata('swal')) :
        $swal = $this->session->flashdata('swal');
        if (isset($swal['from']) && $swal['from'] == 'registrasi') :
    ?>
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
            <script>
                Swal.fire({
                    icon: '<?= $swal['type'] ?>',
                    title: '<?= $swal['title'] ?>',
                    text: '<?= $swal['text'] ?>'
                });
            </script>
    <?php
        endif;
    endif;
    ?>


    <style>
        .field-icon {
            font-size: 1.rem;
            z-index: 2;
        }
    </style>

    <!-- FontAwesome (untuk ikon mata) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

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