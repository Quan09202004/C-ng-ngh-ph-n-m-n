<?php
session_start();
include 'connect.php';

// Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error_message'] = "Vui lòng đăng nhập để đánh giá.";
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$product_id = isset($_GET['product_id']) ? (int)$_GET['product_id'] : 0;

// Lấy thông tin sản phẩm
$sql_prod = "SELECT * FROM san_pham WHERE id = $product_id";
$product = $conn->query($sql_prod)->fetch_assoc();

if (!$product) {
    die("Sản phẩm không tồn tại!");
}

// KIỂM TRA ĐIỀU KIỆN ĐÁNH GIÁ:
// 1. Phải có trong bảng chi_tiet_don_hang
// 2. Đơn hàng đó phải thuộc về user hiện tại
// 3. Đơn hàng đó phải có trạng thái 'hoan_thanh'
// 4. Chưa đánh giá cho sản phẩm này trong đơn hàng đó (tránh spam)

$sql_check = "SELECT dh.id as don_hang_id 
              FROM don_hang dh
              JOIN chi_tiet_don_hang ct ON dh.id = ct.don_hang_id
              WHERE dh.nguoi_dung_id = $user_id 
                AND ct.san_pham_id = $product_id
                AND dh.trang_thai = 'hoan_thanh'
                AND dh.id NOT IN (SELECT don_hang_id FROM danh_gia WHERE nguoi_dung_id = $user_id AND san_pham_id = $product_id)
              LIMIT 1";

$result_check = $conn->query($sql_check);
$can_review = ($result_check->num_rows > 0);
$order_data = $result_check->fetch_assoc();

// XỬ LÝ GỬI ĐÁNH GIÁ
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $can_review) {
    $rating = (int)$_POST['rating'];
    $comment = $_POST['comment'];
    $order_id = $order_data['don_hang_id'];

    $stmt = $conn->prepare("INSERT INTO danh_gia (san_pham_id, nguoi_dung_id, don_hang_id, so_sao, noi_dung) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("iiiis", $product_id, $user_id, $order_id, $rating, $comment);
    
    if ($stmt->execute()) {
        echo "<script>alert('Cảm ơn bạn đã đánh giá!'); window.location.href='chi_tiet_san_pham.php?id=$product_id';</script>";
        exit();
    } else {
        $error = "Lỗi: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đánh giá sản phẩm</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        .review-container { max-width: 600px; margin: 50px auto; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .product-preview { display: flex; gap: 15px; margin-bottom: 20px; border-bottom: 1px solid #eee; padding-bottom: 20px; }
        .product-preview img { width: 80px; height: 80px; object-fit: cover; border-radius: 4px; }
        
        /* Star Rating */
        .rating-box { display: flex; flex-direction: row-reverse; justify-content: center; gap: 5px; margin-bottom: 20px; }
        .rating-box input { display: none; }
        .rating-box label { font-size: 30px; color: #ddd; cursor: pointer; transition: color 0.2s; }
        .rating-box input:checked ~ label,
        .rating-box label:hover,
        .rating-box label:hover ~ label { color: #f1c40f; }

        textarea { width: 100%; padding: 15px; border: 1px solid #ddd; border-radius: 6px; resize: vertical; font-family: inherit; margin-bottom: 20px; }
        .btn-submit { width: 100%; padding: 12px; background: #ee4d2d; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; }
        .btn-submit:hover { background: #d74328; }
        
        .alert-warning { background: #fff3cd; color: #856404; padding: 15px; border-radius: 4px; border: 1px solid #ffeeba; text-align: center; }
    </style>
</head>
<body>
    <header><nav><a href="index.php" class="logo">ShopGiay</a></nav></header>

    <main class="review-container">
        <h2>Đánh giá sản phẩm</h2>
        
        <div class="product-preview">
            <?php 
                $img = $product['hinh_anh_url'];
                if(strpos($img, 'http')!==0 && strpos($img, 'images/')!==0) $img = 'images/'.$img;
            ?>
            <img src="<?php echo htmlspecialchars($img); ?>">
            <div>
                <h4><?php echo htmlspecialchars($product['ten_san_pham']); ?></h4>
                <p style="color:#ee4d2d;"><?php echo number_format($product['gia_ban'], 0, ',', '.'); ?>đ</p>
            </div>
        </div>

        <?php if ($can_review): ?>
            <form method="POST">
                <p style="text-align:center; margin-bottom:10px;">Bạn cảm thấy sản phẩm thế nào?</p>
                
                <div class="rating-box">
                    <input type="radio" name="rating" value="5" id="5" checked><label for="5">★</label>
                    <input type="radio" name="rating" value="4" id="4"><label for="4">★</label>
                    <input type="radio" name="rating" value="3" id="3"><label for="3">★</label>
                    <input type="radio" name="rating" value="2" id="2"><label for="2">★</label>
                    <input type="radio" name="rating" value="1" id="1"><label for="1">★</label>
                </div>

                <textarea name="comment" rows="5" placeholder="Hãy chia sẻ cảm nhận của bạn về sản phẩm này..."></textarea>
                
                <button type="submit" class="btn-submit">GỬI ĐÁNH GIÁ</button>
            </form>
        <?php else: ?>
            <div class="alert-warning">
                Bạn chưa mua sản phẩm này hoặc đơn hàng chưa hoàn thành nên chưa thể đánh giá.<br>
                <a href="index.php" style="color:#856404; text-decoration:underline;">Quay lại mua sắm</a>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>