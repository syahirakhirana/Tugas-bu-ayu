<?php
include 'config.php';

if (isset($_POST['register'])) { // Ubah 'registrasi' jadi 'register' (sesuai nama tombol)
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validasi password
    if ($password != $confirm_password) { // Perbaiki logika validasi
        $error = "Password tidak cocok!";
    } else {
        // Cek apakah username sudah ada
        $check = mysqli_query($conn, "SELECT * FROM registrasi WHERE username = '$username'");
        if (mysqli_num_rows($check) > 0) {
            $error = "Username sudah terdaftar!";
        } else {
            // Insert data ke database
            $query = "INSERT INTO registrasi (username, password, level) VALUES ('$username', '$password', 'user')";
            if (mysqli_query($conn, $query)) {
                $success = "Registrasi berhasil! Silakan login.";
            } else {
                $error = "Registrasi gagal!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registrasi</title>
</head>
<body>
    <h1>Registrasi Akun Baru</h1>
    
    <!-- Alert JavaScript untuk Error -->
    <?php if (isset($error)) : ?>
        <script>
            alert('<?php echo $error; ?>');
        </script>
    <?php endif; ?>
    
    <!-- Alert JavaScript untuk Success + Redirect -->
    <?php if (isset($success)) : ?>
        <script>
            alert('<?php echo $success; ?>');
            window.location.href = 'logout.php';
        </script>
    <?php else : ?>
        <!-- Form hanya tampil jika tidak ada success -->
        <form action="" method="post">
            <table>
                <tr>
                    <td><label for="username">Username</label></td>
                    <td>:</td>
                    <td><input type="text" name="username" id="username" required></td>
                </tr>
                <tr>
                    <td><label for="password">Password</label></td>
                    <td>:</td>
                    <td><input type="password" name="password" id="password" required></td>
                </tr>
                <tr>
                    <td><label for="confirm_password">Konfirmasi Password</label></td>
                    <td>:</td>
                    <td><input type="password" name="confirm_password" id="confirm_password" required></td>
                </tr>
                <tr>
                    <td colspan="3"><button type="submit" name="register" href="logout.php">Register</button></td>
                </tr>
            </table>
        </form>
    <?php endif; ?>
</body>
</html> 