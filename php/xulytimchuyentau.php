<?php
header('Content-Type: application/json');
include "ketnoi.php";

// Nhận dữ liệu từ form
$ga_di     = $_POST['ga_di'] ?? '';
$ga_den    = $_POST['ga_den'] ?? '';
$ngay_di   = $_POST['ngay_di'] ?? '';
$trip_type = $_POST['trip_type'] ?? 'motchieu';
$ngay_ve   = $_POST['ngay_ve'] ?? null;

// Kiểm tra dữ liệu đầu vào
if (empty($ga_di) || empty($ga_den) || empty($ngay_di)) {
  echo json_encode(["error" => "Thiếu thông tin ga hoặc ngày đi"]);
  exit;
}

// Truy vấn chuyến đi
$sql_di = "SELECT id_chuyen, ten_tau, ga_di, ga_den, ngay_di, gio_di, gia_ve 
           FROM chuyen_tau 
           WHERE ga_di = '$ga_di' AND ga_den = '$ga_den' AND ngay_di = '$ngay_di'";
$result_di = mysqli_query($conn, $sql_di);

$chuyen_di = [];
while ($row = mysqli_fetch_assoc($result_di)) {
  $chuyen_di[] = $row;
}

// Truy vấn chuyến về nếu là khứ hồi
$chuyen_ve = [];
if ($trip_type === 'khuhoi' && !empty($ngay_ve)) {
  $sql_ve = "SELECT id_chuyen, ten_tau, ga_di, ga_den, ngay_di, gio_di, gia_ve 
             FROM chuyen_tau 
             WHERE ga_di = '$ga_den' AND ga_den = '$ga_di' AND ngay_di = '$ngay_ve'";
  $result_ve = mysqli_query($conn, $sql_ve);

  while ($row = mysqli_fetch_assoc($result_ve)) {
    $chuyen_ve[] = $row;
  }
}

// Trả về kết quả JSON
echo json_encode([
  "chuyen_di" => $chuyen_di,
  "chuyen_ve" => $chuyen_ve
]);
?>