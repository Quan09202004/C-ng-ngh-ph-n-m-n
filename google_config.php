<?php
// Khởi động session nếu chưa có
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Nhúng kết nối CSDL và thư viện Google
include_once 'connect.php';

// Kiểm tra xem thư viện đã cài chưa
if (!file_exists('vendor/autoload.php')) {
    die('Vui lòng cài đặt thư viện Google API: <code>composer require google/apiclient</code>');
}
require_once 'vendor/autoload.php';

$gClient = new Google_Client();

// CẤU HÌNH THÔNG SỐ (Lấy từ Google Cloud Console của bạn)
// Hãy thay thế bằng Client ID và Client Secret CHÍNH XÁC của bạn nếu có thay đổi
$gClient->setClientId("391775166516-2ghe7s900t40etb31ov1inmbvb1fis18.apps.googleusercontent.com");
$gClient->setClientSecret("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");
$gClient->setRedirectUri("http://localhost/ShopGiay/google-callback.php");

// Fix lỗi SSL trên XAMPP (Localhost)
$gClient->setHttpClient(new \GuzzleHttp\Client(['verify' => false]));

// Quyền truy cập
$gClient->addScope("email");
$gClient->addScope("profile");

// Tạo link đăng nhập
$google_login_url = $gClient->createAuthUrl();
?>