<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'ketnoi.php';

// ✅ Lấy dữ liệu từ form
$email         = trim($_POST['email'] ?? '');
$matkhau_cu    = trim($_POST['matkhau_cu'] ?? '');
$matkhau_moi   = trim($_POST['matkhau_moi'] ?? '');

// ✅ Kiểm tra dữ liệu đầu vào
if ($email === '' || $matkhau_cu === '' || $matkhau_moi === '') {
    echo json_encode([
        "status" => "error",
        "message" => "Vui lòng nhập đầy đủ thông tin."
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

// ✅ Kiểm tra độ mạnh mật khẩu mới
$regexPassword = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/';
if (!preg_match($regexPassword, $matkhau_moi)) {
    echo json_encode([
        "status" => "error",
        "message" => "Mật khẩu mới phải có ít nhất 8 ký tự, gồm chữ hoa, chữ thường và số."
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// ✅ Truy vấn người dùng
$sql = "SELECT matkhau FROM users WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows === 1) {
    $user = $result->fetch_assoc();

    // ✅ Kiểm tra mật khẩu cũ
    if (!password_verify($matkhau_cu, $user['matkhau'])) {
        echo json_encode([
            "status" => "error",
            "message" => "Mật khẩu cũ không đúng."
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // ✅ Mã hóa mật khẩu mới
    $matkhau_moi_mahoa = password_hash($matkhau_moi, PASSWORD_DEFAULT);

    // ✅ Cập nhật mật khẩu
    $sql_update = "UPDATE users SET matkhau = ? WHERE email = ?";
    $stmt_update = $conn->prepare($sql_update);
    $stmt_update->bind_param("ss", $matkhau_moi_mahoa, $email);

    if ($stmt_update->execute()) {
        echo json_encode([
            "status" => "success",
            "message" => "Đổi mật khẩu thành công!"
        ], JSON_UNESCAPED_UNICODE);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Lỗi khi cập nhật mật khẩu."
        ], JSON_UNESCAPED_UNICODE);
    }

    $stmt_update->close();
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Email không tồn tại."
    ], JSON_UNESCAPED_UNICODE);
}

$stmt->close();
$conn->close();