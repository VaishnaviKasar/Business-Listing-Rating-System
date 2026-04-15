<?php
include '../db.php';
 
$name    = $_POST['name'];
$address = $_POST['address'];
$phone   = $_POST['phone'];
$email   = $_POST['email'];
 
$stmt = $conn->prepare("INSERT INTO businesses (name, address, phone, email) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $name, $address, $phone, $email);
echo $stmt->execute() ? "success" : "error";
?>