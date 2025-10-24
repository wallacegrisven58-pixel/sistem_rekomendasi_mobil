<?php
session_start();

// Koneksi ke database
$conn = mysqli_connect("localhost", "root", "", "db_mobil_rental");

// Tangkap data dari formulir login
$username = $_POST['username'];
$password = $_POST['password'];

// Siapkan query SQL untuk mengambil password dari database
$sql = "SELECT * FROM users WHERE username='$username'";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);

// Periksa apakah username ada dan password cocok
if ($user && $password == $user['password']) {
    // Login berhasil, simpan username ke dalam sesi
    $_SESSION['username'] = $user['username'];
    header("Location: index.php");
    exit();
} else {
    // Login gagal, arahkan kembali ke halaman login dengan pesan error
    header("Location: login.php?error=1");
    exit();
}

mysqli_close($conn);
?>