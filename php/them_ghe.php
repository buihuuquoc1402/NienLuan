<?php
include "ketnoi.php";

$ds_chuyen = ['CT001','CT002','CT003','CT004','CT005','CT006','CT007','CT008','CT009','CT010','CT011','CT012','CT013','CT014'];
$ds_loai_ghe = ['Ghế mềm'];

$so_toa = rand(9, 12); // Số toa từ 9 đến 12

for ($i = 2; $i < 2 + $so_toa; $i++) {
    $ten_toa = 'Toa ' . $i;

    for ($j = 1; $j <= 60; $j++) {
        $so_ghe = 'T' . $i . '-' . str_pad($j, 2, '0', STR_PAD_LEFT);
        $trang_thai = (rand(1, 100) <= 70) ? 'dat' : 'trong';

        // Chọn ngẫu nhiên chuyến và loại ghế
        $id_chuyen = $ds_chuyen[array_rand($ds_chuyen)];
        $loai_ghe_chon = $ds_loai_ghe[array_rand($ds_loai_ghe)];

        // Kiểm tra ghế đã tồn tại chưa
        $check = $conn->prepare("SELECT COUNT(*) FROM ghe_ngoi WHERE ten_toa = ? AND so_ghe = ?");
        $check->bind_param("ss", $ten_toa, $so_ghe);
        $check->execute();
        $check->bind_result($count);
        $check->fetch();
        $check->close();

        if ($count == 0) {
            // Thêm ghế mới
            $insert = $conn->prepare("INSERT INTO ghe_ngoi (id_chuyen, so_ghe, loai_ghe, ten_toa, trang_thai) VALUES (?, ?, ?, ?, ?)");
            $insert->bind_param("sssss", $id_chuyen, $so_ghe, $loai_ghe_chon, $ten_toa, $trang_thai);
            $insert->execute();
            $insert->close();
        }
    }
}

echo "✅ Đã thêm dữ liệu ghế ngồi";
?>