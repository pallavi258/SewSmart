<?php
session_start();
include 'connects.php';

if (isset($_GET['cust_id'])) {
    $mysqli = connectdb();
    $cust_id = test_input($_GET['cust_id']);

    // Validate: Ensure it's a number
    if (!is_numeric(cust_id)) {
        $_SESSION['message'] = "Invalid User ID.";
        header("Location: view_all_customer.php");
        exit();
    }

    $query = "DELETE FROM customer WHERE cust_id=?";
    $statement = $mysqli->prepare($query);

    if (!$statement) {
        $_SESSION['message'] = "Prepare failed: " . $mysqli->error;
        header("Location: view_all_customer.php");
        exit();
    }

    $statement->bind_param('i', $cust_id);

    if ($statement->execute()) {
        $_SESSION['msg'] = "User deleted successfully.";
    } else {
        $_SESSION['msg'] = "Error deleting user: " . $mysqli->error;
    }

    $statement->close();
    $mysqli->close();

    header("Location: view_all_customer.php");
    exit();
}

function test_input($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}