<?php
require_once 'config.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    // KERENTANAN SQL INJECTION: Input tidak di-sanitize
    $sql = "SELECT * FROM admin WHERE username = '$username' AND password = '$password'";
    $result = query($sql);
    
    if ($result->num_rows > 0) {
        $admin = $result->fetch_assoc();
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['username'] = $admin['username'];
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Perpustakaan Kota</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; }
        .container { max-width: 400px; margin: 100px auto; padding: 20px; background: white; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h2 { text-align: center; margin-bottom: 20px; color: #333; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; color: #555; }
        input[type="text"], input[type="password"] { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; }
        button { width: 100%; padding: 10px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; }
        button:hover { background-color: #0056b3; }
        .error { color: red; text-align: center; margin-bottom: 15px; }
        .info-box { background-color: #e7f3ff; border: 1px solid #b3d7ff; border-radius: 4px; padding: 15px; margin-bottom: 20px; }
        .info-box h3 { margin-top: 0; color: #004085; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Login Perpustakaan Kota</h2>
        
        <div class="info-box">
            <h3>⚠️ PERINGATAN: Website Edukasi</h3>
            <p>Website ini dibuat dengan kerentanan SQL Injection yang disengaja untuk tujuan pembelajaran.</p>
            <p><strong>Kredensial Login:</strong></p>
            <ul>
                <li>Username: <code>admin</code>, Password: <code>admin123</code></li>
                <li>Username: <code>petugas</code>, Password: <code>petugas123</code></li>
            </ul>
        </div>
        
        <?php if ($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit">Login</button>
        </form>
    </div>
</body>
</html>