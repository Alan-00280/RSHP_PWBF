<?php 
    session_start();
    include_once('../../connection.php');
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
    <link rel="stylesheet" href="./style-data-user.css">
    <link rel="shortcut icon" href="https://upload.wikimedia.org/wikipedia/commons/6/65/Logo-Branding-UNAIR-biru.png" type="image/png">
</head>
<body>
    <?php include('../nav/nav.php');?>

    <section class="main">
        <?php include "../get_all_user.php"?>

        <a href="./add-new" class="btn-submit">Add new</a>

        <table>
            <tr>
                <th>ID User</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Aksi</th>
            </tr>

                <?php 

                    if($find_users['success']) {
                        foreach ($users_row as $key => $value) {
                            echo  "
                            <tr>
                                <td>". $value['iduser'] ."
                                </td>
                                <td>". $value['nama'] ."</td>
                                <td>". $value['email'] ."</td>
                                <td>
                                    <a href='./edit?id=".$value['iduser']."' class='function-card'>Edit</a>
                                    <a href='./reset_pass?id=".$value['iduser']."' class='function-card'>Reset Password</a>
                                </td> 
                            </tr>"
                            ;
                        }
                    } else {
                        echo $find_users['msg'];
                    }

                ?>

        </table>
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