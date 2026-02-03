<?php
include('db.php');
$message = "";

if (isset($_POST['register'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $firstname = mysqli_real_escape_string($conn, $_POST['firstname']);
    $lastname = mysqli_real_escape_string($conn, $_POST['lastname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);

    $check_user = "SELECT * FROM users WHERE username = '$username'";
    $query_check = mysqli_query($conn, $check_user);

    if (mysqli_num_rows($query_check) > 0) {
        $message = '<div class="alert alert-danger">ชื่อผู้ใช้นี้ถูกใช้งานแล้ว!</div>';
    } else {
        $sql = "INSERT INTO users (username, password, firstname, lastname, email, phone, address) 
                VALUES ('$username', '$password', '$firstname', '$lastname', '$email', '$phone', '$address')";
        if (mysqli_query($conn, $sql)) {
            $message = '<div class="alert alert-success">สมัครสำเร็จ! <a href="login.php">เข้าสู่ระบบ</a></div>';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>สมัครสมาชิก</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #f4f7f6; padding-top: 50px; }
        .register-card { max-width: 700px; margin: auto; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 0 20px rgba(0,0,0,0.1); }
    </style>
</head>
<body>

<div class="container">
    <div class="register-card">
        <h2 class="text-center mb-4"><i class="fas fa-user-plus text-primary"></i> สมัครสมาชิก</h2>
        
        <?php echo $message; ?>

        <form method="post">
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">ชื่อผู้ใช้ (Username)</label>
                    <input type="text" name="username" class="form-control" placeholder="Username" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">รหัสผ่าน (Password)</label>
                    <input type="password" name="password" class="form-control" placeholder="Password" required>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">ชื่อจริง</label>
                    <input type="text" name="firstname" class="form-control" placeholder="First Name">
                </div>
                <div class="col-md-6">
                    <label class="form-label">นามสกุล</label>
                    <input type="text" name="lastname" class="form-control" placeholder="Last Name">
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-7">
                    <label class="form-label">อีเมล</label>
                    <input type="email" name="email" class="form-control" placeholder="example@email.com">
                </div>
                <div class="col-md-5">
                    <label class="form-label">เบอร์โทรศัพท์</label>
                    <input type="text" name="phone" class="form-control" placeholder="08XXXXXXXX">
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">ที่อยู่</label>
                <textarea name="address" class="form-control" rows="3" placeholder="ระบุที่อยู่ปัจจุบันของคุณ"></textarea>
            </div>

            <div class="d-grid">
                <button type="submit" name="register" class="btn btn-primary btn-lg">ลงทะเบียน</button>
            </div>

            <p class="text-center mt-3">มีบัญชีแล้ว? <a href="login.php">เข้าสู่ระบบ</a></p>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>