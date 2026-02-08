<?php
session_start();
include('db.php');

// 1. จัดการการเพิ่ม/ลด/ลบ สินค้า
if (isset($_GET['action'])) {
    $id = $_GET['id'];
    
    if ($_GET['action'] == "add") {
        $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + 1;
    } 
    elseif ($_GET['action'] == "remove") {
        if ($_SESSION['cart'][$id] > 1) {
            $_SESSION['cart'][$id]--;
        } else {
            unset($_SESSION['cart'][$id]);
        }
    } 
    elseif ($_GET['action'] == "delete") {
        unset($_SESSION['cart'][$id]);
    }
    
    header("Location: cart.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ตะกร้าสินค้า - Shoe Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="home.php">👟 กลับไปหน้าหลัก</a>
        </div>
    </nav>

    <div class="container">
        <h2 class="mb-4 text-center">🛒 ตะกร้าสินค้าของคุณ</h2>

        <div class="card shadow-sm">
            <div class="card-body">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>สินค้า</th>
                            <th>ราคา/หน่วย</th>
                            <th class="text-center">จำนวน</th>
                            <th>ราคารวม</th>
                            <th>จัดการ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $total_price = 0;
                        if (!empty($_SESSION['cart'])) {
                            foreach ($_SESSION['cart'] as $id => $qty) {
                                // ดึงข้อมูลสินค้าจาก DB ตาม ID
                                $sql = "SELECT * FROM products WHERE id = '$id'";
                                $result = mysqli_query($conn, $sql);
                                $product = mysqli_fetch_assoc($result);

                                if ($product) {
                                    $subtotal = $product['price'] * $qty;
                                    $total_price += $subtotal;
                        ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="image/<?php echo $product['image']; ?>" width="50" class="me-3 rounded">
                                                <span><?php echo $product['name']; ?></span>
                                            </div>
                                        </td>
                                        <td>฿<?php echo number_format($product['price'], 2); ?></td>
                                        <td class="text-center">
                                            <div class="btn-group btn-group-sm">
                                                <a href="cart.php?action=remove&id=<?php echo $id; ?>" class="btn btn-outline-secondary">-</a>
                                                <span class="btn btn-light disabled px-3"><?php echo $qty; ?></span>
                                                <a href="cart.php?action=add&id=<?php echo $id; ?>" class="btn btn-outline-secondary">+</a>
                                            </div>
                                        </td>
                                        <td class="fw-bold text-primary">฿<?php echo number_format($subtotal, 2); ?></td>
                                        <td>
                                            <a href="cart.php?action=delete&id=<?php echo $id; ?>" class="btn btn-danger btn-sm">ลบ</a>
                                        </td>
                                    </tr>
                        <?php 
                                }
                            }
                        } else {
                            echo "<tr><td colspan='5' class='text-center py-4 text-muted'>ตะกร้าว่างเปล่า</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            
            <?php if ($total_price > 0): ?>
            <div class="card-footer bg-white py-3">
                <div class="row align-items-center">
                    <div class="col-md-6 text-end ms-auto">
                        <h4>ราคารวมสุทธิ: <span class="text-success">฿<?php echo number_format($total_price, 2); ?></span></h4>
                        <a href="order.php" button class="btn btn-primary btn-lg mt-2 w-100">สั่งซื้อสินค้า</button></a>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
        
        <div class="mt-3">
            <a href="home.php" class="text-decoration-none">← เลือกสินค้าเพิ่มเติม</a>
        </div>
    </div>

</body>
</html>