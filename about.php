<?php
declare(strict_types=1);

$me = [
    'name'   => 'Đặng Đức Thái',
    'class'  => 'CNTTD2025B.',
    'school' => 'HNMU',
    'intro'  => 'Sinh viên năm 2, đang học Lập trình Web với PHP và MySQL.',
];
$skills = ['HTML/CSS', 'PHP', 'MySQL', 'Git/GitHub', 'Python'];
$projects = [
    ['name' => 'StudentHub', 'desc' => 'Dự án lập trình web nhóm: quản lý khóa học và đăng ký học phần (PHP, MySQL).',
     'link' => 'https://github.com/dangducthai/studenthub'],
    ['name' => '......', 'desc' => '......', 'link' => ''],
];

function e(string $v): string { return htmlspecialchars($v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Giới thiệu - <?= e($me['name']) ?></title>
</head>
<body style="font-family: Arial, sans-serif; background: #f4f7fa; color: #173b57;">
<main style="max-width: 800px; margin: 40px auto; padding: 28px; background: #fff; border-radius: 14px;">
    <h1><?= e($me['name']) ?></h1>
    <p><?= e($me['class']) ?> - <?= e($me['school']) ?></p>
    <p><?= e($me['intro']) ?></p>

    <h2>Kỹ năng</h2>
    <p><?= e(implode(' · ', $skills)) ?></p>

    <h2>Dự án đã làm</h2>
    <ul>
    <?php foreach ($projects as $p): ?>
        <li><strong><?= e($p['name']) ?></strong>: <?= e($p['desc']) ?>
            <?php if ($p['link'] !== ''): ?> (<?= e($p['link']) ?>)<?php endif; ?>
        </li>
    <?php endforeach; ?>
    </ul>
</main>
</body>
</html>