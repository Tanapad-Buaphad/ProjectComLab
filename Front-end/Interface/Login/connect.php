<?php
$servername = "localhost";      // สำหรับ XAMPP หรือ Local Server
$username = "root@localhost";             // ถ้าใช้ XAMPP username มักเป็น "root"
$password = "Taobuji3@!";                 // ถ้าใช้ XAMPP ปกติจะไม่มีรหัสผ่าน (หรือใส่รหัสผ่านของคุณ)
$database = "mydb";       // ชื่อฐานข้อมูลที่คุณสร้าง

// สร้างการเชื่อมต่อ
$conn = new mysqli($servername, $username, $password, $database);

// ตรวจสอบการเชื่อมต่อ
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
