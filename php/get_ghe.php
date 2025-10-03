<?php
header('Content-Type: application/json');
include 'ketnoi.php';

$ten_toa = $_POST['ten_toa'] ?? ''; // hoặc $_POST nếu dùng POST
$loai_ghe = "Ghế mềm"; // hoặc lấy từ DB nếu có

$sql = "SELECT id_ghe, so_ghe, trang_thai FROM ghe_ngoi WHERE ten_toa = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $ten_toa);
$stmt->execute();
$result = $stmt->get_result();

$ghes = [];
while ($row = $result->fetch_assoc()) {
    $ghes[] = [
        'id' => $row['so_ghe'],
        'booked' => $row['trang_thai'] === 'dat'
    ];
}

echo json_encode([
  'ten_toa' => $ten_toa,
  'loai_ghe' => $loai_ghe,
  'danh_sach_ghe' => $ghes
]);
?>