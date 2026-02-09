<?php
$password = "123"; // Ganti dengan password yang ingin digunakan
$hashed_password = password_hash($password, PASSWORD_DEFAULT);
echo "Hash: " . $hashed_password;
?>
