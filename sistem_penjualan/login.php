<?php
session_start();

if (isset($_SESSION['login'])) {
    header('Location: index.php');
    exit;
}

include 'config.php';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    $result = mysqli_query($conn, "SELECT * FROM registrasi WHERE username = '$username'");
    
    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        if ($password == $row['password']) {
            $_SESSION['login'] = true;
            $_SESSION['username'] = $row['username'];
            $_SESSION['level'] = $row['level'];
            
            header('Location: index.php');
            exit;
        }
    }
    
    $error = true;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>
    <h1>Login</h1>
    
    <?php if (isset($error)) : ?>
        <p style="color: red;">Username atau password salah</p>
    <?php endif; ?>
    
    <form action="" method="post">
        <div class="tabel"><table>
            <div>
            <tr>
                <td><label for="username">Username</label></td>
                <td>:</td>
                <td><input type="text" name="username" id="username" required></td>
            </tr>
            </div>
            <div class="password">
            <tr>
                <td><label for="password">Password</label></td>
                <td>:</td>
                <td><input type="password" name="password" id="password" required></td>
            </tr>
            </div>
            <div class="login">
            <tr>
                <td colspan="3"><button type="submit" name="login">Login</button></td>
            </tr>
            </div>
        </table></div>
    </form>
</body>
</html>

