<?php
session_start();
require 'functions.php';

// chưa gửi form mà vào thẳng trang này thì quay lại form
if (!isset($_SESSION['lien_he'])) {
    header('Location: contact.php');
    exit;
}

$lienHe = $_SESSION['lien_he'];
unset($_SESSION['lien_he']); // chỉ hiện 1 lần
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gửi thành công</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="done">
    <img src="uploads/<?= e($lienHe['avatar']) ?>" alt="Ảnh đại diện">
    <h1>Gửi thành công</h1>
    <p class="sub">Cảm ơn <?= e($lienHe['name']) ?>, chúng tôi đã nhận được liên hệ của bạn.</p>
    <a href="contact.php">Gửi liên hệ khác</a>
</main>
</body>
</html>
