<?php

interface PersonInterface
{
    public function getName(): string;
    public function getAge(): int;
    public function getInformation(): string;
}

class Person implements PersonInterface
{
    public function __construct(
        private string $name,
        private int $age,
        private string $information
    ) {
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getAge(): int
    {
        return $this->age;
    }

    public function getInformation(): string
    {
        return $this->information;
    }
}

$name = trim($_POST["name"] ?? "");
$ageInput = trim($_POST["age"] ?? "");
$information = trim($_POST["information"] ?? "");

if ($name === "" || $ageInput === "" || $information === "") {
    echo "Vui lòng nhập đầy đủ tên, tuổi và thông tin.";
    exit;
}

if (!ctype_digit($ageInput) || (int) $ageInput <= 0) {
    echo "Tuổi phải là số nguyên lớn hơn 0.";
    exit;
}

$person = new Person($name, (int) $ageInput, $information);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kết quả</title>
</head>
<body>
    <h2>Thông tin đã nhập</h2>
    <p>Tên: <?= htmlspecialchars($person->getName(), ENT_QUOTES, "UTF-8") ?></p>
    <p>Tuổi: <?= $person->getAge() ?></p>
    <p>Thông tin: <?= nl2br(htmlspecialchars($person->getInformation(), ENT_QUOTES, "UTF-8")) ?></p>

    <p><a href="InterFace.php">Nhập lại</a></p>
</body>
</html>