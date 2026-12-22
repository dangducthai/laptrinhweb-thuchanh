<?php
// Các hàm dùng chung cho form liên hệ

const CHU_DE = ['Hỗ trợ kỹ thuật', 'Góp ý', 'Hợp tác', 'Khác'];
const MAX_ANH = 2 * 1024 * 1024; // 2MB
const LOAI_ANH = ['image/jpeg' => 'jpg', 'image/png' => 'png'];

// in ra HTML an toàn, chống XSS
function e($v)
{
    return htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
}

// lấy dữ liệu từ POST, bỏ khoảng trắng thừa
function layPost($ten)
{
    $v = $_POST[$ten] ?? '';
    return is_string($v) ? trim($v) : '';
}

// kiểm tra các ô nhập chữ
function kiemTraForm($data)
{
    $errors = [];

    if ($data['name'] === '') {
        $errors['name'] = 'Vui lòng nhập họ tên.';
    }

    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Email không hợp lệ.';
    }

    if (!in_array($data['subject'], CHU_DE, true)) {
        $errors['subject'] = 'Vui lòng chọn chủ đề.';
    }

    $doDai = mb_strlen($data['message'], 'UTF-8');
    if ($doDai < 10 || $doDai > 500) {
        $errors['message'] = 'Nội dung phải từ 10 đến 500 ký tự.';
    }

    return $errors;
}

// kiểm tra ảnh, trả về câu báo lỗi (rỗng là ổn)
function kiemTraAnh($file)
{
    $maLoi = $file['error'] ?? UPLOAD_ERR_NO_FILE;

    if ($maLoi === UPLOAD_ERR_NO_FILE) {
        return 'Vui lòng chọn ảnh đại diện.';
    }

    // 1. kích thước
    if ($maLoi === UPLOAD_ERR_INI_SIZE || $file['size'] > MAX_ANH) {
        return 'Ảnh tối đa 2MB.';
    }

    if ($maLoi !== UPLOAD_ERR_OK) {
        return 'Tải ảnh bị lỗi, vui lòng thử lại.';
    }

    // 2. định dạng: xem loại thật của file, không tin đuôi file
    if (!isset(LOAI_ANH[loaiFile($file['tmp_name'])])) {
        return 'Chỉ nhận ảnh JPG hoặc PNG.';
    }

    return '';
}

function loaiFile($duongDan)
{
    return (new finfo(FILEINFO_MIME_TYPE))->file($duongDan);
}

// 3. đổi tên ngẫu nhiên rồi mới lưu
function luuAnh($file)
{
    $duoi = LOAI_ANH[loaiFile($file['tmp_name'])];
    $tenMoi = bin2hex(random_bytes(16)) . '.' . $duoi;

    if (move_uploaded_file($file['tmp_name'], __DIR__ . '/uploads/' . $tenMoi)) {
        return $tenMoi;
    }
    return '';
}

// in dòng lỗi dưới ô nhập
function hienLoi($errors, $ten)
{
    return isset($errors[$ten]) ? '<p class="error">' . e($errors[$ten]) . '</p>' : '';
}

// thêm class để tô đỏ ô bị lỗi
function lopLoi($errors, $ten)
{
    return isset($errors[$ten]) ? 'invalid' : '';
}
