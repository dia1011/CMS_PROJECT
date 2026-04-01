<?php
$server = "localhost";
$username = "root";
$password = "";
$dbname = "cmsdb";

$conn = mysqli_connect($server, $username, $password, $dbname); 

if(!$conn) {
    die("Error Occurs :". mysqli_connect_error());
}

?>