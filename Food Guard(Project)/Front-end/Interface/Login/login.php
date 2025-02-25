<?php
session_start();
include 'connect.php';

$response = ["success" => false, "errors" => []];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['username'], $_POST['password'])) {
        $username = trim($_POST['username']);
        $password = trim($_POST['password']);

        $sql = "SELECT * FROM users WHERE username = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();

            // Check password without hashing
            if ($password === $user['password']) {
                $_SESSION['username'] = $user['username'];
                $response["success"] = true;
            } else {
                $response["errors"][] = "Incorrect password.";
            }
        } else {
            $response["errors"][] = "User not found.";
        }
    } else {
        $response["errors"][] = "Please fill in all fields.";
    }
}

header("Content-Type: application/json");
echo json_encode($response);
?>
