<?php 
    session_start();
    error_reporting(0);
?>
<?php
include 'server.php';

if (isset($_GET['add']) && isset($_GET['id'])) {
    $productId = $_GET['id'];
    $sql = "SELECT id, teaname, tea_img, price, major FROM tb_teacher WHERE id = $productId";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $product = $result->fetch_assoc();
        if (!isset($_SESSION['cart'][$productId])) {
            $_SESSION['cart'][$productId] = [
                'id' => $product['id'],
                'name' => $product['teaname'],
                'img' => $product['tea_img'],
                'major' => $product['major'],
                'price' => $product['price'],
                'quantity' => 1
            ];
        } else {
            $_SESSION['cart'][$productId]['quantity'] += 1;
        }
    }
    header("Location: index2.php");
    exit(); 
}

if (isset($_GET['clear_cart'])) {
    unset($_SESSION['cart']); 
    header("Location: index2.php");
    exit(); 
}

$totalQuantity = 0;
$totalPrice = 0;

if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $totalQuantity += $item['quantity'];
        $totalPrice += $item['quantity'] * $item['price'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title> 🌟 mashopkankab pi pi 🌟 </title>
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" />
    <link href="css/styles.css" rel="stylesheet" />

</head>

<body>
    <?php include 'nav2.php'; ?>

    <!-- Header --> 
    <header class="bg- py-5">
        <div class="container px-4 px-lg-5 my-5">
            <div class="text-center text-back">
            <h1 class="display-4 fw-bolder">🫧 Sanrio io ao 🫧</h1>
                <p class="lead fw-normal text-back-50 mb-0">🌼 kway kong tam jai poom 🌼</p>
            </div>
        </div>
    </header>

    <!-- Products -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <?php
                $sql1 = "SELECT * FROM tb_teacher";
                $rs1 = $conn->query($sql1);
                while ($rw = $rs1->fetch_array(MYSQLI_ASSOC)) {
                ?>
                    <div class="col-lg-4 mb-5">
                        <div class="card shadow-sm">
                            <img class="card-img-top" src="pictures/<?php echo $rw['tea_img']; ?>" alt="<?php echo $rw['teaname']; ?>" style="width: 100%; height: 200px; object-fit: cover;">
                            <div class="card-body text-center">
                                <h5 class="card-title"><?php echo $rw['teaname']; ?></h5>
                                <!--<p class="card-text">ราคา: <?php echo $rw['price']; ?> ฿</p>-->
                                <!--<p class="card-text">ประเภท: <?php echo $rw['major']; ?></p>-->
                                <b><p class="card-text text-danger">ราคา:</b>
                                    <b><?php
                                    echo isset($rw['price']) && is_numeric($rw['price'])
                                        ? number_format((float)$rw['price'], 2)
                                        : '0.00';
                                    ?> บาท
                                </p></b>

                                <a href="?add&id=<?php echo $rw['id']; ?>" class="btn btn-light">🧺 เพิ่มใส่ตะกร้า</a>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </section>

    <!-- Cart Section -->
     <?php include 'cart.php'; ?>

     <?php
            session_start();

                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    if (isset($_POST['item_key']) && isset($_POST['action'])) {
                        $item_key = $_POST['item_key'];
                        $action = $_POST['action'];

                        if ($action == "remove") {
                            // ตรวจสอบว่ามีสินค้าในตะกร้าไหม
                            if (isset($_SESSION['cart'][$item_key])) {
                                unset($_SESSION['cart'][$item_key]); // ลบสินค้าออกจากตะกร้า
                            }
                        } elseif ($action == "increase") {
                            $_SESSION['cart'][$item_key]['quantity'] += 1;
                        } elseif ($action == "decrease") {
                            if ($_SESSION['cart'][$item_key]['quantity'] > 1) {
                                $_SESSION['cart'][$item_key]['quantity'] -= 1;
                            } else {
                                unset($_SESSION['cart'][$item_key]); // ถ้าจำนวนเหลือ 0 ให้ลบออก
                            }
                        }
                    }
                }

                // หลังจากอัปเดตตะกร้าเสร็จให้กลับไปที่หน้าหลัก
                header("Location: index2.php");
                exit();
        ?>

        
    <!-- Footer -->
    <?php include 'footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/scripts.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

</body>

</html>
