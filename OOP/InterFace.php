<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nhập thông tin</title>
</head>
<body>
    <h2>Nhập thông tin</h2>

    <form action="XuLyInterFace.php" method="post">
        <label for="name">Tên:</label><br>
        <input type="text" id="name" name="name" required><br><br>

        <label for="age">Tuổi:</label><br>
        <input type="number" id="age" name="age" min="1" required><br><br>

        <label for="information">Thông tin:</label><br>
        <textarea id="information" name="information" rows="4" required></textarea><br><br>

        <button type="submit">Gửi</button>
    </form>
</body>
</html>