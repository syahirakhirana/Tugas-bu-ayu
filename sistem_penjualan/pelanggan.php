<?php
session_start();

if (!isset($_SESSION['login'])) {
    header('Location: login.php');
    exit;
}

include 'config.php';

// Tambah data pelanggan
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama_pelanggan'];
    $alamat = $_POST['alamat'];
    $telepon = $_POST['telepon'];
    $email = $_POST['email'];
    
    $query = "INSERT INTO pelanggan (nama_pelanggan, alamat, telepon, email) VALUES ('$nama', '$alamat', '$telepon', '$email')";
    mysqli_query($conn, $query);
    
    header('Location: pelanggan.php');
    exit;
}

// Hapus data pelanggan
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    
    mysqli_query($conn, "DELETE FROM pelanggan WHERE id_pelanggan = $id");
    
    header('Location: pelanggan.php');
    exit;
}

// Edit data pelanggan
if (isset($_POST['edit'])) {
    $id = $_POST['id_pelanggan'];
    $nama = $_POST['nama_pelanggan'];
    $alamat = $_POST['alamat'];
    $telepon = $_POST['telepon'];
    $email = $_POST['email'];
    
    mysqli_query($conn, "UPDATE pelanggan SET nama_pelanggan = '$nama', alamat = '$alamat', telepon = '$telepon', email = '$email' WHERE id_pelanggan = $id");
    
    header('Location: pelanggan.php');
    exit;
}

// Ambil data pelanggan untuk edit
 $edit_data = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $result = mysqli_query($conn, "SELECT * FROM pelanggan WHERE id_pelanggan = $id");
    $edit_data = mysqli_fetch_assoc($result);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Pelanggan</title>
</head>
<body>
    <h1>Data Pelanggan</h1>
    
    <p><a href="index.php">Kembali ke Menu</a></p>
    
    <h2><?php echo isset($_GET['edit']) ? 'Edit' : 'Tambah'; ?> Pelanggan</h2>
    <form action="" method="post">
        <table>
            <input type="hidden" name="id_pelanggan" value="<?php echo isset($edit_data) ? $edit_data['id_pelanggan'] : ''; ?>">
            <tr>
                <td><label for="nama_pelanggan">Nama Pelanggan</label></td>
                <td>:</td>
                <td><input type="text" name="nama_pelanggan" id="nama_pelanggan" value="<?php echo isset($edit_data) ? $edit_data['nama_pelanggan'] : ''; ?>" required></td>
            </tr>
            <tr>
                <td><label for="alamat">Alamat</label></td>
                <td>:</td>
                <td><textarea name="alamat" id="alamat"><?php echo isset($edit_data) ? $edit_data['alamat'] : ''; ?></textarea></td>
            </tr>
            <tr>
                <td><label for="telepon">Telepon</label></td>
                <td>:</td>
                <td><input type="text" name="telepon" id="telepon" value="<?php echo isset($edit_data) ? $edit_data['telepon'] : ''; ?>"></td>
            </tr>
            <tr>
                <td><label for="email">Email</label></td>
                <td>:</td>
                <td><input type="email" name="email" id="email" value="<?php echo isset($edit_data) ? $edit_data['email'] : ''; ?>"></td>
            </tr>
            <tr>
                <td colspan="3">
                    <button type="submit" name="<?php echo isset($edit_data) ? 'edit' : 'tambah'; ?>">
                        <?php echo isset($edit_data) ? 'Update' : 'Simpan'; ?>
                    </button>
                    <?php if (isset($edit_data)) : ?>
                        <a href="pelanggan.php">Batal</a>
                    <?php endif; ?>
                </td>
            </tr>
        </table>
    </form>
    
    <h2>Daftar Pelanggan</h2>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Nama Pelanggan</th>
            <th>Alamat</th>
            <th>Telepon</th>
            <th>Email</th>
            <th>Aksi</th>
        </tr>
        <?php
        $result = mysqli_query($conn, "SELECT * FROM pelanggan ORDER BY id_pelanggan DESC");
        while ($row = mysqli_fetch_assoc($result)) :
        ?>
        <tr>
            <td><?php echo $row['id_pelanggan']; ?></td>
            <td><?php echo $row['nama_pelanggan']; ?></td>
            <td><?php echo $row['alamat']; ?></td>
            <td><?php echo $row['telepon']; ?></td>
            <td><?php echo $row['email']; ?></td>
            <td>
                <a href="pelanggan.php?edit=<?php echo $row['id_pelanggan']; ?>">Edit</a> |
                <a href="pelanggan.php?hapus=<?php echo $row['id_pelanggan']; ?>" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>