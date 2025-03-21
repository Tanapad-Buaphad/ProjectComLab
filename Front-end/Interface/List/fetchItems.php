<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');

session_start();
include("../Login/connect.php");

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["success" => false, "error" => "คุณต้องล็อกอินก่อน"]);
    exit();
}

$user_id = $_SESSION['user_id'];
$listType = $_GET['list_type'] ?? null;

if (!isset($conn)) {
    echo json_encode(["success" => false, "error" => "เชื่อมต่อฐานข้อมูลไม่สำเร็จ"]);
    exit();
}

// 🔸 ถ้ามี list_type ให้กรองตามประเภทด้วย
if ($listType) {
    $query = "SELECT id, 
                     COALESCE(item_name, '') AS item_name, 
                     COALESCE(expiry_date, '0000-00-00') AS expiry_date, 
                     COALESCE(image_path, 'default.png') AS image_path, 
                     COALESCE(type, 'ไม่ระบุ') AS type 
              FROM lists 
              WHERE user_id = ? AND type = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("is", $user_id, $listType);
} else {
    $query = "SELECT id, 
                     COALESCE(item_name, '') AS item_name, 
                     COALESCE(expiry_date, '0000-00-00') AS expiry_date, 
                     COALESCE(image_path, 'default.png') AS image_path, 
                     COALESCE(type, 'ไม่ระบุ') AS type 
              FROM lists 
              WHERE user_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $user_id);
}

$stmt->execute();
$result = $stmt->get_result();

$items = [];
while ($row = $result->fetch_assoc()) {
    // ✅ ตรวจสอบว่าไฟล์ภาพมีอยู่จริงไหม
    $path = "D:/xampp/htdocs/ProjectComLab-main/Front-end/Interface/List/uploads/" . $row['image_path'];
    $row['image_path'] = !empty($row['image_path']) ? "Front-end/Interface/List/uploads/" . basename($row['image_path']) : "default.png";


    $items[] = $row;
}

echo json_encode($items);
?>
