<?php
include "connect.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. รับค่า ID เดิม (เอาไว้ใช้ค้นหาใน WHERE) และ ID ใหม่ (เอาไว้อัปเดต)
    $old_id     = $_POST['old_id'] ?? '';
    $new_id     = $_POST['order_id'] ?? $_POST['orders_id'] ?? $old_id; // ค่า Order ID ใหม่
    $name_val   = $_POST['name'] ?? $_POST['name_id'] ?? '';
    $payment    = $_POST['payment'] ?? '';
    $usage_type = $_POST['usage_type'] ?? '';
    $room_id    = $_POST['room_id'] ?? '';
    $image      = $_POST['image'] ?? '';

    // 2. ป้องกัน SQL Injection
    $old_id     = mysqli_real_escape_string($con, $old_id);
    $new_id     = mysqli_real_escape_string($con, $new_id);
    $name_val   = mysqli_real_escape_string($con, $name_val);
    $payment    = mysqli_real_escape_string($con, $payment);
    $usage_type = mysqli_real_escape_string($con, $usage_type);
    $room_id    = mysqli_real_escape_string($con, $room_id);
    $image      = mysqli_real_escape_string($con, $image);

    // 3. คำสั่ง UPDATE (ใส่ `order_id` = '$new_id' เพิ่มเข้าไป)
    $sql = "UPDATE `orders` SET 
                `order_id`   = '$new_id',
                `name_id`    = '$name_val',
                `payment`    = '$payment',
                `usage_type` = '$usage_type',
                `room_id`    = '$room_id',
                `image`      = '$image' 
            WHERE `order_id` = '$old_id'";

    $result = mysqli_query($con, $sql);

    if ($result) {
        header("Location: ../manage_order.php");
        exit();
    } else {
        echo "เกิดข้อผิดพลาดในการแก้ไขข้อมูล: " . mysqli_error($con);
    }
} else {
    header("Location: ../manage_order.php");
    exit();
}
?>