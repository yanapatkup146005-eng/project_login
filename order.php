<?php
session_start();
include('db.php');

// ตรวจสอบว่ามีสินค้าในตะกร้าไหม
if (empty($_SESSION['cart'])) {
    header("Location: home.php");
    exit();
}

// ดึงข้อมูลผู้ใช้เพื่อเอามาใส่ในฟอร์มเบื้องต้น (ถ้ามี)
$user_now = $_SESSION['username'];
$sql_user = "SELECT * FROM users WHERE username = '$user_now'";
$user_result = mysqli_query($conn, $sql_user);
$user_data = mysqli_fetch_assoc($user_result);

// จัดการเมื่อกดปุ่มบันทึกการสั่งซื้อ
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_order'])) {
    // รับค่าเพิ่ม
    $fname = mysqli_real_escape_string($conn, $_POST['firstname']);
    $lname = mysqli_real_escape_string($conn, $_POST['lastname']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $total_price = $_POST['total_price'];

    // 1. บันทึกลงตาราง orders
    $sql_order = "INSERT INTO orders (username,firstname,lastname, total_price, address, phone)
     VALUES ('$user_now','$fname','$lname' ,'$total_price', '$address', '$phone')";
    
    if (mysqli_query($conn, $sql_order)) {
        $order_id = mysqli_insert_id($conn); // ดึง ID ของออเดอร์ที่เพิ่งบันทึก

        // 2. บันทึกรายการสินค้าลง order_details
        foreach ($_SESSION['cart'] as $id => $qty) {
            $p_sql = "SELECT price FROM products WHERE id = '$id'";
            $p_res = mysqli_query($conn, $p_sql);
            $p_data = mysqli_fetch_assoc($p_res);
            $price = $p_data['price'];

            $sql_detail = "INSERT INTO order_details (order_id, product_id, qty, price_at_purchase) 
                           VALUES ('$order_id', '$id', '$qty', '$price')";
            mysqli_query($conn, $sql_detail);
        }

        // 3. เคลียร์ตะกร้าสินค้า
        unset($_SESSION['cart']);
        
        echo "<script>alert('สั่งซื้อสำเร็จ! เลขที่ใบสั่งซื้อของคุณคือ #$order_id'); window.location='home.php';</script>";
    } else {
        echo "เกิดข้อผิดพลาด: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ยืนยันการสั่งซื้อ - Shoe Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow border-0">
                    <div class="card-header bg-dark text-white py-3">
                        <h4 class="mb-0 text-center">ยืนยันรายการสั่งซื้อ</h4>
                    </div>
                    <div class="card-body p-4">
                        <table class="table mb-4">
                            <thead>
                                <tr>
                                    <th>สินค้า</th>
                                    <th class="text-end">จำนวน</th>
                                    <th class="text-end">ราคารวม</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $grand_total = 0;
                                foreach ($_SESSION['cart'] as $id => $qty): 
                                    $res = mysqli_query($conn, "SELECT * FROM products WHERE id = '$id'");
                                    $row = mysqli_fetch_assoc($res);
                                    $subtotal = $row['price'] * $qty;
                                    $grand_total += $subtotal;
                                ?>
                                <tr>
                                    <td><?php echo $row['name']; ?></td>
                                    <td class="text-end">x <?php echo $qty; ?></td>
                                    <td class="text-end">฿<?php echo number_format($subtotal, 2); ?></td>
                                </tr>
                                <?php endforeach; ?>
                                <tr class="table-light fw-bold">
                                    <td colspan="2">ยอดรวมสุทธิ</td>
                                    <td class="text-end text-primary">฿<?php echo number_format($grand_total, 2); ?></td>
                                </tr>
                            </tbody>
                        </table>

                        <form method="POST">
                            <input type="hidden" name="total_price" value="<?php echo $grand_total; ?>">
                            <div class="mb-3">
                                <div class="mb-3">
                                <label class="form-label">ชื่อ</label>
                                <textarea name="firstname"class="form-control" row="1"  required placeholder="ชื่อ"></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">นามสกุล</label>
                                <textarea name="lastname" class="form-control" row="1" required placeholder="นามสกุล"></textarea>
                            </div>
                                <label class="form-label">เบอร์โทรศัพท์ติดต่อ</label>
                                <input type="text" name="phone" class="form-control" required placeholder="08x-xxx-xxxx">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">ที่อยู่จัดส่ง</label>
                                <textarea name="address" class="form-control" rows="3" required placeholder="บ้านเลขที่, ถนน, ตำบล, อำเภอ, จังหวัด, รหัสไปรษณีย์"></textarea>
                            </div>
                            <hr>
                            <div class="d-grid gap-2">
                                <button type="submit" name="submit_order" class="btn btn-success btn-lg">สั่งซื้อสินค้าตอนนี้</button>
                                <a href="cart.php" class="btn btn-outline-secondary">ย้อนกลับไปแก้ไขตะกร้า</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>