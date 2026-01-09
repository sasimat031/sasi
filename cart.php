<section class="bg-white py-5">
    <div class="container">
        <div class="text-center text-brak">
            <h1 class="display-4 fw-bolder">ตะกร้าสินค้าของคุณ 🛒</h1>
            <?php if (!empty($_SESSION['cart'])) { ?>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>สินค้า 🪼</th>
                            <th>จำนวน</th>
                            <th>ราคา</th>
                            <th>รวม</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($_SESSION['cart'] as $key => $item) { ?>
                            <tr>
                                <td><?php echo $item['name']; ?></td>
                                <td>
                                    <form method="post" action="index2.php">
                                        <input type="hidden" name="item_key" value="<?php echo $key; ?>">
                                        
                                        <?php echo $item['quantity']; ?>
                                        
                                    </form>
                                </td>
                                <td><?php echo number_format($item['price'], 2); ?> บาท</td>
                                <td><?php echo number_format($item['quantity'] * $item['price'], 2); ?> บาท</td>
                                <td>
                                <form method="post" action="index2.php">
                                        <input type="hidden" name="item_key" value="<?php echo $key; ?>">
                                        <button type="submit" name="action" value="remove" class="btn btn-danger">🗑️ ลบ</button>
                                    </form>
                                </td>
                            </tr>
                        <?php } ?>
                        <tr>
                            <td colspan="3" class="text-end"><strong>ยอดรวมทั้งหมด</strong></td>
                            <td><strong><?php echo number_format($totalPrice, 2); ?> บาท</strong></td>
                        </tr>
                    </tbody>
                </table>
            <?php } else { ?>
                <p class="text-muted">ไม่มีสินค้าในตะกร้า</p>
            <?php } ?>
            <a href="checkout.php" class="btn btn-success">ชำระเงิน 💰</a>
            <a href="?clear_cart=true" class="btn btn-danger">
                <i class="fa fa-times-rectangle"></i> ยกเลิกทั้งหมด 🗑️
            </a>
        </div>
    </div>
</section>