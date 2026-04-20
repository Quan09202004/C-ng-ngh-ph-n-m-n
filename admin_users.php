<?php
session_start();
include 'connect.php';

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM nguoi_dung WHERE id=$id");
    header("Location: admin_users.php");
    exit();
}

$users = $conn->query("SELECT * FROM nguoi_dung ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Người dùng</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="admin_style.css">
</head>
<body>

    <div class="admin-sidebar">
        <h2>SHOP QPN</h2>
        <a href="admin_dashboard.php">📊 Tổng quan</a>
        <a href="admin_products.php">📦 Sản phẩm</a>
        <a href="admin_orders.php">📄 Đơn hàng</a>
        <a href="admin_users.php" class="active">👥 Người dùng</a>
        <a href="admin_chat.php">💬 Hỗ trợ chat</a> <!-- MỤC MỚI -->
        <a href="index.php" target="_blank">🏠 Xem trang web</a>
    </div>

    <div class="admin-content">
        <div class="admin-header">
            <h1>Quản lý Người dùng</h1>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Họ tên</th>
                        <th>Email</th>
                        <th>Số điện thoại</th>
                        <th>Địa chỉ</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($users->num_rows > 0): ?>
                        <?php while($row = $users->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><strong><?php echo htmlspecialchars($row['ho_ten']); ?></strong></td>
                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                            <td><?php echo htmlspecialchars($row['so_dien_thoai'] ?? '---'); ?></td>
                            <td><?php echo htmlspecialchars($row['dia_chi'] ?? '---'); ?></td>
                            <td>
                                <a href="admin_users.php?delete=<?php echo $row['id']; ?>" 
                                   class="btn btn-danger" 
                                   onclick="return confirm('Bạn có chắc muốn xóa người dùng này?');">
                                   Xóa
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="6" style="text-align:center; padding: 30px;">Chưa có người dùng nào.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>