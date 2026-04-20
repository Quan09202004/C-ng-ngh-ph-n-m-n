<?php
// 1. Tắt báo lỗi PHP hiển thị ra màn hình (tránh làm hỏng JSON)
error_reporting(0);
ini_set('display_errors', 0);

// 2. Thiết lập header trả về JSON
header('Content-Type: application/json; charset=utf-8');
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");

// 3. Dùng bộ nhớ đệm để lọc bỏ khoảng trắng thừa
ob_start();

include 'connect.php';

// Xóa sạch bộ nhớ đệm (loại bỏ bất kỳ ký tự lạ nào từ file connect.php)
ob_clean();

// --- BẮT ĐẦU XỬ LÝ LOGIC ---

$response = [
    'status' => 'error',
    'message' => 'Unknown error'
];

try {
    // Kiểm tra kết nối
    if ($conn->connect_error) {
        throw new Exception("Lỗi kết nối CSDL: " . $conn->connect_error);
    }

    // Kiểm tra tham số đầu vào
    if (!isset($_GET['order_id']) || !isset($_GET['user_id'])) {
        throw new Exception('Thiếu tham số order_id hoặc user_id');
    }

    $order_id = (int)$_GET['order_id'];
    $user_id = (int)$_GET['user_id'];

    // 1. Lấy thông tin chung đơn hàng
    $sql_order = "SELECT * FROM don_hang WHERE id = ? AND nguoi_dung_id = ?";
    $stmt = $conn->prepare($sql_order);
    $stmt->bind_param("ii", $order_id, $user_id);
    $stmt->execute();
    $result_order = $stmt->get_result();

    if ($result_order->num_rows == 0) {
        throw new Exception('Không tìm thấy đơn hàng hoặc bạn không có quyền xem.');
    }

    $order_data = $result_order->fetch_assoc();

    // Tự động tính lại tổng tiền nếu bị lỗi 0đ
    if ($order_data['tong_tien'] == 0) {
        $sql_recalc = "SELECT SUM(so_luong * don_gia) as total FROM chi_tiet_don_hang WHERE don_hang_id = ?";
        $stmt_recalc = $conn->prepare($sql_recalc);
        $stmt_recalc->bind_param("i", $order_id);
        $stmt_recalc->execute();
        $res_recalc = $stmt_recalc->get_result();
        $data_recalc = $res_recalc->fetch_assoc();
        
        if ($data_recalc['total'] > 0) {
            $order_data['tong_tien'] = $data_recalc['total'];
        }
        $stmt_recalc->close();
    }

    // 2. Lấy chi tiết sản phẩm
    $sql_detail = "SELECT ct.so_luong, ct.don_gia, sp.ten_san_pham, sp.hinh_anh_url 
                   FROM chi_tiet_don_hang ct 
                   JOIN san_pham sp ON ct.san_pham_id = sp.id 
                   WHERE ct.don_hang_id = ?";
    $stmt_detail = $conn->prepare($sql_detail);
    $stmt_detail->bind_param("i", $order_id);
    $stmt_detail->execute();
    $result_detail = $stmt_detail->get_result();

    $items = [];
    
    // Xác định đường dẫn gốc server để tạo link ảnh đầy đủ
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
    $host = $_SERVER['HTTP_HOST'];
    $script_path = dirname($_SERVER['PHP_SELF']); 
    // Loại bỏ tên file API khỏi đường dẫn để lấy thư mục gốc
    $base_url = str_replace("/api_get_order.php", "", $protocol . "://" . $host . $script_path);

    while ($row = $result_detail->fetch_assoc()) {
        $img_url = $row['hinh_anh_url'];
        
        // Xử lý link ảnh
        if (strpos($img_url, 'http') !== 0) {
            // Nếu không có http, coi là ảnh local
            if (strpos($img_url, 'images/') !== 0) {
                 $img_url = 'images/' . $img_url;
            }
            // Tạo đường dẫn tuyệt đối: http://localhost/ShopGiay/images/abc.jpg
            $img_url = rtrim($base_url, '/') . '/' . $img_url;
        }
        
        $row['hinh_anh_url'] = $img_url;
        $row['so_luong'] = (int)$row['so_luong'];
        $row['don_gia'] = (float)$row['don_gia'];
        
        $items[] = $row;
    }

    // Hàm lấy tên trạng thái tiếng Việt
    $status_map = [
        'cho_xu_ly' => 'Chờ xử lý',
        'da_xac_nhan' => 'Đang giao hàng',
        'hoan_thanh' => 'Giao hàng thành công',
        'da_huy' => 'Đã hủy'
    ];
    $status_text = isset($status_map[$order_data['trang_thai']]) ? $status_map[$order_data['trang_thai']] : $order_data['trang_thai'];

    // Chuẩn bị dữ liệu thành công
    $response = [
        'status' => 'success',
        'data' => [
            'order_info' => [
                'id' => (int)$order_data['id'],
                'ngay_dat' => $order_data['ngay_dat'],
                'tong_tien' => (float)$order_data['tong_tien'],
                'trang_thai' => $order_data['trang_thai'],
                'trang_thai_text' => $status_text,
                'dia_chi' => $order_data['dia_chi_giao_hang'],
                'so_dien_thoai' => $order_data['so_dien_thoai_nguoi_nhan'],
                'phuong_thuc_thanh_toan' => $order_data['phuong_thuc_thanh_toan']
            ],
            'items' => $items
        ]
    ];

    $stmt->close();
    $stmt_detail->close();

} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

// Xuất JSON
echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

$conn->close();
?>