<?php
session_start();
include("includes/dbconnection.php");

// 1. เช็คว่าล็อกอินหรือยัง? ถ้ายังให้ดีดไปหน้า Login
if(!isset($_SESSION['id'])){
    echo "<script>window.location.href='login.php';</script>";
    exit();
}

// 2. ระบบบันทึกข้อมูลเมื่อกดปุ่ม Update
if(isset($_POST['update'])){
    $uid = $_SESSION['id'];
    $adminname = $_POST['adminname'];
    $email = $_POST['email'];
    $new_password = $_POST['password'];

    // เช็คว่ามีการกรอกรหัสผ่านใหม่ไหม?
    if(!empty($new_password)){
        // ถ้ากรอก -> ให้เปลี่ยนรหัสผ่านด้วย (เข้ารหัส md5)
        $pass_hash = md5($new_password);
        $sql = "UPDATE tbladmin SET AdminName=:name, Email=:email, Password=:pass WHERE ID=:uid";
        $query = $dbh->prepare($sql);
        $query->bindParam(':pass', $pass_hash, PDO::PARAM_STR);
    } else {
        // ถ้าไม่กรอก (ว่างไว้) -> อัปเดตแค่ชื่อกับอีเมล (รหัสเดิม)
        $sql = "UPDATE tbladmin SET AdminName=:name, Email=:email WHERE ID=:uid";
        $query = $dbh->prepare($sql);
    }

    $query->bindParam(':name', $adminname, PDO::PARAM_STR);
    $query->bindParam(':email', $email, PDO::PARAM_STR);
    $query->bindParam(':uid', $uid, PDO::PARAM_STR);
    $query->execute();

    echo "<script>alert('แก้ไขข้อมูลโปรไฟล์เรียบร้อยแล้ว');</script>";
    echo "<script>window.location.href='profile.php';</script>";
}

// 3. ดึงข้อมูลปัจจุบันมาแสดงในฟอร์ม
$uid = $_SESSION['id'];
$sql = "SELECT * FROM tbladmin WHERE ID=:uid";
$query = $dbh->prepare($sql);
$query->bindParam(':uid', $uid, PDO::PARAM_STR);
$query->execute();
$row = $query->fetch(PDO::FETCH_OBJ);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <title>Manage Profile</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;600&display=swap" rel="stylesheet">
  
  <style>
    body { font-family: 'Prompt', sans-serif; background-color: #f8f9fa; color: #333; }
    .profile-card {
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        padding: 40px;
        margin-top: 50px;
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
    }
    .btn-black {
        background-color: #000; color: #fff; border-radius: 50px; padding: 10px 30px;
        transition: 0.3s;
    }
    .btn-black:hover { background-color: #333; color: #fff; }
    .form-control { border-radius: 10px; padding: 12px; border: 1px solid #eee; background-color: #fdfdfd; }
    .form-control:focus { border-color: #000; box-shadow: none; }
  </style>
</head>
<body>

<nav class="navbar navbar-light bg-white shadow-sm py-3">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">CJ SHOP.</a>
    <a href="index.php" class="btn btn-outline-dark btn-sm rounded-pill px-4">กลับหน้าหลัก</a>
  </div>
</nav>

<div class="container">
    <div class="profile-card">
        <h3 class="text-center fw-bold mb-4">จัดการโปรไฟล์</h3>
        
        <form method="post">
            
            <div class="mb-3">
                <label class="form-label text-muted">Username (เปลี่ยนไม่ได้)</label>
                <input type="text" class="form-control" value="<?php echo htmlentities($row->UserName);?>" readonly style="background-color: #f0f0f0;">
            </div>

            <div class="mb-3">
                <label class="form-label">ชื่อ - นามสกุล</label>
                <input type="text" name="adminname" class="form-control" value="<?php echo htmlentities($row->AdminName);?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">อีเมล</label>
                <input type="email" name="email" class="form-control" value="<?php echo htmlentities($row->Email);?>" required>
            </div>

            <hr class="my-4 text-muted">

            <div class="mb-3">
                <label class="form-label">รหัสผ่านใหม่ <small class="text-danger">(ว่างไว้ถ้าไม่ต้องการเปลี่ยน)</small></label>
                <input type="password" name="password" class="form-control" placeholder="กรอกรหัสผ่านใหม่...">
            </div>

            <div class="text-center mt-4">
                <button type="submit" name="update" class="btn btn-black w-100">บันทึกข้อมูล</button>
            </div>

        </form>
    </div>
</div>

</body>
</html>