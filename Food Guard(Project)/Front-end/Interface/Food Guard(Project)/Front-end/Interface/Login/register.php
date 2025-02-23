<?php
include 'connect.php';

$response = ["success" => false, "errors" => []];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['username'], $_POST['email'], $_POST['password'])) {
        $username = trim($_POST['username']);
        $email = trim($_POST['email']);
        $password = trim($_POST['password']);

        // Check if email already exists
        $checkEmail = "SELECT * FROM users WHERE email = ?";
        $stmt = $conn->prepare($checkEmail);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $response["errors"][] = "Email already exists!";
        } else {
            // Check if username already exists
            $checkUsername = "SELECT * FROM users WHERE username = ?";
            $stmt = $conn->prepare($checkUsername);
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $resultUsername = $stmt->get_result();

            if ($resultUsername->num_rows > 0) {
                $response["errors"][] = "Username already exists!";
            } else {
                // Insert user
                $insertQuery = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
                $stmt = $conn->prepare($insertQuery);
                $stmt->bind_param("sss", $username, $email, $password);
                if ($stmt->execute()) {
                    $response["success"] = true;
                } else {
                    $response["errors"][] = "Error: " . $conn->error;
                }
            }
        }
    } else {
        $response["errors"][] = "Please fill in all fields.";
    }
}

header("Content-Type: application/json");
echo json_encode($response);
?>
