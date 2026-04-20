<?php
// 1. Tắt báo lỗi PHP hiển thị ra màn hình (tránh làm hỏng JSON)
error_reporting(0);
ini_set('display_errors', 0);

// 2. Thiết lập header JSON
header('Content-Type: application/json; charset=utf-8');
header("Access-Control-Allow-Origin: *");

// 3. Dùng bộ nhớ đệm để lọc bỏ khoảng trắng thừa
ob_start();

include 'connect.php';

// Xóa sạch bộ nhớ đệm (loại bỏ bất kỳ ký tự lạ nào từ file connect.php)
ob_clean();

// --- BẮT ĐẦU XỬ LÝ LOGIC ---

// Nhận tham số
$cat_id = isset($_GET['cat']) ? (int)$_GET['cat'] : 0;
$price_range = isset($_GET['price']) ? $_GET['price'] : 'all';
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'new';

// Xây dựng câu truy vấn
// Thêm đoạn tính tổng 'da_ban'
$sql = "SELECT sp.*, dm.ten_danh_muc,
        (SELECT COALESCE(SUM(so_luong), 0) FROM chi_tiet_don_hang WHERE san_pham_id = sp.id) AS da_ban
        FROM san_pham AS sp
        LEFT JOIN danh_muc AS dm ON sp.danh_muc_id = dm.id
        WHERE 1=1";

// Lọc theo danh mục
if ($cat_id > 0) {
    $sql .= " AND sp.danh_muc_id = $cat_id";
}

// Lọc theo giá
switch ($price_range) {
    case 'under_1m': $sql .= " AND sp.gia_ban < 1000000"; break;
    case '1m_2m':    $sql .= " AND sp.gia_ban BETWEEN 1000000 AND 2000000"; break;
    case '2m_3m':    $sql .= " AND sp.gia_ban BETWEEN 2000000 AND 3000000"; break;
    case 'above_3m': $sql .= " AND sp.gia_ban > 3000000"; break;
}

// Sắp xếp
switch ($sort) {
    case 'price_asc':  $sql .= " ORDER BY sp.gia_ban ASC"; break;
    case 'price_desc': $sql .= " ORDER BY sp.gia_ban DESC"; break;
    default:           $sql .= " ORDER BY sp.id DESC"; break; // Mới nhất
}

$sql .= " LIMIT 20";

$result = $conn->query($sql);
$products = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        // Xử lý ảnh
        $img = $row['hinh_anh_url'];
        if (strpos($img, 'http') !== 0) {
            if (strpos($img, 'images/') !== 0) {
                $img = 'images/' . $img;
            }
        }
        
        $row['hinh_anh_url'] = $img;
        $row['gia_format'] = number_format($row['gia_ban'], 0, ',', '.') . 'đ';
        
        // Xử lý hiển thị số lượng bán
        $sold = $row['da_ban'];
        if ($sold >= 1000) $row['da_ban_text'] = number_format($sold/1000, 1) . 'k';
        else $row['da_ban_text'] = $sold;

        $products[] = $row;
    }
}

// 4. Trả về kết quả JSON chuẩn
echo json_encode(['status' => 'success', 'data' => $products]);
?>