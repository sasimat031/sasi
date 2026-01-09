<?php 
    error_reporting(0);
?>
<script src="../js/sweetalert.min.js"></script>
<?php
if (isset($_GET['add'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM tb_product WHERE id='$id'";
    $rs = $conn->query($sql);
    $rw = mysqli_fetch_assoc($rs);
    if (!isset($_SESSION["intLine"])) {
        $_SESSION["intLine"] = 0;
        $_SESSION["pd_id"][0] = $rw["pd_id"];
        $_SESSION["pd_name"][0] = $rw["pd_name"];
        $_SESSION["qty"][0] = 1;
        $_SESSION["price"][0] = $rw["price"];

        header("location: ?page=session");
    } else {
        $_SESSION["intLine"] = $_SESSION["intLine"] + 1;
        $line = $_SESSION["intLine"];
        $_SESSION["pd_id"][$line] = $rw["pd_id"];
        $_SESSION["pd_name"][$line] = $rw["pd_name"];
        $_SESSION["qty"][$line] = 1;
        $_SESSION["price"][$line] = $rw["price"];

        header("location: ?page=session");
    }
}else if(isset($_GET['clear'])){
    session_start();
    unset($_SESSION['pd_id']);
    unset($_SESSION['pd_name']);
    unset($_SESSION['qty']);
    unset($_SESSION['price']);

    header("location: ?page=session");
}else if (isset($_GET['Del'])) {
    $Line = $_GET['Line'];
    $_SESSION["pd_id"][$line] = "";
    $_SESSION["pd_name"][$line] = "";
    $_SESSION["qty"][$line] = "";
    $_SESSION["price"][$line] = "";
    $_SESSION["intLine"] = $_SESSION["intLine"] - 1;

 header("location: ?page=session");
}
?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">โปรแกรมตัวอย่าง session</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Session</li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header border-0">
                            <div class="d-flex justify-content-between">
                                <h3 class="card-title">ฟอร์มเพิ่มข้อมูล Session</h3>
                            </div>
                        </div>
                        <div class="card-body row">
                            <?php
                            $sql = "SELECT * FROM tb_product";
                            $rs = $conn->query($sql);
                            foreach ($rs as $rw) {
                            ?>
                                <div class="card ml-4" style="width: 18rem;">
                                    <img class="card-img-top" src="pictures/n1.jpg" alt="Card image cap">
                                    <div class="card-body">
                                        <h5 class="card-title"><?php echo "id:" . $rw['pd_id'] . " " . $rw['pd_name'] ?></h5>
                                        <p class="card-text"><?php echo $rw['price']; ?></p>
                                        <a href="?page=session&add&id=<?php echo $rw['id']; ?>" class="btn btn-primary">ซื้อ</a>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                    <!-- /.card -->

                </div>
                <!-- /.col-md-6 -->

                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header border-0">
                            <div class="d-flex justify-content-between">
                                <h3 class="card-title">ตะกร้าสินค้า</h3>
                            </div>
                        </div>
                        <div class="card-body">
                            <table class="table table-striped">
                                <thead>
                                    <th>#</th>
                                    <th>ยี่ห้อ</th>
                                    <th>จำนวน</th>
                                    <th>ราคา</th>
                                    <th></th>
                                </thead>
                                <tbody>
                                <?php 
                                    for ($i = 0; $i <= (int)$_SESSION["intLine"]; $i++) {
                                ?>
                                    <tr>
                                        <td><?php echo $_SESSION["pd_id"][$i]; ?></td>
                                        <td><?php echo $_SESSION["pd_name"][$i]; ?></td>
                                        <td><?php echo $_SESSION["qty"][$i]; ?></td>
                                        <td><?php echo $_SESSION["price"][$i]; ?></td>
                                        <td>
                                            <a href="?page=session&Del&Line=<?php echo $i;?>"><button class="btn btn-danger btn-sm">X</button></a>
                                        </td>
                                    </tr>
                                <?php } ?>
                                    <tr>
                                        <td colspan="5">
                                            <a href="?page=confirm"><button class="btn btn-success">ยืนยัน</button></a>
                                            <a href="?page=session&clear"><button class="btn btn-danger">ยกเลิกทั้งหมด</button></a>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- /.card -->

                </div>

            </div>
            <!-- /.row -->
        </div>
        <!-- /.container-fluid -->
    </div>
    <!-- /.content -->
</div>