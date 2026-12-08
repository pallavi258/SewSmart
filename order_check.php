<?php
session_start();
include 'connects.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Sanitize input
    $chest = test_input($_POST['chest'] ?? '');
    $waist = test_input($_POST['waist'] ?? '');
    $length = test_input($_POST['length'] ?? '');
    $sleeve_length = test_input($_POST['sleeve_length'] ?? '');
    $quantity = $_POST['quantity'] ?? '';
    $order_date = $_POST['order_date'] ?? '';

    // Validate input
    if (!is_numeric($chest) || $chest <= 0)
		jsAlertAndGoBack("Invalid chest measurement.");
	
    if (!is_numeric($waist) || $waist <= 0) 
		jsAlertAndGoBack("Invalid waist measurement.");
	
    if (!is_numeric($length) || $length <= 0)
		jsAlertAndGoBack("Invalid length.");
	
    if (!is_numeric($sleeve_length) || $sleeve_length <= 0)
		jsAlertAndGoBack("Invalid sleeve length.");
	
    if (!is_numeric($quantity) || $quantity <= 0) 
		jsAlertAndGoBack("Quantity must be a positive number.");

    // Get email and design_id from session
    $email = $_SESSION['email'] ?? null;
    $design_id = $_SESSION['design_id'] ?? null;

    if (!$email || !$design_id) {
        jsAlertAndRedirect("Session expired. Please select design.", "show_designs.php");
    }

    // Connect to DB
    $mysqli = connectdb();

    // Fetch design image (fix: use 's' not 'i')
    $design_image = null;
    $stmt_img = $mysqli->prepare("SELECT design_image FROM designs WHERE design_id = ?");
    if ($stmt_img) {
        $stmt_img->bind_param("s", $design_id);  // Fix: 's' for string
        $stmt_img->execute();
        $stmt_img->bind_result($design_image);
        $stmt_img->fetch();
        $stmt_img->close();
    }

    if (!$design_image) {
        jsAlertAndRedirect("Design not found. Please choose again.", "show_designs.php");
    }

    // Insert into orders table
    $stmt = $mysqli->prepare("INSERT INTO orders (
        chest, waist, length, sleeve_length, quantity, order_date, design_id, email, design_image ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

    if (!$stmt) {
        log_error("Prepare failed: " . $mysqli->error);
        jsAlertAndRedirect("Internal error. Try again later.", "order_form.php");
    }

    $stmt->bind_param("ddddissss", $chest, $waist, $length, $sleeve_length, $quantity, $order_date, $design_id, $email, $design_image);

    if ($stmt->execute()) {
        echo '<script>alert("Order booked successfully!"); window.location="viewCustOrders.php";</script>';
    } else {
        log_error("Insert failed: " . $stmt->error);
        jsAlertAndGoBack("Failed to book order. Try again.");
    }

    $stmt->close();
    $mysqli->close();
}

// Helper Functions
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
