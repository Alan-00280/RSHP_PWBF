<?php 
    session_start();
    include_once('../../../connection.php');    
    if (!isset($_SESSION['user_data'])) {
        header('Location: ../../../login/');
    }
?>

<?php 

    $id = $_POST['id'];

    $query = $dbconn->prepare("INSERT INTO role_user(iduser, idrole, status) VALUES (?, ?, ?)");
    $idrole="2";
    $status="0";

    $query->bind_param('sss', $id, $idrole, $status);

    if($query->execute()) {
        $_SESSION['query'] = array (
            'success'=>true
        );
        header("Location: ./index.php?id=".$id);
    } else {
        $_SESSION['query'] = array (
            'success'=>false
        );
        header("Location: ./index.php?id=".$id);
    }

?>