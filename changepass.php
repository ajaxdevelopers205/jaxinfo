<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ubah Password</title>
    <style>
        body { font-family: Arial, sans-serif; display: flex; justify-content: center; align-items: center; min-height: 100vh; background-color: #f7f7f7; }
        .container { width: 350px; padding: 30px; background-color: #fff; border-radius: 8px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1); }
        h2 { text-align: center; color: #333; margin-bottom: 25px; }
        label { display: block; margin-top: 15px; font-weight: bold; }
        input[type="password"] { width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; margin-top: 25px; padding: 12px; background-color: #ffc107; color: #333; border: none; border-radius: 4px; cursor: pointer; }
        .message { text-align: center; margin-top: 20px; font-weight: bold; }
        .success { color: green; }
        .error { color: red; }
    </style>
</head>
<body>

<div class="container">
    <h2>Ubah Password</h2>
    
    <?php
    // Anggap ID user yang sedang login disimpan di session.
    // GANTI ID 1 dengan ID user yang benar-benar login (misal: $_SESSION['user_id'])
    $current_user_id = 1; 

    if (isset($_GET['status'])) {
        $status = $_GET['status'];
        if ($status == 'success') {
            echo '<p class="message success">✅ Password berhasil diubah!</p>';
        } elseif ($status == 'mismatch') {
            echo '<p class="message error">❌ Password baru tidak cocok.</p>';
        } elseif ($status == 'wrong_old') {
            echo '<p class="message error">❌ Password lama salah.</p>';
        } elseif ($status == 'same') {
            echo '<p class="message error">❌ Password baru tidak boleh sama dengan yang lama.</p>';
        }
    }
    ?>

    <form action="changepassprocess.php" method="POST">
        <input type="hidden" name="user_id" value="<?php echo $current_user_id; ?>"> 

        <label for="old_password">Password Lama:</label>
        <input type="password" id="old_password" name="old_password" required>
        
        <label for="new_password">Password Baru:</label>
        <input type="password" id="new_password" name="new_password" required>
        
        <label for="confirm_password">Konfirmasi Password Baru:</label>
        <input type="password" id="confirm_password" name="confirm_password" required>
        
        <button type="submit">Ganti Password</button>
    </form>
</div>

</body>
</html>