<?php
session_start();
include 'connect.php';

// Kiểm tra ID đơn hàng trên URL
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$order_id = (int)$_GET['id'];

// Lấy thông tin đơn hàng từ CSDL
$sql = "SELECT * FROM don_hang WHERE id = $order_id";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    die("Không tìm thấy đơn hàng!");
}

$order = $result->fetch_assoc();

// --- CẤU HÌNH TÀI KHOẢN NGÂN HÀNG CỦA BẠN TẠI ĐÂY ---
$bank_id = 'MB';             // Mã ngân hàng (Ví dụ: MB, VCB, ACB, TPB...)
$account_no = '0327718605';  // Số tài khoản của bạn
$account_name = 'SHOP GIAY QPN'; // Tên chủ tài khoản
$amount = $order['tong_tien'];
$content = "THANHTOAN DH" . $order_id; // Nội dung chuyển khoản: THANHTOAN DH7

// Tạo link ảnh QR VietQR (Tự động)
// API: https://img.vietqr.io/image/<BANK_ID>-<ACCOUNT_NO>-<TEMPLATE>.png?amount=<AMOUNT>&addInfo=<CONTENT>&accountName=<NAME>
$qr_url = "https://img.vietqr.io/image/{$bank_id}-{$account_no}-compact2.png?amount={$amount}&addInfo={$content}&accountName={$account_name}";

// Xử lý khi bấm nút "TÔI ĐÃ CHUYỂN KHOẢN"
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ở đây chúng ta giả định khách đã chuyển tiền thành công.
    // Trong thực tế, bạn cần tích hợp API ngân hàng hoặc check tay biến động số dư.
    
    // Cập nhật trạng thái đơn hàng (Tuỳ chọn: có thể giữ nguyên 'cho_xu_ly' để Admin check)
    // $conn->query("UPDATE don_hang SET trang_thai = 'da_xac_nhan' WHERE id = $order_id");

    header("Location: thank_you.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thanh toán Chuyển khoản - ShopGiay</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        body { background-color: #f4f6f8; }
        
        .banking-container {
            max-width: 500px;
            margin: 50px auto;
            background: #fff;
            padding: 40px 30px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .bank-header h2 {
            color: #2c3e50;
            margin-bottom: 5px;
            font-size: 1.5rem;
        }
        
        .order-ref {
            color: #777;
            font-size: 0.9rem;
            margin-bottom: 25px;
        }

        .amount-box {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            border: 1px dashed #ddd;
        }
        
        .amount-label { font-size: 0.9rem; color: #555; margin-bottom: 5px; }
        .amount-value { color: #e74c3c; font-size: 2rem; font-weight: 800; }

        .qr-frame {
            border: 2px solid #3498db;
            padding: 10px;
            border-radius: 12px;
            display: inline-block;
            margin-bottom: 20px;
            background: white;
        }
        
        .qr-img {
            max-width: 100%;
            height: auto;
            display: block;
            border-radius: 5px;
        }

        .transfer-info {
            text-align: left;
            background: #eef2f7;
            padding: 15px;
            border-radius: 8px;
            font-size: 0.95rem;
            margin-bottom: 25px;
            color: #333;
        }
        
        .info-row { display: flex; justify-content: space-between; margin-bottom: 8px; }
        .info-row:last-child { margin-bottom: 0; }
        .info-label { color: #666; }
        .info-data { font-weight: 600; }

        .note {
            font-size: 0.85rem;
            color: #555;
            margin-bottom: 25px;
            font-style: italic;
        }

        .btn-confirm {
            width: 100%;
            background: #27ae60;
            color: white;
            padding: 16px;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            text-transform: uppercase;
            transition: background 0.3s;
            box-shadow: 0 4px 6px rgba(39, 174, 96, 0.2);
        }
        
        .btn-confirm:hover { background: #219150; transform: translateY(-1px); }
    </style>
</head>
<body>

    <header>
        <nav>
            <div class="header-left">
                <a href="index.php" class="logo">
                    <img src="images/logo.png" alt="Logo Shop" onerror="this.src='https://placehold.co/50x50/3498db/white?text=LOGO'"> 
                    <span>ShopGiay</span>
                </a>
            </div>
        </nav>
    </header>

    <main>
        <div class="banking-container">
            <div class="bank-header">
                <h2>Thanh toán Chuyển khoản</h2>
                <div class="order-ref">Đơn hàng #<?php echo $order_id; ?></div>
            </div>
            
            <div class="amount-box">
                <div class="amount-label">Số tiền cần thanh toán</div>
                <div class="amount-value"><?php echo number_format($amount, 0, ',', '.'); ?>đ</div>
            </div>

            <!-- Mã QR -->
            <div class="qr-frame">
                <img src="<?php echo $qr_url; ?>" alt="Mã QR Chuyển khoản" class="qr-img">
            </div>

            <!-- Thông tin chi tiết -->
            <div class="transfer-info">
                <div class="info-row">
                    <span class="info-label">Ngân hàng:</span>
                    <span class="info-data"><?php echo $bank_id; ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Số tài khoản:</span>
                    <span class="info-data"><?php echo $account_no; ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Chủ tài khoản:</span>
                    <span class="info-data"><?php echo $account_name; ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Nội dung:</span>
                    <span class="info-data" style="color:#e74c3c;"><?php echo $content; ?></span>
                </div>
            </div>

            <p class="note">Lưu ý: Nội dung chuyển khoản sẽ được điền tự động khi bạn quét mã. Vui lòng không thay đổi nội dung để hệ thống xử lý nhanh nhất.</p>

            <form method="POST">
                <button type="submit" class="btn-confirm">TÔI ĐÃ CHUYỂN KHOẢN</button>
            </form>
        </div>
    </main>

</body>
</html>