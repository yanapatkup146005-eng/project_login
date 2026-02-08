<?php
session_start();
include('db.php');

// ตรวจสอบการเข้าสู่ระบบ
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$user_now = $_SESSION['username'];

// ดึงรายการสั่งซื้อของผู้ใช้คนนี้ เรียงจากใหม่ไปเก่า
// --- ส่วนที่ต้องแก้ใน my_order.php บรรทัดที่ 16 ---

// ดึงข้อมูลโดยการ JOIN กับตาราง users เพื่อเอาชื่อจริงมาแสดง
// แก้ไขบรรทัดที่ 16-21 ให้เป็นแบบนี้ครับ
$sql = "SELECT * FROM orders WHERE username = '$user_now' ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ประวัติการสั่งซื้อ - Shoe Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="home.php">Shoe Store</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="home.php">หน้าหลัก</a>
                <a class="nav-link active" href="#">ประวัติการสั่งซื้อ</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <h2 class="mb-4"><i class="bi bi-clock-history"></i> ประวัติการสั่งซื้อของคุณ</h2>

        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while($order = mysqli_fetch_assoc($result)): ?>
                <div class="card mb-3 shadow-sm border-0">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                        <div>
                            <span class="fw-bold text-primary">เลขที่ออเดอร์ #<?php echo $order['id']; ?></span>
                            <span class="ms-3 text-muted small"><i class="bi bi-calendar3"></i> <?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></span>
                        </div>
                        <div>
                            <?php 
                                $status = $order['status'];
                                if($status == 'pending') echo '<span class="badge bg-warning text-dark">รอดำเนินการ</span>';
                                elseif($status == 'paid') echo '<span class="badge bg-info">ชำระเงินแล้ว</span>';
                                elseif($status == 'shipped') echo '<span class="badge bg-success">จัดส่งแล้ว</span>';
                                elseif($status == 'cancelled') echo '<span class="badge bg-danger">ยกเลิก</span>';
                            ?>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8">
                                <h6 class="text-muted mb-2">รายการสินค้า:</h6>
                                <ul class="list-unstyled mb-0">
                                    <?php 
                                    $order_id = $order['id'];
                                    $sql_detail = "SELECT od.*, p.name FROM order_details od 
                                                  JOIN products p ON od.product_id = p.id 
                                                  WHERE od.order_id = '$order_id'";
                                    $res_detail = mysqli_query($conn, $sql_detail);
                                    while($item = mysqli_fetch_assoc($res_detail)):
                                    ?>
                                        <li><i class="bi bi-chevron-right small text-primary"></i> <?php echo $item['name']; ?> x <?php echo $item['qty']; ?></li>
                                    <?php endwhile; ?>
                                </ul>
                                <div class="mt-3 small text-muted">
                                    <i class="bi bi-person"></i> <strong>ชื่อ:</strong> <?php echo $order['firstname']; ?> 
                                    <strong>นามสกุล:</strong> <?php echo $order['lastname']; ?> <br>
                                    <i class="bi bi-geo-alt"></i> <strong>ที่อยู่จัดส่ง:</strong> <?php echo $order['address']; ?> <br>
                                    <i class="bi bi-telephone"></i> <strong>เบอร์โทร:</strong> <?php echo $order['phone']; ?><br>
                                </div>
                            </div>
                            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                                <div class="text-muted small">ยอดชำระสุทธิ</div>
                                <h4 class="text-dark">฿<?php echo number_format($order['total_price'], 2); ?></h4>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="text-center py-5 bg-white rounded shadow-sm">
                <i class="bi bi-bag-x text-muted" style="font-size: 4rem;"></i>
                <p class="mt-3 fs-5 text-muted">คุณยังไม่มีประวัติการสั่งซื้อสินค้า</p>
                <a href="home.php" class="btn btn-primary">เริ่มช้อปปิ้งเลย</a>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>