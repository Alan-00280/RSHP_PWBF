<?php 
    session_start();
    if (isset($_SESSION['user_data'])) {
        header('Location: ../dashboard');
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
    <?php include "../nav_comp_prof/nav.php"?>

    <section class="main">
        <section class="login">
            <h1>LOGIN</h1>
            <form action="./login_process.php" method="post">
                <div class="form-group">
                <span class="input-text">Username</span>
                <input type="text" name="username" class="text-input">
                </div>
                <div class="form-group">
                <span class="input-text">Password</span>
                <input type="password" name="password" class="text-input">
                </div>

                <input type="submit" value="LOGIN" class="submit">
            </form>
            <?php 
                if(isset($_SESSION['error_msg'])){
                    echo "<p style='color:red;'>" . $_SESSION['error_msg']."</p>";
                    unset($_SESSION['error_msg']);
                } 
            ?>
        </section>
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