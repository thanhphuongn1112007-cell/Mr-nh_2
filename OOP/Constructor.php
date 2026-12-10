<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php
//vi du 1
class Xe
{
    public $mau;
    public $tocdo;

    public function __construct($mau, $tocdo)
    {
        $this->mau = $mau;
        $this->tocdo = $tocdo;
    }

    public function chay()
    {
        echo "Xe có màu " . $this->mau
            . ", tốc độ " . $this->tocdo . " km/h";
    }
}

$xe1 = new Xe("đỏ", 120);
$xe1->chay();

//vi du 2
class Student
{
    public function __construct(
        public string $id,
        public string $name,
        public int $age
    ) {
        if ($age < 0) {
            throw new InvalidArgumentException(
                "Tuổi không được nhỏ hơn 0: " . $age
            );
        }
    }
}

$student = new Student("SV001", "An", 20);

?>
</body>
</html>