<?php
session_start();
include('db.php');

// ตรวจสอบการเข้าสู่ระบบ
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$user_now = $_SESSION['username'];
$msg = "";

// จัดการการอัปเดตข้อมูลเมื่อมีการกดปุ่มบันทึก
if (isset($_POST['update_profile'])) {
    // รับค่าให้ตรงกับชื่อคอลัมน์ใน users.sql
    $fname = isset($_POST['firstname']) ? mysqli_real_escape_string($conn, $_POST['firstname']) : '';
    $lname = isset($_POST['lastname']) ? mysqli_real_escape_string($conn, $_POST['lastname']) : '';
    $email = isset($_POST['email']) ? mysqli_real_escape_string($conn, $_POST['email']) : '';
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);

    // SQL Update ให้ตรงกับโครงสร้างเดิมของคุณ
    $sql_update = "UPDATE users SET 
                    firstname = '$fname', 
                    lastname = '$lname',    
                    email = '$email',
                    phone = '$phone', 
                    address = '$address' 
                  WHERE username = '$user_now'";

    if (mysqli_query($conn, $sql_update)) {
        $msg = "<div class='alert alert-success'>บันทึกข้อมูลสำเร็จ!</div>";
    } else {
        $msg = "<div class='alert alert-danger'>เกิดข้อผิดพลาด: " . mysqli_error($conn) . "</div>";
    }
}

// ดึงข้อมูลล่าสุดมาแสดงในฟอร์ม
$sql_user = "SELECT * FROM users WHERE username = '$user_now'";
$user_result = mysqli_query($conn, $sql_user);
$user_data = mysqli_fetch_assoc($user_result);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>โปรไฟล์ของฉัน - Shoe Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="home.php">👟 Shoe Store</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="home.php">กลับหน้าหลัก</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3 text-center">
                        <h4 class="mb-0"><i class="bi bi-person-gear"></i> จัดการบัญชีผู้ใช้</h4>
                    </div>
                    <div class="card-body p-4">
                        <?php echo $msg; ?>
                        
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label text-muted small">ชื่อผู้ใช้ (Username)</label>
                                <input type="text" class="form-control bg-light" value="<?php echo $user_data['username']; ?>" readonly>
                                <div class="form-text">ชื่อผู้ใช้ไม่สามารถแก้ไขได้</div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">ชื่อ</label>
                                <input type="text" name="firstname" class="form-control" 
                                       value="<?php echo htmlspecialchars($user_data['firstname'] ?? ''); ?>" placeholder="สมชาย">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">นามสกุล</label>
                                <input type="text" name="lastname" class="form-control" 
                                       value="<?php echo htmlspecialchars($user_data['lastname'] ?? ''); ?>" placeholder="ใจดี">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">เบอร์โทรศัพท์</label>
                                <input type="text" name="phone" class="form-control" 
                                       value="<?php echo htmlspecialchars($user_data['phone'] ?? ''); ?>" placeholder="08x-xxx-xxxx">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">email</label>
                                <input type="text" name="email" class="form-control" 
                                       value="<?php echo htmlspecialchars($user_data['email'] ?? ''); ?>" placeholder="email.gmail.com">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">ที่อยู่จัดส่งเริ่มต้น</label>
                                <textarea name="address" class="form-control" rows="4" 
                                          placeholder="เลขที่บ้าน, ถนน, แขวง, เขต..."><?php echo htmlspecialchars($user_data['address'] ?? ''); ?></textarea>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" name="update_profile" class="btn btn-primary">
                                    <i class="bi bi-save"></i> บันทึกข้อมูล
                                </button>
                                <a href="home.php" class="btn btn-link text-muted">ยกเลิก</a>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card mt-4 shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="text-danger"><i class="bi bi-shield-lock"></i> ความปลอดภัย</h6>
                        <p class="small text-muted mb-0">คุณสามารถเปลี่ยนรหัสผ่านได้ที่นี่ (กำลังพัฒนา)</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>