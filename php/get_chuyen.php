<?php
header('Content-Type: application/json');
include 'ketnoi.php'; // file kết nối CSDL

// Nhận id_chuyen từ POST
$id_chuyen = $_POST['id_chuyen'] ?? null;

if (!$id_chuyen) {
    echo json_encode(["error" => "Thiếu id_chuyen"]);
    exit;
}

// Truy vấn chuyến cụ thể
$sql = "SELECT id_chuyen, ngay_di, ten_tau, gio_di, ga_di, ga_den, gia_ve FROM chuyen_tau WHERE id_chuyen = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $id_chuyen);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if ($row = mysqli_fetch_assoc($result)) {
    echo json_encode($row);
} else {
    echo json_encode(["error" => "Không tìm thấy chuyến"]);
}
?>