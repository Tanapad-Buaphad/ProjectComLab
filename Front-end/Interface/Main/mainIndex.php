<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>หน้าแรก</title>
  <link rel="stylesheet" href="mainStyle.css">
  <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@400;700&family=Prompt:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>
  <!-- nav start -->
  <nav>
    <div class="container">
      <div class="nav-con">
        <div class="logo">
          <a href="../Picture/logo (white).png"><img src="../Picture/logo (white).png" alt="Logo"></a>
        </div>
        <div class="menu">
          <ul>
            <li><a href="mainIndex.php">หน้าแรก</a></li>
            <li><a href="../Category/categoryIndex.html">ประเภทอาหาร</a></li>
            <li><a href="../List/list-GreenIndex.html">รายการ</a></li>
            <li><a href="../Expire/expireIndex.html">วันหมดอายุ <span class="badge"></span></a></li>
            <?php if(isset($_SESSION['user_id'])): ?>
              <li><a href="../Login/logout.php">ล็อกเอ้า</a></li>
            <?php else: ?>
              <li><a href="../Login/login.html">เข้าสู่ระบบ</a></li>
            <?php endif; ?>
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
  <!-- nav end -->

  <!-- เนื้อหาอื่นๆ ของหน้า -->
  <section>
    <!-- ตัวอย่างเนื้อหา -->
    <div class="sec-con">
      <h1>ยินดีต้อนรับ</h1>
      <!-- เนื้อหาอื่นๆ -->
    </div>
  </section>
</body>
</html>
