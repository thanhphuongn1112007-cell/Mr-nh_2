<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bài 3 - Quản lý sản phẩm</title>
</head>

<body>

    <h1>Thêm sản phẩm mới</h1>

    <form action="bai3.php" method="post">

        <label for="productName">Tên sản phẩm:</label>
        <input type="text" id="productName" name="productName" required>

        <br><br>

        <label for="productPrice">Giá sản phẩm:</label>
        <input type="number" id="productPrice" name="productPrice" required>

        <br><br>

        <button type="submit">Thêm sản phẩm</button>

    </form>

    <div id="productList">

        <h2>Danh sách sản phẩm</h2>

        <ul>
            <?php
                // Bắt đầu phiên làm việc
                session_start();

                // Kiểm tra nếu session đã có sản phẩm
                if (isset($_SESSION['products'])) {

                    // Duyệt qua danh sách sản phẩm
                    foreach ($_SESSION['products'] as $product) {

                        echo "<li>";
                        echo $product['name'] . " - ";
                        echo $product['price'] . " VNĐ";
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