<?php
function getFormValue($key)
{
    return htmlspecialchars(trim($_POST[$key] ?? ''));
}

function showResult($name, $email, $message)
{
    echo "<h2>Kết quả đã nhận</h2>";
    echo "<p><strong>Họ tên:</strong> $name</p>";
    echo "<p><strong>Email:</strong> $email</p>";
    echo "<p><strong>Nội dung:</strong> $message</p>";
    echo "<p><a href='L1.html'>Quay lại</a></p>";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = getFormValue('name');
    $email = getFormValue('email');
    $message = getFormValue('message');

    showResult($name, $email, $message);
} else {
    echo "<h2>Chưa có dữ liệu</h2>";
    echo "<p><a href='L1.html'>Điền form</a></p>";
}
