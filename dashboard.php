<?php
require_once 'config.php';
check_login();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Perpustakaan Kota</title>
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
        .dashboard-cards { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px; margin-top: 20px; }
        .card { background: white; border-radius: 8px; padding: 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .card h3 { margin-bottom: 10px; color: #333; }
        .card p { font-size: 24px; color: #007bff; font-weight: bold; }
        .warning-box { background-color: #fff3cd; border: 1px solid #ffeaa7; border-radius: 4px; padding: 15px; margin-bottom: 20px; color: #856404; }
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
        <div class="warning-box">
            <strong>⚠️ PERINGATAN KEAMANAN:</strong> Website ini memiliki kerentanan SQL Injection yang disengaja. Jangan gunakan di lingkungan produksi!
        </div>
        
        <h2>Dashboard</h2>
        
        <div class="dashboard-cards">
            <div class="card">
                <h3>Total Anggota</h3>
                <p>
                    <?php
                    $sql = "SELECT COUNT(*) as total FROM anggota";
                    $result = query($sql);
                    $row = $result->fetch_assoc();
                    echo $row['total'];
                    ?>
                </p>
            </div>
            <div class="card">
                <h3>Total Buku</h3>
                <p>
                    <?php
                    $sql = "SELECT COUNT(*) as total FROM buku";
                    $result = query($sql);
                    $row = $result->fetch_assoc();
                    echo $row['total'];
                    ?>
                </p>
            </div>
            <div class="card">
                <h3>Buku Dipinjam</h3>
                <p>
                    <?php
                    $sql = "SELECT COUNT(*) as total FROM peminjaman WHERE status = 'dipinjam'";
                    $result = query($sql);
                    $row = $result->fetch_assoc();
                    echo $row['total'];
                    ?>
                </p>
            </div>
        </div>
    </div>
</body>
</html>