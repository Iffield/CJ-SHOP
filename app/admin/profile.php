<?php
session_start();
error_reporting(0);
include("include/dbconnection.php");

// เช็คว่าล็อกอินหรือยัง
if (strlen($_SESSION['adid'])==0) {
  header('location:../login.php');
  exit();
} else {
    // โค้ดสำหรับอัปเดตข้อมูล
    if(isset($_POST['submit'])){
        $adminid = $_SESSION['adid'];
        $AName = $_POST['adminname'];
        $mobno = $_POST['mobilenumber']; // ถ้าใน DB ไม่มี column นี้ ลบออกได้
        $email = $_POST['email'];

        $sql = "UPDATE tbladmin SET AdminName=:adminname, Email=:email WHERE ID=:aid";
        $query = $dbh->prepare($sql);
        $query->bindParam(':adminname',$AName,PDO::PARAM_STR);
        $query->bindParam(':email',$email,PDO::PARAM_STR);
        $query->bindParam(':aid',$adminid,PDO::PARAM_STR);
        $query->execute();

        echo "<script>alert('แก้ไขข้อมูลโปรไฟล์เรียบร้อยแล้ว');</script>";
        echo "<script>window.location.href='profile.php'</script>";
    }
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Profile</title>
    <link rel="stylesheet" href="vendors/simple-line-icons/css/simple-line-icons.css">
    <link rel="stylesheet" href="vendors/flag-icon-css/css/flag-icon.min.css">
    <link rel="stylesheet" href="vendors/css/vendor.bundle.base.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container-scroller">
        <?php include_once('include/header.php');?>
        
        <div class="container-fluid page-body-wrapper">
            <?php include_once('include/sidebar.php');?>
            
            <div class="main-panel">
                <div class="content-wrapper">
                    <div class="page-header">
                        <h3 class="page-title"> Admin Profile </h3>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Admin Profile</li>
                            </ol>
                        </nav>
                    </div>

                    <div class="row">
                        <div class="col-12 grid-margin stretch-card">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">แก้ไขข้อมูลส่วนตัว</h4>
                                    
                                    <form class="forms-sample" method="post">
                                        <?php
                                            $adminid = $_SESSION['adid'];
                                            $sql = "SELECT * FROM tbladmin WHERE ID=:aid";
                                            $query = $dbh->prepare($sql);
                                            $query->bindParam(':aid',$adminid,PDO::PARAM_STR);
                                            $query->execute();
                                            $results = $query->fetchAll(PDO::FETCH_OBJ);
                                            if($query->rowCount() > 0){
                                                foreach($results as $row){
                                        ?>
                                        
                                        <div class="form-group">
                                            <label for="exampleInputName1">ชื่อผู้ดูแลระบบ (Admin Name)</label>
                                            <input type="text" class="form-control" name="adminname" value="<?php echo $row->AdminName;?>" required='true'>
                                        </div>

                                        <div class="form-group">
                                            <label for="exampleInputEmail3">ชื่อผู้ใช้ (User Name)</label>
                                            <input type="text" class="form-control" name="username" value="<?php echo $row->UserName;?>" readonly="">
                                        </div>

                                        <div class="form-group">
                                            <label for="exampleInputPassword4">เบอร์โทรศัพท์</label>
                                            <input type="text" class="form-control" name="mobilenumber" value="<?php echo $row->MobileNumber;?>" placeholder="ถ้าไม่มีให้เว้นว่าง">
                                        </div>

                                        <div class="form-group">
                                            <label for="exampleInputCity1">อีเมล (Email)</label>
                                            <input type="email" class="form-control" name="email" value="<?php echo $row->Email;?>" required='true'>
                                        </div>

                                        <div class="form-group">
                                            <label for="exampleInputCity1">วันที่ลงทะเบียน</label>
                                            <input type="text" class="form-control" readonly="true" value="<?php echo $row->AdminRegdate;?>">
                                        </div>

                                        <?php }} ?>
                                        
                                        <button type="submit" class="btn btn-primary mr-2" name="submit">บันทึกการแก้ไข</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php include_once('include/footer.php');?>
            </div>
        </div>
    </div>

    <script src="vendors/js/vendor.bundle.base.js"></script>
    <script src="js/off-canvas.js"></script>
    <script src="js/misc.js"></script>
</body>
</html>
<?php } ?>