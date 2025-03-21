<?php
session_start();
include("../Login/connect.php");

if (!isset($_SESSION['user_id'])) {
  echo json_encode(["success" => false, "error" => "คุณต้องล็อกอินก่อน"]);
  exit();
}

$user_id = $_SESSION['user_id'];
$item_id = $_POST['item_id'];

$query = "DELETE FROM lists WHERE id=? AND user_id=?";
$stmt = $conn->prepare($query);
$stmt->bind_param("ii", $item_id, $user_id);
$stmt->execute();

echo json_encode(["success" => true]);
?>
