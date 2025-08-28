<?php 
    session_start();
    include_once('../../../connection.php');


    $new_username = $_GET['username'];
    $new_email = $_GET['email'];

    $query = "UPDATE user
    SET nama = '$new_username',
        email = '$new_email'
    WHERE iduser = ".$_GET['id'];
    $sql = $dbconn->query($query);

    if ($sql) {
        if ($_GET['id'] == $_SESSION['user_data']['id']) {
            $_SESSION['user_data']['username'] = $new_username;
            $_SESSION['user_data']['email'] = $new_email;
        }

        $_SESSION['response'] = array(
            'success' => true,
            'msg' => "Perubahan berhasil !"
        );
        header("Location: ./index.php?id=".$_GET['id']);
        exit();
    }
?>