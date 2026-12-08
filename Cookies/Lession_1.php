
<?php
if (isset($_POST["submit"])) {
    $fullname = $_POST["fullname"];
    $email = $_POST["email"];
    $address = $_POST["address"];

    // Lưu thông tin vào Cookie trong 1 giờ
    setcookie("fullname", $fullname, time() + 3600, "/");
    setcookie("email", $email, time() + 3600, "/");
    setcookie("address", $address, time() + 3600, "/");

    // Chuyển trang để cập nhật Cookie
    header("Location: cookie.php");
    exit();
}

// Đọc dữ liệu từ Cookie
$fullname = $_COOKIE["fullname"] ?? "";
$email = $_COOKIE["email"] ?? "";
$address = $_COOKIE["address"] ?? "";
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Information Login</title>
</head>

<body>

<table border="1" cellpadding="5" align="center">
    <tr>
        <th colspan="2">INFORMATION LOGIN</th>
    </tr>

    <form method="POST">
        <tr>
            <td>Fullname:</td>
            <td>
                <input type="text" name="fullname"
                       value="<?php echo htmlspecialchars($fullname); ?>"
                       required>
            </td>
        </tr>

        <tr>
            <td>Email:</td>
            <td>
                <input type="email" name="email"
                       value="<?php echo htmlspecialchars($email); ?>"
                       required>
            </td>
        </tr>

        <tr>
            <td>Address:</td>
            <td>
                <input type="text" name="address"
                       value="<?php echo htmlspecialchars($address); ?>"
                       required>
            </td>
        </tr>

        <tr>
            <td colspan="2" align="center">
                <input type="submit" name="submit" value="Submit">
            </td>
        </tr>
    </form>
</table>

<br>

<table border="1" cellpadding="8" align="center">
    <tr>
        <td align="center">
            Thông tin khách hàng:
            <br>

            <?php
            if ($fullname != "" && $email != "" && $address != "") {
                echo htmlspecialchars($fullname) . " - ";
                echo htmlspecialchars($email) . " - ";
                echo htmlspecialchars($address);
            }
            ?>

            <br>
            <a href="cookie.php">Click here!</a>
        </td>
    </tr>
</table>

</body>
</html>
