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
    <title>วันหมดอายุ</title>
    <link rel="stylesheet" href="expireStyle.css">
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

    <!-- Expiration Table -->
    <section>
        <div class="expire">
            <div class="container">
                <h1>วันหมดอายุ</h1>
                <div class="color-type">
                    <div class="color-icon" id="red">
                        <h3></h3>
                        <p>หมดอายุแล้ว</p>
                    </div>
                    <div class="color-icon" id="orange">
                        <h3></h3>
                        <p>หมดอายุภายใน 1-3 วัน</p>
                    </div>
                    <div class="color-icon" id="yellow">
                        <h3></h3>
                        <p>หมดอายุภายใน 4-7 วัน</p>
                    </div>
                    <div class="color-icon" id="green">
                        <h3></h3>
                        <p>หมดอายุภายใน 8-14++ วัน</p>
                    </div>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>รูปภาพ</th>
                            <th>ชื่อ</th>
                            <th>ประเภทอาหาร</th>
                            <th>หมดอายุในอีก</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- ✅ ข้อมูลจาก `fetchItems.php` จะถูกใส่ที่นี่ -->
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <script src="../Category/nav.js"></script>
    <script src="expireScript.js"></script>
</body>
</html>