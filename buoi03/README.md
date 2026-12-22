# Buổi 3

## Các em thực hiện viết chương trình trong PHP để:

Xây dựng trang **form liên hệ** (`contact.php`) gồm các trường:

- Họ tên
- Email
- Chủ đề (chọn trong danh sách: Hỗ trợ kỹ thuật, Góp ý, Hợp tác, Khác)
- Nội dung
- Ảnh đại diện (upload file)

Yêu cầu 1: Validate dữ liệu phía server (PHP)

- Họ tên không được để trống
- Email phải đúng định dạng
- Chủ đề phải nằm trong danh sách cho phép
- Nội dung từ 10 đến 500 ký tự
- Hiển thị lỗi ngay dưới ô nhập bị sai và giữ lại dữ liệu người dùng đã nhập

Yêu cầu 2: Upload ảnh đại diện an toàn

- Chỉ nhận ảnh JPG hoặc PNG (kiểm tra loại thật của file, không dựa vào đuôi file)
- Dung lượng tối đa 2MB
- Đổi tên file ngẫu nhiên trước khi lưu vào thư mục `uploads/`
- Không cho phép chạy file PHP trong thư mục `uploads/`

Yêu cầu 3: Khi gửi thành công, chuyển sang trang `success.php` hiển thị lời cảm ơn kèm tên và ảnh đại diện vừa upload (dùng session, tránh gửi lại form khi nhấn F5)

## Cấu trúc bài làm

| File            | Nội dung                                                     |
| --------------- | ------------------------------------------------------------ |
| `contact.php`   | Form liên hệ và xử lý dữ liệu gửi lên                        |
| `functions.php` | Các hàm dùng chung: validate, kiểm tra và lưu ảnh, chống XSS |
| `success.php`   | Trang thông báo gửi thành công                               |
| `style.css`     | Giao diện                                                    |
| `uploads/`      | Thư mục lưu ảnh, có `.htaccess` chặn chạy PHP                |
