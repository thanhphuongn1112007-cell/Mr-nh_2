<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kết quả chu vi</title>
</head>

<body>
    <h1>Kết quả tính chu vi</h1>
    <?php
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        echo "<p>Vui lòng nhập chiều dài và chiều rộng.</p>";
    } else {
        $chieuDai = $_POST["chieu_dai"] ?? "";
        $chieuRong = $_POST["chieu_rong"] ?? "";

        if (!is_numeric($chieuDai) || !is_numeric($chieuRong) || $chieuDai <= 0 || $chieuRong <= 0) {
            echo "<p>Chiều dài và chiều rộng phải là số lớn hơn 0.</p>";
        } else {
            $chuVi = 2 * ($chieuDai + $chieuRong);
            echo '<label for="ket_qua">Chu vi hình chữ nhật:</label> ';
            echo '<input type="text" id="ket_qua" value="' . htmlspecialchars((string) $chuVi, ENT_QUOTES, "UTF-8") . '" readonly>';
        }
    }
    ?>
    <p><a href="HinhChuNhat.html">Quay lại</a></p>
</body>

</html>