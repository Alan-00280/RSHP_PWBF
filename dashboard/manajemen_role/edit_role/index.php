<?php 
    session_start();
    include_once('../../../connection.php');    
    if (!isset($_SESSION['user_data'])) {
        header('Location: ../../../login/');
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - RSHP UNAIR</title>
    <link rel="stylesheet" href="./style-2.css">
    <link rel="shortcut icon" href="https://upload.wikimedia.org/wikipedia/commons/6/65/Logo-Branding-UNAIR-biru.png" type="image/png">
</head>
<body>
    <?php include('../../nav/nav.php');?>

    <section class="main">
        <a href="../" class="btn-back">Kembali</a>

        <?php 
            $query = "SELECT r.nama_role, ru.status, ru.idrole_user 
          FROM user AS u 
          LEFT JOIN role_user AS ru ON u.iduser = ru.iduser
          LEFT JOIN role AS r ON ru.idrole = r.idrole
          WHERE u.iduser = ".$_GET['id']." ORDER BY u.iduser";

            $result = $dbconn->query($query);
            $results = $result->fetch_all(MYSQLI_ASSOC);
            // print_r($results);

            $num_role = 1;
            foreach ($results as $role) {
                // echo $role;
                echo '
                    <form action="./prosess_edit_role.php" method="POST">
                        <h3>Role '.$num_role++.'</h3>

                        <div class="select-wrap">
                            <label for="new_role">Pilih Role: </label>
                            <select name="new_role" id="new_role">
                                <option value="1" '.(("Administrator"==$role['nama_role'])?"selected":"").'>Administrator</option>
                                <option value="2" '.(("Dokter"==$role['nama_role'])?"selected":"").'>Dokter</option>
                                <option value="3" '.(("Perawat"==$role['nama_role'])?"selected":"").'>Perawat</option>
                                <option value="4" '.(("Resepsionis"==$role['nama_role'])?"selected":"").'>Resepsionis</option>
                            </select>

                            <select name="new_status" id="new_status">
                                <option value="0" '.(("0"==$role['status'])?"selected":"").'>Tidak Aktif</option>
                                <option value="1" '.(("1"==$role['status'])?"selected":"").'>Aktif</option>
                            </select>
                        </div>

                        <input type="hidden" name="id_role_user" value="'.$role['idrole_user'].'">

                        <input type="hidden" name="id_user" value="'.$_GET['id'].'">

                        <input type="submit" name="update_role" value="Update role">
                        <input type="submit" name="delete_role" value="Hapus Role">
                    </form>
                ';
            }

            echo '
            
        <form action="./tambah_role.php" method="POST">
            <input type="text" name="id" value="'.$_GET['id'].'" style="display: none;">
            <input type="submit" value="Tambah Role" class="btn-tambah-role">
        </form>';

        if(isset($_SESSION['query']) && $_SESSION['query']['success']){
            // echo "berhasil!";
            unset($_SESSION['query']);
            // sleep(3);
            // header("Location: ./index.php?id=".$_GET['id']);
        } elseif (isset($_SESSION['query']) && !$_SESSION['query']['success']) {
            // echo "gagal";
            unset($_SESSION['query']);
            // sleep(3);
            // header("Location: ./index.php?id=".$_GET['id']);
        }
            
        ?>

    </section>
<!-- 
                    <form action="" method="POST">
                        <h3>Role 1</h3>

                        <div class="select-wrap">
                            <label for="role">Role</label>
                            <select name="role" id="role">
                                <option value="1">Administrator</option>
                                <option value="2">Dokter</option>
                                <option value="3">Perawat</option>
                                <option value="4">Resepsionis</option>
                            </select>

                            <label for="keaktifan"></label>
                            <select name="keaktifan" id="keaktifan">
                                <option value="0">Tidak Aktif</option>
                                <option value="1">Aktif</option>
                            </select>
                        </div>

                        <input type="submit" value="Simpan role">
                    </form> -->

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