<?php
session_start();

$editingIndex = filter_var($_GET['edit'] ?? null, FILTER_VALIDATE_INT);
if ($editingIndex === false || $editingIndex === null || !isset($_SESSION['products'][$editingIndex])) {
    $editingIndex = null;
}

$form = [
    'name' => $editingIndex !== null ? $_SESSION['products'][$editingIndex]['name'] : '',
    'price' => $editingIndex !== null ? $_SESSION['products'][$editingIndex]['price'] : ''
];
$editError = '';

if (isset($_SESSION['productEditFeedback'])) {
    $feedback = $_SESSION['productEditFeedback'];
    unset($_SESSION['productEditFeedback']);

    if ($editingIndex !== null && $feedback['index'] === $editingIndex) {
        $form['name'] = $feedback['name'];
        $form['price'] = $feedback['price'];
        $editError = $feedback['error'];
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bài 3 - Quản lý sản phẩm</title>
</head>

<body>

    <h1><?= $editingIndex === null ? 'Thêm sản phẩm mới' : 'Sửa sản phẩm' ?></h1>

    <form action="bai3.php" method="post">
        <input type="hidden" name="action" value="<?= $editingIndex === null ? 'add' : 'update' ?>">
        <?php if ($editingIndex !== null): ?>
            <input type="hidden" name="index" value="<?= (int) $editingIndex ?>">
        <?php endif; ?>

        <label for="productName">Tên sản phẩm:</label>
        <input type="text" id="productName" name="productName" value="<?= htmlspecialchars((string) $form['name'], ENT_QUOTES, 'UTF-8') ?>" required>

        <br><br>

        <label for="productPrice">Giá sản phẩm:</label>
        <input type="number" id="productPrice" name="productPrice" min="0" step="any" value="<?= htmlspecialchars((string) $form['price'], ENT_QUOTES, 'UTF-8') ?>" required>

        <br><br>

        <button type="submit"><?= $editingIndex === null ? 'Thêm sản phẩm' : 'Lưu thay đổi' ?></button>
        <?php if ($editingIndex !== null): ?>
            <a href="index_bai3.php">Hủy</a>
        <?php endif; ?>
        <?php if ($editError !== ''): ?>
            <p role="alert"><?= htmlspecialchars($editError, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

    </form>

    <div id="productList">

        <h2>Danh sách sản phẩm</h2>

        <ul>
            <?php
                // Kiểm tra nếu session đã có sản phẩm
                if (!empty($_SESSION['products'])) {

                    // Duyệt qua danh sách sản phẩm
                    foreach ($_SESSION['products'] as $index => $product) {

                        echo "<li>";
                        echo htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') . " - ";
                        echo htmlspecialchars((string) $product['price'], ENT_QUOTES, 'UTF-8') . " VNĐ";
                        echo ' <a href="index_bai3.php?edit=' . (int) $index . '">Sửa</a>';
                        echo ' <form action="bai3.php" method="post" style="display:inline;" onsubmit="return confirm(\'Bạn có chắc muốn xóa sản phẩm này?\');">';
                        echo '<input type="hidden" name="action" value="delete">';
                        echo '<input type="hidden" name="index" value="' . (int) $index . '">';
                        echo '<button type="submit">Xóa</button>';
                        echo '</form>';
                        echo "</li>";

                    }

                } else {

                    echo "<li>Chưa có sản phẩm nào.</li>";

                }
            ?>
        </ul>

    </div>

</body>
</html>