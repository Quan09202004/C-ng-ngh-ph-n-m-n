<?php
session_start();
include 'connect.php';

// Chỉ cho phép người dùng đã đăng nhập chat
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Vui lòng đăng nhập']);
    exit();
}

$user_id = $_SESSION['user_id'];
$action = isset($_GET['action']) ? $_GET['action'] : '';

// 1. GỬI TIN NHẮN
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'send') {
    $message = trim($_POST['message']);
    
    if (!empty($message)) {
        $stmt = $conn->prepare("INSERT INTO tin_nhan (nguoi_dung_id, noi_dung, loai_nguoi_gui) VALUES (?, ?, 'khach')");
        $stmt->bind_param("is", $user_id, $message);
        $stmt->execute();
        
        // (Tùy chọn) Tự động trả lời demo nếu đây là tin nhắn đầu tiên
        // $stmt = $conn->prepare("INSERT INTO tin_nhan (nguoi_dung_id, noi_dung, loai_nguoi_gui) VALUES (?, 'Chào bạn, chúng tôi đã nhận được tin nhắn!', 'admin')");
        // $stmt->bind_param("i", $user_id);
        // $stmt->execute();
        
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'empty']);
    }
}

// 2. LẤY DANH SÁCH TIN NHẮN
elseif ($action === 'load') {
    // Lấy toàn bộ tin nhắn của user này
    $sql = "SELECT * FROM tin_nhan WHERE nguoi_dung_id = ? ORDER BY ngay_gui ASC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $messages = [];
    while ($row = $result->fetch_assoc()) {
        $messages[] = [
            'msg' => htmlspecialchars($row['noi_dung']),
            'type' => $row['loai_nguoi_gui'], // 'khach' hoặc 'admin'
            'time' => date('H:i', strtotime($row['ngay_gui']))
        ];
    }
    
    echo json_encode(['status' => 'success', 'data' => $messages]);
}
?>