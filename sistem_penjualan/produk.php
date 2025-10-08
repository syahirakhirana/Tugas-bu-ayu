<?php
session_start();

if (!isset($_SESSION['login'])) {
    header('Location: login.php');
    exit;
}

include 'config.php';

// --- PROSES TAMBAH PRODUK ---
if (isset($_POST['tambah'])) {
    $nama_produk = $_POST['nama_produk'];
    $harga = $_POST['harga'];

    // Gunakan Prepared Statement untuk keamanan
    $stmt = $conn->prepare("INSERT INTO produk (nama_produk, harga) VALUES (?, ?)");
    // 'sd' berarti: s = string (nama_produk), d = double (harga)
    $stmt->bind_param("sd", $nama_produk, $harga);
    
    if ($stmt->execute()) {
        header('Location: produk.php');
        exit;
    } else {
        $error = "Gagal menambahkan produk.";
    }
}

// --- PROSES HAPUS PRODUK ---
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    
    $stmt = $conn->prepare("DELETE FROM produk WHERE id_produk = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    
    header('Location: produk.php');
    exit;
}

// --- PROSES EDIT PRODUK ---
if (isset($_POST['edit'])) {
    $id = $_POST['id_produk'];
    $nama_produk = $_POST['nama_produk'];
    $harga = $_POST['harga'];

    $stmt = $conn->prepare("UPDATE produk SET nama_produk = ?, harga = ? WHERE id_produk = ?");
    // 'sdi' berarti: s = string, d = double, i = integer
    $stmt->bind_param("sdi", $nama_produk, $harga, $id);
    $stmt->execute();
    
    header('Location: produk.php');
    exit;
}

// Ambil data produk untuk diedit
 $edit_data = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM produk WHERE id_produk = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $edit_data = $result->fetch_assoc();
}

// Ambil semua data produk untuk ditampilkan di tabel
 $produk_result = $conn->query("SELECT * FROM produk ORDER BY nama_produk ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Produk</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; color: #333; }
        .container { max-width: 800px; margin: 20px auto; padding: 20px; background-color: #fff; border: 1px solid #ddd; border-radius: 5px; box-shadow: 0 0 10px rgba(0,0,0,0.05); }
        h1, h2 { color: #0056b3; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #f2f2f2; }
        a { color: #007bff; text-decoration: none; }
        a:hover { text-decoration: underline; }
        .btn { display: inline-block; padding: 8px 15px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; }
        .btn:hover { background-color: #0056b3; }
        .btn-danger { background-color: #dc3545; }
        .btn-danger:hover { background-color: #c82333; }
        .btn-success { background-color: #28a745; }
        .btn-success:hover { background-color: #218838; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group input, .form-group select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .error { color: red; margin-bottom: 15px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Data Produk</h1>
        <p><a href="index.php">Kembali ke Menu</a></p>

        <?php if (isset($error)): ?>
            <p class="error"><?php echo $error; ?></p>
        <?php endif; ?>

        <?php if ($edit_data): ?>
            <!-- FORM EDIT PRODUK -->
            <h2>Edit Produk</h2>
            <form action="produk.php" method="post">
                <input type="hidden" name="id_produk" value="<?php echo $edit_data['id_produk']; ?>">
                <div class="form-group">
                    <label for="nama_produk">Nama Produk</label>
                    <input type="text" name="nama_produk" id="nama_produk" value="<?php echo htmlspecialchars($edit_data['nama_produk']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="harga">Harga</label>
                    <input type="number" name="harga" id="harga" step="0.01" value="<?php echo htmlspecialchars($edit_data['harga']); ?>" required>
                </div>
                <button type="submit" name="edit" class="btn btn-success">Update</button>
                <a href="produk.php" class="btn btn-danger">Batal</a>
            </form>

        <?php else: ?>
            <!-- TOMBOL TAMBAH DAN TABEL DATA -->
            <a href="produk.php?action=tambah" class="btn btn-success">+ Tambah Produk</a>
            
            <h2>Daftar Produk</h2>
            <table>
                <tr>
                    <th>ID Produk</th>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Aksi</th>
                </tr>
                <?php if ($produk_result->num_rows > 0): ?>
                    <?php while ($row = $produk_result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['id_produk']; ?></td>
                        <td><?php echo htmlspecialchars($row['nama_produk']); ?></td>
                        <td><?php echo number_format($row['harga'], 2, ',', '.'); ?></td>
                        <td>
                            <a href="produk.php?edit=<?php echo $row['id_produk']; ?>">Edit</a> |
                            <a href="produk.php?hapus=<?php echo $row['id_produk']; ?>" onclick="return confirm('Yakin ingin menghapus produk ini?')" class="btn-danger" style="padding: 5px 10px;">Hapus</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" style="text-align: center;">Belum ada data produk.</td>
                    </tr>
                <?php endif; ?>
            </table>
        <?php endif; ?>

        <?php if (isset($_GET['action']) && $_GET['action'] == 'tambah'): ?>
            <!-- FORM TAMBAH PRODUK -->
            <h2>Tambah Produk Baru</h2>
            <form action="produk.php" method="post">
                <div class="form-group">
                    <label for="nama_produk">Nama Produk</label>
                    <input type="text" name="nama_produk" id="nama_produk" placeholder="Masukkan nama produk" required>
                </div>
                <div class="form-group">
                    <label for="harga">Harga</label>
                    <input type="number" name="harga" id="harga" step="0.01" placeholder="Masukkan harga produk" required>
                </div>
                <button type="submit" name="tambah" class="btn btn-success">Simpan</button>
                <a href="produk.php" class="btn btn-danger">Batal</a>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>