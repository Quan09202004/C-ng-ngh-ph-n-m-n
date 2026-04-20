<?php
session_start();
include 'connect.php';

if (!isset($_GET['user_id'])) {
    header("Location: admin_chat.php");
    exit();
}

$user_id = (int)$_GET['user_id'];

// Lấy thông tin khách hàng
$user_info = $conn->query("SELECT * FROM nguoi_dung WHERE id = $user_id")->fetch_assoc();

// XỬ LÝ GỬI TIN NHẮN TRẢ LỜI
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['reply_msg'])) {
    $msg = trim($_POST['reply_msg']);
    if (!empty($msg)) {
        $stmt = $conn->prepare("INSERT INTO tin_nhan (nguoi_dung_id, noi_dung, loai_nguoi_gui) VALUES (?, ?, 'admin')");
        $stmt->bind_param("is", $user_id, $msg);
        $stmt->execute();
    }
    // Refresh để hiện tin nhắn mới
    header("Location: admin_chat_detail.php?user_id=" . $user_id);
    exit();
}

// Lấy lịch sử chat
$sql = "SELECT * FROM tin_nhan WHERE nguoi_dung_id = $user_id ORDER BY ngay_gui ASC";
$messages = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Chat với <?php echo htmlspecialchars($user_info['ho_ten']); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="admin_style.css">
</head>
<body>

    <div class="admin-sidebar">
        <h2>SHOP QPN</h2>
        <a href="admin_chat.php" class="active">💬 Hỗ trợ chat</a>
        <a href="index.php" target="_blank">🏠 Xem trang web</a>
    </div>

    <div class="admin-content" style="height: 100vh; display: flex; flex-direction: column;">
        <div class="admin-header" style="margin-bottom: 10px;">
            <h1>Chat với: <?php echo htmlspecialchars($user_info['ho_ten']); ?></h1>
            <a href="admin_chat.php" class="btn btn-warning">← Quay lại</a>
        </div>

        <!-- KHUNG CHAT -->
        <div class="admin-chat-box">
            <?php while($msg = $messages->fetch_assoc()): ?>
                <div class="chat-row <?php echo ($msg['loai_nguoi_gui'] == 'admin') ? 'row-admin' : 'row-customer'; ?>">
                    <div class="chat-bubble">
                        <?php echo htmlspecialchars($msg['noi_dung']); ?>
                        <div class="chat-time"><?php echo date('H:i d/m', strtotime($msg['ngay_gui'])); ?></div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>

        <!-- FORM NHẬP -->
        <form method="POST" class="chat-input-area">
            <input type="text" name="reply_msg" placeholder="Nhập câu trả lời..." required autofocus autocomplete="off">
            <button type="submit" class="btn btn-primary">Gửi ➤</button>
        </form>
    </div>

    <script>
        // Tự động cuộn xuống cuối khung chat
        const chatBox = document.querySelector('.admin-chat-box');
        chatBox.scrollTop = chatBox.scrollHeight;
    </script>
</body>
</html>