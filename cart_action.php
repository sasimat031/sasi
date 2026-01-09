<?php 
session_start();
include 'includes/server.php';

if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $id = $_GET['id'];

    switch ($action) {
        case 'add':
            $sql = "SELECT id, teaname, tea_img, price, major FROM tb_teacher WHERE id = $id";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                $product = $result->fetch_assoc();
                if (!isset($_SESSION['cart'][$id])) {
                    $_SESSION['cart'][$id] = [
                        'id' => $product['id'],
                        'name' => $product['teaname'],
                        'img' => $product['tea_img'],
                        'major' => $product['major'],
                        'price' => $product['price'],
                        'quantity' => 1
                    ];
                } else {
                    $_SESSION['cart'][$id]['quantity'] += 1;
                }
            }
            break;

        case 'increase':
            $_SESSION['cart'][$id]['quantity']++;
            break;

        case 'decrease':
            $_SESSION['cart'][$id]['quantity']--;
            if ($_SESSION['cart'][$id]['quantity'] < 1) {
                unset($_SESSION['cart'][$id]);
            }
            break;

        case 'remove':
            unset($_SESSION['cart'][$id]);
            break;

        case 'clear':
            unset($_SESSION['cart']);
            break;
    }
}

header("Location: cart.php");
exit();
