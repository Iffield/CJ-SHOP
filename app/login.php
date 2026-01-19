<?php 
session_start();
error_reporting(0);
include("includes/dbconnection.php");
 
if(isset($_POST['login'])){ 
    $username = $_POST['username'];
    $password = md5($_POST['password']);
 
    $sql = "SELECT ID,UserName,Password,Status FROM tbladmin WHERE UserName=:adname AND Password =:adpass";
    $query=$dbh->prepare($sql);
    $query->bindParam(':adname',$username, PDO::PARAM_STR);
    $query->bindParam(':adpass',$password, PDO::PARAM_STR);
    $query->execute();
 
    $result = $query->fetch(PDO::FETCH_OBJ);
    if($query->rowCount() > 0){
        
        // เก็บ ID ลง Session (ตามที่เราแก้ไปรอบที่แล้ว)
        $_SESSION['id'] = $result->ID;
        
        $_SESSION['username'] = $result->UserName;
        $_SESSION['adid'] = $result->ID;
        $_SESSION['status'] = $result -> Status;

        if($_SESSION['status'] == 1){
            echo "<script type='text/javascript'> document.location = 'index.php';  </script>";
        }else{
            echo "<script type='text/javascript'> document.location = 'admin/dashboard.php';  </script>";
        }

    }else{
        echo "<script>alert('ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง');</script>";
    }
}
?>
 
<!DOCTYPE html>
<html lang="en">
<head>
<title>เข้าสู่ระบบ - CJ Shop</title>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;600&display=swap" rel="stylesheet">

<style>
    body {
        font-family: 'Prompt', sans-serif;
        background-color: #f0f2f5; /* สีพื้นหลังเทาอ่อนสบายตา */
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .login-card {
        background: #fff;
        padding: 40px;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08); /* เงาฟุ้งๆ */
        width: 100%;
        max-width: 400px; /* จำกัดความกว้างไม่ให้ยืดเกินไป */
    }
    .brand-title {
        font-weight: 600;
        font-size: 1.5rem;
        text-align: center;
        margin-bottom: 30px;
        color: #333;
    }
    .form-control {
        border-radius: 10px;
        padding: 12px 15px;
        background-color: #f9f9f9;
        border: 1px solid #eee;
    }
    .form-control:focus {
        background-color: #fff;
        box-shadow: none;
        border-color: #000; /* คลิกแล้วขอบดำ */
    }
    .btn-login {
        background-color: #000;
        color: #fff;
        border-radius: 50px;
        padding: 12px;
        font-weight: 500;
        width: 100%;
        margin-top: 20px;
        transition: 0.3s;
    }
    .btn-login:hover {
        background-color: #333;
        transform: translateY(-2px); /* ลอยขึ้นนิดนึงตอนชี้ */
    }
    .back-link {
        text-align: center;
        margin-top: 20px;
        font-size: 0.9rem;
    }
    .back-link a {
        color: #777;
        text-decoration: none;
    }
    .back-link a:hover {
        color: #000;
        text-decoration: underline;
    }
</style>
</head>
<body>
 
<div class="login-card">
    <div class="brand-title">Login</div>
    
    <form action="login.php" method="post" name="login">
        
        <div class="form-floating mb-3">
            <input type="text" class="form-control" id="username" placeholder="Username" name="username" required>
            <label for="username">ชื่อผู้ใช้ (Username)</label>
        </div>
        
        <div class="form-floating mb-3">
            <input type="password" class="form-control" id="password" placeholder="Password" name="password" required>
            <label for="password">รหัสผ่าน (Password)</label>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label text-secondary" style="font-size: 0.9rem;" for="remember">
                    จดจำฉันไว้
                </label>
            </div>
        </div>

        <button type="submit" class="btn btn-login" name="login">เข้าสู่ระบบ</button>

        <div class="back-link">
            ยังไม่มีบัญชี? <a href="register.php">สมัครสมาชิก</a> <br>
            <a href="index.php" class="mt-2 d-inline-block text-muted">< กลับหน้าหลัก</a>
        </div>
    </form>
</div>
 
</body>
</html>