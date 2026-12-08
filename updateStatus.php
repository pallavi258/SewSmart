<?php
session_start();
include 'connects.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $order_id = $_POST['order_id'];
    $action = $_POST['action'];

    $order_status = ($action == 'Approve') ? 'Approved' : 'Rejected';

    $conn = connectdb();

    $query = "UPDATE orders SET order_status=? WHERE order_id=?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("si", $order_status, $order_id);

    if ($stmt->execute()) {
        echo "<script>alert('Request $order_status successfully'); window.location.href = document.referrer;</script>";
    } else {
        echo "<script>alert('Error updating status: " . $stmt->error . "'); window.history.back();</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
