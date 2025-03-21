<?php
session_start();
include("../Login/connect.php");

if (!isset($_SESSION['user_id'])) {
  echo json_encode(["success" => false, "error" => "คุณต้องล็อกอินก่อน"]);
  exit();
}

$user_id = $_SESSION['user_id'];
$item_id = $_POST['item_id'] ?? null;
$item_name = $_POST['item_name'] ?? '';
$expiry_date = $_POST['expiry_date'] ?? '';
$image_base64 = $_POST['image_base64'] ?? '';
$type = $_POST['list_type'] ?? 'ไม่ระบุ'; // ✅ เพิ่มประเภท
$image_path = null;

if ($image_base64 && strpos($image_base64, 'data:image') === 0) {
    $img_parts = explode(";base64,", $image_base64);
    $img_base64 = base64_decode($img_parts[1]);

    $file_name = uniqid() . ".png";
    $folder = "D:/xampp/htdocs/ProjectComLab-main/Front-end/Interface/List/uploads/"; 

    if (!file_exists($folder)) {
        mkdir($folder, 0777, true);
    }

    file_put_contents($folder . $file_name, $img_base64);
    $image_path = "uploads/" . $file_name;
}

if ($item_id) {
  // ✅ เพิ่ม type เข้าไปในการอัปเดต
  $query = "UPDATE lists SET item_name=?, expiry_date=?, image_path=?, type=? WHERE id=? AND user_id=?";
  $stmt = $conn->prepare($query);
  $stmt->bind_param("ssssii", $item_name, $expiry_date, $image_path, $type, $item_id, $user_id);
} else {
  // ✅ เพิ่ม type เข้าไปใน insert
  $query = "INSERT INTO lists (user_id, item_name, expiry_date, image_path, type) VALUES (?, ?, ?, ?, ?)";
  $stmt = $conn->prepare($query);
  $stmt->bind_param("issss", $user_id, $item_name, $expiry_date, $image_path, $type);
}

$stmt->execute();
echo json_encode(["success" => true]);
?>
