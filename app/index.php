<?php 
session_start();
error_reporting(0);
include("includes/dbconnection.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>CJShop - Minimal Store</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  
  <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;600&display=swap" rel="stylesheet">

  <style>
    /* 1. ตั้งค่าฟอนต์ทั้งเว็บ */
    body {
        font-family: 'Prompt', sans-serif;
        background-color: #f8f9fa;
        color: #333;
    }

    /* 2. ปรับ Navbar ให้คลีน */
    .navbar {
        background-color: #fff !important;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        padding: 15px 0;
    }
    .navbar-brand {
        font-weight: 600;
        letter-spacing: 1px;
        color: #000 !important;
    }
    .nav-link {
        color: #555 !important;
        font-weight: 400;
    }
    .nav-link:hover {
        color: #000 !important;
    }

    /* 3. Hero Section */
    .hero-section {
        padding: 80px 0;
        background-color: #fff;
        text-align: center;
        margin-bottom: 40px;
    }
    .hero-title {
        font-size: 3rem;
        font-weight: 600;
        letter-spacing: -1px;
    }
    .hero-subtitle {
        color: #777;
        font-weight: 300;
        font-size: 1.2rem;
    }

    /* 4. Product Card */
    .product-card {
        background: #fff;
        border: none;
        border-radius: 12px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        height: 100%;
        overflow: hidden;
    }
    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    .card-body {
        padding: 20px;
        text-align: center;
    }
    .pro-title {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 10px;
        height: 50px;
        overflow: hidden;
    }
    .btn-minimal {
        background-color: #000;
        color: #fff;
        border-radius: 50px;
        padding: 8px 25px;
        font-size: 0.9rem;
        transition: all 0.3s;
    }
    .btn-minimal:hover {
        background-color: #333;
        color: #fff;
        transform: scale(1.05);
    }

    /* 5. เมนูหมวดหมู่ */
    .list-group-item {
        border: none;
        padding: 12px 20px;
        background-color: transparent;
        font-size: 1rem;
        color: #555;
    }
    .list-group-item:hover, .list-group-item.active {
        background-color: #fff;
        color: #000;
        font-weight: 600;
        border-left: 3px solid #000;
    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-sm navbar-light sticky-top">
  <div class="container">
    <a class="navbar-brand" href="index.php">CJ SHOP.</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mynavbar">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mynavbar">
      <ul class="navbar-nav ms-auto"> 
        <?php if(isset($_SESSION['username']) && $_SESSION['username'] != ""): ?>
            <li class="nav-item">
                <a class="nav-link fw-bold text-dark" href="profile.php">
                    <i class="fas fa-user-circle"></i> สวัสดี, <?php echo $_SESSION['username']; ?>
                </a>
            </li>
            <li class="nav-item"><a class="nav-link" href="cart.php">ตะกร้าสินค้า</a></li>
            <li class="nav-item"><a class="nav-link text-danger" href="logout.php">Logout</a></li>
        <?php else: ?>
            <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
            <li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<div class="hero-section">
    <div class="container">
        <?php if(isset($_SESSION['id']) && !empty($_SESSION['id'])) { 
    // ถ้าล็อกอินแล้ว: ดึงชื่อมาแสดง
    $uid = $_SESSION['id'];
    $sql_u = "SELECT AdminName, UserName FROM tbladmin WHERE ID=:uid";
    $query_u = $dbh->prepare($sql_u);
    $query_u->bindParam(':uid', $uid, PDO::PARAM_STR);
    $query_u->execute();
    $result_u = $query_u->fetch(PDO::FETCH_OBJ);
    
    // เลือกชื่อที่จะโชว์ (ถ้ามีชื่อจริงใช้ชื่อจริง ถ้าไม่มีใช้ username)
    $show_name = ($result_u && $result_u->AdminName) ? $result_u->AdminName : (($result_u) ? $result_u->UserName : "Member");
?>
    <h1 style="font-weight: bold;">Welcome, <?php echo htmlentities($show_name); ?></h1>

<?php } else { ?>
    
    <h1>Simple & Minimal</h1>

<?php } ?>
        <p class="hero-subtitle">Discover the best snacks and drinks for your daily life.</p>
    </div>
</div>

<div class="container mb-5">
  <div class="row">
    
    <div class="col-md-3 mb-4">
      <div class="p-3 bg-white rounded shadow-sm">
          <h5 class="mb-3 font-weight-bold" style="padding-left: 20px;">Categories</h5>
          <div class="list-group list-group-flush">
            <a href="index.php" class="list-group-item list-group-item-action">All Products</a>
            <?php
                $sql = "SELECT * FROM tblcategory";
                $query=$dbh->prepare($sql);
                $query->execute();
                $result = $query->fetchAll(PDO::FETCH_OBJ);
                if($query->rowCount() > 0){
                    foreach($result as $row){
            ?>
                <a href="index.php?catid=<?php echo $row->ID?>" class="list-group-item list-group-item-action">
                    <?php echo $row->NameCategory?>
                </a>
            <?php }} ?>
          </div>
      </div>
    </div>

    <div class="col-md-9">
      <div class="row">
        <?php
          if(isset($_GET["catid"])){
            $catid = $_GET["catid"];
            // ✅ แก้ SQL: เพิ่ม tblproduct.Pro_Total as ptotal
            $sql = "SELECT tblproduct.ID as pid, tblcategory.NameCategory as namecat, tblproduct.Pro_Name as pname, tblproduct.Pro_Price as pprice, tblproduct.Pro_Image as pimg, tblproduct.Pro_Total as ptotal
                    FROM tblproduct 
                    INNER JOIN tblcategory ON tblproduct.ID_Category = tblcategory.ID 
                    WHERE tblproduct.ID_Category=:catid";
            $query=$dbh->prepare($sql);
            $query->bindParam(':catid',$catid, PDO::PARAM_STR);
          } else {
             // ✅ แก้ SQL: เพิ่ม tblproduct.Pro_Total as ptotal
             $sql = "SELECT tblproduct.ID as pid, tblcategory.NameCategory as namecat, tblproduct.Pro_Name as pname, tblproduct.Pro_Price as pprice, tblproduct.Pro_Image as pimg, tblproduct.Pro_Total as ptotal 
                    FROM tblproduct 
                    INNER JOIN tblcategory ON tblproduct.ID_Category = tblcategory.ID";
             $query=$dbh->prepare($sql);
          }
          
          $query->execute();
          $result = $query->fetchAll(PDO::FETCH_OBJ);
          
          if($query->rowCount() > 0){
            foreach($result as $row){
        ?>
            <div class="col-sm-6 col-lg-4 mb-4">
                <div class="product-card shadow-sm">
                    <div class="p-4 d-flex align-items-center justify-content-center" style="height: 250px; background: #fff;">
                        <img 
                            src="admin/productimg/<?php echo htmlentities($row->pimg);?>" 
                            style="width: 100%; height: 100%; object-fit: contain;" 
                            alt="<?php echo htmlentities($row->pname);?>"
                        >
                    </div>
                    
                    <div class="card-body">
                        <small class="text-muted text-uppercase"><?php echo $row->namecat?></small>
                        <h5 class="pro-title"><?php echo htmlentities($row->pname)?></h5>
                        <p class="text-dark fw-bold mb-1">฿<?php echo number_format($row->pprice, 2)?></p>
                        
                        <p class="mb-3" style="font-size: 0.85rem; color: #777;">
                            <?php 
                                if($row->ptotal > 0){
                                    echo "คงเหลือ: <span class='text-dark fw-bold'>" . $row->ptotal . "</span> ชิ้น";
                                } else {
                                    echo "<span class='text-danger fw-bold'>สินค้าหมด (Out of Stock)</span>";
                                }
                            ?>
                        </p>
                        
                        <?php if($row->ptotal > 0): ?>
                            <form action="add_cart.php" method="post" class="d-flex gap-2">
                                <input type="hidden" name="proid" value="<?php echo $row->pid?>">
                                
                                <input type="number" name="quantity" class="form-control text-center" value="1" min="1" max="<?php echo $row->ptotal?>" style="width: 70px;">
                                
                                <button type="submit" class="btn btn-minimal flex-grow-1">
                                    Add
                                </button>
                            </form>
                        <?php else: ?>
                            <button class="btn btn-secondary w-100" disabled style="cursor: not-allowed; opacity: 0.6;">
                                Sold Out
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php
            }
          } else {
              echo "<div class='col-12 text-center py-5'><p class='text-muted'>ไม่พบสินค้าในหมวดหมู่นี้</p></div>";
          }
        ?>
      </div>
    </div>

  </div>
</div>

<div class="mt-5 p-4 bg-white text-center shadow-sm">
  <p class="mb-0 text-muted" style="font-size: 0.9rem;">&copy; 2026 CJ Shop. All rights reserved. <br> Created by Thirawat Klawkla</p>
</div>

</body>
</html>