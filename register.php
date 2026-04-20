<?php
// Khởi động session thủ công
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include 'connect.php'; 

// Nếu đã đăng nhập thì chuyển về trang chủ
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
    <title>Đăng ký - ShopGiay</title>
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
                    <span>ShopGiay</span>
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
            <h2>Tạo tài khoản</h2>
            <form action="handle_register.php" method="POST">
                
                <?php
                if (isset($_SESSION['error_message'])) {
                    echo '<p class="error-message">' . htmlspecialchars($_SESSION['error_message']) . '</p>';
                    unset($_SESSION['error_message']);
                }
                ?>

                <div class="form-group">
                    <label for="ho_ten">Họ và Tên</label>
                    <input type="text" id="ho_ten" name="ho_ten" required placeholder="Ví dụ: Nguyễn Văn A">
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required placeholder="Nhập email của bạn">
                </div>
                <div class="form-group">
                    <label for="password">Mật khẩu</label>
                    <input type="password" id="password" name="password" required placeholder="Nhập mật khẩu (tối thiểu 6 ký tự)">
                </div>
                
                <div class="form-group">
                    <button type="submit" class="auth-button">Đăng ký</button>
                </div>
            </form>

            <p class="auth-switch">
                Đã có tài khoản? <a href="login.php">Đăng nhập</a>
            </p>
        </div>
    </main>

</body>
</html>