<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login Berhasil</title>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<script>
<?php if ($this->session->flashdata('swal')) :
  $swal = $this->session->flashdata('swal'); ?>
  Swal.fire({
    icon: '<?= $swal['type'] ?>',
    title: '<?= $swal['title'] ?>',
    text: '<?= $swal['text'] ?>',
    confirmButtonColor: '#3085d6',
    timer: 2000,
    timerProgressBar: true,
    showConfirmButton: false
  }).then(() => {
    window.location.href = '<?= $swal['redirect'] ?>';
  });
<?php endif; ?>
</script>

</body>
</html>
