<?php
include '../db.php';
 
$sql = "SELECT b.*, ROUND((SELECT AVG(rating) FROM ratings WHERE business_id = b.id), 1) as avg_rating 
        FROM businesses b ORDER BY b.id DESC";
$result = $conn->query($sql);
$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}
echo json_encode($data);
?>