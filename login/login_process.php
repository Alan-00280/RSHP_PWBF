<?php 
    include_once("../connection.php");

    $username = $_POST["username"];
    $password = $_POST["password"];

    $query = "SELECT * FROM user WHERE email = '$username'";
    $result = $dbconn->query($query);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            session_start();
            $_SESSION['success_msg'] = 'Success';
            // buat if else sesuai id_role
            $result_query_role = $dbconn->query("SELECT * 
                FROM role_user as ru
                WHERE ru.iduser = ". $row['iduser'] . " AND ru.status = 1"
            );
            
            if ($result_query_role->num_rows > 0){
                $role_row = $result_query_role->fetch_assoc();
                if ($role_row['idrole'] == 1) {
                    $_SESSION['user_data'] = array(
                        "id" => $row['iduser'],
                        "username" => $row['nama'],
                        "email" => $row['email'],
                        "islogged" => true
                    );
                    header('Location: ../dashboard');
                    exit();  
                } else if ($role_row['idrole'] == 2) {
                    echo "Anda adalah dokter";
                } else {
                    session_start();
                    $_SESSION['error_msg'] = 'Role tidak ada';
                    header('Location: ../login');
                    $dbconn->close();
                    exit();
                }
            }
        } else {
            session_start();
            $_SESSION['error_msg'] = 'Password anda salah!';
            header('Location: ../login');
            $dbconn->close();
            exit();
        }
    } else {
            session_start();
            $_SESSION['error_msg'] = 'Email anda tidak terdaftar!';
            header('Location: ../login');
            $dbconn->close();
            exit();
    }
?>