<?php
// Ganti teks di bawah ini dengan password mentah yang Anda inginkan
$password_mentah = "pass_baru_anda";

// Fungsi password_hash() mengenkripsi password menggunakan algoritma bcrypt (default)
$hash_baru = password_hash($password_mentah, PASSWORD_DEFAULT);

echo "Password Mentah: " . $password_mentah . "<br>";
echo "Hash Baru (Siap di-insert ke DB): <strong>" . $hash_baru . "</strong><br>";

// Anda bisa langsung menyalin string hash yang tebal di atas
?>