<?php
include '../db.php';
 
$id      = $_POST['id'];
$name    = $_POST['name'];
$address = $_POST['address'];
$phone   = $_POST['phone'];
$email   = $_POST['email'];
 
$stmt = $conn->prepare("UPDATE businesses SET name=?, address=?, phone=?, email=? WHERE id=?");
$stmt->bind_param("ssssi", $name, $address, $phone, $email, $id);
echo $stmt->execute() ? "success" : "error";
?>