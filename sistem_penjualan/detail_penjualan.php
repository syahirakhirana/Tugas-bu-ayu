<?php
session_start();

if (!isset($_SESSION['login'])) {
    header('Location: login.php');
    exit;
}

include 'config.php';

// --- PROSES TAMBAH DATA PENJUALAN BARU ---
if (isset($_POST['tambah_penjualan'])) {
    $id_pelanggan = $_POST['id_pelanggan'];
    $tanggal_penjualan = $_POST['tanggal_penjualan'];
    // Total harga awal adalah 0, akan diupdate saat ada detail
    $total_harga = 0; 

    $stmt = $conn->prepare("INSERT INTO penjualan (id_pelanggan, tanggal_penjualan, total_harga) VALUES (?, ?, ?)");
    $stmt->bind_param("isi", $id_pelanggan, $tanggal_penjualan, $total_harga);
    
    if ($stmt->execute()) {
        // Ambil ID penjualan yang baru saja dibuat
        $id_penjualan_baru = $stmt->insert_id;
        // Arahkan langsung ke halaman detail untuk menambah produk
        header("Location: detail_penjualan.php?id=$id_penjualan_baru");
        exit;
    } else {
        // Jika gagal, bisa ditambahkan notifikasi error
        $error = "Gagal menambahkan data penjualan.";
    }
}

// --- PROSES HAPUS DATA PENJUALAN ---
if (isset($_GET['hapus'])) {
    $id_hapus = $_GET['hapus'];
    
    // Sebaiknya hapus juga detail penjualannya terlebih dahulu jika ada foreign key constraint
    $conn->query("DELETE FROM detail_penjualan WHERE id_penjualan = $id_hapus");
    
    $stmt = $conn->prepare("DELETE FROM penjualan WHERE id_penjualan = ?");
    $stmt->bind_param("i", $id_hapus);
    $stmt->execute();
    
    header("Location: penjualan.php");
    exit;
}

// --- AMBIL DATA UNTUK DITAMPILKAN ---
// Ambil data penjualan untuk ditabel
 $penjualan_result = $conn->query("SELECT p.*, pl.nama_pelanggan FROM penjualan p JOIN pelanggan pl ON p.id_pelanggan = pl.id_pelanggan ORDER BY p.id_penjualan DESC");

// Ambil data pelanggan untuk dropdown form tambah
 $pelanggan_result = $conn->query("SELECT * FROM pelanggan ORDER BY nama_pelanggan ASC");

?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Penjualan</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .container { max-width: 1000px; margin: 20px auto; padding: 20px; border: 1px solid #ccc; border-radius: 5px; }
        h1, h2 { color: #333; }
        table { border-collapse: collapse; width: 100%; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        a { text-decoration: none; color: #007bff; }
        a:hover { text-decoration: underline; }
        button { padding: 8px 12px; cursor: pointer; border: none; border-radius: 3px; background-color: #28a745; color: white; }
        input, select { padding: 8px; width: 100%; box-sizing: border-box; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; }
        .error { color: red; margin-bottom: 15px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Data Penjualan</h1>

        <?php if (isset($error)): ?>
            <p class="error"><?php echo $error; ?></p>
        <?php endif; ?>

        <?php if (isset($_GET['action']) && $_GET['action'] == 'tambah'): ?>
            <!-- TAMPILKAN FORM TAMBAH PENJUALAN -->
            <h2>Tambah Data Penjualan Baru</h2>
            <form action="penjualan.php" method="post">
                <div class="form-group">
                    <label for="id_pelanggan">Pilih Pelanggan</label>
                    <select name="id_pelanggan" id="id_pelanggan" required>
                        <option value="">-- Pilih Pelanggan --</option>
                        <?php while ($row = $pelanggan_result->fetch_assoc()): ?>
                            <option value="<?php echo $row['id_pelanggan']; ?>"><?php echo htmlspecialchars($row['nama_pelanggan']); ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="tanggal_penjualan">Tanggal Penjualan</label>
                    <input type="date" name="tanggal_penjualan" id="tanggal_penjualan" value="<?php echo date('Y-m-d'); ?>" required>
                </div>
                <button type="submit" name="tambah_penjualan">Simpan Data Penjualan</button>
                <a href="penjualan.php" style="margin-left: 10px;">Batal</a>
            </form>

        <?php else: ?>
            <!-- TAMPILKAN TABEL DAFTAR PENJUALAN -->
            <p><a href="penjualan.php?action=tambah">+ Tambah Data Penjualan Baru</a></p>
             <p><a href="index.php?action=tambah">kembali ke menu</a></p>
            
            <table>
                <thead>
                    <tr>
                        <th>ID Penjualan</th>
                        <th>Nama Pelanggan</th>
                        <th>Tanggal Penjualan</th>
                        <th>Total Harga</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($penjualan_result->num_rows > 0): ?>
                        <?php while ($row = $penjualan_result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['id_penjualan']); ?></td>
                            <td><?php echo htmlspecialchars($row['nama_pelanggan']); ?></td>
                            <td><?php echo date('d-m-Y', strtotime($row['tanggal_penjualan'])); ?></td>
                            <td><?php echo number_format($row['total_harga'], 2, ',', '.'); ?></td>
                            <td>
                                <a href="detail_penjualan.php?id=<?php echo $row['id_penjualan']; ?>">Detail</a> | 
                                <a href="penjualan.php?hapus=<?php echo $row['id_penjualan']; ?>" onclick="return confirm('Yakin ingin menghapus data penjualan ini?')">Hapus</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="text-align: center;">Belum ada data penjualan.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>