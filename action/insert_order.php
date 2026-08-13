<?php 
$name_id = $_POST['name_id']; 
$payment = $_POST['payment']; 
$usage_type = $_POST['usage_type']; 
$room_id = $_POST['room_id']; 
$image = $_POST['image']; 

include 'connect.php'; // แก้ไข: ใส่เครื่องหมายคำพูดครอบชื่อไฟล์

// แก้ไข: ใส่เครื่องหมาย ' ครอบตัวแปรใน VALUES เพื่อให้ฐานข้อมูลอ่านค่าสตริงได้
$sql = "INSERT INTO orders ( name_id , payment , usage_type , room_id , image ) 
        VALUES ( '$name_id' , '$payment' , '$usage_type' , '$room_id' , '$image' )" ; 

// db. คำสั่ง 
$result = mysqli_query($con, $sql); 

if(!$result){ 
    echo "Error"; 
}else{ 
    header("location: ../index.php"); // แก้ไข: ใส่เครื่องหมายคำพูดครอบ URL
    exit; 
} 
?>
