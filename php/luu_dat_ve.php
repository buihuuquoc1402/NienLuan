<?php
header('Content-Type: application/json');

// Kết nối CSDL;
include "ketnoi.php"; 

// Nhận dữ liệu JSON từ frontend
$data = json_decode(file_get_contents("php://input"), true);

// Kiểm tra dữ liệu bắt buộc
if (!$data || !isset($data["hoten"], $data["email"], $data["id_chuyen_di"], $data["loai_ve"], $data["ga_den"], $data["ga_di"], $data["ngay_di"], $data["tong_tien"])) {
    echo json_encode(["error" => "Thiếu dữ liệu bắt buộc"]);
    exit;
}

// Gán biến tạm để tránh lỗi bind_param
$ghe_di = isset($data["ghe_chieu_di"]) ? json_encode($data["ghe_chieu_di"]) : json_encode([]);
$ghe_ve = isset($data["ghe_chieu_ve"]) ? json_encode($data["ghe_chieu_ve"]) : json_encode([]);
$id_chuyen_ve = $data["id_chuyen_ve"] ?? null;
$ngay_ve = $data["ngay_ve"] ?? null;
$id_nguoidat = $data["id"] ?? null;

// Chuẩn bị câu lệnh INSERT
$stmt = $conn->prepare("INSERT INTO dat_ve (
    id_nguoidat, hoten, email, id_chuyen_di, ghe_chieu_di,
    id_chuyen_ve, ghe_chieu_ve, loai_ve, ga_den, ga_di,
    ngay_di, ngay_ve, tong_tien
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

$stmt->bind_param(
    "sssssssssssss",
    $id_nguoidat,
    $data["hoten"],
    $data["email"],
    $data["id_chuyen_di"],
    $ghe_di,
    $id_chuyen_ve,
    $ghe_ve,
    $data["loai_ve"],
    $data["ga_den"],
    $data["ga_di"],
    $data["ngay_di"],
    $ngay_ve,
    $data["tong_tien"]
);

// Thực thi và phản hồi
if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "Lưu thành công"]);
} else {
    echo json_encode(["success" => false, "message" => "Lỗi SQL: " . $stmt->error]);
}

$stmt->close();
$conn->close();