<?php
session_start();

if (!isset($_SESSION['login'])) {
    header('Location: login.php');
    exit;
}

include 'config.php';

// Ambil ID penjualan dari URL
if (!isset($_GET['id'])) {
    header('Location: penjualan.php');
    exit;
}

 $id_penjualan = $_GET['id'];

// Ambil data penjualan
 $penjualan_query = $conn->prepare("SELECT p.*, pl.nama_pelanggan, pl.alamat FROM penjualan p JOIN pelanggan pl ON p.id_pelanggan = pl.id_pelanggan WHERE p.id_penjualan = ?");
 $penjualan_query->bind_param("i", $id_penjualan);
 $penjualan_query->execute();
 $penjualan_data = $penjualan_query->get_result()->fetch_assoc();

// Ambil detail penjualan
 $detail_query = $conn->prepare("SELECT dp.*, pr.nama_produk FROM detail_penjualan dp JOIN produk pr ON dp.id_produk = pr.id_produk WHERE dp.id_penjualan = ?");
 $detail_query->bind_param("i", $id_penjualan);
 $detail_query->execute();
 $detail_result = $detail_query->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Struk Pembelian</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; color: #333; }
        .container { max-width: 600px; margin: 20px auto; padding: 20px; background-color: #fff; border: 1px solid #ddd; border-radius: 5px; box-shadow: 0 0 10px rgba(0,0,0,0.05); }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 1px solid #ddd; padding-bottom: 10px; }
        .header h1 { margin: 0; color: #0056b3; }
        .info { margin-bottom: 20px; }
        .info p { margin: 5px 0; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { padding: 8px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #f2f2f2; }
        .total { text-align: right; font-weight: bold; margin-top: 10px; }
        .footer { margin-top: 20px; text-align: center; font-size: 12px; color: #666; }
        .btn { display: inline-block; padding: 10px 15px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; margin-right: 10px; }
        .btn:hover { background-color: #0056b3; }
        .btn-print { background-color: #28a745; }
        .btn-print:hover { background-color: #218838; }
        .actions { text-align: center; margin-top: 20px; }
        @media print {
            .actions { display: none; }
            body { background-color: #fff; }
            .container { box-shadow: none; border: none; }
        }
    </style>
    <script>
        function printStruk() {
            window.print();
        }
    </script>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>STRUK PEMBELIAN</h1>
            <p>Toko Noisy</p>
        </div>
        
        <div class="info">
            <p><strong>No. Transaksi:</strong> <?php echo $penjualan_data['id_penjualan']; ?></p>
            <p><strong>Tanggal:</strong> <?php echo date('d-m-Y', strtotime($penjualan_data['tanggal_penjualan'])); ?></p>
            <p><strong>Kasir:</strong> <?php echo $_SESSION['username']; ?></p>
        </div>
        
        <div class="info">
            <p><strong>Pelanggan:</strong> <?php echo $penjualan_data['nama_pelanggan']; ?></p>
            <p><strong>Alamat:</strong> <?php echo $penjualan_data['alamat']; ?></p>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Jumlah</th>
                    <th>Harga</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($detail = $detail_result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $detail['nama_produk']; ?></td>
                    <td><?php echo $detail['jumlah']; ?></td>
                    <td>Rp <?php echo number_format($detail['subtotal'] / $detail['jumlah'], 2, ',', '.'); ?></td>
                    <td>Rp <?php echo number_format($detail['subtotal'], 2, ',', '.'); ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        
        <div class="total">
            <p>Total: Rp <?php echo number_format($penjualan_data['total_harga'], 2, ',', '.'); ?></p>
        </div>
        
        <div class="footer">
            <p>Terima kasih telah berbelanja di toko kami!</p>
            <p>Barang yang sudah dibeli tidak dapat dikembalikan.</p>
        </div>
        
        <div class="actions">
            <button onclick="printStruk()" class="btn btn-print">Cetak Struk</button>
            <a href="penjualan.php" class="btn">Kembali</a>
        </div>
    </div>
</body>
</html>