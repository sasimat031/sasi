<?php
session_start();
include 'server.php';

// ตรวจสอบว่าได้ order_id จาก URL หรือไม่
if (isset($_GET['order_id'])) {
    $order_id = $_GET['order_id'];

    // ดึงข้อมูลคำสั่งซื้อ
    $stmt = $conn->prepare("SELECT * FROM orders WHERE order_id = ?");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $order_result = $stmt->get_result();
    $order = $order_result->fetch_assoc();

    // ถ้าไม่พบคำสั่งซื้อนั้น
    if (!$order) {
        echo "<script>alert('รายการ'); window.location='order_history.php';</script>";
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
    <title>รายละเอียดคำสั่งซื้อ #<?= htmlspecialchars($order_id) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* ซ่อนปุ่มพิมพ์เมื่อพิมพ์ออกมาจากหน้าเว็บ */
        @media print {
            .btn-print {
                display: none;
            }
        }
    </style>
</head>
<body class="bg-light">
<?php include 'nav2.php'; ?>
<div class="container mt-5">
    <div class="card shadow-lg p-4">
        <h2 class="text-center text-primary">📜 รายละเอียดคำสั่งซื้อ #<?= htmlspecialchars($order_id) ?></h2>
        <hr>

        <!-- ข้อมูลคำสั่งซื้อ -->
        <p><strong>ชื่อผู้สั่งซื้อ:</strong> <?= htmlspecialchars($order['customer_name']) ?></p>
        <p><strong>ที่อยู่จัดส่ง:</strong> <?= nl2br(htmlspecialchars($order['address'])) ?></p>
        <p><strong>วันที่สั่งซื้อ:</strong> <?= date('d/m/Y H:i', strtotime($order['order_date'])) ?></p>
        <p><strong>ยอดรวม:</strong> <?= number_format($order['total_price'], 2) ?> บาท</p>
        <p><strong>สถานะการชำระเงิน:</strong> <?= $order['payment_method'] == 'โอนเงิน' ? 'ยังไม่ชำระ' : 'ชำระแล้ว' ?></p>

        <h3 class="mt-4">รายการสินค้าที่สั่งซื้อ</h3>
        <table class="table table-bordered table-striped mt-3">
            <thead class="table-dark">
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

        <!-- ปุ่มพิมพ์ใบสั่งซื้อ -->
        <div class="text-center mt-3">
            <button class="btn btn-primary btn-print" onclick="window.print()">พิมพ์ใบสั่งซื้อ</button>
            <a href="order history.php" class="btn btn-secondary">🔙 กลับไปที่ประวัติการสั่งซื้อ</a>
        </div>
    </div>
</div>

</body>
</html>
