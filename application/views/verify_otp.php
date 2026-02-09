<!-- application/views/verify_otp.php -->

<body style="background-color: #9FB3DF;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-5 col-lg-12 col-md-9">
                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">
                        <div class="p-5">
                            <div class="text-center">
                                <h1 class="h4 mb-4" style="color: #9FB3DF;">Verifikasi Kode OTP</h1>
                            </div>

                            <?php if ($this->session->flashdata('error')): ?>
                                <div class="alert alert-danger"><?= $this->session->flashdata('error'); ?></div>
                            <?php endif; ?>

                            <?php if ($this->session->userdata('reset_email')): ?>
                                <div class="alert alert-info">
                                    Kode OTP telah dikirim ke <strong><?= $this->session->userdata('reset_email'); ?></strong>. Silakan cek email Anda.
                                </div>
                            <?php endif; ?>

                            <form method="post" action="<?= base_url('auth/verify_otp') ?>" id="otpForm">
                                <div class="form-group d-flex justify-content-between" style="gap: 5px;">
                                    <?php for ($i = 1; $i <= 6; $i++): ?>
                                        <input type="text" name="otp_digit[]" maxlength="1" class="form-control text-center otp-input"
                                            style="width: 40px; font-size: 24px;" required oninput="moveInput(this, event)">
                                    <?php endfor; ?>
                                </div>
                                <input type="hidden" name="otp_code" id="otp_code">
                                <button type="submit" style="background-color: #9FB3DF; color: white;" class="btn btn-user btn-block">
                                    Verifikasi OTP
                                </button>
                            </form>

                            <hr>
                            <div class="row">
                                <div class="col text-left">
                                    <a style="color: #9FB3DF;" class="small" href="<?= base_url('auth/reset_password'); ?>">Kirim ulang kode</a>
                                </div>
                                <div class="col text-right">
                                    <a style="color: #9FB3DF;" class="small" href="<?= base_url('auth/login'); ?>">Kembali ke Login</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

<!-- <script>
    function moveInput(el, e) {
        el.value = el.value.replace(/[^0-9]/g, ''); // hanya angka

        if (el.value.length === 1) {
            let next = el.nextElementSibling;
            if (next && next.classList.contains('otp-input')) {
                next.focus();
            }
        }
    }

    // Gabungkan nilai digit menjadi satu sebelum submit
    document.getElementById('otpForm').addEventListener('submit', function(e) {
        const digits = Array.from(document.querySelectorAll('.otp-input'))
            .map(input => input.value).join('');
        document.getElementById('otp_code').value = digits;
    });
</script> -->

<script>
  function moveInput(el) {
    el.value = el.value.replace(/[^0-9]/g, ''); // hanya angka
    if (el.value.length === 1) {
      let next = el.nextElementSibling;
      if (next && next.classList.contains('otp-input')) {
        next.focus();
      }
    }
  }

  document.getElementById('otpForm').addEventListener('submit', function(e) {
    const digits = Array.from(document.querySelectorAll('.otp-input'))
      .map(input => input.value).join('');
    document.getElementById('otp_code').value = digits;
    console.log("Gabungan OTP:", digits); // debug
  });
</script>


<?php if ($this->session->flashdata('swal')) :
    $swal = $this->session->flashdata('swal'); ?>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
    Swal.fire({
        icon: '<?= $swal['type'] ?>',
        title: '<?= $swal['title'] ?>',
        text: '<?= $swal['text'] ?>',
        confirmButtonColor: '#9FB3DF'
    });
    </script>
<?php endif; ?>
