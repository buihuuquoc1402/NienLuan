<?php
header('Content-Type: application/json');
include "ketnoi.php";

$id = $_GET['id_nguoidat'] ?? null;
if (!$id) {
  echo json_encode([]);
  exit;
}

$sql = "SELECT * FROM dat_ve WHERE id_nguoidat = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $id);
$stmt->execute();
$result = $stmt->get_result();

$ve = [];
while ($row = $result->fetch_assoc()) {
  $ve[] = $row;
}

echo json_encode($ve);
$stmt->close();
$conn->close();