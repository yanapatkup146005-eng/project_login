<?php
session_start();
include('db.php');

// ถ้าผู้ใช้ล็อกอินค้างไว้อยู่แล้ว ให้ส่งไปหน้า index.php ทันที ไม่ต้องให้ล็อกอินซ้ำ
if (isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

$error = ""; // ตัวแปรสำหรับเก็บข้อความแจ้งเตือน

if (isset($_POST['login'])) {
    // ใช้ mysqli_real_escape_string เพื่อป้องกัน SQL Injection เบื้องต้น
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username = '$username'";
    $result = mysqli_query($conn, $sql);
    
    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        
        // ตรวจสอบรหัสผ่านที่ Hash ไว้
        if (password_verify($password, $user['password'])) {
            // สร้าง Session เก็บชื่อผู้ใช้
            $_SESSION['username'] = $user['username'];
            
            // ส่งไปหน้าแรก
            header("Location: index.php");
            exit();
        } else {
            $error = "รหัสผ่านไม่ถูกต้อง";
        }
    } else {
        $error = "ไม่พบชื่อผู้ใช้นี้";
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบ - My System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            height: 100vh;
            display: flex;
            align-items: center;
        }
        .login-container {
            max-width: 400px;
            width: 100%;
        }
        .card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .btn-primary {
            background-color: #667eea;
            border: none;
            padding: 12px;
            border-radius: 10px;
            transition: all 0.3s;
        }
        .btn-primary:hover {
            background-color: #5a6fd6;
            transform: translateY(-2px);
        }
        .form-control {
            padding: 12px;
            border-radius: 10px;
        }
        .login-icon {
            font-size: 50px;
            color: #667eea;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<div class="container login-container">
    <div class="card p-4">
        <div class="card-body text-center">
            <div class="login-icon">
                <i class="fas fa-user-circle"></i>
            </div>
            <h3 class="card-title mb-4 fw-bold">เข้าสู่ระบบ</h3>

            <?php if($error != ""): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i> <?php echo $error; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <form method="post">
                <div class="mb-3 text-start">
                    <label class="form-label">ชื่อผู้ใช้</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="fas fa-user"></i></span>
                        <input type="text" name="username" class="form-control" placeholder="กรอกชื่อผู้ใช้" required>
                    </div>
                </div>

                <div class="mb-4 text-start">
                    <label class="form-label">รหัสผ่าน</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="fas fa-lock"></i></span>
                        <input type="password" name="password" class="form-control" placeholder="กรอกรหัสผ่าน" required>
                    </div>
                </div>

                <button type="submit" name="login" class="btn btn-primary w-100 fw-bold mb-3">
                    เข้าสู่ระบบ <i class="fas fa-sign-in-alt ms-2"></i>
                </button>
            </form>

            <div class="mt-3">
                <p class="text-muted small">ยังไม่มีบัญชีใช่หรือไม่? <a href="register.php" class="text-decoration-none fw-bold">สมัครสมาชิก</a></p>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>