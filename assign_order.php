<?php
session_start();
include 'connects.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $request_id = $_POST[id'];
    $action = $_POST['action'];

    $order_status = ($action == 'Approve') ? 'Approved' : 'Rejected';

    $conn = connectdb();
    $query = "UPDATE orders SET order_status=? WHERE id=?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("si", $order_status, $id);
    
    if ($stmt->execute()) {
        echo "<script>alert('Request $order_status successfully'); window.history.back();</script>";
    } else {
        echo "<script>alert('Error updating status'); window.history.back();</script>";
    }

    $stmt->close();
    $conn->close();
}
?>