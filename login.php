<?php
// Nhúng file cấu hình để lấy biến $google_login_url
// File này cũng đã start session và connect db
include 'google_config.php';

// Nếu đã đăng nhập thì về trang chủ
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - ShopGiay</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="style_auth.css">
</head>
<body>

    <!-- Header -->
    <header>
        <nav>
            <div class="header-left">
                <a href="index.php" class="logo">
                    <img src="images/logo.png" alt="Logo Shop" onerror="this.src='https://placehold.co/50x50/3498db/white?text=LOGO'"> 
                  
                </a>
            </div>
            <div class="header-center"><form class="search-bar" style="visibility: hidden;"></form></div>
            <div class="header-right">
                <a href="index.php" style="text-decoration: none; color: #333;">Trang chủ</a>
            </div>
        </nav>
    </header>

    <!-- Phần Form -->
    <main class="auth-container">
        <div class="auth-form-wrapper">
            <h2>Đăng nhập</h2>
            
            <form action="handle_login.php" method="POST">
                
                <?php
                if (isset($_SESSION['error_message'])) {
                    echo '<p class="error-message">' . htmlspecialchars($_SESSION['error_message']) . '</p>';
                    unset($_SESSION['error_message']);
                }
                if (isset($_SESSION['success_message'])) {
                    echo '<p class="success-message">' . htmlspecialchars($_SESSION['success_message']) . '</p>';
                    unset($_SESSION['success_message']);
                }
                ?>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required placeholder="Nhập email của bạn">
                </div>
                <div class="form-group">
                    <label for="password">Mật khẩu</label>
                    <input type="password" id="password" name="password" required placeholder="Nhập mật khẩu">
                </div>
                <div class="form-group">
                    <button type="submit" class="auth-button">Đăng nhập</button>
                </div>
            </form>

            <!-- NÚT ĐĂNG NHẬP GOOGLE -->
            <div class="auth-separator">
                <span>HOẶC</span>
            </div>
            
            <a href="<?php echo htmlspecialchars($google_login_url); ?>" class="auth-button google-button">
                <!-- Icon Google SVG -->
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 48 48"><path fill="#FFC107" d="M43.611,20.083H42V20H24v8h11.303c-1.649,4.657-6.08,8-11.303,8c-6.627,0-12-5.373-12-12c0-6.627,5.373-12,12-12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C12.955,4,4,12.955,4,24c0,11.045,8.955,20,20,20c11.045,0,20-8.955,20-20C44,22.659,43.862,21.35,43.611,20.083z"></path><path fill="#FF3D00" d="M6.306,14.691l6.571,4.819C14.655,15.108,18.961,12,24,12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C16.318,4,9.656,8.337,6.306,14.691z"></path><path fill="#4CAF50" d="M24,44c5.166,0,9.86-1.977,13.409-5.192l-6.19-5.238C29.211,35.091,26.715,36,24,36c-5.202,0-9.619-3.317-11.283-7.946l-6.522,5.025C9.505,39.556,16.227,44,24,44z"></path><path fill="#1976D2" d="M43.611,20.083H42V20H24v8h11.303c-0.792,2.237-2.231,4.166-4.087,5.574l6.19,5.238C39.712,34.331,44,28.169,44,20C44,22.659,43.862,21.35,43.611,20.083z"></path></svg>
                <span>Tiếp tục với Google</span>
            </a>

            <p class="auth-switch">
                Chưa có tài khoản? <a href="register.php">Đăng ký ngay</a>
            </p>
        </div>
    </main>

</body>
</html>