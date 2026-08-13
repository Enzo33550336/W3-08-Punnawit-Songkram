<?php
include "connect.php";

$id = $_GET['id'] ?? '';

if (!empty($id)) {
    // 1. เช็กว่าคอลัมน์ PK ในฐานข้อมูลชื่ออะไร (order_id / orders_id / id)
    $id_col = 'order_id'; // ค่าเริ่มต้นตามโครงสร้าง DB จริงของคุณ
    
    $check_orders_id = mysqli_query($con, "SHOW COLUMNS FROM `orders` LIKE 'orders_id'");
    if ($check_orders_id && mysqli_num_rows($check_orders_id) > 0) {
        $id_col = 'orders_id';
    } else {
        $check_plain_id = mysqli_query($con, "SHOW COLUMNS FROM `orders` LIKE 'id'");
        if ($check_plain_id && mysqli_num_rows($check_plain_id) > 0) {
            $id_col = 'id';
        }
    }

    // 2. สั่ง DELETE โดยใช้ชื่อคอลัมน์ที่ถูกต้อง
    $sql = "DELETE FROM `orders` WHERE `$id_col` = '$id'";
    $result = mysqli_query($con, $sql);

    if ($result) {
        // ลบสำเร็จ ให้กลับไปหน้าจัดการรายการ
        header("Location: ../manage_order.php");
        exit();
    } else {
        echo "เกิดข้อผิดพลาดในการลบข้อมูล: " . mysqli_error($con);
    }
} else {
    header("Location: ../manage_order.php");
    exit();
}
?>