<?php
session_start();
include 'connect.php';

// Bắt buộc đăng nhập
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error_message'] = "Vui lòng đăng nhập để thanh toán!";
    header("Location: login.php");
    exit();
}

// Nếu giỏ hàng trống thì đá về trang chủ
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Lấy thông tin người dùng từ CSDL để điền sẵn vào form
$sql_user = "SELECT * FROM nguoi_dung WHERE id = $user_id";
$result_user = $conn->query($sql_user);
$user_info = $result_user->fetch_assoc();

// XỬ LÝ KHI BẤM NÚT "XÁC NHẬN ĐẶT HÀNG"
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    $payment_method = $_POST['payment_method']; // Lấy phương thức thanh toán (cod/banking)
    $total_money = 0;

    // --- Cập nhật lại thông tin vào bảng nguoi_dung (để lần sau tự điền) ---
    $stmt_update_user = $conn->prepare("UPDATE nguoi_dung SET dia_chi = ?, so_dien_thoai = ? WHERE id = ?");
    $stmt_update_user->bind_param("ssi", $address, $phone, $user_id);
    $stmt_update_user->execute();
    $stmt_update_user->close();

    // Tính tổng tiền từ database (bảo mật hơn lấy từ form)
    $ids = implode(',', array_keys($_SESSION['cart']));
    $sql = "SELECT * FROM san_pham WHERE id IN ($ids)";
    $result = $conn->query($sql);
    
    $cart_data = [];
    while ($row = $result->fetch_assoc()) {
        $qty = $_SESSION['cart'][$row['id']];
        $total_money += $row['gia_ban'] * $qty;
        $row['qty_to_buy'] = $qty; // Lưu số lượng cần mua
        $cart_data[] = $row;
    }

    // 1. Tạo đơn hàng trong bảng 'don_hang'
    $sql_order = "INSERT INTO don_hang (nguoi_dung_id, tong_tien, dia_chi_giao_hang, so_dien_thoai_nguoi_nhan, trang_thai, phuong_thuc_thanh_toan) 
                  VALUES (?, ?, ?, ?, 'cho_xu_ly', ?)";
    $stmt = $conn->prepare($sql_order);
    $stmt->bind_param("idsss", $user_id, $total_money, $address, $phone, $payment_method);
    
    if ($stmt->execute()) {
        $order_id = $stmt->insert_id; // Lấy ID đơn hàng vừa tạo

        // 2. Tạo chi tiết đơn hàng trong bảng 'chi_tiet_don_hang'
        $sql_detail = "INSERT INTO chi_tiet_don_hang (don_hang_id, san_pham_id, so_luong, don_gia) VALUES (?, ?, ?, ?)";
        $stmt_detail = $conn->prepare($sql_detail);

        foreach ($cart_data as $item) {
            $stmt_detail->bind_param("iiid", $order_id, $item['id'], $item['qty_to_buy'], $item['gia_ban']);
            $stmt_detail->execute();
        }

        // 3. Xóa giỏ hàng
        unset($_SESSION['cart']);

        // 4. ĐIỀU HƯỚNG DỰA TRÊN PHƯƠNG THỨC THANH TOÁN
        if ($payment_method == 'banking') {
            // Chuyển sang trang quét mã QR
            header("Location: payment_banking.php?id=" . $order_id);
        } else {
            // COD -> Xong luôn
            header("Location: thank_you.php");
        }
        exit();

    } else {
        echo "Lỗi đặt hàng: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thanh toán - ShopGiay</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        .checkout-container { max-width: 800px; margin: 40px auto; padding: 30px; background: #fff; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 600; color: #333; }
        .form-group input, .form-group textarea { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; font-family: inherit; }
        
        /* Style cho ô chọn phương thức thanh toán */
        .payment-options { display: flex; gap: 20px; margin-top: 10px; }
        .payment-option { 
            flex: 1; 
            border: 1px solid #ddd; 
            padding: 15px; 
            border-radius: 6px; 
            cursor: pointer; 
            transition: all 0.2s; 
            position: relative; 
        }
        .payment-option:hover { border-color: #3498db; background: #f0f8ff; }
        .payment-option input { position: absolute; opacity: 0; width: 0; height: 0; } /* Ẩn radio button chuẩn */
        
        /* Khi được chọn */
        .payment-option.selected { border-color: #3498db; background: #ebf5fb; border-width: 2px; }
        
        .option-title { font-weight: 700; display: block; margin-bottom: 5px; color: #2c3e50; }
        .option-desc { font-size: 0.85rem; color: #666; display: block; }

        .btn-order { width: 100%; background: #e74c3c; color: white; padding: 16px; border: none; border-radius: 6px; font-size: 1.1rem; font-weight: 700; cursor: pointer; text-transform: uppercase; margin-top: 30px; transition: background 0.3s; }
        .btn-order:hover { background: #c0392b; }
        
        /* Responsive mobile */
        @media (max-width: 600px) {
            .payment-options { flex-direction: column; }
        }
    </style>
</head>
<body>
    <header><nav><a href="index.php" class="logo">ShopGiay</a></nav></header>

    <main class="checkout-container">
        <h2 style="text-align: center; margin-bottom: 30px; color: #2c3e50;">Thông tin giao hàng</h2>
        
        <form action="checkout.php" method="POST" id="checkoutForm">
            
            <div class="form-group">
                <label>Họ và tên người nhận</label>
                <!-- Tự động điền tên -->
                <input type="text" value="<?php echo htmlspecialchars($user_info['ho_ten']); ?>" readonly style="background: #f9f9f9; color: #555;">
            </div>

            <div class="form-group">
                <label>Số điện thoại liên hệ</label>
                <!-- Tự động điền SĐT -->
                <input type="text" name="phone" required placeholder="Nhập số điện thoại..." value="<?php echo htmlspecialchars($user_info['so_dien_thoai']); ?>">
            </div>

            <div class="form-group">
                <label>Địa chỉ giao hàng</label>
                <!-- Tự động điền địa chỉ -->
                <textarea name="address" rows="3" required placeholder="Số nhà, tên đường, phường/xã..."><?php echo htmlspecialchars($user_info['dia_chi']); ?></textarea>
            </div>

            <div class="form-group">
                <label>Phương thức thanh toán</label>
                <div class="payment-options">
                    
                    <!-- Lựa chọn 1: COD -->
                    <label class="payment-option selected" onclick="selectPayment(this)">
                        <input type="radio" name="payment_method" value="cod" checked>
                        <span class="option-title">💸 Thanh toán khi nhận hàng (COD)</span>
                        <span class="option-desc">Thanh toán tiền mặt cho shipper khi nhận hàng.</span>
                    </label>

                    <!-- Lựa chọn 2: Chuyển khoản -->
                    <label class="payment-option" onclick="selectPayment(this)">
                        <input type="radio" name="payment_method" value="banking">
                        <span class="option-title">🏦 Chuyển khoản ngân hàng</span>
                        <span class="option-desc">Quét mã QR VietQR để thanh toán nhanh 24/7.</span>
                    </label>
                    
                </div>
            </div>

            <button type="submit" class="btn-order">XÁC NHẬN ĐẶT HÀNG</button>
        </form>
    </main>

    <script>
        // Script để đổi màu ô thanh toán khi chọn
        function selectPayment(element) {
            // Xóa class 'selected' ở tất cả các ô
            document.querySelectorAll('.payment-option').forEach(el => el.classList.remove('selected'));
            // Thêm class 'selected' vào ô được bấm
            element.classList.add('selected');
            
            // Đảm bảo radio button bên trong được check (phòng hờ)
            const radio = element.querySelector('input[type="radio"]');
            if(radio) radio.checked = true;
        }
    </script>
</body>
</html>