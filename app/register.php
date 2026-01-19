<?php
session_start();
error_reporting(0);
include("includes/dbconnection.php");
 
if(isset($_POST['submit'])){
   
    $usname = $_POST['usname'];
    $username = $_POST['username'];
    $password = md5($_POST['password']);
    $email = $_POST['email'];
 
    function checkuser($username,$email,$dbh){
        try{
            $sql = "select * from tbladmin where UserName=:username or Email=:email";
            $query=$dbh->prepare($sql);
            $query->bindParam(':username',$username, PDO::PARAM_STR);
            $query->bindParam(':email',$email, PDO::PARAM_STR);
            $query->execute();
            
            if($query->rowCount() > 0){
                return 1;
            }else{
                return 0;
            }
        }catch(PDOException $e){
            exit("Error: ".$e->getMessage());
        }
    }
   
    $checkuser_ok = checkuser($username,$email,$dbh); // 1=มีผู้ใช้ 0=ไม่มี
 
    if($checkuser_ok==0){
        $sql = "INSERT INTO tbladmin (AdminName, UserName, Password, Email)
                VALUES (:adminname, :username, :password, :email)";
        $query=$dbh->prepare($sql);
        $query->bindParam(':adminname',$usname, PDO::PARAM_STR);
        $query->bindParam(':username',$username, PDO::PARAM_STR);
        $query->bindParam(':password',$password, PDO::PARAM_STR);
        $query->bindParam(':email',$email, PDO::PARAM_STR);
        $query->execute();
        
        $LastInsertId =$dbh->lastInsertId();
        
        if($LastInsertId>0){
            echo "<script>alert('ลงทะเบียนเรียบร้อยแล้ว! กรุณาเข้าสู่ระบบ')</script>";
            echo "<script>window.location.href= 'login.php' </script>";
        }else{
            echo "<script>alert('เกิดข้อผิดพลาด โปรดลองอีกครั้ง')</script>";
        }
    }else{
        echo "<script>alert('มีชื่อผู้ใช้หรืออีเมลนี้ในระบบแล้ว')</script>";
    }      
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<title>สมัครสมาชิก - CJ Shop</title>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;600&display=swap" rel="stylesheet">

<style>
    body {
        font-family: 'Prompt', sans-serif;
        background-color: #f0f2f5; /* สีพื้นหลังเดียวกับ Login */
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px 0; /* เว้นขอบบนล่างหน่อยกันติดจอ */
    }
    .register-card {
        background: #fff;
        padding: 40px;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        width: 100%;
        max-width: 450px; /* กว้างกว่า Login นิดนึงเพราะข้อมูลเยอะกว่า */
    }
    .brand-title {
        font-weight: 600;
        font-size: 1.5rem;
        text-align: center;
        margin-bottom: 10px;
        color: #333;
    }
    .sub-title {
        text-align: center;
        color: #777;
        margin-bottom: 30px;
        font-size: 0.9rem;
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
        border-color: #000;
    }
    .btn-register {
        background-color: #000;
        color: #fff;
        border-radius: 50px;
        padding: 12px;
        font-weight: 500;
        width: 100%;
        margin-top: 10px;
        transition: 0.3s;
    }
    .btn-register:hover {
        background-color: #333;
        transform: translateY(-2px);
    }
    .login-link {
        text-align: center;
        margin-top: 25px;
        font-size: 0.9rem;
    }
    .login-link a {
        color: #000;
        text-decoration: none;
        font-weight: 600;
    }
    .login-link a:hover {
        text-decoration: underline;
    }
</style>
</head>
<body>

<div class="register-card">
    <div class="brand-title">Create Account</div>
    <p class="sub-title">กรอกข้อมูลเพื่อสมัครสมาชิกใหม่</p>
    
    <form action="register.php" method="post">
        
        <div class="form-floating mb-3">
            <input type="text" class="form-control" id="usname" placeholder="Name" name="usname" required>
            <label for="usname">ชื่อ - นามสกุล</label>
        </div>

        <div class="form-floating mb-3">
            <input type="email" class="form-control" id="email" placeholder="Email" name="email" required>
            <label for="email">อีเมล (Email)</label>
        </div>

        <div class="form-floating mb-3">
            <input type="text" class="form-control" id="username" placeholder="Username" name="username" required>
            <label for="username">ชื่อผู้ใช้ (Username)</label>
        </div>

        <div class="form-floating mb-4">
            <input type="password" class="form-control" id="password" placeholder="Password" name="password" required>
            <label for="password">รหัสผ่าน (Password)</label>
        </div>

        <button type="submit" class="registerbtn btn-register" name="submit">สมัครสมาชิก</button>

        <div class="login-link">
            มีบัญชีผู้ใช้อยู่แล้ว? <a href="login.php">เข้าสู่ระบบ</a>
        </div>
        
    </form>
</div>

</body>
</html>