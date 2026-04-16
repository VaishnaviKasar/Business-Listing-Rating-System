<?php
include '../db.php';
 
$id = $_POST['id'];

$del_ratings = $conn->prepare("DELETE FROM ratings WHERE business_id = ?");
$del_ratings->bind_param("i", $id);
$del_ratings->execute();
 
$stmt = $conn->prepare("DELETE FROM businesses WHERE id = ?");
$stmt->bind_param("i", $id);
echo $stmt->execute() ? "success" : "error";
?>
