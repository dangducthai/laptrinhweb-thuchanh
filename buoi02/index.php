<?php
// Bài tập: tính điểm tổng kết và phân loại sinh viên
// Gộp Yêu cầu 1 (bảng 5 sinh viên) và Yêu cầu 2 (form nhập) vào một trang
require_once 'functions.php';

// ----- Xử lý form (Yêu cầu 2) -----
$errors = [];
$ketQua = null;
$name = $class = $a11 = $a12 = $a2 = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name']  ?? '');
    $class = trim($_POST['class'] ?? '');
    $a11   = trim($_POST['a11']   ?? '');
    $a12   = trim($_POST['a12']   ?? '');
    $a2    = trim($_POST['a2']    ?? '');

    if ($name === '') {
        $errors['name'] = 'Vui lòng nhập tên sinh viên.';
    } elseif (mb_strlen($name) < 2) {
        $errors['name'] = 'Tên phải có ít nhất 2 ký tự.';
    }
    if ($class === '') {
        $errors['class'] = 'Vui lòng nhập lớp.';
    }

    $cacDiem = ['a11' => $a11, 'a12' => $a12, 'a2' => $a2];
    foreach ($cacDiem as $key => $value) {
        $tenO = strtoupper($key);
        if ($value === '') {
            $errors[$key] = "Vui lòng nhập điểm $tenO.";
        } elseif (!is_numeric($value)) {
            $errors[$key] = "Điểm $tenO phải là số.";
        } elseif ($value < 0 || $value > 10) {
            $errors[$key] = "Điểm $tenO phải từ 0 đến 10.";
        }
    }

    if (empty($errors)) {
        $tongKet = tinhDiemTongKet((float)$a11, (float)$a12, (float)$a2);
        $ketQua = ['name' => $name, 'tongKet' => $tongKet, 'loai' => phanLoai($tongKet)];
    }
}

function hienLoi($errors, $key)
{
    if (isset($errors[$key])) {
        echo '<span class="loi">' . $errors[$key] . '</span>';
    }
}

// Màu cho từng loại để tô dòng trong bảng
function mauLoai($loai)
{
    $mau = ['Giỏi' => '#d4f5d4', 'Khá' => '#dceeff', 'Trung bình' => '#fff6cc', 'Yếu' => '#ffd9d9'];
    return $mau[$loai] ?? '#fff';
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Tính điểm sinh viên</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        table { border-collapse: collapse; margin-bottom: 30px; }
        th, td { border: 1px solid #999; padding: 8px 12px; text-align: center; }
        th { background: #2c7be5; color: #fff; }
        td.ten { text-align: left; }
        .dong { margin-bottom: 12px; }
        label { display: inline-block; width: 110px; }
        input { padding: 5px; width: 200px; }
        .loi { color: red; font-size: 14px; margin-left: 8px; }
        .ketqua { margin-top: 20px; padding: 12px; border: 1px solid #2c7be5; background: #eef5ff; width: 420px; }
    </style>
</head>
<body>
    <h2>Yêu cầu 1: Danh sách sinh viên</h2>
    <table>
        <tr>
            <th>STT</th><th>Tên</th><th>Lớp</th>
            <th>A11 (30%)</th><th>A12 (30%)</th><th>A2 (40%)</th>
            <th>Điểm tổng kết</th><th>Phân loại</th>
        </tr>
        <?php $tongCaLop = 0; ?>
        <?php foreach ($students as $i => $sv): ?>
            <?php
                $tk   = tinhDiemTongKet($sv['a11'], $sv['a12'], $sv['a2']);
                $loai = phanLoai($tk);
                $tongCaLop += $tk;
            ?>
            <tr style="background: <?= mauLoai($loai) ?>">
                <td><?= $i + 1 ?></td>
                <td class="ten"><?= htmlspecialchars($sv['name']) ?></td>
                <td><?= htmlspecialchars($sv['class']) ?></td>
                <td><?= $sv['a11'] ?></td>
                <td><?= $sv['a12'] ?></td>
                <td><?= $sv['a2'] ?></td>
                <td><b><?= $tk ?></b></td>
                <td><?= $loai ?></td>
            </tr>
        <?php endforeach; ?>
        <tr>
            <td colspan="6"><b>Điểm trung bình cả lớp</b></td>
            <td colspan="2"><b><?= round($tongCaLop / count($students), 2) ?></b></td>
        </tr>
    </table>

    <h2>Yêu cầu 2: Nhập thông tin sinh viên</h2>
    <form method="post" action="" novalidate>
        <div class="dong">
            <label>Tên:</label>
            <input type="text" name="name" value="<?= htmlspecialchars($name) ?>">
            <?php hienLoi($errors, 'name'); ?>
        </div>
        <div class="dong">
            <label>Lớp:</label>
            <input type="text" name="class" value="<?= htmlspecialchars($class) ?>">
            <?php hienLoi($errors, 'class'); ?>
        </div>
        <div class="dong">
            <label>Điểm A11:</label>
            <input type="number" step="0.1" name="a11" value="<?= htmlspecialchars($a11) ?>">
            <?php hienLoi($errors, 'a11'); ?>
        </div>
        <div class="dong">
            <label>Điểm A12:</label>
            <input type="number" step="0.1" name="a12" value="<?= htmlspecialchars($a12) ?>">
            <?php hienLoi($errors, 'a12'); ?>
        </div>
        <div class="dong">
            <label>Điểm A2:</label>
            <input type="number" step="0.1" name="a2" value="<?= htmlspecialchars($a2) ?>">
            <?php hienLoi($errors, 'a2'); ?>
        </div>
        <button type="submit">Tính điểm</button>
    </form>

    <?php if ($ketQua !== null): ?>
        <div class="ketqua">
            <p><b>Tên:</b> <?= htmlspecialchars($ketQua['name']) ?></p>
            <p><b>Điểm tổng kết:</b> <?= $ketQua['tongKet'] ?></p>
            <p><b>Phân loại:</b> <?= $ketQua['loai'] ?></p>
        </div>
    <?php endif; ?>
</body>
</html>
