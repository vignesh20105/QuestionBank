<?php

$servername = "localhost";
$username = "vignesh_login_user";
$password = "Vignesh@123";
$db_name = "vignesh_login_db";

$conn = mysqli_connect($servername, $username, $password, $db_name);

    if(!$conn){
        die("Connection failed: " . mysqli_connect_error());
    }
    ?>