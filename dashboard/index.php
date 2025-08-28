<?php 
    session_start();
    include_once('../connection.php');    
    if (!isset($_SESSION['user_data'])) {
        header('Location: ../login/');
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - RSHP UNAIR</title>
    <link rel="stylesheet" href="./style.css">
    <link rel="shortcut icon" href="https://upload.wikimedia.org/wikipedia/commons/6/65/Logo-Branding-UNAIR-biru.png" type="image/png">
</head>
<body>
    <?php include('./nav/nav.php');?>

    <section class="main">
        <?php
            $id_user = $_SESSION['user_data']['id'];
            $result = $dbconn->query(
                "SELECT r.nama_role, u.nama 
                FROM user as u 
                JOIN role_user as ru
                ON u.iduser = ru.iduser
                JOIN role as r
                ON ru.idrole = r.idrole
                WHERE u.iduser =".$id_user
            );
            if ($result->num_rows > 0){
                $row = $result->fetch_assoc();
                echo "<h3 style='margin-block:8px'>Hai ". $row['nama'] . "</h3>";
                echo "<h4 style='margin:0px; font-weight: normal;'>Anda login sebagai, ". $row['nama_role'] . "</h4>";
                $dbconn->close();
            } else {
                echo "Query salah";
                $dbconn->close();
            }
        ?>
    </section>

    <footer>
        <div class="copyright">Copyright 2024 Universitas Airlangga. All Rights Reserved </div>
        <div class="information">
            <span class="title">RUMAH SAKIT HEWAN PENDIDIKAN</span>
            <span class="building">GEDUNG RS HEWAN PENDIDIKAN</span>
            <span class="email">rshp@fkh.unair.ac.id</span>
            <span class="phone">Telp: 032 342312412</span>
            <span class="address">Kampus C Universitas Airlangga Surabaya 60115, Jawa Timur</span>
        </div>
    </footer>
</body>
</html>