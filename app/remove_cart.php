<?php
session_start();

// กรณี 1: ลบทั้งหมด (Clear Cart)
if(isset($_GET['action']) && $_GET['action'] == 'clear'){
    unset($_SESSION['cart']); // ลบ Session ตะกร้าทิ้งทั้งหมด
}

// กรณี 2: ลบทีละชิ้น
else if(isset($_GET['pid'])){
    $p_id = $_GET['pid'];
    if(isset($_SESSION['cart'][$p_id])){
        unset($_SESSION['cart'][$p_id]); // ลบเฉพาะชิ้นนั้น
    }
}

echo "<script>window.location.href='cart.php';</script>";
?>