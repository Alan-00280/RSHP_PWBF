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
        <a href="./data_user" class="function-card">Data User</a>
        <a href="./manajemen_role" class="function-card">Manajemen Role</a>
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
</html>z