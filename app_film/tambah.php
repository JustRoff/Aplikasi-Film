<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['username']) ) {
    header("Location: login.php?AndaBelumLogin");
    exit;
}

$judul = $_POST['judul'];
$genre = $_POST['genre'];
$sutradara = $_POST['sutradara'];
$durasi = $_POST['durasi'];
$sinopsis = $_POST['sinopsis'];
$status = 'Upcoming';

$gambar_name = $_FILES['poster']['name'];
$gambar_tmp = $_FILES['poster']['tmp_name'];
$folder_tujuan = "gambar/";

move_uploaded_file($gambar_tmp,$folder_tujuan.$gambar_name);

$sql = "INSERT INTO film(judul,genre,sutradara,durasi,poster,sinopsis,status) values
        ('$judul','$genre','$sutradara','$durasi','$gambar_name','$sinopsis','$status') ";

$query = mysqli_query($koneksi,$sql);

if ($query) {
    header("location:index.php?Tambah=S");
    exit;
} else {
    header("location:index.php?Tambah=G");
    exit;
}
?>