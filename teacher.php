<script src="../js/sweetalert.min.js"></script>
<?php 
    error_reporting(0);
?>
<?php include 'server.php';?>
<?php
if (isset($_GET['teaadd'])) {
    $peopleid = $_POST['peopleid'];
    $teaname = $_POST['teaname'];
    $price = $_POST['price'];
    $major = $_POST['major'];
    $telephone = $_POST['telephone'];

    if (trim($_FILES["tea_img"]["tmp_name"]) != "") {
        $type = strrchr($_FILES["tea_img"]["name"], ".");
        $images = $_FILES["tea_img"]["tmp_name"];
        $newImg = "pic_" . date("Ymd") . rand(0000, 9999) . $type;
        copy($_FILES["tea_img"]["tmp_name"], "pictures/" . $newImg);

        $sql = "INSERT INTO tb_teacher(peopleid,teaname,price,major,telephone,tea_img) 
            VALUES('$peopleid','$teaname','$price','$major','$telephone','$newImg')";
        $res = $conn->query($sql);
        if ($res) {
            echo '<script>
                swal({
                    title: "สำเร็จ!",
                    text: "เพิ่มข้อมูลเรียบร้อยแล้ว!",
                    icon: "success"
                }).then((value) => {
                    window.location.href = "?page=teacher";
                });
            </script>';
        }
    } else {
        $sql = "INSERT INTO tb_teacher(peopleid, teaname, price, major, telephone, tea_img) 
        VALUES('$peopleid','$teaname','$price','$major','$telephone','$newImg')";
        $res = $conn->query($sql);
        if ($res) {
            echo '<script>
                swal({
                    title: "สำเร็จ!",
                    text: "เพิ่มข้อมูลเรียบร้อยแล้ว!",
                    icon: "success"
                }).then((value) => {
                    window.location.href = "?page=teacher";
                });
            </script>';
        }
    }
} else if (isset($_GET['teaDel'])) {
    $id = $_GET['teaDel'];
    $sql = "DELETE FROM tb_teacher WHERE id = '$id'";
    $rs = $conn->query($sql);
    if ($rs) {
        echo '<script>
            swal({
                title: "สำเร็จ!",
                text: "ลบข้อมูลเรียบร้อยแล้ว!",
                icon: "success"
            }).then((value) => {
                window.location.href = "?page=teacher";
            });
        </script>';
    }
} else if (isset($_GET['editTea'])) {
    $id = $_GET['editTea'];
    $teaname = $_POST['teaname'];
    $price = $_POST['price'];
    $major = $_POST['major'];
    $telephone = $_POST['telephone'];

    if (trim($_FILES["tea_img"]["tmp_name"]) != "") {
        $type = strrchr($_FILES["tea_img"]["name"], ".");
        $images = $_FILES["tea_img"]["tmp_name"];
        $newImg = "pic_" . date("Ymd") . rand(0000, 9999) . $type;
        copy($_FILES["tea_img"]["tmp_name"], "pictures/" . $newImg);

        $sql = "UPDATE tb_teacher SET teaname='$teaname',price='$price',
        major='$major',telephone='$telephone',tea_img='$newImg' WHERE id='$id'";
        $rs = $conn->query($sql);
        if ($rs) {
            echo '<script>
            swal({
                title: "สำเร็จ!",
                text: "แก้ไขข้อมูลเรียบร้อยแล้ว!",
                icon: "success"
            }).then((value) => {
                window.location.href = "?page=teacher";
            });
        </script>';
        }
    } else {
        $sql = "UPDATE tb_teacher SET teaname='$teaname',price='$price',
        major='$major',telephone='$telephone' WHERE id='$id'";
        $rs = $conn->query($sql);
        if ($rs) {
            echo '<script>
            swal({
                title: "สำเร็จ!",
                text: "แก้ไขข้อมูลเรียบร้อยแล้ว!",
                icon: "success"
            }).then((value) => {
                window.location.href = "?page=teacher";
            });
        </script>';
        }
    }
}
?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">โปรแกรมสินค้า</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">LOL</li>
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
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header border-0">
                            <div class="d-flex justify-content-between">
                                <h3 class="card-title">ข้อมูลของสินค้า</h3>
                            </div>
                        </div>
                        <div class="card-body">
                            <form method="post" action="?page=teacher&teaadd" enctype="multipart/form-data">
                                <div class="mb-3">
                                    <label class="form-label">รหัสสินค้า</label>
                                    <input type="text" class="form-control" name="peopleid" placeholder="รหัสสินค้า">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">ชื่อสินค้า</label>
                                    <input type="text" class="form-control" name="teaname" placeholder="ชื่อสินค้า">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">ราคาสินค้า</label>
                                    <input type="text" class="form-control" name="price" placeholder="ราคา">
                                </div>
                                <div class="mb-3">
                                    <label for="formFile" class="form-label">รูปภาพสินค้า</label>
                                    <input class="form-control" type="file" name="tea_img">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">ประเภทสินค้า</label>
                                    <select class="form-control" name="major">
                                        <option>กรุณาเลือกประเภท</option>
                                        <option value="เครื่องประดับ">เครื่องประดับ</option>
                                        <option value="เครื่องแต่งกาย">เครื่องแต่งกาย</option>
                                        <option value="เครื่องครัว">เครื่องครัว</option>
                                        <option value="เครื่องใช้ไฟฟ้า">เครื่องใช้ไฟฟ้า</option>
                                        
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <input type="submit" class="btn btn-primary" value="บันทึก">
                                    <button class="btn btn-warning">ยกเลิก</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <!-- /.card -->

                </div>
                <!-- /.col-md-6 -->

                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header border-0">
                            <div class="d-flex justify-content-between">
                                <h3 class="card-title">ประเภทต่างๆ</h3>
                            </div>
                        </div>
                        <div class="card-body">
                            <table class="table table-stripts">
                                <thead>
                                    <th>รูปภาพสินค้า</th>
                                    <th>ชื่อสินค้า</th>
                                    <th>รหัสสินค้า</th>
                                    <th>ราคาสินค้า</th>
                                    <th>Tools</th>
                                </thead>
                                <tbody>
                                    <?php
                                    $sql1 = "SELECT * FROM tb_teacher";
                                    $rs1 = $conn->query($sql1);
                                    while ($rw = $rs1->fetch_array(MYSQLI_ASSOC)) {
                                    ?>
                                        <tr>
                                            <td><img style="width:50px;border-radius: 50px;" src="pictures/<?php echo $rw['tea_img']; ?>"></td>
                                            <td><?php echo $rw['teaname']; ?></td>
                                            <td><?php echo $rw['price']; ?></td>
                                            <td><?php echo $rw['major']; ?></td>
                                            <td>
                                                <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#editTeaModal<?php echo $rw['id']; ?>">Edit</button>
                                                <a href="?teaDel=<?php echo $rw['id']; ?>"><button class="btn btn-danger btn-sm">Del</button></a>
                                            </td>

                                            <!-- Modal -->
                                            <div class="modal fade" id="editTeaModal<?php echo $rw['id']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <p class="modal-title fs-5" id="exampleModalLabel">แก้ไขข้อมูล</p>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <form method="post" action="?page=teacher&editTea=<?php echo $rw['id']; ?>" enctype="multipart/form-data">
                                                                <div class="mb-3">
                                                                    <label class="form-label">ชื่อสินค้า</label>
                                                                    <input type="text" class="form-control" name="teaname" value="<?php echo $rw['teaname']; ?>">
                                                                </div>

                                                                <div class="mb-3">
                                                                    <label class="form-label">ราคาสินค้า</label>
                                                                    <input type="text" class="form-control" name="price" value="<?php echo $rw['price']; ?>">
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label for="formFile" class="form-label">รูปภาพสินค้า</label>
                                                                    <input class="form-control" type="file" name="tea_img" value="<?php echo $rw['tea_img']; ?>">
                                                                </div>

                                                                <div class="mb-3">
                                                                    <label class="form-label">ประเภทสินค้า</label>
                                                                    <select class="form-control" name="major">
                                                                        <option><?php echo $rw['major']; ?></option>
                                                                        <option value="เครื่องประดับ">เครื่องประดับ</option>
                                                                        <option value="เครื่องครัว">เครื่องครัว</option>
                                                                        <option value="เครื่องแต่งกาย">เครื่องแต่งกาย</option>
                                                                        <option value="เครื่องใช้ไฟฟ้า">เครื่องใช้ไฟฟ้า</option>
                                                                    </select>
                                                                </div>

                                                                
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ปิด</button>
                                                            <button type="submit" class="btn btn-primary">บันทึก</button>
                                                        </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>  
</div>