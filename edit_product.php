<?php
session_start();
include('db.php');

// ตรวจสอบสิทธิ์ Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// 1. ดึงข้อมูลสินค้าเดิมมาโชว์ในฟอร์ม
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $result = mysqli_query($conn, "SELECT * FROM products WHERE id = $id");
    $product = mysqli_fetch_assoc($result);
}

// 2. จัดการเมื่อกดปุ่มบันทึกการแก้ไข
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    
    // เช็คว่ามีการอัปโหลดรูปใหม่ไหม
    if ($_FILES['image']['name'] != "") {
        $filename = $_FILES["image"]["name"];
        move_uploaded_file($_FILES["image"]["tmp_name"], "image/" . $filename);
        $sql = "UPDATE products SET name='$name', price='$price', description='$description', image='$filename' WHERE id=$id";
    } else {
        $sql = "UPDATE products SET name='$name', price='$price', description='$description' WHERE id=$id";
    }

    if (mysqli_query($conn, $sql)) {
        header("Location: addmin.index.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>แก้ไขสินค้า</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-header bg-warning text-dark"><h4>แก้ไขข้อมูลสินค้า</h4></div>
            <div class="card-body">
                <form action="" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                    <div class="mb-3">
                        <label>ชื่อสินค้า</label>
                        <input type="text" name="name" class="form-control" value="<?php echo $product['name']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label>ราคา</label>
                        <input type="number" name="price" class="form-control" value="<?php echo $product['price']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label>รายละเอียด</label>
                        <textarea name="description" class="form-control"><?php echo $product['description']; ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label>รูปภาพปัจจุบัน</label><br>
                        <img src="image/<?php echo $product['image']; ?>" width="100" class="mb-2 rounded">
                        <input type="file" name="image" class="form-control">
                        <small class="text-muted">* ปล่อยว่างไว้หากไม่ต้องการเปลี่ยนรูป</small>
                    </div>
                    <button type="submit" name="update" class="btn btn-primary w-100">บันทึกการแก้ไข</button>
                    <a href="addmin.index.php" class="btn btn-secondary w-100 mt-2">ยกเลิก</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>