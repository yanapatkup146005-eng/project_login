<?php
session_start();
include('db.php'); // ใช้ไฟล์เชื่อมต่อฐานข้อมูลจาก db.php

// ตรวจสอบการเข้าสู่ระบบ
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// 1. ดึงข้อมูลผู้ใช้ที่ Login อยู่ (เปลี่ยนชื่อตัวแปรเป็น $user_result)
$user_now = $_SESSION['username'];
$sql_user = "SELECT * FROM users WHERE username = '$user_now'";
$user_result = mysqli_query($conn, $sql_user);
$user_data = mysqli_fetch_assoc($user_result);

// 2. ดึงข้อมูลสินค้า (เปลี่ยนชื่อตัวแปรเป็น $product_result)
$sql_products = "SELECT * FROM products";
$product_result = mysqli_query($conn, $sql_products);

// จัดการการ Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shoe Store - ร้านขายรองเท้า</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .product-card { transition: transform 0.3s; border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .product-card:hover { transform: translateY(-5px); }
        .card-img-top { height: 200px; object-fit: cover; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 shadow">
    <div class="container">
        <a class="navbar-brand fw-bold" href="home.php">
            <i class="bi bi-shop"></i> 👟 Shoe Store
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <div class="dropdown-center">
  <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
    จัดการบัญชี
  </button>
  <ul class="dropdown-menu">
    <li><a class="dropdown-item" href="my_order.php">ประวัติการสั่งซื้อ</a></li>
    <li><a class="dropdown-item" href="home.php?logout=1" onclick="return confirm('คุณต้องการออกจากระบบใช่หรือไม่?')">ออกจากระบบ</a></li>
    <li><a class="dropdown-item" href="profile.php">บัญชีผู้ใช้ส่วนตัว</a></li>
  </ul>
</div>
                
                <<li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="bi bi-border-width"></i>
    </a>
    <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="navbarDropdown">
        <li>
            <a class="dropdown-item" href="my_order.php">
                <i class="bi bi-clock-history me-2"></i> ประวัติการสั่งซื้อ
            </a>
        </li>
        <li><hr class="dropdown-divider"></li>
        <li>
            <a class="dropdown-item text-danger" href="home.php?logout=1" onclick="return confirm('คุณต้องการออกจากระบบใช่หรือไม่?')">
                <i class="bi bi-box-arrow-right me-2"></i> ออกจากระบบ
            </a>
        </li>
    </ul>
</li>
                
            </ul>
        </div>
    </div>
</nav>

    <div class="container">
        <h1 class="text-center mb-5">รองเท้ามาใหม่</h1>
        
        <div class="row row-cols-1 row-cols-md-3 row-cols-lg-4 g-4">
            <?php while($product = mysqli_fetch_assoc($product_result)): ?>
                <div class="col">
                    <div class="card h-100 product-card">
                        <img src="image/<?php echo $product['image']; ?>" class="card-img-top" alt="shoe">
                        <div class="card-body text-center">
                            <h5 class="card-title"><?php echo $product['name']; ?></h5>
                            <p class="card-text text-muted small"><?php echo $product['description']; ?></p>
                            <p class="card-text fw-bold text-primary fs-5">
                                ฿<?php echo number_format($product['price'], 2); ?>
                            </p>
                        </div>
                        <div class="card-footer bg-transparent border-0 pb-3">
                            <a href="cart.php?action=add&id=<?php echo $product['id']; ?>" class="btn btn-success w-100">
                                🛒 เพิ่มลงตะกร้า
                            </a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>