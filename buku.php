<?php
require_once 'config.php';
check_login();

// KERENTANAN: Pencarian rentan SQL Injection
$search = isset($_GET['search']) ? $_GET['search'] : '';

if ($search) {
    // KERENTANAN: Input langsung dimasukkan ke query tanpa sanitasi
    $sql = "SELECT * FROM buku WHERE judul LIKE '%$search%' OR penulis LIKE '%$search%'";
} else {
    $sql = "SELECT * FROM buku";
}

$result = query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Buku - Perpustakaan Kota</title>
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
        .available { background-color: #d4edda; color: #155724; }
        .unavailable { background-color: #f8d7da; color: #721c24; }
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
        <h2>Data Buku Perpustakaan</h2>
        
        <div class="search-box">
            <form method="GET" action="">
                <input type="text" name="search" placeholder="Cari judul atau penulis..." value="<?php echo htmlspecialchars($search); ?>">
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
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Penerbit</th>
                    <th>Tahun</th>
                    <th>Stok</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo htmlspecialchars($row['judul']); ?></td>
                            <td><?php echo htmlspecialchars($row['penulis']); ?></td>
                            <td><?php echo htmlspecialchars($row['penerbit']); ?></td>
                            <td><?php echo $row['tahun_terbit']; ?></td>
                            <td><?php echo $row['stok']; ?></td>
                            <td>
                                <?php if ($row['stok'] > 0): ?>
                                    <span class="status available">Tersedia</span>
                                <?php else: ?>
                                    <span class="status unavailable">Habis</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7">Tidak ada data buku.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>