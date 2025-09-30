<?php 
session_start();
include "koneksi.php";

if(!isset($_SESSION['username']) ) {
    header("Location: login.php?AndaBelumLogin");
    exit;
}

$id_film = $_GET['id_film'];

$sql = "Delete from film where id_film='$id_film' ";
$query = mysqli_query($koneksi,$sql);

if ($query) {
    header("location:index.php?hapus=S");
    exit;
} else {
    header("location:index.php?hapus=G");
    exit;
}

?>