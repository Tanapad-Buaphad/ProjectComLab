<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: ../Login/login.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ประเภทอาหาร</title>
    <link rel="stylesheet" href="categoryStyle.css">
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@400;700&family=Prompt:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>

    <!-- Navbar -->
    <nav>
        <div class="container">
            <div class="nav-con">
                <div class="logo">
                    <a href="../Picture/logo (white).png"><img src="../Picture/logo (white).png" alt="Logo"></a>
                </div>
                <div class="menu">
                    <ul>
                        <li><a href="../Main/mainIndex.php">หน้าแรก</a></li>
                        <li><a href="categoryIndex.php">ประเภทอาหาร</a></li>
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
                <div class="menu-bar" onclick="toggleMenu(this)">
                    <div class="bar1"></div>
                    <div class="bar2"></div>
                    <div class="bar3"></div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Category Section -->
    <section>
        <div class="category">
            <div class="container">
                <div class="head">
                    <h1>ประเภทอาหาร</h1>
                </div>
                <div class="topic">
                    <a href="../List/list-GreenIndex.php" class="topic-box topic1">
                        <h3>ผักและผลไม้</h3>
                    </a>
                    <a href="../List/list-MeatIndex.php" class="topic-box topic2">
                        <h3>เนื้อสัตว์</h3>
                    </a>
                    <a href="../List/list-DairyIndex.php" class="topic-box topic3">
                        <h3>ผลิตภัณฑ์จากนม</h3>
                    </a>
                    <a href="../List/list-FrozenIndex.php" class="topic-box topic4">
                        <h3>อาหารแช่แข็ง</h3>
                    </a>
                    <a href="../List/list-DrinksIndex.php" class="topic-box topic5">
                        <h3>เครื่องดื่ม</h3>
                    </a>
                    <a href="../List/list-EtcIndex.php" class="topic-box topic6">
                        <h3>อื่นๆ</h3>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <script src="nav.js"></script>
</body>
</html>