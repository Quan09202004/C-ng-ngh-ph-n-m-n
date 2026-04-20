<?php
session_start();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đặt hàng thành công - ShopGiay</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        /* CSS riêng cho trang cảm ơn */
        .thank-you-box {
            text-align: center;
            padding: 50px 20px;
            max-width: 600px;
            margin: 50px auto;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .icon-check {
            font-size: 5rem;
            color: #2ecc71;
            margin-bottom: 20px;
        }
        .thank-you-box h1 {
            color: #2c3e50;
            margin-bottom: 15px;
        }
        .thank-you-box p {
            color: #555;
            line-height: 1.6;
            margin-bottom: 30px;
        }
        .btn-home {
            display: inline-block;
            background-color: #ee4d2d;
            color: white;
            padding: 12px 30px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 700;
            transition: background-color 0.3s;
        }
        .btn-home:hover {
            background-color: #d74328;
        }
    </style>
</head>
<body>

    <!-- Header (Đã đồng bộ đầy đủ) -->
    <header>
        <nav>
            <div class="header-left">
                <a href="index.php" class="logo">
                    <img src="images/logo.png" alt="Logo Shop" onerror="this.src='https://placehold.co/50x50/3498db/white?text=LOGO'"> 
                    <span>ShopGiay</span>
                </a>
            </div>

            <!-- Thêm ô tìm kiếm cho đồng bộ (tùy chọn) -->
            <div class="header-center">
                <form action="search_result.php" method="GET" class="search-bar">
                    <input type="text" name="keyword" placeholder="Tìm kiếm sản phẩm...">
                    <button type="submit">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                    </button>
                </form>
            </div>

            <div class="header-right">
                <!-- Nút Giỏ hàng -->
                <a href="cart.php" class="icon-button">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><line x1="3" y1="6" x2="21" y2="6"></line><path d="M16 10a4 4 0 0 1-8 0"></path></svg>
                </a>
                
                <!-- Nút Tài khoản / Đăng nhập -->
                <?php if (isset($_SESSION['user_id'])): ?>
                    <span class="welcome-user">Chào, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                    <a href="logout.php" style="font-size: 0.8rem; color: #777; text-decoration: none; margin-left: 5px;">(Thoát)</a>
                <?php else: ?>
                    <a href="login.php" class="icon-button">Tài khoản</a>
                <?php endif; ?>
            </div>
        </nav>
    </header>

    <main>
        <div class="thank-you-box">
            <div class="icon-check">✔</div>
            <h1>Đặt hàng thành công!</h1>
            <p>Cảm ơn bạn đã mua sắm tại ShopGiay. Chúng tôi đã nhận được đơn hàng của bạn và sẽ liên hệ sớm nhất để giao hàng.</p>
            
            <a href="index.php" class="btn-home">TIẾP TỤC MUA SẮM</a>
        </div>
    </main>

    <footer>
        <div class="footer-info">
            <h3>Công ty TNHH QPN</h3>
            <p><strong>Mã số Doanh Nghiệp:</strong> 03******05</p>
            <p>Địa chỉ văn phòng: Số 123 Đường ABC, Quận XYZ, TP.HCM</p>
        </div>
        <div class="copyright"><p>2025 Bản quyền thuộc về ShopQPN</p></div>
    </footer>

</body>
</html>