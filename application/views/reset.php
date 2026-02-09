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
                                        <h1 class="h4 mb-4" style="color: #9FB3DF;">Reset Password</h1>
                                    </div>

                                    <?php if ($this->session->flashdata('message')): ?>
                                        <?php echo $this->session->flashdata('message'); ?>
                                    <?php endif; ?>
                                    <?php if ($this->session->flashdata('error')): ?>
                                        <div class="alert alert-danger"><?php echo $this->session->flashdata('error'); ?></div>
                                    <?php endif; ?>

                                    <form method="post" action="<?php echo base_url('auth/reset_password') ?>" class="user">
                                        <div class="form-group">
                                            <input type="email" class="form-control form-control-user" name="email" placeholder="Masukkan Email Anda">
                                            <?php echo form_error('email', '<div class="text-danger small ml-2">', '</div>'); ?>
                                        </div>

                                        <button type="submit" class="btn form-control" style="background-color: #9FB3DF; color: white;">Reset Password</button>
                                    </form>

                                    <hr>
                                    <div class="text-center">
                                        <a style="color: #9FB3DF;" class="small" href="<?php echo base_url('auth/login'); ?>">Kembali ke Login</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </div>

</body>
<?php if ($this->session->flashdata('swal')) :
    $swal = $this->session->flashdata('swal'); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
Swal.fire({
    icon: '<?= $swal['type'] ?>',
    title: '<?= $swal['title'] ?>',
    text: '<?= $swal['text'] ?>'
});
</script>
<?php endif; ?>
