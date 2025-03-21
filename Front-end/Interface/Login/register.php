<?php
session_start();
header('Content-Type: application/json');
include 'connect.php';

$errors = [];

// ตรวจสอบว่ามีข้อมูลที่ส่งมาหรือไม่
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // ตรวจสอบค่าว่าง
    if (!$username) $errors[] = "Username is required";
    if (!$email) $errors[] = "Email is required";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email format is invalid";
    if (!$password) $errors[] = "Password is required";
    if (strlen($password) < 8) $errors[] = "Password must have at least 8 characters";

    // ตรวจสอบซ้ำในฐานข้อมูล
    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? OR username = ?");
        $stmt->bind_param("ss", $email, $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $errors[] = "Username or Email already exists";
        }
        $stmt->close();
    }

    if (!empty($errors)) {
        echo json_encode(["success" => false, "errors" => $errors]);
        exit();
    }

    // ถ้าผ่านหมดให้บันทึก
    $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $email, $password);
    $success = $stmt->execute();

    if ($success) {
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["success" => false, "errors" => ["Database error: " . $conn->error]]);
    }
}
?>
