<?php
session_start();
require 'functions.php';

$data = ['name' => '', 'email' => '', 'subject' => '', 'message' => ''];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($data as $ten => $v) {
        $data[$ten] = layPost($ten);
    }

    $anh = $_FILES['avatar'] ?? [];
    $errors = kiemTraForm($data);

    $loiAnh = kiemTraAnh($anh);
    if ($loiAnh !== '') {
        $errors['avatar'] = $loiAnh;
    }

    // không có lỗi thì mới lưu ảnh
    if (!$errors) {
        $tenAnh = luuAnh($anh);

        if ($tenAnh === '') {
            $errors['avatar'] = 'Không lưu được ảnh, vui lòng thử lại.';
        } else {
            // chuyển trang để F5 không bị gửi lại form
            $_SESSION['lien_he'] = ['name' => $data['name'], 'avatar' => $tenAnh];
            header('Location: success.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Liên hệ</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
    <h1>Liên hệ</h1>
    <p class="sub">Vui lòng nhập đầy đủ thông tin bên dưới.</p>

    <!-- novalidate: tắt kiểm tra của trình duyệt để thấy lỗi từ PHP -->
    <form method="post" enctype="multipart/form-data" novalidate>
        <label for="name">Họ tên</label>
        <input type="text" id="name" name="name" class="<?= lopLoi($errors, 'name') ?>" value="<?= e($data['name']) ?>">
        <?= hienLoi($errors, 'name') ?>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" class="<?= lopLoi($errors, 'email') ?>" value="<?= e($data['email']) ?>">
        <?= hienLoi($errors, 'email') ?>

        <label for="subject">Chủ đề</label>
        <select id="subject" name="subject" class="<?= lopLoi($errors, 'subject') ?>">
            <option value="">Chọn chủ đề</option>
            <?php foreach (CHU_DE as $cd): ?>
                <option value="<?= e($cd) ?>" <?= $cd === $data['subject'] ? 'selected' : '' ?>><?= e($cd) ?></option>
            <?php endforeach; ?>
        </select>
        <?= hienLoi($errors, 'subject') ?>

        <label for="message">Nội dung</label>
        <textarea id="message" name="message" rows="5" placeholder="Nhập nội dung liên hệ..." class="<?= lopLoi($errors, 'message') ?>"><?= e($data['message']) ?></textarea>
        <?= hienLoi($errors, 'message') ?>

        <label for="avatar">Ảnh đại diện <span>JPG, PNG, tối đa 2MB</span></label>
        <input type="file" id="avatar" name="avatar" accept=".jpg,.jpeg,.png" class="<?= lopLoi($errors, 'avatar') ?>">
        <?= hienLoi($errors, 'avatar') ?>
        <?php if ($errors && !isset($errors['avatar'])): ?>
            <!-- trình duyệt không cho giữ lại file đã chọn -->
            <p class="error">Vui lòng chọn lại ảnh.</p>
        <?php endif; ?>

        <button type="submit">Gửi liên hệ</button>
    </form>
</main>
</body>
</html>
