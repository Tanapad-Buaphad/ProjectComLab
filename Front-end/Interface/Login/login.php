<?php
session_start();
include 'connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // ค้นหา user ตาม username
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    // หากไม่พบ user
    if ($result->num_rows == 0) {
        echo json_encode(["success" => false, "errors" => ["Username ไม่ถูกต้อง"]]);
        exit();
    }

    $user = $result->fetch_assoc();

    // ตรวจสอบ password (เปรียบเทียบตรงๆ เนื่องจากไม่ใช้การ hash)
    if ($password !== $user['password']) {
        echo json_encode(["success" => false, "errors" => ["Password ไม่ถูกต้อง"]]);
        exit();
    }

    // ข้อมูลถูกต้อง เก็บข้อมูล user ลงใน session
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];

    echo json_encode(["success" => true]);
}
?>
