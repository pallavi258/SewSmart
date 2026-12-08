<?php
session_start();
include 'connects.php';

if (isset($_GET['tailor_id'])  && isset($_GET['tname'])) {

    
    $_SESSION['tname'] = $_GET['tname'];
$_SESSION['tailor_id'] = $_GET['tailor_id'];	
  
}

// Ensure all session variables exist
$tname     = $_SESSION['tname'] ?? null;
$order_id   = $_SESSION['order_id'] ?? null;
$email    = $_SESSION['email'] ?? null;
$design_id       = $_SESSION['design_id'] ?? null;
$tailor_id     = $_SESSION['tailor_id'] ?? null;


if (!$tname || !$order_id || !$design_id || !$email || !$tailor_id ) {
    jsAlertAndRedirect("Missing required data. Please check session and URL parameterstailor_id=$tailor_id, tname=$tname,order_id=$order_id,design_id=$design_id,email=$email.", "view_all_orders.php");
    exit();
}

$mysqli = connectdb();

$stmt = $mysqli->prepare("INSERT INTO assigned (tailor_id, order_id, design_id, email, tname) VALUES (?, ?, ?, ?, ?)");
if (!$stmt) {
    log_error("Prepare failed: " . $mysqli->error);
    jsAlertAndRedirect("Internal error. Try again later.", "view_all_orders.php");
}

$stmt->bind_param("sssss", $tailor_id, $order_id, $design_id, $email, $tname);

if ($stmt->execute()) {
    echo '<script>alert("Assigned Tailor"); window.location="admin_dashboard.php";</script>';
} else {
    log_error("Insert failed: " . $stmt->error);
    jsAlertAndGoBack("Failed to Add. Try again.");
}

$stmt->close();



$mysqli->close();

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

















