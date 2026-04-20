<?php
session_start();
include 'connect.php';

// Lấy danh sách những người đã nhắn tin, kèm theo tin nhắn mới nhất
// Kỹ thuật: Dùng Subquery để lấy ID tin nhắn lớn nhất của từng user
$sql = "SELECT t1.*, n.ho_ten, n.email 
        FROM tin_nhan t1
        JOIN nguoi_dung n ON t1.nguoi_dung_id = n.id
        WHERE t1.id IN (
            SELECT MAX(id) 
            FROM tin_nhan 
            GROUP BY nguoi_dung_id
        )
        ORDER BY t1.ngay_gui DESC";

$conversations = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Hỗ trợ khách hàng</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="admin_style.css">
</head>
<body>

    <div class="admin-sidebar">
        <h2>SHOP QPN</h2>
        <a href="admin_dashboard.php">📊 Tổng quan</a>
        <a href="admin_products.php">📦 Sản phẩm</a>
        <a href="admin_orders.php">📄 Đơn hàng</a>
        <a href="admin_users.php">👥 Người dùng</a>
        <a href="admin_chat.php" class="active">💬 Hỗ trợ chat</a> <!-- Link mới -->
        <a href="index.php" target="_blank">🏠 Xem trang web</a>
    </div>

    <div class="admin-content">
        <div class="admin-header">
            <h1>Hỗ trợ khách hàng</h1>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Khách hàng</th>
                        <th>Tin nhắn cuối</th>
                        <th>Thời gian</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($conversations->num_rows > 0): ?>
                        <?php while($row = $conversations->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <strong><?php echo htmlspecialchars($row['ho_ten']); ?></strong><br>
                                <small><?php echo htmlspecialchars($row['email']); ?></small>
                            </td>
                            <td>
                                <?php 
                                    // Nếu tin cuối là của admin thì hiện "Bạn: ..."
                                    echo ($row['loai_nguoi_gui'] == 'admin' ? '<b>Bạn: </b>' : '') . htmlspecialchars(substr($row['noi_dung'], 0, 50)) . '...'; 
                                ?>
                            </td>
                            <td><?php echo date('d/m/Y H:i', strtotime($row['ngay_gui'])); ?></td>
                            <td>
                                <a href="admin_chat_detail.php?user_id=<?php echo $row['nguoi_dung_id']; ?>" class="btn btn-primary">Trả lời</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="4" style="text-align: center; padding: 20px;">Chưa có tin nhắn nào.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>