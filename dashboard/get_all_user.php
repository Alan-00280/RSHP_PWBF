<?php 
    $query = "SELECT * FROM user";
    $result = $dbconn->query($query);
    if ($result->num_rows > 0) {
        $users_row = $result->fetch_all(MYSQLI_ASSOC);

        $find_users = array(
            'success'=>true,
            'msg'=>"Found user"
        );
    } else {
        $find_users = array(
            'success'=>false,
            'msg'=>"Can't find any user"
        );
    }
?>