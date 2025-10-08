<?php
include 'config.php';

session_start();

if (!isset($_SESSION['login'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sistem Penjualan</title>
    <style>
        body { font-family: Arial, sans-serif; }
        h1 { color: #333; }
        ul { list-style-type: none; padding: 0; }
        li { margin-bottom: 10px; }
        a { text-decoration: none; color: #007bff; padding: 10px; border: 1px solid #ddd; display: block; width: 200px; text-align: center; border-radius: 5px; }
        a:hover { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <center><h1>Sistem Penjualan</h1></center>
    <center><p>Selamat datang, <?php echo $_SESSION['username']; ?> | <a href="logout.php">Logout</a></p></center>
    
    <center><h2>Menu</h2></center>
    <ul>
        <center><li><a href="pelanggan.php">Data Pelanggan</a></li></center>
        <center><li><a href="produk.php">Data Produk</a></li></center>
        <center><li><a href="penjualan.php">Data Penjualan</a></li></center>
        <center><li><a href="detail_penjualan.php">Detail Penjualan</a></li></center>
        <!-- TAMBAHKAN MENU BARU DI SINI -->
        
    </ul>
</body>
</html>