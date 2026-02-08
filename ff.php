<?php
session_start();
include('db.php');

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$user_now = $_SESSION['username'];
$sql = "SELECT * FROM orders WHERE username = '$user_now' ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);

if (isset($_GET['delete_order_id'])) {
    $order_id = intval($_GET['delete_order_id']); // รับ ID ออเดอร์ที่จะลบ

    // ลบข้อมูลใน order_details ก่อน (ตารางลูก) เพื่อไม่ให้ติดเงื่อนไข Foreign Key
    mysqli_query($conn, "DELETE FROM order_details WHERE order_id = $order_id");

    // ลบข้อมูลใน orders (ตารางแม่)
    $sql_delete = "DELETE FROM orders WHERE id = $order_id";
    
    if (mysqli_query($conn, $sql_delete)) {
        // ลบสำเร็จ ให้เด้งกลับหน้าเดิมเพื่อรีเฟรชข้อมูล
        echo "<script>alert('ลบรายการสั่งซื้อเรียบร้อยแล้ว'); window.location='ff.php';</script>";
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>

<body>
    <div class="card shadow-sm border-0">
    <div class="card-header bg-danger text-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-cart-x"></i> จัดการคำสั่งซื้อของลูกค้า</h5>
        <a href="addmin.index.php" class="btn btn-light btn-sm fw-bold">
            🏠 กลับหน้าหลัก Admin
        </a>
    </div>
</div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>เลขที่ออเดอร์</th>
                            <th>ลูกค้า</th>
                            <th>ชื่อ-นามสกุล</th>
                            <th>ยอดรวม</th>
                            <th>วันที่สั่ง</th>
                            <th class="text-center">การจัดการ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $orders_query = mysqli_query($conn, "SELECT * FROM orders ORDER BY id DESC");
                        while($row = mysqli_fetch_assoc($orders_query)):
                        ?>
                        <tr>
                            <td>#<?php echo $row['id']; ?></td>
                            <td><span class="badge bg-secondary"><?php echo htmlspecialchars($row['username']); ?></span></td>
                            <td><?php echo htmlspecialchars(($row['firstname'] ?? '') . ' ' . ($row['lastname'] ?? '')); ?></td>
                            <td class="fw-bold">฿<?php echo number_format($row['total_price'], 2); ?></td>
                            <td class="small"><?php echo $row['created_at']; ?></td>
                            <td class="text-center">
                                <a href="ff.php?delete_order_id=<?php echo $row['id']; ?>" 
                                   class="btn btn-outline-danger btn-sm" 
                                   onclick="return confirm('คุณแน่ใจหรือไม่ว่าต้องการลบคำสั่งซื้อนี้? ข้อมูลทั้งหมดจะหายไปถาวร')">
                                    <i class="bi bi-trash"></i> ลบรายการ
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>