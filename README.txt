PROYEK WEBSITE PERPUSTAKAAN KOTA DENGAN KERENTANAN SQL INJECTION
================================================================

DESKRIPSI:
Website ini dibuat dengan sengaja memiliki kerentanan SQL Injection
untuk tujuan edukasi dan pembelajaran keamanan aplikasi web.

PERINGATAN:
JANGAN gunakan website ini di lingkungan produksi atau server publik!
Hanya untuk pembelajaran di lingkungan terkontrol.

CARA INSTALASI:
1. Pastikan XAMPP/WAMP/LAMP terinstal dengan PHP dan MySQL
2. Salin semua file ke folder htdocs (XAMPP) atau www (WAMP)
3. Jalankan setup_database.py atau impor file perpustakaan.sql ke phpMyAdmin
4. Akses website melalui http://localhost/nama_folder/

LOGIN YANG TERSEDIA:
- Username: admin, Password: admin123
- Username: petugas, Password: petugas123

KERENTANAN YANG DISENG AJA DIBUAT:
1. Login page: SQL Injection pada autentikasi
2. Halaman anggota: SQL Injection pada fitur pencarian
3. Halaman buku: SQL Injection pada fitur pencarian
4. Halaman peminjaman: SQL Injection pada fitur pencarian

CARA MEMPERBAIKI KERENTANAN:
1. Gunakan prepared statement dengan parameterized query
2. Gunakan fungsi escape string untuk semua input user
3. Validasi dan sanitasi input sebelum diproses
4. Gunakan ORM (Object Relational Mapping) jika memungkinkan

CONTOH PERBAIKAN (menggunakan prepared statement):
$stmt = $conn->prepare("SELECT * FROM admin WHERE username = ? AND password = ?");
$stmt->bind_param("ss", $username, $password);
$stmt->execute();
$result = $stmt->get_result();