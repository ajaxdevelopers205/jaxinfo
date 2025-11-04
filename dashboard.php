<?php
session_start();

// Cek apakah user sudah login. Jika belum, kembalikan ke halaman login.
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== TRUE) {
    header("Location: index.php"); // Pastikan nama file login Anda benar
    exit;
}

// Ambil nama user dari session
$nama_user = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Pengguna</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; padding: 50px; }
        h1 { color: #28a745; }
        .logout-btn { 
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #dc3545;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    
    <h1>Selamat datang kembali, <?php echo htmlspecialchars($nama_user); ?>!</h1>
    <p>Anda telah berhasil login.</p>

    <a href="logout.php" class="logout-btn">Logout</a>

</body>
</html>


