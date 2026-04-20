<?php
session_start();
include 'connect.php';

// XỬ LÝ: THÊM SẢN PHẨM
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_product'])) {
    $name = $_POST['name'];
    $price = $_POST['price']; 
    $desc = $_POST['desc'];
    $img = $_POST['img'];
    $cate = $_POST['category'];

    $stmt = $conn->prepare("INSERT INTO san_pham (ten_san_pham, gia_ban, mo_ta, hinh_anh_url, danh_muc_id) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sdssi", $name, $price, $desc, $img, $cate);
    
    if ($stmt->execute()) {
        header("Location: admin_products.php");
        exit();
    } else {
        echo "Lỗi: " . $stmt->error;
    }
    $stmt->close();
}

// XỬ LÝ: XÓA SẢN PHẨM
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM san_pham WHERE id=$id");
    header("Location: admin_products.php");
    exit();
}

// Lấy danh sách sản phẩm
$products = $conn->query("SELECT * FROM san_pham ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Admin - Quản lý sản phẩm</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="admin_style.css">
</head>
<body>

    <div class="admin-sidebar">
        <h2>SHOP QPN</h2>
        <a href="admin_dashboard.php">📊 Tổng quan</a>
        <a href="admin_products.php" class="active">📦 Sản phẩm</a>
        <a href="admin_orders.php">📄 Đơn hàng</a>
        <a href="admin_users.php">👥 Người dùng</a>
        <a href="admin_chat.php">💬 Hỗ trợ chat</a> <!-- MỤC MỚI -->
        <a href="index.php" target="_blank">🏠 Xem trang web</a>
    </div>

    <div class="admin-content">
        <div class="admin-header">
            <h1>Quản lý Sản phẩm</h1>
        </div>

        <div class="form-container">
            <h3>Thêm sản phẩm mới</h3>
            <form method="POST">
                <div class="form-group">
                    <label>Tên sản phẩm</label>
                    <input type="text" name="name" required placeholder="Nhập tên giày...">
                </div>
                <div class="form-group">
                    <label>Giá bán (VNĐ)</label>
                    <input type="number" name="price" required min="0" placeholder="Ví dụ: 2500000">
                </div>
                <div class="form-group">
                    <label>Mô tả chi tiết</label>
                    <textarea name="desc" rows="3" placeholder="Mô tả về chất liệu, kiểu dáng..."></textarea>
                </div>
                <div class="form-group">
                    <label>Hình ảnh</label>
                    <input type="text" name="img" required placeholder="Link online hoặc đường dẫn file (vd: images/giay1.jpg)">
                </div>
                <div class="form-group">
                    <label>Danh mục</label>
                    <select name="category">
                        <option value="1">Giày Chạy Bộ</option>
                        <option value="2">Giày Thời Trang</option>
                        <option value="3">Giày Trượt Ván</option>
                    </select>
                </div>
                <button type="submit" name="add_product" class="btn btn-primary">Thêm ngay</button>
            </form>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Hình ảnh</th>
                        <th>Tên sản phẩm</th>
                        <th>Giá bán</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($products->num_rows > 0): ?>
                        <?php while($row = $products->fetch_assoc()): ?>
                            <?php 
                                $img_src = $row['hinh_anh_url'];
                                if (strpos($img_src, 'http') !== 0 && strpos($img_src, 'images/') !== 0) {
                                    // Logic xử lý đường dẫn ảnh nếu cần
                                }
                            ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td>
                                <img src="<?php echo htmlspecialchars($img_src); ?>" 
                                     onerror="this.src='https://placehold.co/50x50?text=No+Img'"
                                     width="50" height="50" style="object-fit:cover; border-radius:4px; border:1px solid #ddd;">
                            </td>
                            <td><strong><?php echo htmlspecialchars($row['ten_san_pham']); ?></strong></td>
                            <td style="color: #e74c3c; font-weight: bold;">
                                <?php echo number_format($row['gia_ban'], 0, ',', '.'); ?>đ
                            </td>
                            <td>
                                <a href="admin_product_edit.php?id=<?php echo $row['id']; ?>" class="btn btn-warning">Sửa</a>
                                <a href="admin_products.php?delete=<?php echo $row['id']; ?>" 
                                   class="btn btn-danger" 
                                   onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này không?');">
                                   Xóa
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5" style="text-align:center; padding: 20px;">Chưa có sản phẩm nào.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>