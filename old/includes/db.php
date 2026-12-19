<?php
    /*$servername = "91.216.107.184";
    $username = "firom2563620";
    $password = "2ulynwqlgk";
    $dbname = "firom2563620";*/
    $servername = "localhost";
    $username = "root";
    $password = "password";
    $dbname = "firom_db";
    $conn = new mysqli($servername, $username, $password, $dbname);
    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    } else {
        echo "connection susceeded";
    }
?>
