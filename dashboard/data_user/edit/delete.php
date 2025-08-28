<?php 

    //check apakah sesi sekarang sama dengan user yang mau di delete
    session_start();
    include_once "../../../connection.php";
    $id_session = $_SESSION['user_data']['id'];
    $id_get = $_GET['id'];

    function deleteUser($id, $dbconn) : void {
        $query = "DELETE FROM user WHERE iduser = '$id'";
        $sql = $dbconn->query($query);
        if ($sql) {
            // $_SESSION['response'] = array(
            //     'success' => true,
            //     'msg' => 'berhasil dihapus'
            // );
            // exit();
        }
    }

    // YA => logout + kembali ke dashboard + query delete
    if ($id_get == $id_session) {
        //querydelete
        deleteUser($id_get, $dbconn);

        //logout
        include "../../../login/logout.php";
    } 
    // TIDAK => querydelete + Kembali ke page edit users
    else {
        //querydelete
        deleteUser($id_get, $dbconn);

        //kembali ke page edit
        header("Location: ../");
    }

?>