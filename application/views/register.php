<form action="<?= site_url('auth/process_register') ?>" method="POST">
    <input type="text" name="username" placeholder="Username" required><br>
    <input type="password" name="password" id="password" placeholder="Password" required><br>
    <button type="submit">Daftar</button>
</form>

<?= $this->session->flashdata('error') ?>
<?= $this->session->flashdata('success') ?>

<script>
    document.querySelector("form").addEventListener("submit", function(event) {
        let password = document.getElementById("password").value;
        if (password.length < 6) {
            alert("Password minimal 6 karakter!");
            event.preventDefault();
        }
    });
</script>
