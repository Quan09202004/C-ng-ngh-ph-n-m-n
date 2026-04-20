<?php
session_start();
include 'connect.php';

$id = (int)$_GET['id'];
$product = $conn->query("SELECT * FROM san_pham WHERE id=$id")->fetch_assoc();

if (!$product) {
    die("Sản phẩm không tồn tại.");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $desc = $_POST['desc'];
    $img = $_POST['img'];
    $cate = $_POST['category'];

    $stmt = $conn->prepare("UPDATE san_pham SET ten_san_pham=?, gia_ban=?, mo_ta=?, hinh_anh_url=?, danh_muc_id=? WHERE id=?");
    $stmt->bind_param("sdssii", $name, $price, $desc, $img, $cate, $id);
    $stmt->execute();
    
    header("Location: admin_products.php");
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa sản phẩm</title>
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
        <h1>Sửa sản phẩm: <?php echo htmlspecialchars($product['ten_san_pham']); ?></h1>
        
        <div class="form-container">
            <form method="POST">
                <div class="form-group">
                    <label>Tên sản phẩm</label>
                    <input type="text" name="name" value="<?php echo htmlspecialchars($product['ten_san_pham']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Giá bán (VNĐ)</label>
                    <input type="number" name="price" value="<?php echo (int)$product['gia_ban']; ?>" required min="0">
                </div>
                <div class="form-group">
                    <label>Mô tả</label>
                    <textarea name="desc" rows="5"><?php echo htmlspecialchars($product['mo_ta']); ?></textarea>
                </div>
                <div class="form-group">
                    <label>Hình ảnh</label>
                    <input type="text" name="img" value="<?php echo htmlspecialchars($product['hinh_anh_url']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Danh mục</label>
                    <select name="category">
                        <option value="1" <?php if($product['danh_muc_id']==1) echo 'selected'; ?>>Giày Chạy Bộ</option>
                        <option value="2" <?php if($product['danh_muc_id']==2) echo 'selected'; ?>>Giày Thời Trang</option>
                        <option value="3" <?php if($product['danh_muc_id']==3) echo 'selected'; ?>>Giày Trượt Ván</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
                <a href="admin_products.php" class="btn btn-danger">Hủy</a>
            </form>
        </div>
    </div>
</body>
</html>