<?php
session_start(); // Bắt đầu session
include 'connect.php'; // Kết nối CSDL

// Kiểm tra nếu là phương thức POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Lấy dữ liệu từ form (và làm sạch cơ bản)
    $ho_ten = trim($_POST['ho_ten']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // --- Kiểm tra dữ liệu đầu vào ---
    if (empty($ho_ten) || empty($email) || empty($password)) {
        $_SESSION['error_message'] = "Vui lòng nhập đầy đủ thông tin.";
        header("Location: register.php");
        exit();
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error_message'] = "Địa chỉ email không hợp lệ.";
        header("Location: register.php");
        exit();
    }

    // --- Kiểm tra xem email đã tồn tại chưa ---
    // Sử dụng Prepared Statement để chống SQL Injection
    $stmt_check = $conn->prepare("SELECT id FROM nguoi_dung WHERE email = ?");
    $stmt_check->bind_param("s", $email);
    $stmt_check->execute();
    $result_check = $stmt_check->get_result();

    if ($result_check->num_rows > 0) {
        // Email đã tồn tại
        $_SESSION['error_message'] = "Email này đã được sử dụng.";
        $stmt_check->close();
        $conn->close();
        header("Location: register.php");
        exit();
    }
    $stmt_check->close();

    // --- Mã hóa mật khẩu (RẤT QUAN TRỌNG) ---
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // --- Thêm người dùng mới vào CSDL ---
    // Sử dụng Prepared Statement
    $stmt_insert = $conn->prepare("INSERT INTO nguoi_dung (ho_ten, email, mat_khau) VALUES (?, ?, ?)");
    $stmt_insert->bind_param("sss", $ho_ten, $email, $hashed_password);

    if ($stmt_insert->execute()) {
        // Đăng ký thành công
        $_SESSION['success_message'] = "Đăng ký thành công! Vui lòng đăng nhập.";
        $stmt_insert->close();
        $conn->close();
        header("Location: login.php"); // Chuyển hướng đến trang đăng nhập
        exit();
    } else {
        // Lỗi khi thêm vào CSDL
        $_SESSION['error_message'] = "Đã xảy ra lỗi. Vui lòng thử lại.";
        $stmt_insert->close();
        $conn->close();
        header("Location: register.php");
        exit();
    }

} else {
    // Nếu không phải POST, chuyển về trang chủ
    header("Location: index.php");
    exit();
}
?>