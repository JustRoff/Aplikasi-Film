<?php
session_start();
include "koneksi.php";

// if(!isset($_SESSION['username']) ) {
//     header("Location: login.php?AndaBelumLogin");
//     exit;
// }

$sql1 = "SELECT * from film where status ='Upcoming' ";
$query1 = mysqli_query($koneksi,$sql1);


$sql2 = "SELECT * from film where status ='Now Playing' ";
$query2 = mysqli_query($koneksi,$sql2);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
    <style>
.Form {
    width: 80%;               
    margin: 50px auto;            
    border: 1px solid #ddd;
    border-radius: 12px;
    background: #ffffff;
    padding: 30px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.Form label {
    display: block;              
    margin-bottom: 8px;
    font-weight: bold;
    color: #333;
}

.Form input[type="text"],
.Form input[type="number"],
.Form input[type="password"],
.Form textarea,
.Form input[type="file"] {
    width: 95%;
    padding: 12px 15px;
    border-radius: 8px;
    border: 2px solid #e0e0e0;
    outline: none;
    display: block;           
    margin: 0 auto 20px;      
    font-size: 14px;
    transition: border-color 0.3s ease;
}

.Form input[type="text"]:focus,
.Form input[type="number"]:focus,
.Form input[type="password"]:focus,
.Form textarea:focus,
.Form input[type="file"]:focus {
    border-color: #0062ff;
}

.Form textarea {
    height: 100px;            
    resize: vertical;
    font-family: inherit; 
}

.Form input[type="submit"] {
    width: 95%;
    padding: 15px;
    background-color: #0062ff;      
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    display: block;           
    margin: 20px auto;
    transition: background-color 0.3s ease;
}

.Form input[type="submit"]:hover {
    background-color: #0052d4;
}

h1, h2 {
    text-align: center;
    color: #333;
}

body {
    position: relative;
}

.logout-btn {
    position: fixed;
    top: 20px;
    right: 20px;
    z-index: 1000;
}

.con {
    margin: 40px auto;
    display: flex;
    flex-wrap: wrap;
    gap: 30px;
    justify-content: center;
    max-width: 1200px;
    padding: 0 20px;
}

.card {
    background: white;
    padding: 20px;
    border-radius: 15px;
    box-shadow: 0px 6px 20px rgba(0,0,0,0.1);
    width: 320px;      
    text-align: left;
    display: flex;
    flex-direction: column;
    align-items: center;
    border: 1px solid #f0f0f0;
}

.card img {
    width: 140px;
    height: auto;
    margin-bottom: 15px;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.card-content {
    font-size: 14px;
    margin-bottom: 15px;
    text-align: left;
    width: 100%;
    line-height: 1.5;
}

.card-content p {
    margin-bottom: 8px;
}

.card-action {
    display: flex;
    gap: 12px;
    justify-content: center;
    width: 100%;
    margin-top: auto;
}

button {
    padding: 8px 16px;
    border-radius: 8px;
    border: none;
    cursor: pointer;
    font-weight: 500;
}

button.orange {
    background: #ff9800;
    color: white;
}

button.hapus {
    background: #f44336;
    color: white;
}

button.biru {
    background-color: #0062ff;      
    color: white;
}

.sinopsis {
    text-align: center;
    margin: 15px 0;
    padding: 10px;
    background-color: #f8f9fa;
    border-radius: 8px;
}

.sinopsis p {
    text-align: center;
    font-size: 13px;
    color: #666;
    line-height: 1.4;
}
    </style>
</head>
<body>
    <h1>Film app</h1>

    <div class="Form">
        <form action="tambah.php" method="post" enctype="multipart/form-data">
            <label for="">Judul</label>
            <input type="text" name="judul" id="">
            
            <label for="">Genre</label>
            <input type="text" name="genre" id="">

            <label for="">Sutradara</label>
            <input type="text" name="sutradara" id="">

            <label for="">Durasi</label>
            <input type="number" name="durasi" id="">

            <label for="">Sinopsis</label>
            <textarea name="sinopsis" id=""></textarea>

            <label for="">Poster</label>
            <input type="file" name="poster" id="">
            
            <input type="submit" value="Tambah">
        </form>
    </div>

    <h2>Upcoming</h2>
    <div class="con">
<?php  while($film=mysqli_fetch_assoc($query1)) { ?>
    <div class="card">
        <img src="gambar/<?=$film['poster']?>" alt="<?=$film['judul']?>" class="gambar">
        <div class="card-content">
            <p><b>Judul :</b><?=$film['judul']?></p>
            <p><b>Sutradara :</b><?=$film['sutradara']?></p>
            <p><b>Genre :</b><?=$film['genre']?></p>
            <p><b>Durasi :</b><?=$film['durasi']?> Menit</p>
        <div class="sinopsis">
            <p><?=$film['sinopsis']?></p>
        </div>
        <div class="card-action">
            <a href="edit.php?id_film=<?=$film['id_film']?>"><button class="orange">Start</button></a>
            <a href="hapus.php?id_film=<?=$film['id_film']?>"><button class="hapus">Hapus</button></a>
        </div>
        </div>
    </div>
    <?php } ?>
    </div>

    <h2>Now Playing</h2>
    <div class="con">
<?php  while($film=mysqli_fetch_assoc($query2)) { ?>
    <div class="card">
        <img src="gambar/<?=$film['poster']?>" alt="<?=$film['judul']?>" class="gambar">
        <div class="card-content">
            <p><b>Judul :</b><?=$film['judul']?></p>
            <p><b>Sutradara :</b><?=$film['sutradara']?></p>
            <p><b>Genre :</b><?=$film['genre']?></p>
            <p><b>Durasi :</b><?=$film['durasi']?> Menit</p>
        <div class="sinopsis">
            <p><?=$film['sinopsis']?></p>
        </div>
        <div class="card-action">
            <a href="edit1.php?id_film=<?=$film['id_film']?>"><button class="orange">end</button></a>
            <a href="hapus.php?id_film=<?=$film['id_film']?>"><button class="hapus">Hapus</button></a>
        </div>
        </div>
    </div>
    <?php } ?>
    </div>
    <a href="logout.php"><button class="hapus">LOGOUT</button></a>
</body>
</html>