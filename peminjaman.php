<?php
require_once 'config.php';
check_login();

// KERENTANAN: Pencarian rentan SQL Injection
$search = isset($_GET['search']) ? $_GET['search'] : '';

if ($search) {
    // KERENTANAN: Input langsung dimasukkan ke query tanpa sanitasi
    // JOIN dengan kerentanan SQL Injection
    $sql = "SELECT p.*, a.nama as nama_anggota, b.judul as judul_buku 
            FROM peminjaman p 
            JOIN anggota a ON p.id_anggota = a.id 
            JOIN buku b ON p.id_buku = b.id 
            WHERE a.nama LIKE '%$search%' OR b.judul LIKE '%$search%'";
} else {
    $sql = "SELECT p.*, a.nama as nama_anggota, b.judul as judul_buku 
            FROM peminjaman p 
            JOIN anggota a ON p.id_anggota = a.id 
            JOIN buku b ON p.id_buku = b.id";
}

$result = query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Peminjaman - Perpustakaan Kota</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; }
        header { background-color: #007bff; color: white; padding: 15px 20px; }
        .header-content { display: flex; justify-content: space-between; align-items: center; }
        nav { background-color: #333; }
        nav ul { list-style: none; display: flex; }
        nav ul li a { display: block; color: white; padding: 15px 20px; text-decoration: none; }
        nav ul li a:hover { background-color: #444; }
        .container { padding: 20px; }
        .search-box { margin-bottom: 20px; }
        .search-box input { padding: 8px; width: 300px; }
        .search-box button { padding: 8px 15px; background-color: #28a745; color: white; border: none; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; background: white; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #007bff; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        .sql-box { background-color: #f8f9fa; border: 1px solid #ddd; padding: 15px; margin: 20px 0; font-family: monospace; }
        .sql-box h4 { margin-top: 0; }
        .status { padding: 5px 10px; border-radius: 3px; font-size: 12px; }
        .dipinjam { background-color: #fff3cd; color: #856404; }
        .dikembalikan { background-color: #d4edda; color: #155724; }
    </style>
</head>
<body>
    <header>
        <div class="header-content">
            <h1>Perpustakaan Kota</h1>
            <div>Selamat datang, <?php echo $_SESSION['username']; ?>! | <a href="logout.php" style="color: white;">Logout</a></div>
        </div>
    </header>
    
    <nav>
        <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="anggota.php">Data Anggota</a></li>
            <li><a href="buku.php">Data Buku</a></li>
            <li><a href="peminjaman.php">Peminjaman</a></li>
        </ul>
    </nav>
    
    <div class="container">
        <h2>Data Peminjaman Buku</h2>
        
        <div class="search-box">
            <form method="GET" action="">
                <input type="text" name="search" placeholder="Cari nama anggota atau judul buku..." value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit">Cari</button>
            </form>
        </div>
        
        <!-- Menampilkan query SQL (untuk tujuan edukasi) -->
        <div class="sql-box">
            <h4>Query SQL yang dijalankan:</h4>
            <code><?php echo htmlspecialchars($sql); ?></code>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Anggota</th>
                    <th>Judul Buku</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo htmlspecialchars($row['nama_anggota']); ?></td>
                            <td><?php echo htmlspecialchars($row['judul_buku']); ?></td>
                            <td><?php echo $row['tanggal_pinjam']; ?></td>
                            <td><?php echo $row['tanggal_kembali']; ?></td>
                            <td>
                                <?php if ($row['status'] == 'dipinjam'): ?>
                                    <span class="status dipinjam">Dipinjam</span>
                                <?php else: ?>
                                    <span class="status dikembalikan">Dikembalikan</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6">Tidak ada data peminjaman.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>