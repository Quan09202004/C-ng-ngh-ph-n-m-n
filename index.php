<?php
session_start();
include 'connect.php';

// Lấy danh mục để hiển thị lên Sidebar
$cats = $conn->query("SELECT * FROM danh_muc");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Shop Giày Thể Thao Nam QPN</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    
    <style>
        /* CSS BỔ SUNG CHO LAYOUT CÓ SIDEBAR */
        body { font-family: 'Roboto', sans-serif; background-color: #f5f5f5; }
        
        .main-container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 0 20px;
            display: flex;
            gap: 20px;
        }

        /* Sidebar Bộ lọc */
        .filter-sidebar {
            width: 250px;
            flex-shrink: 0;
            background: #fff;
            padding: 20px;
            border-radius: 4px;
            height: fit-content;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        }
        
        .filter-group { margin-bottom: 25px; border-bottom: 1px solid #eee; padding-bottom: 15px; }
        .filter-group:last-child { border-bottom: none; }
        .filter-title { font-weight: 700; margin-bottom: 15px; font-size: 1rem; color: #333; display: flex; align-items: center; gap: 5px; }
        
        .filter-option { display: flex; align-items: center; margin-bottom: 10px; cursor: pointer; font-size: 0.9rem; color: #555; }
        .filter-option input { margin-right: 10px; accent-color: #ee4d2d; }
        
        /* Khu vực sản phẩm */
        .content-area { flex-grow: 1; }
        
        .sort-bar {
            background: #ededed;
            padding: 10px 20px;
            border-radius: 4px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .sort-label { font-size: 0.9rem; color: #555; }
        .sort-btn { background: #fff; border: 1px solid #ddd; padding: 6px 15px; cursor: pointer; border-radius: 2px; font-size: 0.9rem; }
        .sort-btn.active { background: #ee4d2d; color: white; border-color: #ee4d2d; }

        /* Lưới sản phẩm (ghi đè style.css để phù hợp layout 2 cột) */
        .product-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; }
        
        /* Loading */
        .loading { text-align: center; padding: 50px; color: #777; grid-column: span 4; }

        /* Khung ảnh trong card */
        .product-img-wrapper { width: 100%; padding-top: 100%; position: relative; background: #fff; overflow: hidden; }
        .product-img-wrapper img { position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s; }
        .product-card:hover .product-img-wrapper img { transform: scale(1.05); }

        /* CSS Gợi ý tìm kiếm (Header) */
        .search-container { position: relative; width: 100%; }
        .search-results { position: absolute; top: 100%; left: 0; right: 0; background: white; border: 1px solid #ddd; z-index: 1000; display: none; }
        .search-item { display: flex; padding: 10px; border-bottom: 1px solid #eee; text-decoration: none; color: #333; align-items: center; }
        .search-item:hover { background: #f9f9f9; }
        .search-item img { width: 40px; height: 40px; margin-right: 10px; object-fit: cover; border: 1px solid #eee; }

        @media (max-width: 992px) { .product-grid { grid-template-columns: repeat(3, 1fr); } }
        @media (max-width: 768px) {
            .main-container { flex-direction: column; }
            .filter-sidebar { width: 100%; }
            .product-grid { grid-template-columns: repeat(2, 1fr); }
        }
    </style>
</head>
<body>

    <!-- Header -->
    <header>
        <nav>
            <div class="header-left">
                <a href="index.php" class="logo">
                    <img src="images/logo.png" alt="Logo" onerror="this.src='https://placehold.co/50?text=Shop'"> 
                    <span>ShopGiay</span>
                </a>
            </div>

            <!-- Thanh tìm kiếm Live Search -->
            <div class="header-center">
                <div class="search-container">
                    <form action="search_result.php" method="GET" class="search-bar" autocomplete="off">
                        <input type="text" name="keyword" id="searchInput" placeholder="Tìm kiếm sản phẩm..." onkeyup="liveSearch()">
                        <button type="submit">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                        </button>
                    </form>
                    <div id="searchResults" class="search-results"></div>
                </div>
            </div>

            <div class="header-right">
                <a href="cart.php" class="icon-button" style="color: #3498db;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><line x1="3" y1="6" x2="21" y2="6"></line><path d="M16 10a4 4 0 0 1-8 0"></path></svg>
                    <?php if(isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>
                        <span class="badge"><?php echo count($_SESSION['cart']); ?></span>
                    <?php endif; ?>
                </a>
                
                <?php if (isset($_SESSION['user_id'])): ?>
                    <span class="welcome-user">Chào, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                    <a href="logout.php" style="font-size: 0.8rem; color: #777; margin-left: 5px;">(Thoát)</a>
                <?php else: ?>
                    <a href="login.php" class="icon-button">👤 Tài khoản</a>
                <?php endif; ?>
            </div>
        </nav>
    </header>

    <!-- Banner -->
    <section class="hero">
        <div class="hero-content">
            <h1>Bộ Sưu Tập Mùa Hè</h1>
            <p>Khám phá những mẫu giày mới nhất.</p>
            <a href="#" class="cta-button">Mua Ngay</a>
        </div>
    </section>

    <!-- MAIN CONTAINER (BỘ LỌC + SẢN PHẨM) -->
    <div class="main-container">
        
        <!-- CỘT TRÁI: BỘ LỌC -->
        <div class="filter-sidebar">
            <div class="filter-group">
                <div class="filter-title">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 21v-7"/><path d="M4 10V3"/><path d="M12 21v-9"/><path d="M12 8V3"/><path d="M20 21v-5"/><path d="M20 12V3"/><path d="M1 14h6"/><path d="M9 8h6"/><path d="M17 16h6"/></svg>
                    Bộ lọc tìm kiếm
                </div>
                
                <div style="margin-bottom: 10px; font-weight:600; font-size:0.9rem;">Theo Danh Mục</div>
                <label class="filter-option">
                    <input type="radio" name="category" value="0" checked onchange="applyFilter()"> Tất cả
                </label>
                <?php while($c = $cats->fetch_assoc()): ?>
                <label class="filter-option">
                    <input type="radio" name="category" value="<?php echo $c['id']; ?>" onchange="applyFilter()"> 
                    <?php echo htmlspecialchars($c['ten_danh_muc']); ?>
                </label>
                <?php endwhile; ?>
            </div>

            <div class="filter-group">
                <div style="margin-bottom: 10px; font-weight:600; font-size:0.9rem;">Khoảng Giá</div>
                <label class="filter-option"><input type="radio" name="price" value="all" checked onchange="applyFilter()"> Tất cả</label>
                <label class="filter-option"><input type="radio" name="price" value="under_1m" onchange="applyFilter()"> Dưới 1 triệu</label>
                <label class="filter-option"><input type="radio" name="price" value="1m_2m" onchange="applyFilter()"> 1 - 2 triệu</label>
                <label class="filter-option"><input type="radio" name="price" value="2m_3m" onchange="applyFilter()"> 2 - 3 triệu</label>
                <label class="filter-option"><input type="radio" name="price" value="above_3m" onchange="applyFilter()"> Trên 3 triệu</label>
            </div>
        </div>

        <!-- CỘT PHẢI: DANH SÁCH SẢN PHẨM -->
        <div class="content-area">
            
            <div class="sort-bar">
                <span class="sort-label">Sắp xếp theo</span>
                <button class="sort-btn active" onclick="changeSort('new', this)">Mới nhất</button>
                <button class="sort-btn" onclick="changeSort('price_asc', this)">Giá: Thấp đến Cao</button>
                <button class="sort-btn" onclick="changeSort('price_desc', this)">Giá: Cao đến Thấp</button>
            </div>

            <!-- Nơi Javascript đổ dữ liệu vào -->
            <div class="product-grid" id="productContainer">
                <div class="loading">Đang tải sản phẩm...</div>
            </div>

        </div>
    </div>

    <footer>
        <div class="footer-info"><h3>Công ty TNHH QPN</h3><p>Địa chỉ văn phòng: Số 123 Đường ABC, Quận XYZ, TP.HCM</p></div>
        <div class="copyright"><p>2025 Bản quyền thuộc về ShopQPN</p></div>
    </footer>

    <!-- WIDGET CHAT -->
    <?php include 'chat_widget.php'; ?>

    <!-- SCRIPT XỬ LÝ (TÌM KIẾM + LỌC) -->
    <script>
        // 1. SCRIPT LỌC & SẮP XẾP
        let currentSort = 'new';

        function applyFilter() {
            let cat = document.querySelector('input[name="category"]:checked').value;
            let price = document.querySelector('input[name="price"]:checked').value;
            
            document.getElementById('productContainer').innerHTML = '<div class="loading">Đang cập nhật...</div>';

            fetch(`api_filter_products.php?cat=${cat}&price=${price}&sort=${currentSort}`)
                .then(res => res.json())
                .then(data => {
                    renderProducts(data.data);
                })
                .catch(err => {
                    console.error(err);
                    document.getElementById('productContainer').innerHTML = '<div class="loading">Lỗi tải dữ liệu.</div>';
                });
        }

        function renderProducts(products) {
            let container = document.getElementById('productContainer');
            container.innerHTML = '';

            if (products.length === 0) {
                container.innerHTML = '<div class="loading">Không tìm thấy sản phẩm nào phù hợp.</div>';
                return;
            }

            products.forEach(p => {
                let html = `
                    <div class="product-card">
                        <div class="product-category">${p.ten_danh_muc || 'Giày'}</div>
                        <a href="chi_tiet_san_pham.php?id=${p.id}">
                            <div class="product-img-wrapper">
                                <img src="${p.hinh_anh_url}" onerror="this.src='https://placehold.co/300x300?text=No+Image'">
                            </div>
                        </a>
                        <div class="product-info">
                            <h2 title="${p.ten_san_pham}">
                                <a href="chi_tiet_san_pham.php?id=${p.id}" style="text-decoration:none; color:inherit;">${p.ten_san_pham}</a>
                            </h2>
                            <div style="display:flex; justify-content:space-between; align-items:center; margin-top:10px;">
                                <p class="price" style="color:#ee4d2d; font-size:1.1rem; margin:0; font-weight:700;">${p.gia_format}</p>
                                <span style="font-size:0.8rem; color:#777;">Đã bán ${p.da_ban_text}</span>
                            </div>
                            <a href="add_to_cart.php?id=${p.id}">
                                <button style="margin-top:10px; width:100%; background:#ee4d2d; color:white; border:none; padding:8px; border-radius:4px; cursor:pointer;">Thêm vào giỏ</button>
                            </a>
                        </div>
                    </div>
                `;
                container.innerHTML += html;
            });
        }

        function changeSort(sortType, btn) {
            currentSort = sortType;
            document.querySelectorAll('.sort-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            applyFilter();
        }

        // 2. SCRIPT TÌM KIẾM LIVE SEARCH (HEADER)
        function liveSearch() {
            let kw = document.getElementById("searchInput").value;
            let res = document.getElementById("searchResults");
            if (kw.length < 2) { res.style.display = "none"; return; }

            fetch(`api_search_product.php?keyword=${kw}`)
                .then(r => r.json())
                .then(d => {
                    res.innerHTML = "";
                    if (d.data && d.data.length > 0) {
                        res.style.display = "block";
                        d.data.forEach(p => {
                            let imgLink = p.hinh_anh_url;
                            if(imgLink.indexOf('http')!==0 && imgLink.indexOf('images/')!==0) imgLink = 'images/'+imgLink;
                            
                            res.innerHTML += `<a href="chi_tiet_san_pham.php?id=${p.id}" class="search-item">
                                <img src="${imgLink}" onerror="this.src='https://placehold.co/50'">
                                <div><h4 style="margin:0; font-size:0.9rem;">${p.ten_san_pham}</h4><span style="color:#ee4d2d;">${new Intl.NumberFormat('vi-VN').format(p.gia_ban)}đ</span></div>
                            </a>`;
                        });
                    }
                });
        }
        
        document.addEventListener('click', function(e) {
            if (!document.querySelector('.search-container').contains(e.target)) {
                document.getElementById('searchResults').style.display = 'none';
            }
        });

        // Chạy lọc lần đầu
        applyFilter();
    </script>

</body>
</html>