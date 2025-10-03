<?php
header("Content-Type: application/json; charset=UTF-8");
include "ketnoi.php";

if (!$conn) {
  echo json_encode(["success" => false, "message" => "Lỗi kết nối CSDL"]);
  exit;
}

$raw = file_get_contents("php://input");
if (!$raw) {
  echo json_encode(["success" => false, "message" => "Không nhận được dữ liệu"]);
  exit;
}

$data = json_decode($raw, true);
if (!isset($data["ghe"]) || !is_array($data["ghe"]) || empty($data["ghe"])) {
  echo json_encode(["success" => false, "message" => "Dữ liệu ghế không hợp lệ"]);
  exit;
}

$gheHuy = $data["ghe"];
$success = true;
$loiGhe = [];

$conn->begin_transaction();

foreach ($gheHuy as $so_ghe) {
  $so_ghe = trim($so_ghe);
  $sql = "UPDATE ghe_ngoi SET trang_thai = 'trong' WHERE so_ghe = ?";
  $stmt = $conn->prepare($sql);

  if (!$stmt) {
    $success = false;
    break;
  }

  $stmt->bind_param("s", $so_ghe);
  if (!$stmt->execute()) {
    $loiGhe[] = $so_ghe;
    $success = false;
    break;
  }

  $stmt->close();
}

if ($success) {
  $conn->commit();
  echo json_encode(["success" => true, "message" => "Đã trả lại ghế thành công"]);
} else {
  $conn->rollback();
  echo json_encode([
    "success" => false,
    "message" => "Lỗi khi cập nhật ghế: " . implode(", ", $loiGhe)
  ]);
}
?>
