<?php 
    session_start();
    include_once('../../../connection.php');    
    if (!isset($_SESSION['user_data'])) {
        header('Location: ../../../login/');
    }
?>

<?php 
    session_start();
    $all_char = "ABCDEFGHIJKLMNOPQRSTUVWXYZ#$%&*0123456789<=>?abcdefghijklmnopqrstuvwxyz@ABCDEFGHIJKLMNOPQRSTUVWXYZ^_abcdefghijklmnopqrstuvwxyz~";

    $random_pass = substr(str_shuffle($all_char), 0, 8);

    $_SESSION['random_pass'] = $random_pass;
    header('Location: ./?id='.$_GET['id']);
?>