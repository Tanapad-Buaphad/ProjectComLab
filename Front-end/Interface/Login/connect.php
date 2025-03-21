<?php
$servername = "localhost";
$username = "root";
$password = ""; // ถ้าไม่ได้ตั้งรหัสผ่าน ให้เว้นว่าง
$dbname = "projectdb"; // เปลี่ยนชื่อฐานข้อมูลให้ตรงกับที่คุณสร้างใน phpMyAdmin

$conn = new mysqli($servername, $username, $password, $dbname);

// ตรวจสอบการเชื่อมต่อ
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// ถ้าไม่อยากโชว์ข้อความนี้ให้ลบออก
// echo "Connected successfully";
?>
