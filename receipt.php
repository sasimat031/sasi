<?php
include 'server.php';

// ตรวจสอบว่าได้รับ order_id จาก URL หรือไม่
if (isset($_GET['order_id'])) {
    $order_id = $_GET['order_id'];

    // ดึงข้อมูลคำสั่งซื้อจากฐานข้อมูล
    $stmt = $conn->prepare("SELECT * FROM orders WHERE order_id = ?");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $order_result = $stmt->get_result();
    $order = $order_result->fetch_assoc();

    // ตรวจสอบว่าไม่พบคำสั่งซื้อนั้น
    if (!$order) {
        echo "<script>alert('ไม่พบคำสั่งซื้อ'); window.location='index2.php';</script>";
        exit();
    }

    // ดึงข้อมูลรายการสินค้าที่ซื้อ
    $stmt = $conn->prepare("SELECT * FROM order_items WHERE order_id = ?");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $order_items_result = $stmt->get_result();
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ใบเสร็จคำสั่งซื้อ #<?= htmlspecialchars($order_id) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color:rgb(132, 132, 185);
        }
        .receipt-container {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.89);
        }
        h2 {
            color:rgb(93, 56, 111);
        }
        .table th, .table td {
            text-align: center;
        }
        .table th {
            background-color:rgb(240, 218, 248);
            color:  black;
        }
        .table td {
            background-color:rgba(250, 242, 242, 0.56);
        }
        .btn {
            background-color:rgb(210, 139, 246);
            color: white;
            font-size: 16px; 
        }
        .btn:hover {
            background-color:rgb(217, 0, 255);
        }
        .back-btn {
            text-decoration: none;
            margin-top: 20px;
            display: block;
            text-align: center;
        }
         /* Hide buttons when printing */
         @media print {
            .btn-print, .btn-secondary {
                display: none;
            }
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="receipt-container">
        <h2 class="text-center">ใบเสร็จคำสั่งซื้อ #<?= htmlspecialchars($order_id) ?></h2>
        <hr>
        <p><strong>ชื่อผู้สั่งซื้อ:</strong> <?= htmlspecialchars($order['customer_name']) ?></p>
        <p><strong>ที่อยู่จัดส่ง:</strong> <?= nl2br(htmlspecialchars($order['address'])) ?></p>
        <p><strong>ยอดรวม:</strong> <?= number_format($order['total_price'], 2) ?> บาท</p>

        <h3 class="mt-4">📦 รายการสินค้า 📦</h3>
        <table class="table table-bordered mt-3">
            <thead>
                <tr>
                    <th>สินค้า</th>
                    <th>จำนวน</th>
                    <th>ราคา/หน่วย</th>
                    <th>รวม</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($item = $order_items_result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($item['product_name']) ?></td>
                        <td><?= $item['quantity'] ?></td>
                        <td><?= number_format($item['price'], 2) ?></td>
                        <td><?= number_format($item['quantity'] * $item['price'], 2) ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <div class="text-center mt-4">
            <br><button class="btn btn-secondary btn-print" onclick="window.print()"> 🗳 พิมพ์ใบเสร็จ</button></br>
            <br><a href="index2.php" class="btn btn-secondary"> กลับหน้า 🛍 </a></br>
        </div>
    </div>
</div>

</body>
</html>
