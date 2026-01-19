<?php
session_start();
error_reporting(0);
include("includes/dbconnection.php");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Cart - ตะกร้าสินค้า</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h2>ตะกร้าสินค้าของคุณ</h2>
    <a href="index.php" class="btn btn-secondary mb-3">< กลับไปเลือกซื้อสินค้าต่อ</a>

    <form action="save_order.php" method="post">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>สินค้า</th>
                    <th>ราคาต่อชิ้น</th>
                    <th>จำนวน</th>
                    <th>ราคารวม</th>
                    <th>ลบ</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $total_price = 0;
            // วนลูปสินค้าใน Session Cart
            if(!empty($_SESSION['cart'])) {
                foreach($_SESSION['cart'] as $p_id => $qty) {
                    // ดึงข้อมูลสินค้าจาก Database โดยใช้ ID
                    $sql = "SELECT * FROM tblproduct WHERE ID = :pid";
                    $query = $dbh->prepare($sql);
                    $query->bindParam(':pid', $p_id, PDO::PARAM_INT);
                    $query->execute();
                    $row = $query->fetch(PDO::FETCH_OBJ);

                    if($row) {
                        $sum_price = $row->Pro_Price * $qty;
                        $total_price += $sum_price;
            ?>
                <tr>
                    <td>
                        <img src="admin/productimg/<?php echo $row->Pro_Image;?>" width="50"> 
                        <?php echo $row->Pro_Name;?>
                    </td>
                    <td><?php echo number_format($row->Pro_Price, 2);?></td>
                    <td><?php echo $qty;?></td> <td><?php echo number_format($sum_price, 2);?></td>
                    <td>
                        <a href="remove_cart.php?action=clear" class="btn btn-warning" onclick="return confirm('ยืนยันลบสินค้าทั้งหมด?');">ล้างตะกร้า</a>
                        <a href="remove_cart.php?pid=<?php echo $p_id;?>" class="btn btn-danger btn-sm">ลบ</a>
                    </td>
                </tr>
            <?php 
                    } // end if row
                } // end foreach
            } else {
                echo "<tr><td colspan='5' class='text-center'>ยังไม่มีสินค้าในตะกร้า</td></tr>";
            }
            ?>
                <tr>
                    <td colspan="3" align="right"><b>ยอดรวมทั้งสิ้น</b></td>
                    <td colspan="2"><b><?php echo number_format($total_price, 2);?> บาท</b></td>
                </tr>
            </tbody>
        </table>

        <?php if($total_price > 0): ?>
        <div class="card p-4 bg-light">
            <h4>รายละเอียดการจัดส่ง</h4>
            <input type="hidden" name="total_price" value="<?php echo $total_price; ?>">

            <div class="mb-3">
                <label>ชื่อผู้รับ:</label>
                <input type="text" name="customer_name" class="form-control" required value="<?php echo $_SESSION['username']; // ดึงชื่อจาก login ถ้ามี ?>">
            </div>
            <div class="mb-3">
                <label>เบอร์โทรศัพท์:</label>
                <input type="text" name="customer_phone" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>ที่อยู่จัดส่ง:</label>
                <textarea name="customer_address" class="form-control" rows="3" required></textarea>
            </div>
            
            <?php if (strlen($_SESSION['id']) > 0): ?>
                <button type="submit" name="checkout" class="btn btn-primary btn-lg w-100">
                    ยืนยันการสั่งซื้อ
                </button>
            <?php else: ?>
                <a href="login.php" class="btn btn-warning btn-lg w-100 text-white">
                    กรุณาเข้าสู่ระบบเพื่อสั่งซื้อ
                </a>
            <?php endif; ?>
        </div>
        <?php endif; ?>

    </form>
</div>

</body>
</html>