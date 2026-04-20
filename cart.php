<?php
session_start();
include 'connect.php';

// 1. XỬ LÝ: Xóa sản phẩm khỏi giỏ
if (isset($_GET['action']) && $_GET['action'] == 'remove' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    unset($_SESSION['cart'][$id]);
    header("Location: cart.php");
    exit();
}

// 2. XỬ LÝ: Cập nhật số lượng (+/-)
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    if ($_GET['action'] == 'increase') {
        $_SESSION['cart'][$id]++;
    } elseif ($_GET['action'] == 'decrease') {
        if ($_SESSION['cart'][$id] > 1) {
            $_SESSION['cart'][$id]--;
        } else {
            unset($_SESSION['cart'][$id]);
        }
    }
    header("Location: cart.php");
    exit();
}

// 3. Lấy dữ liệu hiển thị
$cart_items = [];
$total_price = 0;
$count_items = 0;

if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    $ids = implode(',', array_keys($_SESSION['cart']));
    $sql = "SELECT * FROM san_pham WHERE id IN ($ids)";
    $result = $conn->query($sql);
    
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $row['qty'] = $_SESSION['cart'][$row['id']];
            $cart_items[] = $row;
            $total_price += $row['gia_ban'] * $row['qty'];
            $count_items += $row['qty'];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Giỏ hàng - ShopGiay</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    
    <style>
        /* CSS RIÊNG CHO TRANG GIỎ HÀNG */
        body { background-color: #f4f6f8; }
        
        .cart-wrapper {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
            display: flex;
            gap: 30px;
            align-items: flex-start;
        }
        
        /* Cột trái */
        .cart-list {
            flex: 2;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            overflow: hidden;
        }
        
        .cart-header {
            padding: 20px;
            border-bottom: 1px solid #eee;
            font-size: 1.2rem;
            font-weight: 700;
            color: #2c3e50;
        }
        
        .cart-item {
            display: flex;
            align-items: center;
            padding: 20px;
            border-bottom: 1px solid #f0f0f0;
        }
        .cart-item:last-child { border-bottom: none; }
        
        .item-img {
            width: 100px;
            height: 100px;
            border-radius: 8px;
            object-fit: cover;
            border: 1px solid #eee;
        }
        
        .item-info { flex-grow: 1; padding: 0 20px; }
        
        .item-name {
            font-size: 1.1rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
            display: block;
            text-decoration: none;
        }
        .item-name:hover { color: #3498db; }
        
        .item-price { color: #e74c3c; font-weight: 700; }
        
        /* Bộ điều khiển số lượng */
        .qty-control {
            display: flex;
            align-items: center;
            border: 1px solid #ddd;
            border-radius: 5px;
            overflow: hidden;
        }
        
        .qty-btn {
            display: inline-block;
            padding: 5px 12px;
            background: #f8f9fa;
            color: #333;
            text-decoration: none;
            font-weight: bold;
            transition: background 0.2s;
        }
        .qty-btn:hover { background: #e2e6ea; }
        
        .qty-value {
            padding: 5px 15px;
            border-left: 1px solid #ddd;
            border-right: 1px solid #ddd;
            font-weight: 600;
            min-width: 20px;
            text-align: center;
        }
        
        .item-remove {
            margin-left: 20px;
            color: #999;
            cursor: pointer;
            transition: color 0.2s;
        }
        .item-remove:hover { color: #e74c3c; }
        
        /* Cột phải */
        .cart-summary {
            flex: 1;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            position: sticky;
            top: 100px;
        }
        
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            color: #555;
        }
        
        .summary-total {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px dashed #ddd;
            font-size: 1.2rem;
            font-weight: 700;
            color: #2c3e50;
        }
        
        .btn-checkout {
            display: block;
            width: 100%;
            background-color: #e74c3c;
            color: white;
            text-align: center;
            padding: 15px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 700;
            margin-top: 25px;
            transition: background 0.3s;
            box-sizing: border-box;
        }
        .btn-checkout:hover { background-color: #c0392b; }
        
        .continue-link {
            display: block;
            text-align: center;
            margin-top: 15px;
            color: #3498db;
            text-decoration: none;
            font-size: 0.9rem;
        }
        
        @media (max-width: 768px) {
            .cart-wrapper { flex-direction: column; }
            .cart-list, .cart-summary { width: 100%; }
        }
    </style>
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
            
            <div class="header-center">
                <form action="search_result.php" method="GET" class="search-bar">
                    <input type="text" name="keyword" placeholder="Tìm kiếm sản phẩm...">
                    <button type="submit">🔍</button>
                </form>
            </div>

            <div class="header-right">
                <!-- ICON GIỎ HÀNG CHUẨN -->
                <a href="cart.php" class="icon-button" style="color: #3498db;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><line x1="3" y1="6" x2="21" y2="6"></line><path d="M16 10a4 4 0 0 1-8 0"></path></svg>
                    
                    <?php if(isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>
                        <span class="badge"><?php echo count($_SESSION['cart']); ?></span>
                    <?php endif; ?>
                </a>
                
                <?php if (isset($_SESSION['user_id'])): ?>
                    <span class="welcome-user">Chào, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                    <a href="logout.php" style="font-size: 0.8rem; color: #777; text-decoration: none; margin-left: 5px;">(Thoát)</a>
                <?php else: ?>
                    <a href="login.php" class="icon-button">👤 Tài khoản</a>
                <?php endif; ?>
            </div>
        </nav>
    </header>

    <main>
        <?php if (empty($cart_items)): ?>
            <div style="text-align: center; padding: 80px 20px;">
                <img src="https://cdni.iconscout.com/illustration/premium/thumb/empty-cart-2130356-1800917.png" alt="Empty Cart" style="width: 200px; opacity: 0.7;">
                <h2 style="color: #555; margin-top: 20px;">Giỏ hàng của bạn đang trống</h2>
                <a href="index.php" class="btn-checkout" style="max-width: 250px; margin: 0 auto; background: #3498db;">Tiếp tục mua sắm</a>
            </div>
        <?php else: ?>
            <div class="cart-wrapper">
                <div class="cart-list">
                    <div class="cart-header">Giỏ hàng (<?php echo $count_items; ?> sản phẩm)</div>
                    <?php foreach ($cart_items as $item): ?>
                    <div class="cart-item">
                        <?php 
                            $img_db = $item['hinh_anh_url'];
                            if (strpos($img_db, 'http') === 0) $final_img = $img_db;
                            else {
                                if (strpos($img_db, 'images/') === 0) $final_img = $img_db; 
                                else $final_img = 'images/' . $img_db; 
                            }
                        ?>
                        <img src="<?php echo htmlspecialchars($final_img); ?>" class="item-img" onerror="this.src='https://placehold.co/100x100?text=No+Image'">
                        
                        <div class="item-info">
                            <a href="chi_tiet_san_pham.php?id=<?php echo $item['id']; ?>" class="item-name">
                                <?php echo htmlspecialchars($item['ten_san_pham']); ?>
                            </a>
                            <span class="item-price"><?php echo number_format($item['gia_ban'], 0, ',', '.'); ?>đ</span>
                        </div>
                        
                        <div class="qty-control">
                            <a href="cart.php?action=decrease&id=<?php echo $item['id']; ?>" class="qty-btn">-</a>
                            <span class="qty-value"><?php echo $item['qty']; ?></span>
                            <a href="cart.php?action=increase&id=<?php echo $item['id']; ?>" class="qty-btn">+</a>
                        </div>
                        
                        <a href="cart.php?action=remove&id=<?php echo $item['id']; ?>" class="item-remove" onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này?');">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                        </a>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="cart-summary">
                    <div class="summary-row"><span>Tạm tính:</span><span><?php echo number_format($total_price, 0, ',', '.'); ?>đ</span></div>
                    <div class="summary-row"><span>Giảm giá:</span><span>0đ</span></div>
                    <div class="summary-total"><span>Tổng cộng:</span><span style="color: #e74c3c;"><?php echo number_format($total_price, 0, ',', '.'); ?>đ</span></div>
                    <a href="checkout.php" class="btn-checkout">TIẾN HÀNH THANH TOÁN</a>
                    <a href="index.php" class="continue-link">← Mua thêm sản phẩm khác</a>
                </div>
            </div>
        <?php endif; ?>
    </main>

    <footer>
        <div class="footer-info">
            <h3>Công ty TNHH QPN</h3>
            <p>Địa chỉ văn phòng: ĐẠI HỌC TRÀ VINH</p>
        </div>
        <div class="copyright"><p>2025 Bản quyền thuộc về ShopQPN</p></div>
    </footer>

</body>
</html>