<?php
// 1. KREDENSIAL DATABASE - GANTI DENGAN KREDENSIAL ASLI LARAGON ANDA
$host = 'localhost';                 
$user = 'root';                      
$pass = '';                          
$db_name = 'databaseuser';     // Ganti nama database Anda
$table = 'users';              // Nama tabel baru Anda

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // --- 2. AMBIL DATA DARI FORM ---
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $password_plain = $_POST['password'];

    // Enkripsi Password (WAJIB)
    $password_hashed = password_hash($password_plain, PASSWORD_DEFAULT);
    
    // Waktu saat ini
    $create_at = date('Y-m-d H:i:s');
    
    // --- 3. BUAT KONEKSI (MySQLi) ---
    $conn = new mysqli($host, $user, $pass, $db_name);
    
    if ($conn->connect_error) {
        die("Koneksi database gagal: " . $conn->connect_error);
    }
    
    // --- 4. PREPARED STATEMENT (INSERT) ---
    $sql = "INSERT INTO $table (nama, email, password, create_at) VALUES (?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    
    // Bind parameter: ssss = 4 string
    $stmt->bind_param("ssss", $nama, $email, $password_hashed, $create_at);
    
    // --- 5. EKSEKUSI ---
    if ($stmt->execute()) {
        echo "<h1>✅ Pendaftaran Sukses!</h1>";
        echo "<p>User **$nama** telah berhasil ditambahkan ke tabel '$table'.</p>";
    } else {
        // Jika ada error (misalnya email duplikat karena UNIQUE)
        echo "<h1>❌ Error:</h1>" . $stmt->error;
    }
    
    $stmt->close();
    $conn->close();
    
} else {
    echo "Metode akses tidak valid.";
}


?>