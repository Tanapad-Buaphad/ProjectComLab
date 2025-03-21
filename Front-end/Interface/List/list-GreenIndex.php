<?php
session_start();
include("../Login/connect.php"); // เชื่อมฐานข้อมูล

if (!isset($_SESSION['user_id'])) {
  header("Location: ../Login/login.html");
  exit();
}

$user_id = $_SESSION['user_id']; // ดึง user_id จาก session

// ดึงรายการของผู้ใช้เท่านั้น
$query = "SELECT * FROM lists WHERE user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>รายการผักและผลไม้</title>
  <!-- โค้ดเดิมของคุณ -->
  <link rel="stylesheet" href="listStyle.css">
  <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@400;700&family=Prompt:wght@400;700&display=swap" rel="stylesheet">
  <!-- [ADDED] รวมสไตล์ Popup จากโฟลเดอร์ Adding -->
  <link rel="stylesheet" href="../Adding/addStyle.css">
</head>

<body>

  <!-- Navbar (คงโค้ดเดิมไว้) -->
  <nav>
    <div class="container">
      <div class="nav-con">
        <div class="logo">
          <a href="../Picture/logo (white).png"><img src="../Picture/logo (white).png" alt="Logo"></a>
        </div>
        <div class="menu">
          <ul>
            <li><a href="../Main/mainIndex.php">หน้าแรก</a></li>
            <li><a href="../Category/categoryIndex.php">ประเภทอาหาร</a></li>
            <li><a href="list-GreenIndex.php" class="active">รายการ</a></li>
            <li><a href="../Expire/expireIndex.php">วันหมดอายุ</a></li>
            <li>
              <?php if (isset($_SESSION['username'])): ?>
                <a href="../Login/logout.php">ออกจากระบบ</a>
              <?php else: ?>
                <a href="../Login/login.html">เข้าสู่ระบบ</a>
              <?php endif; ?>
            </li>
          </ul>
        </div>
        <div class="menu-bar" onclick="myFunction(this)">
          <div class="bar1"></div>
          <div class="bar2"></div>
          <div class="bar3"></div>
        </div>
      </div>
    </div>
  </nav>
  <!-- จบ Navbar -->

  <section>
    <div class="list-green">
      <div class="container">
        <div class="list-green-con">
          <div class="head">
            <h1>ผักและผลไม้</h1>
          </div>

          <!-- Category Icons (คงโค้ดเดิมไว้) -->
          <div class="icon">
            <div class="meat">
              <a href="list-MeatIndex.php">เนื้อสัตว์</a>
            </div>
            <div class="dairy">
              <a href="list-DairyIndex.php">ผลิตภัณฑ์จากนม</a>
            </div>
            <div class="frozen">
              <a href="list-FrozenIndex.php">อาหารแช่แข็ง</a>
            </div>
            <div class="drinks">
              <a href="list-DrinksIndex.php">เครื่องดื่ม</a>
            </div>
            <div class="etc">
              <a href="list-EtcIndex.php">อื่นๆ</a>
            </div>
            <div class="bar">
              <img src="../Picture/type-icon.png" alt=""> <!-- โค้ดเดิม -->
            </div>
          </div>
          <!-- จบ Category Icons -->

          <!-- โซนแสดงรายการ (คงโค้ดเดิมไว้) -->
          <div id="list-container" class="list" data-category="green">
            <!-- ตัวอย่างรายการเดิม -->
            <div class="box">
              <ul>
                <?php while ($row = $result->fetch_assoc()): ?>
                  <li><?php echo htmlspecialchars($row['item_name']); ?></li>
                <?php endwhile; ?>
              </ul>
            </div>
          </div>
          <!-- จบโซนแสดงรายการ -->

          <!-- [MODIFIED] เปลี่ยนกล่อง "เพิ่มรายการ" ให้ใช้รูป plus.png และเปิด Popup เมื่อคลิก -->

          <!-- จบกล่องเพิ่มรายการ -->

        </div>
      </div>
    </div>
  </section>

  <!-- [ADDED] Popup Modal จากโฟลเดอร์ Adding (ใช้โค้ด HTML จาก addIndex.html) -->
  <!-- เปลี่ยน <div class="add"> ให้มี id="addModal" เพื่อใช้ควบคุมด้วย JavaScript -->
  <div class="add" id="addModal">
    <div class="add-con">
      <button class="close-button" id="closeButton">×</button>
      <!-- Section รูปภาพ -->
      <div class="add-img">
        <div class="image-upload">
          <label for="fileInput" id="imagePreview">
            <img src="../Picture/plus.png" alt="เพิ่มรูปภาพ" class="plus-icon">
          </label>
          <input type="file" id="fileInput" accept="image/*" hidden>
        </div>
        <p>ใส่รูปภาพ</p>
      </div>

      <!-- Section ฟอร์ม -->
      <div class="inform">
        <div class="input-group">
          <label>ชื่อ</label>
          <input type="text" id="nameInput" placeholder="กรอกชื่ออาหารหรือวัตถุดิบ">
        </div>
        <div class="input-group">
          <label>วันที่นำเข้า</label>
          <input type="date" id="dateInput">
        </div>
        <div class="input-group">
          <label>วันหมดอายุ</label>
          <input type="date" id="expiryDateInput">
        </div>

        <!-- ปุ่มลบและบันทึก -->
        <div class="button-group">
          <button type="button" id="clearButton">ลบ</button>
          <button type="submit" id="saveButton">บันทึก</button>
        </div>
      </div>
    </div>
  </div>
  <!-- จบ Popup Modal -->

  <!-- Scripts -->
  <script src="listScript.js"></script> <!-- โค้ด JS สำหรับ List (เช่น เปิด/ปิด Popup, render รายการ) -->
  <script src="../Adding/addClose.js"></script> <!-- [ADDED] สคริปต์จากโฟลเดอร์ Adding สำหรับปุ่มปิด Popup -->
  <script src="globalList.js"></script>

</body>

</html>