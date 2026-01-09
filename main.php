<script src="../js/sweetalert.min.js"></script>
<main>
<?php include 'server.php';?>
<?php
if (isset($_GET['add'])) {
    $stdid = $_POST['stdid'];
    $stdname = $_POST['stdname'];
    $major = $_POST['major'];
    $telephone = $_POST['telephone'];

    $sql = "INSERT INTO tb_student(stdid,stdname,major,telephone) 
        VALUES('$stdid','$stdname','$major','$telephone')";
    $res = $conn->query($sql);
    if ($res) {
        echo '<script>
        swal({
        title: "บันทึกแล้ว!",
        text: "บันทึกข้อมูลเรียบร้อยแล้ว!",
        icon: "success"
        });
            </script>';
    }
} else if (isset($_GET['Del'])) {
    $id = $_GET['Del'];
    $sql = "DELETE FROM tb_student WHERE id = '$id'";
    $rs = $conn->query($sql);
    if ($rs) {
        echo '<script>
        swal({
        title: "สำเร็จ!",
        text: "ลบข้อมูลเรียบร้อยแล้ว!",
        icon: "success"
        });
            </script>';
    }
} else if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $stdname = $_POST['stdname'];
    $major = $_POST['major'];
    $telephone = $_POST['telephone'];

    $sql = "UPDATE tb_student SET stdname='$stdname',
        major='$major',telephone='$telephone' WHERE id='$id'";
    $rs = $conn->query($sql);
    if ($rs) {
        echo '<script>
        swal({
        title: "แก้ไขสำเร็จแล้ว!",
        text: "แก้ไข้ข้อมูลเรียบร้อยแล้ว!",
        icon: "success"
        });
            </script>';
    }
}
?>
<div class="container-fluid px-4">
    <h1 class="mt-4">ข้อมูลสินค้า</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">ข้อมูลของสินค้า</li>
        </ol>   
    </div>
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header border-0">
                            <div class="d-flex justify-content-between">
                                <h3 class="card-title">ฟอร์มเพิ่มข้อมูลของสินค้า</h3>
                            </div>
                        </div>
                        <div class="card-body">
                            <form method="post" action="?add">
                                <div class="mb-3">
                                    <label class="form-label">รหัสสินค้า</label>
                                    <input type="text" class="form-control" name="stdid" placeholder="พิมพ์รหัสสินค้">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">ชื่อสินค้า</label>
                                    <input type="text" class="form-control" name="stdname" placeholder="พิมพ์ชื่อสินค้า">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">ประเภทของสินค้า</label>
                                    <select class="form-control" name="major">
                                        <option>กรุณาเลือกประเภท</option>
                                        <option value="เครื่องใช้ไฟฟ้า">เครื่องใช้ไฟฟ้า</option>
                                        <option value="เครื่องครัว">เครื่องครัว</option>
                                        <option value="เครื่องสำอาง">เครื่องสำอาง</option>
                                        <option value="เครื่องแต่งกาย">เครื่องแต่งกาย</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">เบอร์โทรผู้ขาย</label>
                                    <input type="text" class="form-control" name="telephone" placeholder="พิมพ์เบอร์โทรศัพท์">
                                </div>

                                <div class="mb-3">
                                    <input type="submit" class="btn btn-primary" value="บันทึกแล้วจ้างั้บแง้บ">
                                    <a href="index.php"><input type="button" class="btn btn-warning" value="ไม่เอาแล้วนะจ้าจ๊ะจ๋าจ้า"></a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header border-0">
                            <div class="d-flex justify-content-between">
                                <h3 class="card-title">ข้อมูลของสินค้า</h3>
                            </div>
                        </div>
                        <div class="card-body">
                            <table class="table table-stripts">
                                <thead>
                                    <th>รหัสสินค้า</th>
                                    <th>ชื่อสินค้า</th>
                                    <th>ประเภทของของสินค้า</th>
                                    <th>เบอร์โทรร้าน</th>
                                    <th>แก้ไข/ลบ</th>
                                </thead>
                                <tbody>
                                    <?php
                                    $sql1 = "SELECT * FROM tb_student";
                                    $rs1 = $conn->query($sql1);
                                    while ($rw = $rs1->fetch_array(MYSQLI_ASSOC)) {
                                    ?>
                                        <tr>
                                            <td><?php echo $rw['stdid']; ?></td>
                                            <td><?php echo $rw['stdname']; ?></td>
                                            <td><?php echo $rw['major']; ?></td>
                                            <td><?php echo $rw['telephone']; ?></td>
                                            <td>
                                                <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $rw['id']; ?>"><i class="fa fa-edit"></i></button>
                                                <a href="?Del=<?php echo $rw['id']; ?>"><button class="btn btn-danger btn-sm"><i class="fa fa-remove"></i></button></a>
                                            </td>
                                            <div class="modal fade" id="editModal<?php echo $rw['id']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <p class="modal-title fs-5" id="exampleModalLabel">แก้ไขข้อมูล</p>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <form method="post" action="?edit=<?php echo $rw['id']; ?>">
                                                                <div class="mb-3">
                                                                    <label class="form-label">ชื่อสินค้า</label>
                                                                    <input type="text" class="form-control" name="stdname" value="<?php echo $rw['stdname']; ?>">
                                                                </div>

                                                                <div class="mb-3">
                                                                    <label class="form-label">ประเภทของของสินค้า</label>
                                                                    <select class="form-control" name="major">
                                                                        <option><?php echo $rw['major']; ?></option>
                                                                        <option value="เครื่องใช้ไฟฟ้า">เครื่องใช้ไฟฟ้า</option>
                                                                        <option value="เครื่องครัว">เครื่องครัว</option>
                                                                        <option value="เครื่องสำอาง">เครื่องสำอาง</option>
                                                                        <option value="เครื่องแต่งกาย">เครื่องแต่งกาย</option>
                                                                    </select>
                                                                </div>

                                                                <div class="mb-3">
                                                                    <label class="form-label">เบอร์โทรร้าน</label>
                                                                    <input type="text" class="form-control" name="telephone" value="<?php echo $rw['telephone']; ?>">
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
</main>