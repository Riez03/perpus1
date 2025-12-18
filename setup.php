<?php
// Setup Database Perpustakaan Kota
echo "<h2>Setup Database Perpustakaan Kota</h2>";

$host = "localhost";
$user = "root";
$password = "";

// Koneksi ke MySQL
$conn = new mysqli($host, $user, $password);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

echo "Koneksi ke MySQL berhasil!<br>";

// SQL untuk membuat database dan tabel
$sql = file_get_contents('database/perpustakaan.sql');

// Eksekusi perintah SQL
if ($conn->multi_query($sql)) {
    echo "Database berhasil dibuat dan diisi dengan data contoh!<br>";
    echo "<a href='login.php'>Klik di sini untuk membuka halaman login</a>";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>