<?php
// KONFIGURASI DENGAN KERENTANAN SQL INJECTION DISENGJAJA
session_start();

$host = "localhost";
$user = "root";
$password = "";
$database = "perpustakaan_kota";

// Membuat koneksi dengan kerentanan (tanpa prepared statement)
$conn = new mysqli($host, $user, $password, $database);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Fungsi query biasa untuk SELECT (rentan SQL Injection)
function query($sql) {
    global $conn;
    $result = $conn->query($sql);
    return $result;
}

// Fungsi khusus untuk multiple queries (INSERT/UPDATE/DELETE via SQL Injection)
function multi_query_sqli($sql) {
    global $conn;
    
    // Aktifkan multiple statements untuk koneksi ini
    $conn->multi_query($sql);
    
    // Konsumsi semua hasil
    $results = [];
    $i = 0;
    
    do {
        if ($result = $conn->store_result()) {
            $results[$i] = $result->fetch_all(MYSQLI_ASSOC);
            $result->free();
        } else {
            $results[$i] = $conn->affected_rows;
        }
        $i++;
    } while ($conn->more_results() && $conn->next_result());
    
    return $results;
}

// Fungsi untuk execute langsung (tanpa return result)
function execute_query($sql) {
    global $conn;
    return $conn->query($sql);
}

// Cek login
function check_login() {
    if (!isset($_SESSION['admin_id'])) {
        header("Location: login.php");
        exit();
    }
}
?>