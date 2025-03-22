<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit();
}

$user_id = $_SESSION['user_id'];
$name = $_POST['name'] ?? '';
$type = $_POST['type'] ?? '';
$expiryDate = $_POST['expiryDate'] ?? '';
$image = $_POST['image'] ?? '';
$date = $_POST['date'] ?? date('Y-m-d');

if (empty($name) || empty($expiryDate)) {
    echo json_encode(['success' => false, 'message' => 'ข้อมูลไม่ครบถ้วน']);
    exit();
}

$stmt = $conn->prepare("INSERT INTO items (user_id, name, type, expiryDate, image, date) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("isssss", $user_id, $name, $type, $expiryDate, $image, $date);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => $stmt->error]);
}
?>
