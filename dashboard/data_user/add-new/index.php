<?php 
    session_start();
    include_once('../../../connection.php');
    if (!isset($_SESSION['user_data'])) {
        header('Location: ../../login/');
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - RSHP UNAIR</title>
    <link rel="stylesheet" href="./style-add-new.css">
    <link rel="shortcut icon" href="https://upload.wikimedia.org/wikipedia/commons/6/65/Logo-Branding-UNAIR-biru.png" type="image/png">
</head>
<body>
    <?php include('../../nav/nav.php');?>
    
    <section class="main">
        <a href="../" class="btn-submit">Kembali</a>

        <form action="./add-process.php" method="post">
            <h2>Create a New User</h2>
            
            <label for="username">Username</label>
            <input type="text" id="username" name="username" placeholder="Type username"  required>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="Type email" required>

            <div class="select-wrap">
                <label for="role">Role</label>
                <select name="role" id="role">
                    <option value="1">Administrator</option>
                    <option value="2">Dokter</option>
                    <option value="3">Perawat</option>
                    <option value="4">Resepsionis</option>
                </select>
            </div>

            <button type="submit" class="btn-submit">Simpan</button>
            
            <?php 
                if(isset($_SESSION['response']) && $_SESSION['response']['success']){
                    echo "<p style='color: green; background-color:lime'>".$_SESSION['response']['msg']."</p>";
                    unset($_SESSION['response']);
                } else if (isset($_SESSION['response']) && !$_SESSION['response']['success']){
                    echo "<p style='color: red; background-color:yellow'>".$_SESSION['response']['msg']."</p>";
                    unset($_SESSION['response']);
                }
            ?>
        </form>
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