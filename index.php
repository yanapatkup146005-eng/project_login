<?php
session_start();
include('db.php');

// ตรวจสอบการเข้าสู่ระบบ
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// ดึงข้อมูลผู้ใช้ปัจจุบัน
$user_now = $_SESSION['username'];
$sql = "SELECT * FROM users WHERE username = '$user_now'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

// จัดการการ Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php"); // เปลี่ยนจาก login.php เป็นหน้าสำเร็จ
    exit();
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - ระบบจัดการสมาชิก</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .navbar-brand { font-weight: bold; color: #007bff !important; }
        .profile-card { border: none; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); }
        .welcome-text { color: #333; margin-bottom: 20px; }
        .info-label { font-weight: bold; color: #6c757d; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand" href="#"><i class="fas fa-user-shield"></i> MY ACCOUT</a>
        <div class="ms-auto">
            <span class="navbar-text me-3">
                ยินดีต้อนรับ, <strong><?php echo $row['username']; ?></strong>
            </span>
            <a href="#" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#logoutModal">
    <i class="fas fa-sign-out-alt"></i> ออกจากระบบ
</a>

<div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title" id="logoutModalLabel"><i class="fas fa-exclamation-triangle"></i> ยืนยันการออกจากระบบ</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center p-4">
        <h4 class="mb-3">คุณแน่ใจหรือไม่?</h4>
        <p class="text-muted">คุณกำลังจะออกจากระบบจัดการสมาชิก หากต้องการเข้าใช้งานอีกครั้งต้องทำการล็อกอินใหม่</p>
      </div>
      <div class="modal-footer justify-content-center border-0 pb-4">
        <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">ยกเลิก</button>
        <a href="index.php?logout=1" class="btn btn-danger px-4">ยืนยัน ออกจากระบบ</a>
      </div>
    </div>
  </div>
</div>
</nav>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h2 class="welcome-text text-center">ข้อมูลส่วนตัวของคุณ</h2>
            
            <div class="card profile-card p-4 mb-4">
                <div class="card-body">
                    <h5 class="card-title border-bottom pb-3 mb-4"><i class="fas fa-id-card text-primary"></i> ข้อมูลส่วนตัวของคุณ</h5>
                    
                    <div class="row mb-3">
                        <div class="col-sm-4 info-label">ชื่อ-นามสกุล:</div>
                        <div class="col-sm-8"><?php echo $row['firstname'] . " " . $row['lastname']; ?></div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-sm-4 info-label">อีเมล:</div>
                        <div class="col-sm-8"><?php echo $row['email'] ?: '-'; ?></div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-sm-4 info-label">เบอร์โทรศัพท์:</div>
                        <div class="col-sm-8"><?php echo $row['phone'] ?: '-'; ?></div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-sm-4 info-label">ที่อยู่:</div>
                        <div class="col-sm-8 text-muted"><?php echo nl2br($row['address']) ?: '-'; ?></div>
                    </div>
                </div>
            </div>

            <div class="row text-center">
                <div class="col-md-4 mb-3">
                    <a href="#" class="btn btn-primary w-100 py-3 rounded-4 shadow-sm">
                        <i class="fas fa-edit d-block mb-2 fa-2x"></i> แก้ไขข้อมูล
                    </a>
                </div>
                <div class="col-md-4 mb-3">
                    <a href="#" class="btn btn-success w-100 py-3 rounded-4 shadow-sm">
                        <i class="fas fa-key d-block mb-2 fa-2x"></i> เปลี่ยนรหัสผ่าน
                    </a>
                </div>
                <div class="col-md-4 mb-3">
                    <a href="#" class="btn btn-info text-white w-100 py-3 rounded-4 shadow-sm">
                        <i class="fas fa-list d-block mb-2 fa-2x"></i> กิจกรรมล่าสุด
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>