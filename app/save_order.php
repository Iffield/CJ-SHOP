<?php
session_start();
include("includes/dbconnection.php");

if (strlen($_SESSION['id']) == 0) {
    // ถ้ายังไม่ล็อกอิน ให้แจ้งเตือนและดีดไปหน้า Login
    echo "<script>alert('กรุณาเข้าสู่ระบบก่อนทำการสั่งซื้อ');</script>";
    echo "<script>window.location.href='login.php';</script>";
    exit(); // จบการทำงานทันที ไม่ให้รันโค้ดด้านล่างต่อ
}
// ... (ส่วนเช็ค Login โค้ดเดิม) ...

if(isset($_POST['checkout']) && !empty($_SESSION['cart'])){
    try {
        $user_id = $_SESSION['id']; 
        $total = $_POST['total_price'];
        
        // 1. บันทึกหัวบิล
        $sql = "INSERT INTO tblorder (ID_User, Order_Total, Order_Status) VALUES (:uid, :total, 'Pending')";
        $query = $dbh->prepare($sql);
        $query->bindParam(':uid', $user_id);
        $query->bindParam(':total', $total);
        $query->execute();
        
        $order_id = $dbh->lastInsertId(); // ได้เลขที่ใบสั่งซื้อ

        // 2. วนลูปบันทึกรายการสินค้า + ตัดสต็อก
        foreach($_SESSION['cart'] as $p_id => $qty) {
            
            // --- ดึงราคาสินค้า ---
            $sql_price = "SELECT Pro_Price FROM tblproduct WHERE ID = :pid";
            $q_price = $dbh->prepare($sql_price);
            $q_price->bindParam(':pid', $p_id);
            $q_price->execute();
            $row_price = $q_price->fetch(PDO::FETCH_OBJ);
            $unit_price = $row_price->Pro_Price;

            // --- A. บันทึกลง tblorder_detail ---
            $sql2 = "INSERT INTO tblorder_detail (ID_Order, ID_Product, Quantity, Unit_Price) VALUES (:oid, :pid, :qty, :price)";
            $query2 = $dbh->prepare($sql2);
            $query2->bindParam(':oid', $order_id);
            $query2->bindParam(':pid', $p_id);
            $query2->bindParam(':qty', $qty);
            $query2->bindParam(':price', $unit_price);
            $query2->execute();

            // --- B. ตัดสต็อกสินค้า (เพิ่มส่วนนี้เข้าไป) ---
            $sql3 = "UPDATE tblproduct SET Pro_Total = Pro_Total - :qty WHERE ID = :pid";
            $query3 = $dbh->prepare($sql3);
            $query3->bindParam(':qty', $qty); // จำนวนที่ซื้อ
            $query3->bindParam(':pid', $p_id); // รหัสสินค้า
            $query3->execute();
        }

        // 3. ล้างตะกร้า
        unset($_SESSION['cart']);

        echo "<script>alert('สั่งซื้อสำเร็จ! และตัดสต็อกเรียบร้อย'); window.location.href='index.php';</script>";

    } catch(PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>