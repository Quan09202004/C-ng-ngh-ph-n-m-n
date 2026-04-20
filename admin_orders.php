<?php
session_start();
include 'connect.php';

if (isset($_GET['confirm'])) {
    $id = (int)$_GET['confirm'];
    $conn->query("UPDATE don_hang SET trang_thai='da_xac_nhan' WHERE id=$id");
    header("Location: admin_orders.php"); exit();
}
if (isset($_GET['complete'])) {
    $id = (int)$_GET['complete'];
    $conn->query("UPDATE don_hang SET trang_thai='hoan_thanh' WHERE id=$id");
    header("Location: admin_orders.php"); exit();
}

$sql = "SELECT don_hang.*, nguoi_dung.ho_ten 
        FROM don_hang 
        LEFT JOIN nguoi_dung ON don_hang.nguoi_dung_id = nguoi_dung.id 
        ORDER BY don_hang.id DESC";
$orders = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Đơn hàng</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="admin_style.css">
    <style>
        .status-badge { padding: 5px 10px; border-radius: 4px; font-size: 0.85rem; font-weight: 700; white-space: nowrap; }
        .st-cho_xu_ly { background-color: #fff3cd; color: #856404; border: 1px solid #ffeeba; }
        .st-da_xac_nhan { background-color: #d1ecf1; color: #0c5460; border: 1px solid #bee5eb; }
        .st-hoan_thanh { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .st-da_huy { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .user-info small { display: block; color: #666; margin-top: 2px; }
        .price-col { font-weight: 700; color: #e74c3c; }
        .action-btn { margin-right: 5px; font-size: 0.85rem; }
    </style>
</head>
<body>

    <div class="admin-sidebar">
        <h2>SHOP QPN</h2>
        <a href="admin_dashboard.php">📊 Tổng quan</a>
        <a href="admin_products.php">📦 Sản phẩm</a>
        <a href="admin_orders.php" class="active">📄 Đơn hàng</a>
        <a href="admin_users.php">👥 Người dùng</a>
        <a href="admin_chat.php">💬 Hỗ trợ chat</a> <!-- MỤC MỚI -->
        <a href="index.php" target="_blank">🏠 Xem trang web</a>
    </div>

    <div class="admin-content">
        <div class="admin-header">
            <h1>Quản lý Đơn hàng</h1>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Mã</th>
                        <th width="25%">Khách hàng & Địa chỉ</th>
                        <th>Ngày đặt</th>
                        <th>PTTT</th>
                        <th>Tổng tiền</th>
                        <th>Trạng thái</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($orders->num_rows > 0): ?>
                        <?php while($row = $orders->fetch_assoc()): ?>
                            <?php
                                $display_price = $row['tong_tien'];
                                if ($display_price == 0) {
                                    $oid = $row['id'];
                                    $check = $conn->query("SELECT SUM(so_luong * don_gia) as total FROM chi_tiet_don_hang WHERE don_hang_id = $oid")->fetch_assoc();
                                    if ($check['total'] > 0) {
                                        $display_price = $check['total'];
                                        $conn->query("UPDATE don_hang SET tong_tien = $display_price WHERE id = $oid");
                                    }
                                }
                                
                                $status = $row['trang_thai'];
                                $status_text = $status;
                                if($status == 'cho_xu_ly') $status_text = 'Chờ xử lý';
                                if($status == 'da_xac_nhan') $status_text = 'Đang giao';
                                if($status == 'hoan_thanh') $status_text = 'Hoàn thành';
                            ?>

                            <tr>
                                <td><strong>#<?php echo $row['id']; ?></strong></td>
                                <td class="user-info">
                                    <strong><?php echo htmlspecialchars($row['ho_ten'] ?? 'Khách lẻ'); ?></strong>
                                    <small>📞 <?php echo htmlspecialchars($row['so_dien_thoai_nguoi_nhan']); ?></small>
                                    <small>📍 <?php echo htmlspecialchars($row['dia_chi_giao_hang']); ?></small>
                                </td>
                                <td><?php echo date("d/m/Y H:i", strtotime($row['ngay_dat'])); ?></td>
                                <td style="text-transform: uppercase; font-size: 0.85rem;">
                                    <?php echo htmlspecialchars($row['phuong_thuc_thanh_toan'] ?? 'COD'); ?>
                                </td>
                                <td class="price-col"><?php echo number_format($display_price, 0, ',', '.'); ?>đ</td>
                                <td>
                                    <span class="status-badge st-<?php echo $status; ?>"><?php echo $status_text; ?></span>
                                </td>
                                <td>
                                    <a href="admin_order_detail.php?id=<?php echo $row['id']; ?>" class="btn btn-warning" style="font-size:0.8rem; padding:5px 10px;">Xem</a>
                                    <?php if($status == 'cho_xu_ly'): ?>
                                        <a href="admin_orders.php?confirm=<?php echo $row['id']; ?>" class="btn btn-primary action-btn">Xác nhận</a>
                                    <?php elseif($status == 'da_xac_nhan'): ?>
                                        <a href="admin_orders.php?complete=<?php echo $row['id']; ?>" class="btn btn-success action-btn">Hoàn thành</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="7" style="text-align: center; padding: 30px;">Chưa có đơn hàng nào.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>