<?php
// Bắt đầu session
session_start();

// Kiểm tra dữ liệu được gửi từ form
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_SESSION['products'])) {
        $_SESSION['products'] = [];
    }

    $action = $_POST['action'] ?? '';
    $redirect = 'index_bai3.php';

    if ($action === 'delete') {
        $productIndex = filter_var($_POST['index'] ?? null, FILTER_VALIDATE_INT);

        if ($productIndex !== false && $productIndex !== null && array_key_exists($productIndex, $_SESSION['products'])) {
            unset($_SESSION['products'][$productIndex]);
            $_SESSION['products'] = array_values($_SESSION['products']);
        }
    } elseif ($action === 'update') {
        $productIndex = filter_var($_POST['index'] ?? null, FILTER_VALIDATE_INT);
        $productNameInput = $_POST['productName'] ?? '';
        $productPriceInput = $_POST['productPrice'] ?? '';

        if ($productIndex !== false && $productIndex !== null && array_key_exists($productIndex, $_SESSION['products'])) {
            $productName = is_string($productNameInput) ? trim($productNameInput) : '';
            $validPrice = is_string($productPriceInput)
                && $productPriceInput !== ''
                && is_numeric($productPriceInput)
                && (float) $productPriceInput >= 0;

            if ($productName !== '' && $validPrice) {
                $_SESSION['products'][$productIndex]['name'] = $productName;
                $_SESSION['products'][$productIndex]['price'] = $productPriceInput;
                unset($_SESSION['productEditFeedback']);
            } else {
                $_SESSION['productEditFeedback'] = [
                    'index' => $productIndex,
                    'name' => $productName,
                    'price' => is_string($productPriceInput) ? $productPriceInput : '',
                    'error' => 'Vui lòng nhập tên sản phẩm và giá hợp lệ (số không âm).'
                ];
                $redirect .= '?edit=' . $productIndex;
            }
        }
    } else {
        // Lấy thông tin từ form
        $productName = $_POST['productName'];
        $productPrice = $_POST['productPrice'];

        // Thêm sản phẩm mới vào mảng session
        array_push(
            $_SESSION['products'],
            [
                'name' => $productName,
                'price' => $productPrice
            ]
        );
    }

    // Chuyển hướng về trang chính
    header("Location: " . $redirect);
    exit;
}
?>