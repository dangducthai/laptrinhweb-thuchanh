<?php

$students = [
    ['name' => 'Nguyễn Văn An',   'class' => 'CNTT1', 'a11' => 8.5, 'a12' => 9.0, 'a2' => 8.0],
    ['name' => 'Trần Thị Bình',   'class' => 'CNTT1', 'a11' => 7.0, 'a12' => 6.5, 'a2' => 7.0],
    ['name' => 'Lê Văn Cường',    'class' => 'CNTT2', 'a11' => 5.0, 'a12' => 6.0, 'a2' => 5.5],
    ['name' => 'Phạm Thị Dung',   'class' => 'CNTT2', 'a11' => 4.0, 'a12' => 3.5, 'a2' => 5.0],
    ['name' => 'Hoàng Văn Em',    'class' => 'CNTT3', 'a11' => 9.5, 'a12' => 8.5, 'a2' => 9.0],
];

function tinhDiemTongKet($a11, $a12, $a2)
{
    $diem = $a11 * 0.3 + $a12 * 0.3 + $a2 * 0.4;
    return round($diem, 2);
}

function phanLoai($diemTongKet)
{
    if ($diemTongKet >= 8) {
        return 'Giỏi';
    } elseif ($diemTongKet >= 6.5) {
        return 'Khá';
    } elseif ($diemTongKet >= 5) {
        return 'Trung bình';
    } else {
        return 'Yếu';
    }
}
