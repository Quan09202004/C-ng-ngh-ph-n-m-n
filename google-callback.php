<?php
// Nhúng tệp cấu hình (nó đã bao gồm session_start() và connect.php)
include 'google_config.php';

// Kiểm tra xem Google có trả về mã 'code' không
if (isset($_GET['code'])) {
    
    // Lấy Access Token từ mã 'code'
    $token = $gClient->fetchAccessTokenWithAuthCode($_GET['code']);

    // Nếu có lỗi, quay về trang đăng nhập
    if (isset($token['error'])) {
        $_SESSION['error_message'] = 'Đăng nhập Google thất bại. Vui lòng thử lại.';
        header('Location: login.php');
        exit();
    }

    // Đặt Access Token cho Google Client
    $gClient->setAccessToken($token['access_token']);

    // Lấy thông tin tài khoản người dùng từ Google
    $google_oauth = new Google_Service_Oauth2($gClient);
    $google_account_info = $google_oauth->userinfo->get();

    $email = $google_account_info->email;
    $name = $google_account_info->name;
    // $google_id = $google_account_info->id; // Bạn có thể lưu cả ID Google nếu muốn

    // --- KIỂM TRA DATABASE CỦA BẠN ---
    
    // 1. Kiểm tra xem email này đã tồn tại trong bảng 'nguoi_dung' chưa
    $stmt_check = $conn->prepare("SELECT id, ho_ten FROM nguoi_dung WHERE email = ?");
    $stmt_check->bind_param("s", $email);
    $stmt_check->execute();
    $result_check = $stmt_check->get_result();

    if ($result_check->num_rows > 0) {
        // --- 2a. Người dùng ĐÃ TỒN TẠI ---
        // Chỉ cần lấy thông tin và đăng nhập
        $user = $result_check->fetch_assoc();
        
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['ho_ten'];
        
    } else {
        // --- 2b. Người dùng CHƯA TỒN TẠI ---
        // Tạo tài khoản mới cho họ
        
        // Tạo một mật khẩu ngẫu nhiên (hoặc để trống) vì họ đăng nhập bằng Google
        $placeholder_password = password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT);
        
        $stmt_insert = $conn->prepare("INSERT INTO nguoi_dung (ho_ten, email, mat_khau) VALUES (?, ?, ?)");
        $stmt_insert->bind_param("sss", $name, $email, $placeholder_password);
        $stmt_insert->execute();
        
        // Lấy ID của người dùng vừa tạo
        $new_user_id = $stmt_insert->insert_id;
        
        // Đăng nhập cho họ
        $_SESSION['user_id'] = $new_user_id;
        $_SESSION['user_name'] = $name;

        $stmt_insert->close();
    }

    $stmt_check->close();
    $conn->close();

    // 3. Chuyển hướng về trang chủ
    header('Location: index.php');
    exit();

} else {
    // Nếu không có 'code', ai đó truy cập trực tiếp, đá về trang chủ
    header('Location: index.php');
    exit();
}
?>