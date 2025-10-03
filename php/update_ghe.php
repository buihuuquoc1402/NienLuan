<?php
header("Content-Type: application/json; charset=UTF-8");
include "ketnoi.php"; // file kết nối CSDL

// Lấy dữ liệu từ fetch (JSON)
$data = json_decode(file_get_contents("php://input"), true);

// Kiểm tra dữ liệu ghế
if ((!isset($data["ghe_di"]) || !is_array($data["ghe_di"])) &&
    (!isset($data["ghe_ve"]) || !is_array($data["ghe_ve"]))) {
    echo json_encode(["success" => false, "message" => "Không có dữ liệu ghế"]);
    exit;
}

$success = true;

// Gộp ghế chiều đi và chiều về
$tatCaGhe = [];
if (isset($data["ghe_di"])) {
    $tatCaGhe = array_merge($tatCaGhe, $data["ghe_di"]);
}
if (isset($data["ghe_ve"])) {
    $tatCaGhe = array_merge($tatCaGhe, $data["ghe_ve"]);
}

foreach ($tatCaGhe as $so_ghe) {
    $sql = "UPDATE ghe_ngoi SET trang_thai = 'dat' WHERE so_ghe = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $so_ghe);

    if (!$stmt->execute()) {
        $success = false;
        break;
    }
}

if ($success) {
    echo json_encode(["success" => true, "message" => "Đặt ghế thành công"]);
} else {
    echo json_encode(["success" => false, "message" => "Có lỗi khi cập nhật"]);
}
?>
