<?php 
    $servername = "localhost";
    $username = "root";
    $password = "Al060328an###";
    $dbname = "RSHP_DB_PPL";

    $dbconn = new mysqli($servername, $username, $password, $dbname);

    if ($dbconn->connect_error){
        die("CONNECTION ERROR".$dbconn->connect_error);
    } 
?>
