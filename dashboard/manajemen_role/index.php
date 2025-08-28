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
    <link rel="stylesheet" href="./style-1.css">
    <link rel="shortcut icon" href="https://upload.wikimedia.org/wikipedia/commons/6/65/Logo-Branding-UNAIR-biru.png" type="image/png">
</head>
<body>
    <?php include('../nav/nav.php');?>

    <section class="main">
        <?php 
            $query = "SELECT u.iduser, u.nama, r.nama_role, ru.status 
          FROM user AS u 
          LEFT JOIN role_user AS ru ON u.iduser = ru.iduser
          LEFT JOIN role AS r ON ru.idrole = r.idrole
          ORDER BY u.iduser";

            $result = $dbconn->query($query);
            if ($result->num_rows > 0){
                $result_array = $result->fetch_all(MYSQLI_ASSOC);

                // print_r($result_array);
                // die();
                
                // data = [
                //     [
                //         "iduser" => 6,
                //         "nama" => "admin123",
                //         "nama_role" => "Perawat",
                //         "status" => 0
                //     ],
                //     [
                //         "iduser" => 6,
                //         "nama" => "admin123",
                //         "nama_role" => "Administrator",
                //         "status" => 1
                //     ],
                //     [
                //         "iduser" => 12,
                //         "nama" => "judul ini",
                //         "nama_role" => "Perawat",
                //         "status" => 1
                //     ]
                // ];

                
                $grouped = [];
                foreach ($result_array as $key) {
                    if (!isset($grouped[$key['iduser']])) {
                        $grouped[$key['iduser']] = array(
                            'id' => $key['iduser'],
                            'nama' => $key['nama'],
                            'roles' => []
                        );
                    }
                    $grouped[$key['iduser']]['roles'][] = $key['nama_role'] . (($key['status'] == 1) ? " (Aktif)" : " "); 
                }

            //Hasil after modification the frsiweqcs array:
            // Array (
            //     [6] => Array
            //         (
            //             [iduser] => 6
            //             [nama] => admin123
            //             [roles] => Array
            //                 (
            //                     [0] => Perawat(Tidak Aktif)
            //                     [1] => Administrator(Aktif)
            //                 )
            //         )

            //     [12] => Array
            //         (
            //             [iduser] => 12
            //             [nama] => judul ini
            //             [roles] => Array
            //                 (
            //                     [0] => Perawat(Aktif)
            //                 )
            //         )
            // )
                
            
            } 
        ?>
        
        <table>
            <tr>
                <th>ID User</th>
                <th>Nama</th>
                <th>Role</th>
                <th>Aksi</th>
            </tr>
            <?php 
                foreach ($grouped as $user) {
                  echo "<tr>";
                    echo "<td>". $user['id'] ."</td>";
                    echo "<td>". $user['nama'] ."</td>";
                    echo "<td>";
                        foreach ($user['roles'] as $role) {
                           echo $role . "<br>";
                        }
                    echo "</td>";
                    echo "<td> <a href='./edit_role?id=".$user['id']."' class='function-card'>Edit Role</a>"; 
                  echo "</tr>";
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