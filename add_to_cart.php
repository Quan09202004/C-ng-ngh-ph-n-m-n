<?php
session_start();

// 1. Lấy dữ liệu ID và Số lượng từ yêu cầu gửi đến
$product_id = 0;
$quantity = 1;
$redirect_target = 'cart.php'; // Mặc định chuyển đến giỏ hàng

// TRƯỜNG HỢP A: Gửi từ Form (Trang chi tiết sản phẩm) - Phương thức POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['product_id'])) {
        $product_id = (int)$_POST['product_id'];
    }
    
    // Lấy số lượng, mặc định là 1 nếu không có hoặc lỗi
    if (isset($_POST['quantity'])) {
        $qty = (int)$_POST['quantity'];
        if ($qty > 0) $quantity = $qty;
    }
    
    // Kiểm tra xem khách bấm nút nào
    // Nếu bấm "Thêm vào giỏ" (action=add) -> Có thể ở lại trang cũ hoặc về giỏ
    // Nếu bấm "Mua ngay" (action=buy_now) -> Chắc chắn về giỏ
    if (isset($_POST['action']) && $_POST['action'] == 'add') {
        // Tùy chọn: Nếu muốn ở lại trang cũ thì dùng dòng dưới, còn không thì cứ để về cart.php
        // $redirect_target = $_SERVER['HTTP_REFERER']; 
    }
} 
// TRƯỜNG HỢP B: Gửi từ Link (Trang chủ) - Phương thức GET
elseif (isset($_GET['id'])) {
    $product_id = (int)$_GET['id'];
    $quantity = 1;
}

// 2. Thực hiện thêm vào giỏ hàng (Session)
if ($product_id > 0) {
    
    // Nếu giỏ hàng chưa tồn tại thì tạo mới
    if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
        $_SESSION['cart'] = array();
    }

    // Nếu sản phẩm đã có trong giỏ -> Cộng dồn số lượng
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] += $quantity;
    } else {
        // Nếu chưa có -> Thêm mới
        $_SESSION['cart'][$product_id] = $quantity;
    }
} else {
    // Nếu không có ID sản phẩm hợp lệ -> Báo lỗi hoặc quay về trang chủ
    // echo "Lỗi: Không tìm thấy ID sản phẩm!";
    // exit();
}

// 3. Chuyển hướng người dùng
header("Location: " . $redirect_target);
exit();
?>