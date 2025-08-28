<?php 
    session_start();
    include_once('../../../connection.php');    
    if (!isset($_SESSION['user_data'])) {
        header('Location: ../../../login/');
    }
?>

<?php 


    if($_SERVER['REQUEST_METHOD']==="POST") {
        $id_user = $_POST['id_user']; 
        $id_role_user = $_POST['id_role_user'];
        // echo "sini1";
        if(isset($_POST['update_role'])) {
            // echo "sini";
            $new_id_role = $_POST['new_role'];
            $new_status = $_POST['new_status'];

            $query = $dbconn->prepare("UPDATE role_user SET status = 0 WHERE iduser = ?");
            $query->bind_param('s', $id_user);
            $query->execute();
            $query="";

            $query = $dbconn->prepare("UPDATE role_user SET idrole = ?, status = ? WHERE idrole_user = ?");
            $query->bind_param('sss', $new_id_role, $new_status, $id_role_user);
            $query->execute();
            $query="";

            $query = $dbconn->prepare("UPDATE role_user SET 
            status = ? 
            WHERE iduser = ? AND idrole = ?");
            $query->bind_param('sss', $new_status, $id_user, $new_id_role);
            // echo $id_role_user;

            if($query->execute()) {
                header("Location: ./index.php?id=".$id_user);
            }

        } elseif (isset($_POST['delete_role'])) {
            $query = $dbconn->prepare("DELETE FROM role_user WHERE idrole_user = ?");
            $query->bind_param('s', $id_role_user);

            if($query->execute()) {
                header("Location: ./index.php?id=".$id_user);
            }

        }
        // echo "sini2";
    }
    // echo "sini3";

?>