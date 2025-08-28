<?php 
    session_start();
    include_once('../../../connection.php');    
    if (!isset($_SESSION['user_data'])) {
        header('Location: ../../../login/');
    }
?>

<?php
    $id = $_POST['id'];
    $check_pass_que = $dbconn->prepare("SELECT u.password FROM user u WHERE iduser = ?");
    $check_pass_que->bind_param('s', $id);
    $check_pass_que->execute();
    $check_pass_que = $check_pass_que->get_result();
    $check_pass = $check_pass_que->fetch_assoc();
    $hashed_pass = $check_pass['password'];

    $old_pass = $_POST['old-password'];
    if (password_verify($old_pass, $hashed_pass)){
        // $_SESSION['resp-msg'] = array(
        //     'success' => true,
        //     'msg' => 'pass benar',
        //     'err_code' => "0"
        // );
        // header('Location: ./?id='.$id);

        
        $new_pass = $_POST['new-password'];
        $rt_new_pass = $_POST['new-password-retype'];
        if ($new_pass !== $rt_new_pass) {        
            $_SESSION['resp-msg'] = array(
                'success' => false,
                'msg' => 'Password baru tidak cocok!',
                'err_code' => "2"
            );
            header('Location: ./?id='.$id);
            exit();
        } else {
            $new_pass = password_hash($new_pass, PASSWORD_DEFAULT);
            $set_pass_que = $dbconn->prepare("UPDATE user SET password = ? WHERE iduser = ?");
            $set_pass_que->bind_param('ss', $new_pass, $id);
            if($set_pass_que->execute()) {
                $_SESSION['resp-msg'] = array(
                    'success' => false,
                    'msg' => 'Success!',
                    'err_code' => "3"
                );
                header('Location: ./?id='.$id);
                exit();
            }
        }

    } else {
        $_SESSION['resp-msg'] = array(
            'success' => false,
            'msg' => 'Password lama salah!',
            'err_code' => "1"
        );
        header('Location: ./?id='.$id);
        exit();
    }
?>