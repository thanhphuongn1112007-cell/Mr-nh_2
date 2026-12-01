
<?php

function validateScore($score) {

    if (!is_numeric($score) || !is_finite((float)$score)) {
        throw new Exception("Diem phai la mot so. Vui long nhap lai!");
    }

    $score = (float)$score;

    if ($score < 0 || $score > 10) {
        throw new Exception("Diem phai tu 0 den 10. Vui long nhap lai!");
    }

    return $score;
}


function calculateSemester($tx, $gk, $ck) {

    if (!is_array($tx) || count($tx) == 0) {
        throw new Exception("Khong co diem thuong xuyen!");
    }

    $totalTX = 0;

    foreach ($tx as $score) {
        $totalTX += validateScore($score);
    }

    $gk = validateScore($gk);
    $ck = validateScore($ck);

    $n = count($tx);

    $average = ($totalTX + 2 * $gk + 3 * $ck) / ($n + 5);

    return round($average, 2);
}


function calculateYear($hk1, $hk2, $hk3) {

    $average = ($hk1 + $hk2 + $hk3) / 3;

    return round($average, 2);
}


function classifyStudent($average) {

    switch (true) {

        case ($average >= 9):
            return "Xuất sắc";

        case ($average >= 8):
            return "Giỏi";

        case ($average >= 7):
            return "Khá";

        case ($average >= 5):
            return "Trung bình";

        case ($average >= 3.5):
            return "Yếu";

        default:
            return "Kém";
    }
}


try {

    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        throw new Exception("Vui long nhap thong tin tu form!");
    }

    $studentID = trim($_POST["studentID"] ?? "");
    $studentName = trim($_POST["studentName"] ?? "");

    if ($studentID === "" || $studentName === "") {
        throw new Exception("Vui long nhap day du thong tin!");
    }

    function parseScores($input) {

        $parts = explode(",", $input);

        $scores = [];

        foreach ($parts as $part) {

            $part = trim($part);

            if ($part === "") {
                throw new Exception("Diem thuong xuyen khong hop le. Vui long nhap lai!");
            }

            $scores[] = validateScore($part);
        }

        return $scores;
    }


    $hk1TX = parseScores($_POST["hk1TX"] ?? "");
    $hk1GK = $_POST["hk1GK"] ?? "";
    $hk1CK = $_POST["hk1CK"] ?? "";

    $hk1 = calculateSemester($hk1TX, $hk1GK, $hk1CK);


    $hk2TX = parseScores($_POST["hk2TX"] ?? "");
    $hk2GK = $_POST["hk2GK"] ?? "";
    $hk2CK = $_POST["hk2CK"] ?? "";

    $hk2 = calculateSemester($hk2TX, $hk2GK, $hk2CK);


    $hk3TX = parseScores($_POST["hk3TX"] ?? "");
    $hk3GK = $_POST["hk3GK"] ?? "";
    $hk3CK = $_POST["hk3CK"] ?? "";

    $hk3 = calculateSemester($hk3TX, $hk3GK, $hk3CK);


    $yearAverage = calculateYear($hk1, $hk2, $hk3);

    $classification = classifyStudent($yearAverage);

} catch (Exception $e) {

    die(
        "<h3>Lỗi: " .
        htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') .
        "</h3><a href='index.html'>Quay lại</a>"
    );

}

?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Kết quả học tập</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            padding: 30px;
        }

        .result {
            max-width: 550px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
        }

        h2 {
            color: #2563eb;
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        td, th {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: center;
        }

        .total {
            font-size: 22px;
            color: #16a34a;
            font-weight: bold;
        }

        a {
            display: block;
            text-align: center;
            margin-top: 20px;
        }
    </style>

</head>

<body>

<div class="result">

    <h2>KẾT QUẢ HỌC TẬP</h2>

    <p><b>Mã học sinh:</b>
        <?= htmlspecialchars($studentID, ENT_QUOTES, 'UTF-8') ?>
    </p>

    <p><b>Họ và tên:</b>
        <?= htmlspecialchars($studentName, ENT_QUOTES, 'UTF-8') ?>
    </p>

    <table>

        <tr>
            <th>Học kỳ</th>
            <th>Điểm trung bình</th>
        </tr>

        <tr>
            <td>Học kỳ 1</td>
            <td><?= number_format($hk1, 2) ?></td>
        </tr>

        <tr>
            <td>Học kỳ 2</td>
            <td><?= number_format($hk2, 2) ?></td>
        </tr>

        <tr>
            <td>Học kỳ 3</td>
            <td><?= number_format($hk3, 2) ?></td>
        </tr>

        <tr>
            <th>Điểm tổng kết</th>
            <th class="total">
                <?= number_format($yearAverage, 2) ?>
            </th>
        </tr>

    </table>

    <h3>
        Xếp loại:
        <?= htmlspecialchars($classification, ENT_QUOTES, 'UTF-8') ?>
    </h3>

    <a href="index.html">Quay lại nhập điểm</a>

</div>

</body>
</html>
