<?php
header('Content-Type: application/json');
include 'ketnoi.php';

$id_chuyen = $_POST['id_chuyen'] ?? null;
if (!$id_chuyen) {
  echo json_encode(["error" => "Thiếu id_chuyen"]);
  exit;
}

// Lấy danh sách toa duy nhất và số ghế trống
$sql = "
  SELECT ten_toa, loai_ghe, COUNT(*) AS ghe_trong
  FROM ghe_ngoi
  WHERE id_chuyen = ? AND trang_thai = 'trong'
  GROUP BY ten_toa, loai_ghe
  ORDER BY ten_toa ASC
";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $id_chuyen);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$toaList = [];
while ($row = mysqli_fetch_assoc($result)) {
  $toaList[] = $row;
}

echo json_encode($toaList);
?>