<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/../../../vendor/autoload.php';
require '../Login/connect.php';

$today = date('Y-m-d');

// 🔹 ดึงผู้ใช้ทั้งหมดจากระบบ
$query = "SELECT id, email FROM users";
$result = $conn->query($query);

while ($user = $result->fetch_assoc()) {
    $user_id = $user['id'];
    $user_email = $user['email'];

    // 🔹 ดึงรายการอาหารที่ต้องแจ้งเตือน (1, 3, 7 วัน และรายการหมดอายุแล้ว)
    $stmt = $conn->prepare("
        SELECT item_name, expiry_date, DATEDIFF(expiry_date, ?) + 1 AS days_left
        FROM lists 
        WHERE user_id = ? 
        AND (DATEDIFF(expiry_date, ?) + 1 IN (1, 3, 7) OR expiry_date < ?)
        ORDER BY expiry_date ASC
    ");
    $stmt->bind_param("siss", $today, $user_id, $today, $today);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows === 0) continue; // ถ้าไม่มีรายการอาหารให้ข้าม user นี้ไป

    $items = [];
    while ($row = $res->fetch_assoc()) {
        $days_left = $row['days_left'];

        // ✅ ตรวจสอบวันหมดอายุ
        if ($days_left <= 0) {
            $status = '<span style="color:red;"><b>หมดอายุแล้ว</b></span>';
        } else {
            $status = "หมดอายุในอีก <b>{$days_left} วัน</b>";
        }

        // ✅ เพิ่มรายการอาหารลงในอีเมล
        $items[] = "<li><strong>{$row['item_name']}</strong> - {$status} ({$row['expiry_date']})</li>";
    }

    // ✅ รวมรายการอาหารทั้งหมดเป็นอีเมลเดียว
    $email_body = "<h2>แจ้งเตือนอาหารใกล้หมดอายุ</h2><ul>" . implode("", $items) . "</ul>";

    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'earthja15@gmail.com';
        $mail->Password = 'dfas qyqx mpol ptck';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom('earthja15@gmail.com', 'Food Guard');
        $mail->addAddress($user_email);

        $mail->CharSet = "UTF-8"; // ✅ ป้องกันปัญหาภาษาไทย
        $mail->Subject = "แจ้งเตือนรายการใกล้หมดอายุ!!";
        $mail->Body = $email_body;
        $mail->isHTML(true);

        $mail->send();
        echo "✅ ส่งอีเมลถึง: $user_email\n";
    } catch (Exception $e) {
        echo "❌ ไม่สามารถส่งถึง $user_email: {$mail->ErrorInfo}\n";
    }
}
?>
