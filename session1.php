<?php 
    session_start();
    error_reporting(0);
    include '../config.inc.php';
    $url = $_SERVER['PHP_SELF'] . "?";
?>
<?php 
    if(isset($_GET['add'])){
        if(!isset($_SESSION['row'])){
            $_SESSION['row'] = 0;
            $_SESSION['pdname'][0] = $_GET['pdname'];
            $_SESSION['price'][0] = $_GET['price'];
            $_SESSION['qty'][0] = 1;

            header("location:index.php");
        }else{
            $_SESSION['row'] = $_SESSION['row'] + 1;
            $r = $_SESSION['row'];
            $_SESSION['pdname'][$r] = $_GET['pdname'];
            $_SESSION['price'][$r] = $_GET['price'];
            $_SESSION['qty'][$r] = 1;

            header("location:index.php");
        }

    }else if(isset($_GET['clear'])){
        session_destroy();
        header("location:index.php");
    }else if(isset($_GET['del'])){
        $r = $_GET['del'];
        unset($_SESSION['pdname'][$r]);
        unset($_SESSION['price'][$r]);
        unset($_SESSION['qty'][$r]);

        $_SESSION['row'] = $_SESSION['row'] - 1;
        header("location:index.php");
    }
?>
<div class="content-wrapper">
    <div class="row">
        <div class="col-md-8 grid-margin stretch-card">
            <div class="card">
                <div class="card-body performane-indicator-card">
                    <div class="d-sm-flex">
                        <h4 class="card-title flex-shrink-1">รายการสินค้า</h4>
                    </div>
                    <div class="row">
                        <div class="card col-md-4" style="width: 18rem;">
                            <img src="img/ยา1.jpg" width="200px">
                            <div class="card-body">
                                <p class="card-text"></p>
                                <p><a href="?add&pdname=ยา ไทลินอล &price=20">[สั่งซื้อ]</a></p>
                            </div>
                        </div>

                        <div class="card col-md-4" style="width: 18rem;">
                            <img src="img/ยา2.jpg" width="150px">
                            <div class="card-body">
                                <p class="card-text"></p>
                                <p><a href="?add&pdname=ยาธาตุน้ำขาวตรากระต่ายบิน&price=60">[สั่งซื้อ]</a></p>
                            </div>
                        </div>

                        <div class="card col-md-4" style="width: 18rem;">
                            <img src="img/ยา3.jpg" width="200px">
                            <div class="card-body">
                                <p class="card-text"></p>
                                <p><a href="?add&pdname=cetirizine&price=70">[สั่งซื้อ]</a></p>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 grid-margin stretch-card">
            <div class="card">
                <div class="card-body performane-indicator-card">
                    <div class="d-sm-flex">
                        <h4 class="card-title flex-shrink-1">ตะกร้าสินค้า</h4>
                    </div>
                    <table class="table table-striped">
                        <thead>
                            <th>#</th>
                            <th>ชื่อสินค้า</th>
                            <th>ราคา</th>
                            <th></th>
                        </thead>
                        <tbody>
                        <?php
                            $_SESSION['total'] = 0;
                            for($i=0;$i<=(int)$_SESSION['row'];$i++){
                                $_SESSION['total'] = $_SESSION['total'] + $_SESSION['price'][$i];
                        ?>
                            <tr>
                                <td><?php echo $_SESSION['qty'][$i]; ?></td>
                                <td><?php echo $_SESSION['pdname'][$i]; ?></td>
                                <td><?php echo $_SESSION['price'][$i]; ?></td>
                                <td><a href="?del=<?php echo $i; ?>">[x]</a></td>
                            </tr>
                        <?php } ?>
                            <tr>
                                <td colspan="2">รวม</td>
                                <td><?php echo $_SESSION['total']; ?></td>
                            </tr>
                            <tr>
                                <td colspan="3">
                                    <a href="?clear"><button class="btn btn-danger">ยกเลิกสินค้าทั้งหมด</button></a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>