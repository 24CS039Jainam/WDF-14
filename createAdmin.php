<?php
include 'db.php';

$username = "AdminUser";
$email = "admin@example3.com";
$password = password_hash("admin1234", PASSWORD_DEFAULT); // hashed automatically
$role = "admin";
$status = "active";

$stmt = $conn->prepare("INSERT INTO users (username, email, password, role, status) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $username, $email, $password, $role, $status);

if ($stmt->execute()) {
    echo "✅ Admin created successfully!";
} else {
    echo "❌ Error: " . $stmt->error;
}
?>  