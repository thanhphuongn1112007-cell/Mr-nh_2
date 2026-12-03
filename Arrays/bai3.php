<?php
// Bắt đầu session
session_start();

// Kiểm tra dữ liệu được gửi từ form
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Lấy thông tin từ form
    $productName = $_POST['productName'];
    $productPrice = $_POST['productPrice'];

    // Khởi tạo mảng session nếu chưa tồn tại
    if (!isset($_SESSION['products'])) {
        $_SESSION['products'] = [];
    }

    // Thêm sản phẩm mới vào mảng session
    array_push(
        $_SESSION['products'],
        [
            'name' => $productName,
            'price' => $productPrice
        ]
    );

    // Chuyển hướng về trang chính
    header("Location: index.php");
    exit;
}
?>