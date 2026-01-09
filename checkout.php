<?php
session_start();
include 'server.php';

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo "<script>alert('ไม่มีสินค้าในตะกร้า!'); window.location='index2.php';</script>";
    exit();
}

$customer_id = $_SESSION['user_id'] ?? null;
$customer_name = "";
$customer_phone = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!empty($_POST['address']) && !empty($_POST['payment_method'])) {
        $address = $_POST['address'];
        $payment_method = $_POST['payment_method'];
        $slip_filename = null; // ค่าเริ่มต้นของไฟล์สลิป

        if (!$customer_id) {
            if (!empty($_POST['name']) && !empty($_POST['phone'])) {
                $customer_name = $_POST['name'];
                $customer_phone = $_POST['phone'];
            } else {
                echo "<script>alert('กรุณากรอกชื่อและเบอร์โทร'); window.location='checkout.php';</script>";
                exit();
            }
        }

        // ถ้าผู้ใช้เลือก "โอนเงิน" และมีการอัปโหลดไฟล์
        if ($payment_method === "โอนเงิน" && isset($_FILES['payment_slip'])) {
            $target_dir = "uploads/slips/";
            if (!file_exists($target_dir)) {
                mkdir($target_dir, 0777, true); // สร้างโฟลเดอร์ถ้ายังไม่มี
            }

            $slip_filename = basename($_FILES["payment_slip"]["name"]);
            $target_file = $target_dir . time() . "_" . $slip_filename;
            $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

            // ตรวจสอบว่าเป็นไฟล์รูปภาพจริงหรือไม่
            $check = getimagesize($_FILES["payment_slip"]["tmp_name"]);
            if ($check === false) {
                echo "<script>alert('ไฟล์ที่อัปโหลดไม่ใช่รูปภาพ!'); window.location='checkout.php';</script>";
                exit();
            }

            // อนุญาตเฉพาะไฟล์ .jpg, .png, .jpeg เท่านั้น
            if (!in_array($imageFileType, ["jpg", "png", "jpeg"])) {
                echo "<script>alert('อนุญาตเฉพาะไฟล์ JPG, PNG, JPEG เท่านั้น!'); window.location='checkout.php';</script>";
                exit();
            }

            // อัปโหลดไฟล์ไปยังเซิร์ฟเวอร์
            if (!move_uploaded_file($_FILES["payment_slip"]["tmp_name"], $target_file)) {
                echo "<script>alert('เกิดข้อผิดพลาดในการอัปโหลดไฟล์'); window.location='checkout.php';</script>";
                exit();
            }
        }

        $total_price = array_reduce($_SESSION['cart'], function ($sum, $item) {
            return $sum + ($item['quantity'] * $item['price']);
        }, 0);

        // บันทึกข้อมูลลงฐานข้อมูล
        $stmt = $conn->prepare("INSERT INTO orders (customer_id, customer_name, customer_phone, total_price, address, payment_method, payment_slip, order_date) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
        if ($stmt === false) {
            die('MySQL prepare failed: ' . $conn->error);
        }
        $stmt->bind_param("issdsss", $customer_id, $customer_name, $customer_phone, $total_price, $address, $payment_method, $target_file);
        $stmt->execute();
        $order_id = $stmt->insert_id;  // ใช้ค่า $order_id ที่ได้
        $stmt->close();

        foreach ($_SESSION['cart'] as $item) {
            $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_name, quantity, price) VALUES (?, ?, ?, ?)");
            if ($stmt === false) {
                die('MySQL prepare failed: ' . $conn->error);
            }
            $stmt->bind_param("isid", $order_id, $item['name'], $item['quantity'], $item['price']);
            $stmt->execute();
            $stmt->close();
        }

        unset($_SESSION['cart']); // ล้างตะกร้าหลังจากการสั่งซื้อเสร็จ

        // เปลี่ยนไปหน้า receipt.php และส่งค่า order_id ไป
        echo "<script>
                alert('คำสั่งซื้อถูกบันทึกเรียบร้อย!');
                window.location = 'order history.php?order_id=" . $order_id . "';
              </script>";
        exit();
    } else {
        echo "<script>alert('กรุณากรอกข้อมูลให้ครบ'); window.location='checkout.php';</script>";
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เช็คเอาท์สินค้า</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow-lg p-4">
        <h2 class="text-center text-primary">🛒 ตรวจสอบรายการสั่งซื้อ</h2>

        <table class="table table-bordered table-striped mt-3">
            <thead class="table-dark">
                <tr>
                    <th>สินค้า</th>
                    <th>จำนวน</th>
                    <th>ราคา (บาท)</th>
                    <th>รวม</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $total = 0;
                foreach ($_SESSION['cart'] as $item) {
                    $subtotal = $item['quantity'] * $item['price'];
                    $total += $subtotal;
                    echo "<tr>
                            <td>{$item['name']}</td>
                            <td>{$item['quantity']}</td>
                            <td>" . number_format($item['price'], 2) . "</td>
                            <td>" . number_format($subtotal, 2) . "</td>
                          </tr>";
                }
                ?>
                <tr class="table-warning">
                    <td colspan="3" class="text-end"><b>ยอดรวมทั้งหมด:</b></td>
                    <td><b><?php echo number_format($total, 2); ?> บาท</b></td>
                </tr>
            </tbody>
        </table>

        <h3 class="mt-4">📦 กรอกข้อมูลการจัดส่ง</h3>
        <form method="post" action="checkout.php" enctype="multipart/form-data">
            <?php if (!$customer_id) { ?>
                <div class="mb-3">
                    <label class="form-label">ชื่อผู้สั่งซื้อ:🤶🏻</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">เบอร์โทร:📱</label>
                    <input type="text" name="phone" class="form-control" required>
                </div>
            <?php } ?>
        
            <div class="mb-3">
                <label class="form-label">ที่อยู่จัดส่ง:🏡</label>
                <textarea name="address" class="form-control" rows="2" required></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">วิธีการชำระเงิน:💸</label>
                <select name="payment_method" class="form-select" id="payment_method" required onchange="togglePayment()">
                    <option value="กรุณาเลือกวิธีชำระเงิน">กรุณาเลือกวิธีชำระเงิน</option>
                    <option value="เก็บเงินปลายทาง">เก็บเงินปลายทาง 💵</option>
                    <option value="โอนเงิน">โอนเงิน 💳</option>
                    
                </select>
            </div>

            <div id="qr_section" style="display: none;">
                <h5>📌 สแกน QR Code เพื่อชำระเงิน</h5>
                <img src="https://promptpay.io/0987654321/<?php echo $total; ?>.png" class="img-fluid" width="250">
                <p class="text-muted">‼️ โปรดโอนเงินตามยอดที่แสดง และแนบสลิปหลังจากโอนเงินเสร็จ ‼️</p>

                <div class="mb-3">
                    <label class="form-label">แนบสลิปการโอนเงิน:🔗</label>
                    <input type="file" name="payment_slip" class="form-control" accept="image/*">
                </div>
            </div>

            <button type="submit" class="btn btn-success w-100 py-2">✅ ยืนยันการสั่งซื้อ</button>
        </form>

        <form method="post" action="index2.php" class="mt-3">
            <button type="submit" name="action" value="clear" class="btn btn-danger w-100 py-2">❌ ยกเลิกคำสั่งซื้อ</button>
        </form>

        <div class="text-center mt-3">
            <a href="index2.php" class="btn btn-secondary">🔙 กลับไปที่หน้าสินค้า</a>
        </div>
    </div>
</div>

<script>
    function togglePayment() {
        let method = document.getElementById("payment_method").value;
        document.getElementById("qr_section").style.display = method === "โอนเงิน" ? "block" : "none";
    }
</script>
</body>
</html>
