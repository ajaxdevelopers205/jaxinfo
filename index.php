<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Login Pengguna</title>
    <style>
        body { font-family: Arial, sans-serif; display: flex; justify-content: center; align-items: center; min-height: 100vh; background-color: #f0f2f5; margin: 0; }
        .container { 
            width: 350px; 
            padding: 30px; 
            background-color: #fff; 
            border-radius: 8px; 
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1); 
        }
        h2 { text-align: center; color: #333; margin-bottom: 25px; }
        label { 
            display: block; 
            margin-top: 15px; 
            font-weight: bold; 
            color: #555;
        }
        input[type="email"], 
        input[type="password"] { 
            width: 100%; 
            padding: 10px; 
            margin-top: 5px; 
            border: 1px solid #ccc; 
            border-radius: 4px; 
            box-sizing: border-box; 
            font-size: 16px;
        }
        button { 
            width: 100%;
            margin-top: 25px; 
            padding: 12px; 
            background-color: #007bff; /* Warna biru */
            color: white; 
            border: none; 
            border-radius: 4px; 
            cursor: pointer; 
            font-size: 16px;
            transition: background-color 0.3s;
        }
        button:hover {
            background-color: #0056b3; /* Warna biru gelap saat hover */
        }
        .message {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
        } 
        .success { color: green; }
        .error { color: red; }

        a {
            text-align: center;
            width: 100%;
            margin-top: 50px; 
            padding: 12px; 
            background-color: #007bff; /* Warna biru */
            color: white; 
            border: none; 
            border-radius: 2px; 
            cursor: pointer; 
            font-size: 16px;
            transition: background-color 0.3s;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Login Akun</h2>
    <form action="loginprocess.php" method="POST">
        
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required>
        
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>
        
        <button type="submit">Login</button>
        <button onclick="window.location.href='formnew.php';">Buat Akun</button>
    </form>
    <?php
    if (isset($_GET['status'])) {
    // VARIABEL $status HANYA DIBUAT JIKA ADA PARAMETER status DI URL
    $status = $_GET['status']; 

    if ($status == 'success') {
        echo '<p class="message success">✅ Login Berhasil! Selamat datang!</p>';
    } elseif ($status == 'failed') {
        echo '<p class="message error">❌ Password salah. Coba lagi.</p>';
    } elseif ($status == 'email_not_found') {
        echo '<p class="message error">❌ Akun tidak ditemukan. Silakan mendaftar.</p>';
    } 
    // Anda bisa tambahkan kondisi status lainnya di sini
}
    ?>

</div>

<div>

</body>
</html>