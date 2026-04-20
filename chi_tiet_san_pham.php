<?php
session_start();
include 'connect.php';

// 1. Lấy ID sản phẩm
$id_san_pham = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// 2. Lấy thông tin sản phẩm
$sql = "SELECT sp.*, dm.ten_danh_muc 
        FROM san_pham AS sp
        JOIN danh_muc AS dm ON sp.danh_muc_id = dm.id
        WHERE sp.id = $id_san_pham";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    die("Sản phẩm không tồn tại!");
}
$product = $result->fetch_assoc();

// 3. Lấy ảnh phụ
$sql_img = "SELECT * FROM anh_san_pham WHERE san_pham_id = $id_san_pham";
$result_img = $conn->query($sql_img);

// 4. LẤY DANH SÁCH ĐÁNH GIÁ
$sql_reviews = "SELECT dg.*, nd.ho_ten 
                FROM danh_gia dg 
                JOIN nguoi_dung nd ON dg.nguoi_dung_id = nd.id 
                WHERE dg.san_pham_id = $id_san_pham 
                ORDER BY dg.ngay_tao DESC";
$reviews = $conn->query($sql_reviews);

// Tính trung bình sao
$avg_rating = 0;
$total_reviews = $reviews->num_rows;
if ($total_reviews > 0) {
    $sum_rating = 0;
    while($r = $reviews->fetch_assoc()) { $sum_rating += $r['so_sao']; }
    $avg_rating = round($sum_rating / $total_reviews, 1);
    $reviews->data_seek(0); // Reset con trỏ để loop lại bên dưới
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($product['ten_san_pham']); ?> - ShopGiay</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        /* CSS Bổ sung cho trang chi tiết */
        body { background-color: #f5f5f5; font-family: 'Roboto', sans-serif; }
        .product-detail-container { background: #fff; padding: 20px; margin: 20px auto; max-width: 1200px; border-radius: 3px; display: flex; gap: 30px; }
        .detail-left { width: 450px; flex-shrink: 0; }
        .main-image-frame { width: 100%; border: 1px solid #e8e8e8; margin-bottom: 10px; cursor: pointer; }
        .main-image-frame img { width: 100%; height: 450px; object-fit: contain; }
        .thumbnail-list { display: flex; gap: 10px; overflow-x: auto; }
        .thumb-wrapper { width: 82px; height: 82px; border: 2px solid transparent; cursor: pointer; }
        .thumb-wrapper img { width: 100%; height: 100%; object-fit: cover; }
        .thumb-wrapper:hover, .thumb-wrapper.active { border-color: #ee4d2d; }
        .detail-right { flex: 1; }
        .product-title { font-size: 20px; font-weight: 500; margin: 0 0 10px; color: #333; }
        .price-section { background: #fafafa; padding: 15px 20px; margin-bottom: 25px; }
        .current-price { color: #ee4d2d; font-size: 30px; font-weight: 500; }
        .action-buttons { display: flex; gap: 15px; margin-top: 30px; }
        .btn-add-cart { background: rgba(255,87,34,.1); border: 1px solid #ee4d2d; color: #ee4d2d; height: 48px; padding: 0 20px; font-size: 16px; cursor: pointer; }
        .btn-buy-now { background: #ee4d2d; color: #fff; border: none; height: 48px; padding: 0 40px; font-size: 16px; cursor: pointer; }
        .qty-wrapper { display: flex; border: 1px solid #dbdbdb; width: fit-content; }
        .qty-btn { width: 32px; height: 32px; background: #fff; border:none; cursor:pointer; }
        .qty-input { width: 50px; text-align: center; border:none; outline:none; border-left:1px solid #dbdbdb; border-right:1px solid #dbdbdb; }

        /* CSS PHẦN ĐÁNH GIÁ */
        .reviews-section { max-width: 1200px; margin: 20px auto; background: #fff; padding: 20px; border-radius: 3px; }
        .reviews-header { border-bottom: 1px solid #eee; padding-bottom: 15px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; }
        .review-item { border-bottom: 1px solid #f5f5f5; padding: 15px 0; }
        .review-user { font-weight: 600; color: #333; font-size: 0.9rem; }
        .review-rating { color: #ee4d2d; font-size: 0.8rem; margin: 5px 0; }
        .review-content { color: #555; line-height: 1.5; }
        .review-date { font-size: 0.8rem; color: #999; margin-top: 5px; }
        .btn-write-review { background: #ee4d2d; color: white; padding: 8px 15px; border-radius: 4px; text-decoration: none; font-size: 0.9rem; }
    </style>
</head>
<body>

    <header>
        <nav>
            <div class="header-left">
                <a href="index.php" class="logo"><img src="images/logo.png" alt="Logo"></a>
            </div>
            <div class="header-center">
                <form action="search_result.php" method="GET" class="search-bar">
                    <input type="text" name="keyword" placeholder="Tìm kiếm sản phẩm...">
                    <button type="submit">🔍</button>
                </form>
            </div>
            <div class="header-right">
                <!-- ĐÃ SỬA: Icon Giỏ hàng bằng SVG (Đồng bộ với index.php) -->
                <a href="cart.php" class="icon-button">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><line x1="3" y1="6" x2="21" y2="6"></line><path d="M16 10a4 4 0 0 1-8 0"></path></svg>
                    <?php if(isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>
                        <span class="badge"><?php echo count($_SESSION['cart']); ?></span>
                    <?php endif; ?>
                </a>
                
                <?php if (isset($_SESSION['user_id'])): ?>
                    <span class="welcome-user">Chào, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                <?php else: ?>
                    <a href="login.php" class="icon-button">👤 Tài khoản</a>
                <?php endif; ?>
            </div>
        </nav>
    </header>

    <main>
        <div class="product-detail-container">
            <!-- CỘT TRÁI: ẢNH -->
            <div class="detail-left">
                <div class="main-image-frame">
                    <?php 
                        $main_img = $product['hinh_anh_url'];
                        if (strpos($main_img, 'http')!==0 && strpos($main_img, 'images/')!==0) $main_img = 'images/'.$main_img;
                    ?>
                    <img id="mainImage" src="<?php echo htmlspecialchars($main_img); ?>">
                </div>
                <div class="thumbnail-list">
                    <div class="thumb-wrapper active" onclick="changeImage('<?php echo htmlspecialchars($main_img); ?>', this)">
                        <img src="<?php echo htmlspecialchars($main_img); ?>">
                    </div>
                    <?php while($img = $result_img->fetch_assoc()): 
                        $sub = $img['hinh_anh_url'];
                        if (strpos($sub, 'http')!==0 && strpos($sub, 'images/')!==0) $sub = 'images/'.$sub;
                    ?>
                        <div class="thumb-wrapper" onclick="changeImage('<?php echo htmlspecialchars($sub); ?>', this)">
                            <img src="<?php echo htmlspecialchars($sub); ?>">
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>

            <!-- CỘT PHẢI: THÔNG TIN -->
            <div class="detail-right">
                <h1 class="product-title"><?php echo htmlspecialchars($product['ten_san_pham']); ?></h1>
                
                <div style="color: #ee4d2d; margin-bottom: 15px;">
                    <span style="font-size: 1.2rem; font-weight: bold; border-bottom: 1px solid #ee4d2d;"><?php echo $avg_rating > 0 ? $avg_rating : 'New'; ?></span> 
                    <span style="font-size: 1rem;">★★★★★</span>
                    <span style="color: #777; margin-left: 10px;">(<?php echo $total_reviews; ?> Đánh giá)</span>
                </div>

                <div class="price-section">
                    <span class="current-price"><?php echo number_format($product['gia_ban'], 0, ',', '.'); ?>đ</span>
                </div>

                <form action="add_to_cart.php" method="POST">
                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                    
                    <div style="margin-bottom: 20px; display: flex; align-items: center; gap: 20px;">
                        <span style="color: #757575;">Số Lượng</span>
                        <div class="qty-wrapper">
                            <button type="button" class="qty-btn" onclick="updateQty(-1)">-</button>
                            <input type="text" name="quantity" id="qtyInput" value="1" class="qty-input">
                            <button type="button" class="qty-btn" onclick="updateQty(1)">+</button>
                        </div>
                        <span style="color: #757575; font-size: 0.9rem;"><?php echo $product['so_luong_ton']; ?> sản phẩm có sẵn</span>
                    </div>

                    <div class="action-buttons">
                        <button type="submit" name="action" value="add" class="btn-add-cart">🛒 Thêm Vào Giỏ Hàng</button>
                        <button type="submit" name="action" value="buy_now" class="btn-buy-now">Mua Ngay</button>
                    </div>
                </form>

                <div style="margin-top: 30px; border-top: 1px solid #eee; padding-top: 20px;">
                    <h3>Mô tả sản phẩm</h3>
                    <p style="color: #555; line-height: 1.6; white-space: pre-line;"><?php echo htmlspecialchars($product['mo_ta']); ?></p>
                </div>
            </div>
        </div>

        <!-- PHẦN ĐÁNH GIÁ SẢN PHẨM -->
        <div class="reviews-section">
            <div class="reviews-header">
                <h3>ĐÁNH GIÁ SẢN PHẨM</h3>
                <a href="submit_review.php?product_id=<?php echo $product['id']; ?>" class="btn-write-review">Viết Đánh Giá</a>
            </div>

            <?php if ($total_reviews > 0): ?>
                <?php while($rv = $reviews->fetch_assoc()): ?>
                    <div class="review-item">
                        <div class="review-user"><?php echo htmlspecialchars($rv['ho_ten']); ?></div>
                        <div class="review-rating">
                            <?php for($i=0; $i<$rv['so_sao']; $i++) echo '★'; ?>
                        </div>
                        <div class="review-content"><?php echo nl2br(htmlspecialchars($rv['noi_dung'])); ?></div>
                        <div class="review-date"><?php echo date("d/m/Y H:i", strtotime($rv['ngay_tao'])); ?> | Phân loại hàng: Mặc định</div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="text-align:center; color:#777; padding:20px;">Chưa có đánh giá nào. Hãy là người đầu tiên đánh giá sản phẩm này!</p>
            <?php endif; ?>
        </div>

    </main>

    <footer>
        <div class="footer-info">
            <h3>Công ty TNHH QPN</h3>
            <p>Địa chỉ văn phòng: ĐẠI HỌC TRÀ VINH</p>
        </div>
        <div class="copyright"><p>2025 Bản quyền thuộc về ShopQPN</p></div>
    </footer>

    <script>
        function changeImage(src, el) {
            document.getElementById('mainImage').src = src;
            document.querySelectorAll('.thumb-wrapper').forEach(e => e.classList.remove('active'));
            el.classList.add('active');
        }
        function updateQty(change) {
            let input = document.getElementById('qtyInput');
            let val = parseInt(input.value) + change;
            if(val >= 1) input.value = val;
        }
    </script>
</body>
</html>