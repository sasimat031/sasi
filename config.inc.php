<?php
    $host="localhost";
    $user_con ="root";
    $pass_con= "";
    $db ="td";

    //ตอนที่ 1 ใช้สำหรับกรณีที่ไม่มีการใช้ session_start();
    // $conn = mysqli_connect($host, $user_con, $pass_con, $db);
    // mysqli_set_charset($conn,"utf8"); แบบที่1

    //แบบที่2
    $conn = new mysqli($host, $user_con, $pass_con, $db);
    mysqli_set_charset($conn, "wth8");
    
?>