<?php
session_start();
include "koneksi.php";

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE username = '$username' AND password = MD5('$password')";
$query = mysqli_query($koneksi, $sql);

if (mysqli_num_rows($query)) {
    $user = mysqli_fetch_assoc($query);
    $_SESSION['id_user'] = $user['id_user'];
    $_SESSION['username'] = $user['username'];
    header("location:index.php?SelamatWelcome");
    exit;
}

?>