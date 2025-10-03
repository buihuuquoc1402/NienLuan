<?php
header("Content-Type: application/json; charset=UTF-8");
include "ketnoi.php";

if (!$conn) {
  echo json_encode(["success" => false, "message" => "Lỗi kết nối CSDL"]);
  exit;
}

$id_dat_ve = $_GET['id_dat_ve'] ?? null;
if (!$id_dat_ve || !is_numeric($id_dat_ve)) {
  echo json_encode(["success" => false, "message" => "Thiếu hoặc sai định dạng mã vé"]);
  exit;
}

// Kiểm tra vé
$sql = "SELECT ngay_di FROM dat_ve WHERE id_dat_ve = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_dat_ve);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if (!$row) {
  echo json_encode(["success" => false, "message" => "Không tìm thấy vé"]);
  exit;
}

$ngay_di = new DateTime($row['ngay_di']);
$hom_nay = new DateTime();
$khoang_cach = $hom_nay->diff($ngay_di)->days;

if ($ngay_di <= $hom_nay) {
  echo json_encode(["success" => false, "message" => "Vé đã quá hạn, không thể hủy"]);
  exit;
}

if ($khoang_cach < 2) {
  echo json_encode(["success" => false, "message" => "Không thể hủy vé trong vòng 2 ngày trước khi tàu chạy"]);
  exit;
}

// Hủy vé
$sql = "DELETE FROM dat_ve WHERE id_dat_ve = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_dat_ve);

if ($stmt->execute()) {
  echo json_encode(["success" => true, "message" => "Hủy vé thành công"]);
} else {
  echo json_encode(["success" => false, "message" => "Không thể hủy vé"]);
}

$stmt->close();
$conn->close();
?>
