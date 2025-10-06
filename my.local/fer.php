<?php
$a = -0.9;
if (isset($_POST['x_value'])) {
    $x = floatval($_POST['x_value']);
} else {
    $x = 1.9;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title> Функция y=F(x)</title>

    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .container { max-width: 600px; margin: 0 auto; }
        .section { margin: 20px 0; padding: 15px; border: 1px solid #ddd; }
        input[type="number"] { width: 100px; padding: 5px; }
        input[type="submit"] { padding: 8px 15px; background: #007cba; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>
<h2>Задание № 13 Средний уровень </h2>
<div class="container">
    <h1>Вычисление функции y = F(x)</h1>

    <div class="section">
        <h3>Ввод данных</h3>
        <form method="post">
            <label>Введите x: </label>
            <input type="number" step="any" name="x_value" value="<?php echo $x; ?>" required>
            <input type="submit" value="Вычислить">
        </form>
        <p><strong>Константа a:</strong> <?php echo $a; ?></p>
    </div>

    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $w = pow($x, 2) * sqrt(abs($a + $x));
        $z = pow(cos($a), 2) + pow($w, 2);
        $y = $a * pow($z, 7) + pow(sin($w), 2);
        ?>

        <div class="section">
            <h3>Промежуточные вычисления</h3>
            <p>w = x² × √|a + x| = <?php echo $w; ?></p>
            <p>z = cos²(a) + w² = <?php echo $z; ?></p>
        </div>

        <div class="section">
            <h3>Результат</h3>
            <p><strong>y = a × z⁷ + sin²(w) = <?php echo $y; ?></strong></p>
        </div>

        <?php
    } ?>
</div>
</body>
</html>
