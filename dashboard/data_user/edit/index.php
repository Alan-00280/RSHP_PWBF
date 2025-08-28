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
    <link rel="stylesheet" href="./style-edit-1.css">
    <link rel="shortcut icon" href="https://upload.wikimedia.org/wikipedia/commons/6/65/Logo-Branding-UNAIR-biru.png" type="image/png">
</head>
<body>
    <?php include('../../nav/nav.php');?>
    
    <section class="main">
    <a href="../" class="btn-submit">Kembali</a>

    <?php 
        include "../../get_all_user.php";
        foreach ($users_row as $key => $value) {
            if ($value['iduser'] == $_GET['id']) {
                $username = $value['nama'];
                $email = $value['email'];   
            }
        }

        $id_role = $dbconn->query("SELECT idrole FROM role_user WHERE iduser = '".$value['iduser']."'");
        $id_role_row = $id_role->fetch_assoc();
    ?>

    <form action="./edit.php" method="get">
        <h2>Edit Data User</h2>
        
        <label for="username">Username</label>
        <?php 
        echo '<input type="text" id="username" name="username" value="'.$username.'" required>';
        ?>

        <label for="email">Email</label>
        <?php 
        echo '<input type="text" id="username" name="email" value="'.$email.'" required>';
        ?>

        <?php
            echo '<input type="text" name="id" value="'.$_GET['id'].'" style="display: none;">';
        ?>

        <div>
            <button type="submit" class="btn-submit">Simpan Perubahan</button>
            <?php 
                echo '<a href="./delete.php?id='.$_GET['id'].'" class="btn-delete">Hapus User</a>';
            ?>
        </div>
        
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