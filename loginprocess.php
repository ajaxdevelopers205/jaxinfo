<?php
// 1. KREDENSIAL DATABASE - GANTI DENGAN KREDENSIAL ASLI LARAGON ANDA
$host = 'localhost';                 
$user = 'root';                      
$pass = '';                          
$db_name = 'databaseuser';          // Ganti dengan nama database yang benar
$table = 'users';                     // Ganti jika nama tabel Anda berbeda (misalnya 'pendaftaran')

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // --- 2. AMBIL DATA DARI FORM LOGIN ---
    $email_input = trim($_POST['email']);
    $password_input = $_POST['password'];

    // --- 3. BUAT KONEKSI (MySQLi) ---
    $conn = new mysqli($host, $user, $pass, $db_name);
    
    if ($conn->connect_error) {
        die("Koneksi database gagal: " . $conn->connect_error);
    }
    
    // --- 4. PREPARED STATEMENT UNTUK MENCARI USER BERDASARKAN EMAIL ---
    // Gunakan SELECT untuk mengambil data user berdasarkan email
    $sql = "SELECT id, nama, email, password FROM $table WHERE BINARY email = ?";
    
    $stmt = $conn->prepare($sql);
    
    // 's' = parameter adalah string (email)
    $stmt->bind_param("s", $email_input);
    
    // --- 5. EKSEKUSI DAN AMBIL HASIL ---
    $stmt->execute();
    $result = $stmt->get_result(); // Dapatkan hasil query
    session_start();
    if ($result->num_rows == 1) {
        // Jika user ditemukan, ambil datanya
        $user = $result->fetch_assoc();
        $hashed_password_from_db = $user['password'];
        // --- 6. VERIFIKASI PASSWORD ---
        // Bandingkan password yang dimasukkan dengan hash password di database
        if (password_verify($password_input, $hashed_password_from_db)) {
           // TAHAP 2: SIMPAN DATA USER KE SESSIO
            // Login Berhasil!
            $_SESSION['loggedin'] = TRUE;
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['nama']; // <<< SIMPAN NAMA USER
            // Di sini Anda bisa memulai session, mengarahkan ke halaman dashboard, dll.
            // Untuk demo ini, kita hanya akan mengarahkan kembali ke form login dengan status sukses
            header("Location: dashboard.php?status=success");
            exit();
        } else {
            // Password salah
            header("Location: index.php?status=failed");
            exit();
        }
    } else {
        // User (email) tidak ditemukan
        header("Location: index.php?status=email_not_found");
        exit();
    }
    
    // --- 7. TUTUP KONEKSI ---
    $stmt->close();
    $conn->close();
    
} else {
    // Jika diakses langsung tanpa POST, arahkan kembali ke form login
    header("Location: index.php");
    exit();
}
?>