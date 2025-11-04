<?php
// 1. KREDENSIAL DATABASE
$host = 'localhost';                 
$user = 'root';                      
$pass = '';                          
$db_name = 'databaseuser';          // Ganti dengan nama database Anda
$table = 'users';                     // Ganti dengan nama tabel user Anda

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // --- 2. AMBIL DATA DARI FORM ---
    $user_id = $_POST['user_id'];
    $old_password = $_POST['old_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // --- 3. VALIDASI SISI SERVER ---
    
    // Cek 3a: Password Baru cocok
    if ($new_password !== $confirm_password) {
        header("Location: changepass.php?status=mismatch");
        exit();
    }
    
    // Cek 3b: Password baru tidak boleh sama dengan yang lama (opsional tapi baik)
    if ($old_password === $new_password) {
        header("Location: changepass.php?status=same");
        exit();
    }

    // --- 4. KONEKSI DATABASE ---
    $conn = new mysqli($host, $user, $pass, $db_name);
    
    if ($conn->connect_error) {
        die("Koneksi database gagal: " . $conn->connect_error);
    }
    
    // --- 5. AMBIL HASH PASSWORD LAMA DARI DATABASE ---
    $sql_select = "SELECT password FROM $table WHERE id = ?";
    $stmt_select = $conn->prepare($sql_select);
    $stmt_select->bind_param("i", $user_id); // 'i' untuk integer (ID)
    $stmt_select->execute();
    $result = $stmt_select->get_result(); 

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        $hashed_password_from_db = $user['password'];

        // --- 6. VERIFIKASI PASSWORD LAMA ---
        if (password_verify($old_password, $hashed_password_from_db)) {
            
            // Password lama benar! Buat hash baru.
            $new_password_hashed = password_hash($new_password, PASSWORD_DEFAULT);
            $update_at = date('Y-m-d H:i:s');
            
            // --- 7. UPDATE HASH BARU KE DATABASE ---
            $sql_update = "UPDATE $table SET password = ?, create_at = ? WHERE id = ?";
            $stmt_update = $conn->prepare($sql_update);
            $stmt_update->bind_param("ssi", $new_password_hashed, $update_at, $user_id); 
            
            if ($stmt_update->execute()) {
                // Berhasil
                header("Location: changepass.php?status=success");
                exit();
            } else {
                // Error saat update
                die("Error saat update password: " . $stmt_update->error);
            }
            
        } else {
            // Password lama salah
            header("Location: changepass.php?status=wrong_old");
            exit();
        }
    } else {
        // ID user tidak ditemukan (kesalahan session/token)
        die("User ID tidak ditemukan.");
    }

    // Tutup koneksi
    $stmt_select->close();
    if (isset($stmt_update)) $stmt_update->close();
    $conn->close();
    
} else {
    header("Location: change_password.php");
    exit();
}
?>