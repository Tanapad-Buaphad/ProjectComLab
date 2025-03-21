<?php
session_start();
include 'connect.php';

if (isset($_SESSION['username'])) {
    header("Location: ../Main/mainIndex.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // ตรวจสอบว่ามี Username นี้หรือไม่
    $query = "SELECT * FROM users WHERE username=?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        echo json_encode(["success" => false, "errors" => ["Username ไม่ถูกต้อง"]]);
        exit();
    }

    // ดึงข้อมูลผู้ใช้
    $user = $result->fetch_assoc();

    // ตรวจสอบ Password โดยใช้ password_verify()
    if ($password !== $user['password']) {
        echo json_encode(["success" => false, "errors" => ["Password ไม่ถูกต้อง"]]);
        exit();
    }    

    // ข้อมูลถูกต้อง -> เก็บใน SESSION
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];

    echo json_encode(["success" => true]);
    exit();
}
?>
