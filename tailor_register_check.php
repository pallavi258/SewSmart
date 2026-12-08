<?php
session_start();
include 'connects.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
   

    // Sanitize
	$tname = test_input ($_POST['tname'] ?? '');
    $email = test_input($_POST['email'] ?? '');
    $address = test_input($_POST['address'] ?? '');
    $phone_no = test_input($_POST['phone_no'] ?? '');
    $password = $_POST['password'] ?? '';
    $repassword = $_POST['repassword'] ?? '';

    // Validation
  
    if (empty($tname) || !preg_match("/^[A-Za-z\s]+$/", $tname)) {
        jsAlertAndGoBack("Name must contain only letters and spaces.");
    }
	
	   if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        jsAlertAndGoBack("Invalid email address.");
    }


    if (empty($address)) {
        jsAlertAndGoBack("Address is required.");
    }

	 if (empty($phone_no) || !preg_match("/^\d{10}$/",$phone_no)) {
        jsAlertAndGoBack("Phone number should be exactly 10 digits.");
    }
	
    if (!preg_match("/^(?=.*[a-zA-Z])(?=.*\d)(?=.*[!@#$%^&*]).{6,}$/", $password)) {
        jsAlertAndGoBack("Password must be at least 6 characters and include letters, numbers, and symbols.");
    }

    if ($repassword !== $repassword) {
        jsAlertAndGoBack("Passwords do not match.");
    }

    // DB check
    $mysqli = connectdb();
    $sql = "SELECT email FROM tailor WHERE email = ?";
	$stmt = $mysqli->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        jsAlertAndGoBack("Email already registered. Try a different one.");
    }
    $stmt->close();

    // Hash and insert
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $mysqli->prepare("INSERT INTO tailor (email, tname, address, phone_no, password) VALUES (?, ?, ?, ?, ?)");
    if (!$stmt) {
        log_error("Prepare failed: " . $mysqli->error);
        jsAlertAndRedirect("Internal error. Try again later.", "tailor_register.html");
    }

    $stmt->bind_param("sssss", $email, $tname, $address, $phone_no, $hashed_password);
    if ($stmt->execute()) {
        unset($_SESSION['csrf_token']);
        echo '<script>alert("Registration successful!"); window.location="tailor_login.html";</script>';
    } else {
        log_error("Insert failed: " . $stmt->error);
        jsAlertAndGoBack("Failed to register. Try again.");
    }

    $stmt->close();
    $mysqli->close();
}

function test_input($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

function log_error($message) {
    $logFile = __DIR__ . '/error_log.txt';
    error_log("[" . date('Y-m-d H:i:s') . "] " . $message . "\n", 3, $logFile);
}

function jsAlertAndGoBack($message) {
    echo "<script>alert('" . addslashes($message) . "'); window.history.back();</script>";
    exit();
}

function jsAlertAndRedirect($message, $location) {
    echo "<script>alert('" . addslashes($message) . "'); window.location='$location';</script>";
    exit();
}
?>
