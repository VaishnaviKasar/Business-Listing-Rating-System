<?php
include '../db.php';

$biz_id = $_POST['business_id'];
$name   = $_POST['name'];
$email  = $_POST['email'];
$phone  = $_POST['phone'];
$rating = $_POST['rating'];

// Rule 1: Check for existing rating by Email OR Phone for this specific business
$check = $conn->prepare("SELECT id FROM ratings WHERE business_id = ? AND (email = ? OR phone = ?)");
$check->bind_param("iss", $biz_id, $email, $phone);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    // Overwrite existing rating
    $row    = $result->fetch_assoc();
    $update = $conn->prepare("UPDATE ratings SET rating = ?, name = ?, email = ?, phone = ? WHERE id = ?");
    $update->bind_param("dsssi", $rating, $name, $email, $phone, $row['id']);
    $update->execute();
} else {
    // Rule 2: Insert new user rating
    $insert = $conn->prepare("INSERT INTO ratings (business_id, name, email, phone, rating) VALUES (?, ?, ?, ?, ?)");
    $insert->bind_param("isssd", $biz_id, $name, $email, $phone, $rating);
    $insert->execute();
}

echo "success";
?>