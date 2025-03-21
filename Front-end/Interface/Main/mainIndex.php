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
            <li><a href="../Category/categoryIndex.php">ประเภทอาหาร</a></li>
            <li><a href="../List/list-GreenIndex.php">รายการ</a></li>
            <li><a href="../Expire/expireIndex.php">วันหมดอายุ <span class="badge"></span></a></li>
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
  <!-- nav end -->

  <!-- เนื้อหาอื่นๆ ของหน้า -->
  <section>
         <div class="sec-con">
             <div class="main">
                 <div class="container">
                     <div class="main-con">
                         <div class="text">
                             <div class="head">
                                 <h1>แจ้งเตือนทันใจกินหมดไม่เหลือทิ้ง!</h1>
                             </div>
                             <div class="inform">
                                 <p>ทุกคำที่คุณกินมีคุณค่า และทุกคำที่เหลือทิ้งก็คือขยะที่สูญเสียไป!
                                     ช่วยเตือนคุณก่อนที่อาหารในตู้เย็นจะหมดอายุ ด้วยระบบแจ้งเตือนที่แม่นยำและใช้งานง่าย
                                     คุณจะไม่พลาดทุกวันหมดอายุของอาหารที่คุณเก็บไว้ ไม่เพียงแค่ช่วยกระเป๋าของคุณ
                                     แต่ยังช่วยโลกอีกด้วย!</p>
                             </div>
                             <div class="icon">
                                 <div class="icon1">
                                     <img src="../Picture/icon1.png" alt="">
                                     <h2>แจ้งเตือนวันหมดอายุ</h2>
                                 </div>
                                 <div class="icon2">
                                     <img src="../Picture/icon2.png" alt="">
                                     <h2>ลดขยะจากอาหาร</h2>
                                 </div>
                             </div>
                             <div class="go">
                                 <a href="../Category/categoryIndex.php">ไปกันเลย!</a>
                             </div>
                         </div>
                         <div class="image">
                             <img src="../Picture/frigde.png" alt="">
                         </div>
                     </div>
                 </div>
             </div>
         </div>
     </section>
</body>

</html>