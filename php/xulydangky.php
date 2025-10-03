<?php
header('Content-Type: application/json; charset=utf-8');

// ✅ Gọi file kết nối
require_once 'ketnoi.php';

// ✅ Lấy dữ liệu từ form (trim để loại bỏ khoảng trắng dư)
$hoten   = trim($_POST['hoten'] ?? '');
$email   = trim($_POST['email'] ?? '');
$matkhau = trim($_POST['matkhau'] ?? '');

// ✅ Kiểm tra dữ liệu đầu vào
if ($hoten === '' || $email === '' || $matkhau === '') {
    echo json_encode([
        "status" => "error",
        "message" => "Vui lòng điền đầy đủ thông tin."
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// ✅ Kiểm tra định dạng email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode([
        "status" => "error",
        "message" => "Email không hợp lệ."
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// ✅ Kiểm tra độ mạnh mật khẩu
$regexPassword = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/';
if (!preg_match($regexPassword, $matkhau)) {
    echo json_encode([
        "status" => "error",
        "message" => "Mật khẩu phải có ít nhất 8 ký tự, gồm chữ hoa, chữ thường và số."
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// ✅ Mã hóa mật khẩu
$matkhau_mahoa = password_hash($matkhau, PASSWORD_DEFAULT);

// ✅ Kiểm tra email đã tồn tại
$sql_check = "SELECT 1 FROM users WHERE email = ?";
$stmt_check = $conn->prepare($sql_check);
$stmt_check->bind_param("s", $email);
$stmt_check->execute();
$result = $stmt_check->get_result();

if ($result && $result->num_rows > 0) {
    echo json_encode([
        "status" => "error",
        "message" => "Email đã được sử dụng."
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// ✅ Thêm người dùng mới
$sql_insert = "INSERT INTO users (hoten, email, matkhau) VALUES (?, ?, ?)";
$stmt_insert = $conn->prepare($sql_insert);
$stmt_insert->bind_param("sss", $hoten, $email, $matkhau_mahoa);

if ($stmt_insert->execute()) {
    echo json_encode([
        "status" => "success",
        "message" => "Đăng ký thành công!"
    ], JSON_UNESCAPED_UNICODE);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Lỗi khi đăng ký. Vui lòng thử lại."
    ], JSON_UNESCAPED_UNICODE);
}

// ✅ Đóng kết nối  
$stmt_check->close();
$stmt_insert->close();
$conn->close();
