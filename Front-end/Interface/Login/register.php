<?php
include 'connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // รับข้อมูลจากฟอร์ม
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    
    // ตรวจสอบว่าข้อมูลไม่ว่างเปล่า (คุณสามารถเพิ่มการตรวจสอบเพิ่มเติมได้)
    if (empty($username) || empty($email) || empty($password)) {
        echo "กรุณากรอกข้อมูลให้ครบถ้วน";
        exit();
    }
    
    // ตรวจสอบว่ามีผู้ใช้ที่มี email หรือ username ซ้ำกันหรือไม่
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? OR username = ?");
    $stmt->bind_param("ss", $email, $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        echo "Email หรือ Username มีอยู่แล้ว";
        exit();
    }
    
    // บันทึกข้อมูลผู้ใช้ลงในฐานข้อมูล
    $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $email, $password);
    
    if ($stmt->execute()) {
        // เมื่อบันทึกข้อมูลสำเร็จ ให้ redirect ไปหน้า login
        header("Location: login.html");
        exit();
    } else {
        echo "เกิดข้อผิดพลาด: " . $conn->error;
    }
}
?>
