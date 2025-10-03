<?php
header('Content-Type: application/json; charset=utf-8');
include "ketnoi.php"; // kết nối CSDL

$result = mysqli_query($conn, "SELECT ma_ga, ten_ga FROM ga");
$gaList = [];

while ($row = mysqli_fetch_assoc($result)) {
  $gaList[] = $row;
}

echo json_encode($gaList);
?>