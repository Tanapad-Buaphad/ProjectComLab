<?php
session_start();
session_unset();  // เคลียร์ตัวแปรทั้งหมดใน session
session_destroy(); // ทำลาย session

// พาผู้ใช้กลับไปหน้าแรกหลัง logout
header("Location: ../Main/mainIndex.php");
exit();
?>
