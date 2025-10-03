<?php
$serverName = "localhost"; // hoặc tên server của bạn
$connectionInfo = array(
    "Database" => "BanVeTau", // tên CSDL
    "UID" => "sa",           // tài khoản SQL
    "PWD" => "123",       // mật khẩu SQL
    "CharacterSet" => "UTF-8"
);

$conn = sqlsrv_connect($serverName, $connectionInfo);

if ($conn) {
    echo "✅ Kết nối thành công đến SQL Server!";
    sqlsrv_close($conn); // đóng kết nối sau khi test
} else {
    echo "❌ Kết nối thất bại.<br>";
    die(print_r(sqlsrv_errors(), true)); // in lỗi chi tiết
}
?>
