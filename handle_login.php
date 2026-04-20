<?php
session_start(); // Bắt đầu session
include 'connect.php'; // Kết nối CSDL

// Kiểm tra nếu là phương thức POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Lấy dữ liệu từ form
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // --- Kiểm tra dữ liệu đầu vào ---
    if (empty($email) || empty($password)) {
        $_SESSION['error_message'] = "Vui lòng nhập email và mật khẩu.";
        header("Location: login.php");
        exit();
    }

    // --- Tìm người dùng trong CSDL ---
    // Sử dụng Prepared Statement để bảo mật
    $stmt = $conn->prepare("SELECT id, ho_ten, mat_khau FROM nguoi_dung WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        // Tìm thấy người dùng
        $user = $result->fetch_assoc();

        // --- Xác thực mật khẩu ---
        if (password_verify($password, $user['mat_khau'])) {
            // Mật khẩu chính xác!
            
            // Lưu thông tin người dùng vào session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['ho_ten'];
            
            $stmt->close();
            $conn->close();
            
            // Chuyển hướng về trang chủ
            header("Location: index.php");
            exit();
            
        } else {
            // Sai mật khẩu
            $_SESSION['error_message'] = "Email hoặc mật khẩu không chính xác.";
            $stmt->close();
            $conn->close();
            header("Location: login.php");
            exit();
        }

    } else {
        // Không tìm thấy người dùng (Email sai)
        $_SESSION['error_message'] = "Email hoặc mật khẩu không chính xác.";
        $stmt->close();
        $conn->close();
        header("Location: login.php");
        exit();
    }

} else {
    // Nếu không phải POST, chuyển về trang chủ
    header("Location: index.php");
    exit();
}
?>