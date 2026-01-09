<?php
session_start();
include 'server.php';

// ดึงข้อมูลคำสั่งซื้อทั้งหมด
$stmt = $conn->prepare("SELECT * FROM orders ORDER BY order_date DESC");
$stmt->execute();
$result = $stmt->get_result();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ประวัติการสั่งซื้อ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<?php include 'nav2.php'; ?>
<div class="container mt-5">
    <div class="card shadow-lg p-4">
        <h2 class="text-center text-primary">📜 ประวัติการสั่งซื้อ</h2>
        
        <?php if ($result->num_rows > 0): ?>
            <table class="table table-bordered table-striped mt-3">
                <thead class="table-dark">
                    <tr>
                        <th>รหัสคำสั่งซื้อ</th>
                        <th>วันที่สั่งซื้อ</th>
                        <th>ยอดรวม (บาท)</th>
                        <th>สถานะ</th>
                        <th>ดูรายละเอียด</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($order = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $order['order_id']; ?></td>
                            <td><?php echo date('d/m/Y H:i', strtotime($order['order_date'])); ?></td>
                            <td><?php echo number_format($order['total_price'], 2); ?></td>
                            <td><?php echo $order['payment_method'] == 'โอนเงิน' ? 'ยังไม่ชำระ' : 'ชำระแล้ว'; ?></td>
                            <td>
                                <a href="order_details.php?order_id=<?php echo $order['order_id']; ?>" class="btn btn-info">ดูรายละเอียด</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="text-center text-muted">ไม่มีประวัติการสั่งซื้อ</p>
        <?php endif; ?>

        <div class="text-center mt-3">
            <a href="index2.php" class="btn btn-secondary">🔙 กลับไปที่หน้าสินค้า</a>
        </div>
    </div>
</div>
</body>
</html>
