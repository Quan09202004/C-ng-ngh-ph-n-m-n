<?php
// Thông tin để kết nối với database
$servername = "localhost"; // Máy chủ (thường là localhost khi dùng XAMPP)
// Nếu bạn đã đổi cổng MySQL trong XAMPP (ví dụ 3307), hãy dùng: "localhost:3307"
$username = "root";      // Tên người dùng (mặc định của XAMPP là 'root')
$password = "";          // Mật khẩu (mặc định của XAMPP là rỗng)
$dbname = "db_ban_giay"; // Tên database bạn đã tạo

// 1. Tạo kết nối
$conn = new mysqli($servername, $username, $password, $dbname);

// 2. Kiểm tra kết nối
if ($conn->connect_error) {
    // Nếu kết nối thất bại, hiển thị lỗi và dừng chương trình
    die("Kết nối thất bại: " . $conn->connect_error);
}

// 3. Thiết lập UTF-8 để hiển thị tiếng Việt chính xác
$conn->set_charset("utf8mb4");
?>