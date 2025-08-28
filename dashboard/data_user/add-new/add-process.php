<?php 
    session_start();
    include_once '../../../connection.php';

    $new_username = $_POST['username'];
    $new_email = $_POST['email'];
    $new_role = $_POST['role'];

    /* WARNING SQL INJECTION ! ! ! 
    // $query = "SELECT * FROM user WHERE email = $new_email";
    // $sql = $dbconn->query($query);
    // if ($sql->num_rows > 0) {
        //     $_SESSION['response'] = array(
            //         'success' => false,
            //         'msg' => 'Email Sudah Terdaftar!'
            //     );
            //     header('Location: ./');
            //     exit();
            // }
    */
            
    //Check apakah email sudah terdaftar
    $prep_query = $dbconn->prepare("SELECT * FROM user WHERE email = ?");
    $prep_query->bind_param('s', $new_email);
    $prep_query->execute();
    $result = $prep_query->get_result();
    if ($result->num_rows > 0) {
        $_SESSION['response'] = array(
            'success' => false,
            'msg' => 'Email Sudah Terdaftar!'
        );
        header('Location: ./');
        exit();
    }

    $defaultPassword = '123123';
    $defaultPassword = password_hash($defaultPassword, PASSWORD_DEFAULT);
    
    $query = $dbconn->prepare("INSERT INTO user(nama, email, password) VALUES(?, ?, ?)");
    $query->bind_param('sss', $new_username, $new_email, $defaultPassword);

    if ($query->execute()) {
        $selectId_new_user = $dbconn->query("SELECT iduser FROM user WHERE email='$new_email'");
        $id_new_user = $selectId_new_user->fetch_assoc();

        $status = 1;

        $add_role_new_user = $dbconn->prepare("INSERT INTO role_user(iduser, idrole, status) VALUES (?, ?, ?)");
        $add_role_new_user->bind_param('ssi',$id_new_user['iduser'], $new_role, $status);
        if ($add_role_new_user->execute()) {
            $_SESSION['response'] = array(
                'success' => true,
                'msg' => 'Success menambahkan'
            );
            header("Location: ./");
            exit();
        } else {
            $_SESSION['response'] = array(
                'success' => false,
                'msg' => 'Gagal menambahkan!'
            );
            header("Location: ./");
            exit();
        }

    } else {
        $_SESSION['response'] = array(
            'success' => false,
            'msg' => 'Gagal menambahkan! !'
        );
        header("Location: ./");
        exit();
    }

?>