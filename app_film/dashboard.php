<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['username']) ) {
    header("Location: login.php?AndaBelumLogin");
    exit;
}

$sql = "SELECT * from film";
$query = mysqli_query($koneksi,$sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table border="1">
        <tr>
            <th>ID Film</th>
            <th>Judul</th>
            <th>Genre</th>
            <th>Sutradara</th>
            <th>Durasi</th>
            <th>Poster</th>
            <th>Sinopsis</th>
            <th>status</th>
        </tr>
<?php while ($film = mysqli_fetch_assoc($query)) { ?>
    <tr>
        <td><?=$film['id_film']?></td>
        <td><?=$film['judul']?></td>
        <td><?=$film['genre']?></td>
        <td><?=$film['sutradara']?></td>
        <td><?=$film['durasi']?></td>
        <td><?=$film['poster']?></td>
        <td><?=$film['sinopsis']?></td>
        <td><?=$film['status']?></td>
    </tr>
<?php } ?>
    </table>
</body>
</html>