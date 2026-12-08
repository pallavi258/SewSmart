<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "padb");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get POST values
$design_id = $_POST['design_id'];
$design_type = $_POST['design_type'];
$fabric = $_POST['fabric'];
$color = $_POST['color'];
$description = $_POST['description'];
$price = $_POST['price'];


// Handle Image Upload
$target_dir = "uploads/";
$image_name = basename($_FILES["design_image"]["name"]);
$target_file = $target_dir . time() . "_" . $image_name;

if (move_uploaded_file($_FILES["design_image"]["tmp_name"], $target_file)) {
    // Correct column name is design_image, not target_file
    $sql = "INSERT INTO designs (design_image, design_id, design_type, fabric, color, description, price)
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssi", $target_file, $design_id, $design_type, $fabric, $color, $description, $price);

    if ($stmt->execute()) {
        echo "<script>alert('Design added successfully!'); window.location.href='design.html';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "Failed to upload image.";
}

$conn->close();
?>
