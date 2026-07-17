<?php
$host   = "localhost";
$dbuser = "root";      
$dbpass = "newpassword";         
$dbname = "cafeteria_db";
$conn = mysqli_connect($host, $dbuser, $dbpass, $dbname);
if (!$conn) {
    die("<div class='alert alert-error'>Database connection failed: "
        . mysqli_connect_error() . "</div>");
}
?>
