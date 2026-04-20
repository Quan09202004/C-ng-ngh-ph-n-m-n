<?php
session_start();
include 'connect.php';

if (!isset($_GET['id'])) {
    header("Location: admin_orders.php");
    exit();
}

$order_id = (int)$_GET['id'];

// XỬ LÝ: CẬP NHẬT TRẠNG THÁI
if (isset($_POST['update_status'])) {
    $status = $_POST['status'];
    $conn->query("UPDATE don_hang SET trang_thai='$status' WHERE id=$order_id");
    echo "<script>alert('Đã cập nhật trạng thái!');</script>";
    // Refresh lại để thấy thay đổi
    header("Refresh:0");
}

// 1. Lấy thông tin chung đơn hàng
$sql_order = "SELECT don_hang.*, nguoi_dung.ho_ten, nguoi_dung.email 
              FROM don_hang 
              LEFT JOIN nguoi_dung ON don_hang.nguoi_dung_id = nguoi_dung.id 
              WHERE don_hang.id = $order_id";
$result_order = $conn->query($sql_order);
$order = $result_order->fetch_assoc();

// 2. Lấy chi tiết sản phẩm
$sql_items = "SELECT ct.*, sp.ten_san_pham, sp.hinh_anh_url 
              FROM chi_tiet_don_hang ct 
              JOIN san_pham sp ON ct.san_pham_id = sp.id 
              WHERE ct.don_hang_id = $order_id";
$result_items = $conn->query($sql_items);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Chi tiết đơn hàng #<?php echo $order_id; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="admin_style.css">
    <style>
        .order-info-box {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
        }
        .info-col h3 { margin-top: 0; color: #2c3e50; border-bottom: 1px solid #eee; padding-bottom: 10px; }
        .info-col p { margin: 8px 0; color: #555; }
        .info-col strong { color: #333; }
        
        .item-row img { width: 60px; height: 60px; object-fit: cover; border-radius: 4px; border: 1px solid #eee; }
        .total-row td { font-weight: bold; font-size: 1.1rem; color: #e74c3c; }
        
        .status-update-box {
            background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            display: flex; align-items: center; gap: 15px;
        }
    </style>
</head>
<body>

    <div class="admin-sidebar">
        <h2>SHOP QPN</h2>
        <a href="admin_products.php">📦 Sản phẩm</a>
        <a href="admin_orders.php" class="active">📄 Đơn hàng</a>
        <a href="admin_users.php">👥 Người dùng</a>
        <a href="index.php" target="_blank">🏠 Xem trang web</a>
    </div>

    <div class="admin-content">
        <div class="admin-header">
            <h1>Chi tiết Đơn hàng #<?php echo $order_id; ?></h1>
            <a href="admin_orders.php" class="btn btn-warning">← Quay lại</a>
        </div>

        <!-- THÔNG TIN CHUNG -->
        <div class="order-info-box">
            <div class="info-col" style="width: 48%;">
                <h3>Thông tin khách hàng</h3>
                <p><strong>Họ tên:</strong> <?php echo htmlspecialchars($order['ho_ten']); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($order['email']); ?></p>
                <p><strong>SĐT Nhận hàng:</strong> <?php echo htmlspecialchars($order['so_dien_thoai_nguoi_nhan']); ?></p>
                <p><strong>Địa chỉ:</strong> <?php echo htmlspecialchars($order['dia_chi_giao_hang']); ?></p>
            </div>
            <div class="info-col" style="width: 48%;">
                <h3>Thông tin đơn hàng</h3>
                <p><strong>Ngày đặt:</strong> <?php echo date("d/m/Y H:i", strtotime($order['ngay_dat'])); ?></p>
                <p><strong>Thanh toán:</strong> <span style="text-transform:uppercase;"><?php echo htmlspecialchars($order['phuong_thuc_thanh_toan']); ?></span></p>
                <p><strong>Trạng thái hiện tại:</strong> 
                    <span class="status-badge st-<?php echo $order['trang_thai']; ?>">
                        <?php echo $order['trang_thai']; ?>
                    </span>
                </p>
            </div>
        </div>

        <!-- CẬP NHẬT TRẠNG THÁI -->
        <div class="status-update-box">
            <strong>Cập nhật trạng thái:</strong>
            <form method="POST" style="display:flex; gap:10px;">
                <select name="status" style="padding:8px; border-radius:4px; border:1px solid #ddd;">
                    <option value="cho_xu_ly" <?php if($order['trang_thai']=='cho_xu_ly') echo 'selected'; ?>>Chờ xử lý</option>
                    <option value="da_xac_nhan" <?php if($order['trang_thai']=='da_xac_nhan') echo 'selected'; ?>>Đã xác nhận (Đang giao)</option>
                    <option value="hoan_thanh" <?php if($order['trang_thai']=='hoan_thanh') echo 'selected'; ?>>Hoàn thành</option>
                    <option value="da_huy" <?php if($order['trang_thai']=='da_huy') echo 'selected'; ?>>Hủy đơn</option>
                </select>
                <button type="submit" name="update_status" class="btn btn-primary">Cập nhật</button>
            </form>
        </div>

        <br>

        <!-- DANH SÁCH SẢN PHẨM -->
        <table>
            <thead>
                <tr>
                    <th>Ảnh</th>
                    <th>Tên sản phẩm</th>
                    <th>Giá bán</th>
                    <th>Số lượng</th>
                    <th>Thành tiền</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $final_total = 0;
                while($item = $result_items->fetch_assoc()): 
                    $subtotal = $item['don_gia'] * $item['so_luong'];
                    $final_total += $subtotal;
                    
                    // Xử lý ảnh
                    $img = $item['hinh_anh_url'];
                    if (strpos($img, 'http')!==0 && strpos($img, 'images/')!==0) $img = 'images/'.$img;
                ?>
                <tr class="item-row">
                    <td><img src="<?php echo htmlspecialchars($img); ?>" onerror="this.src='https://placehold.co/50'"></td>
                    <td><?php echo htmlspecialchars($item['ten_san_pham']); ?></td>
                    <td><?php echo number_format($item['don_gia'], 0, ',', '.'); ?>đ</td>
                    <td>x<?php echo $item['so_luong']; ?></td>
                    <td><?php echo number_format($subtotal, 0, ',', '.'); ?>đ</td>
                </tr>
                <?php endwhile; ?>
                
                <tr class="total-row">
                    <td colspan="4" style="text-align: right;">TỔNG CỘNG:</td>
                    <td><?php echo number_format($final_total, 0, ',', '.'); ?>đ</td>
                </tr>
            </tbody>
        </table>

    </div>
</body>
</html>