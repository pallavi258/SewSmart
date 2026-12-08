<?php
// Set your desired admin email and plain password
$email = "admin@example.com";
$plainPassword = "admin123";

// Hash the password securely
$hashedPassword = password_hash($plainPassword, PASSWORD_DEFAULT);

// Output SQL query to run in your database
echo "INSERT INTO admin (email, password) VALUES ('$email', '$hashedPassword');";
?>