<?php
session_start();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Quản trị ShopGiay</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="admin_style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

    <div class="admin-sidebar">
        <h2>SHOP QPN</h2>
        <a href="admin_dashboard.php" class="active">📊 Tổng quan</a>
        <a href="admin_products.php">📦 Sản phẩm</a>
        <a href="admin_orders.php">📄 Đơn hàng</a>
        <a href="admin_users.php">👥 Người dùng</a>
        <a href="admin_chat.php">💬 Hỗ trợ chat</a> <!-- MỤC MỚI -->
        <a href="index.php" target="_blank">🏠 Xem trang web</a>
    </div>

    <div class="admin-content">
        <div class="admin-header">
            <h1>Tổng Quan Kinh Doanh</h1>
        </div>

        <div class="dashboard-cards">
            <div class="card orange">
                <div class="card-info"><h3 id="count-pending">0</h3><p>Chờ xử lý</p></div>
                <div class="card-icon">⏳</div>
            </div>
            <div class="card blue">
                <div class="card-info"><h3 id="count-shipping">0</h3><p>Đang giao</p></div>
                <div class="card-icon">🚚</div>
            </div>
            <div class="card green">
                <div class="card-info"><h3 id="count-completed">0</h3><p>Hoàn thành</p></div>
                <div class="card-icon">✅</div>
            </div>
            <div class="card red">
                <div class="card-info"><h3 id="count-cancelled">0</h3><p>Đã hủy</p></div>
                <div class="card-icon">🗑️</div>
            </div>
        </div>

        <div class="chart-section">
            <div class="chart-container">
                <h3>Biểu đồ doanh thu (7 ngày qua)</h3>
                <canvas id="revenueChart"></canvas>
            </div>
            <div class="top-products-container">
                <h3>Top Sản Phẩm Bán Chạy</h3>
                <ul class="top-list" id="top-products-list"><li class="top-item">Đang tải...</li></ul>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            fetch('api_admin_stats.php')
                .then(response => response.json())
                .then(res => {
                    if (res.status === 'success') {
                        const data = res.data;
                        document.getElementById('count-pending').innerText = data.orders.cho_xu_ly || 0;
                        document.getElementById('count-shipping').innerText = data.orders.da_xac_nhan || 0;
                        document.getElementById('count-completed').innerText = data.orders.hoan_thanh || 0;
                        document.getElementById('count-cancelled').innerText = data.orders.da_huy || 0;

                        const topList = document.getElementById('top-products-list');
                        topList.innerHTML = '';
                        if (data.top_products.length > 0) {
                            data.top_products.forEach(p => {
                                topList.innerHTML += `<li class="top-item"><span class="top-name">${p.ten}</span><span class="top-sales">${p.so_luong} đã bán</span></li>`;
                            });
                        } else { topList.innerHTML = '<li class="top-item">Chưa có dữ liệu.</li>'; }

                        const ctx = document.getElementById('revenueChart').getContext('2d');
                        new Chart(ctx, {
                            type: 'line',
                            data: {
                                labels: data.revenue.map(i => i.ngay),
                                datasets: [{
                                    label: 'Doanh thu (VNĐ)',
                                    data: data.revenue.map(i => i.doanh_thu),
                                    borderColor: '#3498db', backgroundColor: 'rgba(52, 152, 219, 0.1)', borderWidth: 2, fill: true, tension: 0.4
                                }]
                            },
                            options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
                        });
                    }
                });
        });
    </script>
</body>
</html>