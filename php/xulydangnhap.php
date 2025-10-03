<?php
header('Content-Type: application/json; charset=utf-8');

// ✅ Gọi file kết nối CSDL
require_once 'ketnoi.php';

// ✅ Lấy dữ liệu từ form
$email    = trim($_POST['username'] ?? ''); // Trường 'username' chứa email
$password = trim($_POST['password'] ?? '');

// ✅ Kiểm tra dữ liệu đầu vào
if ($email === '' || $password === '') {
    echo json_encode([
        "status" => "error",
        "message" => "Vui lòng nhập email và mật khẩu."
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

// ✅ Truy vấn người dùng theo email
$sql = "SELECT id, hoten, email, matkhau FROM users WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

// ✅ Kiểm tra kết quả
if ($result && $result->num_rows === 1) {
    $user = $result->fetch_assoc();

    // ✅ Kiểm tra mật khẩu
    if (password_verify($password, $user['matkhau'])) {
        echo json_encode([
            "status" => "success",
            "message" => "Đăng nhập thành công!",
            "user" => [
                "id"    => $user['id'],
                "hoten" => $user['hoten'],
                "email" => $user['email']
            ]
        ], JSON_UNESCAPED_UNICODE);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Mật khẩu không đúng."
        ], JSON_UNESCAPED_UNICODE);
    }
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Email không tồn tại."
    ], JSON_UNESCAPED_UNICODE);
}

// ✅ Đóng kết nối
$stmt->close();
$conn->close();