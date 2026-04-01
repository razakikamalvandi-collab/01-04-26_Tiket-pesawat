<?php
session_start();
include 'config.php';

if (isset($_POST['email'])) {

    $email = $_POST['email'];
    $password = md5($_POST['password']);

    $data = $conn->query("SELECT * FROM users 
                          WHERE email='$email' 
                          AND password='$password'");

    if ($data->num_rows > 0) {

        $user = $data->fetch_assoc();

        // SIMPAN SESSION
        $_SESSION['user'] = $user['id'];
        $_SESSION['nama'] = $user['nama'];

        // PINDAH KE INDEX
        header("Location: index.php");
        exit;

    } else {
        echo "<script>alert('Login gagal!');window.location='index.php';</script>";
    }
}
?>