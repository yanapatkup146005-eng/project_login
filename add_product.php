<?php
session_start();
include('db.php');

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    
    // การจัดการไฟล์รูปภาพ
    $filename = $_FILES["image"]["name"];
    $tempname = $_FILES["image"]["tmp_name"];
    $folder = "image/" . $filename;

    $sql = "INSERT INTO products (name, price, description, image) VALUES ('$name', '$price', '$description', '$filename')";
    
    if (mysqli_query($conn, $sql)) {
        move_uploaded_file($tempname, $folder); // ย้ายไฟล์รูปไปที่โฟลเดอร์ image
        header("Location: admin_products.php");
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>เพิ่มสินค้าใหม่</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-success text-white"><h4>เพิ่มรองเท้าคู่ใหม่</h4></div>
                    <div class="card-body">
                        <form action="" method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label>ชื่อรองเท้า</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label>ราคา (บาท)</label>
                                <input type="number" name="price" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label>รายละเอียดสินค้า</label>
                                <textarea name="description" class="form-control"></textarea>
                            </div>
                            <div class="mb-3">
                                <label>รูปภาพสินค้า</label>
                                <input type="file" name="image" class="form-control" required>
                            </div>
                            <button type="submit" name="submit" class="btn btn-primary w-100">บันทึกข้อมูล</button>
                            <a href="addmin.index.php" class="btn btn-secondary w-100 mt-2">ยกเลิก</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>