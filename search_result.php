<?php
session_start();
include 'connect.php';

$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';

// Tìm kiếm sản phẩm (theo tên hoặc mô tả)
$sql = "SELECT sp.*, dm.ten_danh_muc 
        FROM san_pham AS sp
        LEFT JOIN danh_muc AS dm ON sp.danh_muc_id = dm.id
        WHERE sp.ten_san_pham LIKE ? OR sp.mo_ta LIKE ?";

$stmt = $conn->prepare($sql);
$search_term = "%" . $keyword . "%";
$stmt->bind_param("ss", $search_term, $search_term);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Tìm kiếm: <?php echo htmlspecialchars($keyword); ?> - ShopGiay</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    
    <style>
        body { font-family: 'Roboto', sans-serif; background-color: #f5f5f5; }
        
        .search-page-container { max-width: 1200px; margin: 20px auto; padding: 0 20px; }
        
        .search-header-bar { 
            background: #fff; padding: 20px; margin-bottom: 20px; 
            border-radius: 2px; box-shadow: 0 1px 1px 0 rgba(0,0,0,.05); 
            border-bottom: 2px solid #ee4d2d; 
        }
        .search-header-bar h1 { font-size: 1.1rem; color: #555; margin: 0; font-weight: 400; }
        .keyword-highlight { color: #ee4d2d; font-weight: 500; font-style: italic; }
        
        .product-grid { display: grid; grid-template-columns: repeat(5, 1fr); gap: 10px; }
        
        .product-card { 
            background: #fff; border: 1px solid transparent; 
            box-shadow: 0 1px 2px 0 rgba(0,0,0,.1); transition: transform 0.1s; 
            border-radius: 2px; overflow: hidden; display: flex; flex-direction: column; 
            text-decoration: none; color: inherit; position: relative; 
        }
        .product-card:hover { 
            transform: translateY(-1px); box-shadow: 0 4px 10px rgba(0,0,0,.1); 
            border-color: #ee4d2d; z-index: 1; 
        }
        
        .product-img-wrapper { width: 100%; padding-top: 100%; position: relative; }
        .product-img-wrapper img { position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; }
        
        .product-info { padding: 10px; flex: 1; display: flex; flex-direction: column; justify-content: space-between; }
        .product-name { 
            font-size: 0.85rem; color: #333; line-height: 1.1rem; 
            height: 2.2rem; overflow: hidden; 
            display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; 
            margin-bottom: 8px; 
        }
        .product-price { color: #ee4d2d; font-size: 1rem; font-weight: 500; }
        
        .no-result { text-align: center; padding: 80px 0; background: #fff; border-radius: 4px; }
        .no-result img { width: 120px; opacity: 0.6; margin-bottom: 20px; }
        
        @media (max-width: 1024px) { .product-grid { grid-template-columns: repeat(4, 1fr); } }
        @media (max-width: 768px) { .product-grid { grid-template-columns: repeat(2, 1fr); } }
    </style>
</head>
<body>

    <header>
        <nav>
            <div class="header-left">
                <a href="index.php" class="logo">
                    <img src="images/logo.png" alt="Logo Shop" onerror="this.src='https://placehold.co/50x50/3498db/white?text=LOGO'"> 
                   
                </a>
            </div>

            <div class="header-center">
                <form action="search_result.php" method="GET" class="search-bar">
                    <input type="text" name="keyword" value="<?php echo htmlspecialchars($keyword); ?>" placeholder="Tìm kiếm sản phẩm...">
                    <button type="submit">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                    </button>
                </form>
            </div>

            <div class="header-right">
                <!-- ICON GIỎ HÀNG CHUẨN (Đã cập nhật giống index.php) -->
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

    <main class="search-page-container">
        
        <div class="search-header-bar">
            <h1>Kết quả tìm kiếm cho: <span class="keyword-highlight">'<?php echo htmlspecialchars($keyword); ?>'</span></h1>
        </div>

        <?php if ($result->num_rows > 0): ?>
            <div class="product-grid">
                <?php while($row = $result->fetch_assoc()): 
                    // Xử lý đường dẫn ảnh
                    $img_src = $row['hinh_anh_url'];
                    if (strpos($img_src, 'http') !== 0) {
                        if (strpos($img_src, 'images/') !== 0) {
                            $img_src = 'images/' . $img_src;
                        }
                    }
                ?>
                    <a href="chi_tiet_san_pham.php?id=<?php echo $row['id']; ?>" class="product-card">
                        <div class="product-img-wrapper">
                            <img src="<?php echo htmlspecialchars($img_src); ?>" 
                                 alt="<?php echo htmlspecialchars($row['ten_san_pham']); ?>"
                                 onerror="this.src='https://placehold.co/300x300?text=No+Image'">
                        </div>
                        
                        <div class="product-info">
                            <div class="product-name"><?php echo htmlspecialchars($row['ten_san_pham']); ?></div>
                            <div class="product-price">
                                <span><?php echo number_format($row['gia_ban'], 0, ',', '.'); ?>đ</span>
                            </div>
                        </div>
                    </a>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="no-result">
                <img src="https://deo.shopeemobile.com/shopee/shopee-pcmall-live-sg/assets/a60759ad1dabe909c46a817ecbf71878.png" alt="No result">
                <p>Không tìm thấy sản phẩm nào phù hợp.</p>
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