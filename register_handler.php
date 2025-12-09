<?php
$host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "user_db";

$error_message = '';
$success_message = '';

if (isset($_POST['register_btn'])) {
    
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($username) || empty($email) || empty($password)) {
        $error_message = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Invalid email format.";
    } elseif (strlen($password) < 6) {
        $error_message = "Password must be at least 6 characters long.";
    } else {
        
        $conn = new mysqli($host, $db_user, $db_pass, $db_name);
        
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        $stmt_check = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt_check->bind_param("ss", $username, $email);
        $stmt_check->execute();
        $stmt_check->store_result();
        
        if ($stmt_check->num_rows > 0) {
            $error_message = "Username or Email already taken.";
        } else {
            
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $stmt_insert = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            $stmt_insert->bind_param("sss", $username, $email, $hashed_password);

            if ($stmt_insert->execute()) {
                $success_message = "Registration successful! You can now log in.";
                $_POST = array(); 
            } else {
                $error_message = "Error: Could not register user.";
            }
            
            $stmt_insert->close();
        }

        $stmt_check->close();
        $conn->close();
    }
}
?>