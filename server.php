<?php
$host =  "localhost";
$user_con = "root";  
$pass_con = "";  
$db = "td";
    $conn = new mysqli($host, $user_con, $pass_con,$db);
    if(!$conn){
        die("Connection failed" . mysqli_connect_error());
    }
?>
<?php

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}
?>