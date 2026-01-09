<?php 
$od = rand(000,999);
$order_id = date("Ymd").$od;
for ($i = 0; $i <= (int)$_SESSION["intLine"]; $i++) {
    $sql = "INSERT INTO tb_order(order_id,pd_id,qty,price) VALUES(
    '$order_id','".$_SESSION["pd_id"][$i]."','".$_SESSION["qty"][$i]."','".$_SESSION["price"][$i]."')";
    $rs = $conn->query($sql);
}

header("location: ?page=finish");
?>