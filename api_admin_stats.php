<?php
// Tắt báo lỗi PHP hiển thị ra màn hình (tránh làm hỏng JSON)
error_reporting(0);
ini_set('display_errors', 0);

// Thiết lập header JSON
header('Content-Type: application/json; charset=utf-8');
header("Access-Control-Allow-Origin: *");

// Bắt đầu bộ nhớ đệm để lọc bỏ khoảng trắng thừa
ob_start();

include 'connect.php';

// Xóa sạch mọi nội dung thừa (nếu có) trước khi xuất JSON
ob_clean();

$response = [
    'status' => 'error',
    'message' => '',
    'data' => null
];

try {
    if ($conn->connect_error) {
        throw new Exception("Kết nối thất bại: " . $conn->connect_error);
    }

    // 1. THỐNG KÊ TRẠNG THÁI ĐƠN HÀNG
    $sql_status = "SELECT trang_thai, COUNT(*) as so_luong FROM don_hang GROUP BY trang_thai";
    $result_status = $conn->query($sql_status);

    $stats_order = [
        'cho_xu_ly' => 0,
        'da_xac_nhan' => 0,
        'hoan_thanh' => 0,
        'da_huy' => 0
    ];

    if ($result_status) {
        while ($row = $result_status->fetch_assoc()) {
            $stats_order[$row['trang_thai']] = (int)$row['so_luong'];
        }
    }

    // 2. THỐNG KÊ DOANH THU 7 NGÀY GẦN NHẤT
    // Sử dụng DATE_SUB thay vì INTERVAL để tương thích tốt hơn
    $sql_revenue = "SELECT DATE(ngay_dat) as ngay, SUM(tong_tien) as doanh_thu 
                    FROM don_hang 
                    WHERE trang_thai = 'hoan_thanh' 
                    AND ngay_dat >= DATE_SUB(NOW(), INTERVAL 7 DAY)
                    GROUP BY DATE(ngay_dat) 
                    ORDER BY ngay ASC";
    $result_revenue = $conn->query($sql_revenue);

    $stats_revenue = [];
    if ($result_revenue) {
        while ($row = $result_revenue->fetch_assoc()) {
            $stats_revenue[] = [
                'ngay' => date("d/m", strtotime($row['ngay'])),
                'doanh_thu' => (float)$row['doanh_thu']
            ];
        }
    }

    // 3. TOP 5 SẢN PHẨM BÁN CHẠY NHẤT
    // Thêm GROUP BY tên sản phẩm để tránh lỗi 'only_full_group_by'
    $sql_top = "SELECT sp.ten_san_pham, SUM(ct.so_luong) as da_ban 
                FROM chi_tiet_don_hang ct
                JOIN san_pham sp ON ct.san_pham_id = sp.id
                JOIN don_hang dh ON ct.don_hang_id = dh.id
                WHERE dh.trang_thai = 'hoan_thanh'
                GROUP BY sp.id, sp.ten_san_pham
                ORDER BY da_ban DESC
                LIMIT 5";
    $result_top = $conn->query($sql_top);

    $stats_top_products = [];
    if ($result_top) {
        while ($row = $result_top->fetch_assoc()) {
            $stats_top_products[] = [
                'ten' => $row['ten_san_pham'],
                'so_luong' => (int)$row['da_ban']
            ];
        }
    }

    // Gán dữ liệu thành công
    $response['status'] = 'success';
    $response['data'] = [
        'orders' => $stats_order,
        'revenue' => $stats_revenue,
        'top_products' => $stats_top_products
    ];

} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

// Xuất JSON
echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

$conn->close();
?>