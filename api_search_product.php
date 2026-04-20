<?php
header('Content-Type: application/json; charset=utf-8');
include 'connect.php';

if (!isset($_GET['keyword'])) exit(json_encode([]));
$keyword = trim($_GET['keyword']);
if (empty($keyword)) exit(json_encode(['status' => 'success', 'data' => []]));

$sql = "SELECT  ten_san_pham FROM san_pham WHERE ten_san_pham LIKE ? LIMIT 5";
$search = "%$keyword%";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $search);
$stmt->execute();
$result = $stmt->get_result();

$products = [];
while ($row = $result->fetch_assoc()) {
    $img = $row['hinh_anh_url'];
    
    if (strpos($img, 'http') !== 0 && strpos($img, 'images/') !== 0) {
        $img = 'images/' . $img;
    }
    
    $row['hinh_anh_url'] = $img;
    $row['gia_ban'] = (float)$row['gia_ban'];
    $products[] = $row;
}

echo json_encode(['status' => 'success', 'data' => $products]);
?>