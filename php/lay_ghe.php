<?php
header('Content-Type: application/json');
include "ketnoi.php"; // file này chứa thông tin kết nối CSDL

$id_chuyen = $_POST['id_chuyen'] ?? '';

if (!$id_chuyen) {
  echo json_encode(["error" => "Thiếu mã chuyến tàu"]);
  exit;
}

// Truy vấn thông tin toa và loại ghế (giả sử mỗi chuyến có 1 toa)
$sqlToa = "SELECT DISTINCT loai_ghe FROM ghe_ngoi WHERE id_chuyen = '$id_chuyen'";
$resToa = mysqli_query($conn, $sqlToa);
$rowToa = mysqli_fetch_assoc($resToa);
$loai_ghe = $rowToa['loai_ghe'] ?? 'Ghế thường';
$ten_toa = "Toa 1"; // có thể mở rộng nếu có bảng toa riêng

// Truy vấn danh sách ghế
$sqlGhe = "SELECT so_ghe, trang_thai FROM ghe_ngoi WHERE id_chuyen = '$id_chuyen' ORDER BY so_ghe ASC";
$resGhe = mysqli_query($conn, $sqlGhe);

$danh_sach_ghe = [];
while ($row = mysqli_fetch_assoc($resGhe)) {
  $danh_sach_ghe[] = [
    "id" => $row['so_ghe'],
    "booked" => ($row['trang_thai'] === 'ban')
  ];
}

// Trả về JSON
echo json_encode([
  "ten_toa" => $ten_toa,
  "loai_ghe" => $loai_ghe,
  "danh_sach_ghe" => $danh_sach_ghe
]);
?>