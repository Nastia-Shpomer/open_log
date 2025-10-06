<!DOCTYPE html>
<html>
<head>
    <title>Поиск третьей цифры числа</title>
    <link rel="stylesheet" href="style.css"/>
    <meta charset="utf-8">
    <h2>Средний уровень № 19</h2>
</head>
<body>
<div class="container">

    <h2> Поиск третьей слева цифры</h2>

    <form method="post">
        <label>Введите число n (10 < n < 9999):</label><br>
        <input type="number" name="n" min="11" max="9998" value="<?= $_POST['n'] ?? '' ?>" required>
        <br>
        <input type="submit" value="Найти цифру">
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['n'])) {
        $n = (int)$_POST['n'];

        echo "<div class='result ";

        if ($n <= 10) {
            echo "error'>";
            echo " Ошибка: число должно быть больше 10!";
        } elseif ($n < 100) {
            echo "error'>";
            echo " Ошибка: число должно иметь минимум 3 цифры!";
        } else {
            echo "success'>";
            $str = (string)$n;
            $thirdDigit = $str[2];

            echo " <strong>Результат:</strong><br>";
            echo "Число: <strong>$n</strong><br>";
            echo "Третья слева цифра: <strong style='font-size: 24px; color: #dc3545;'>$thirdDigit</strong><br>";
            echo "Все цифры: ";

            foreach (str_split($str) as $index => $digit) {
                if ($index == 2) {
                    echo "<span style='color: red; font-weight: bold; text-decoration: underline;'>$digit</span> ";
                } else {
                    echo "$digit ";
                }
            }
        }

        echo "</div>";
    }
    ?>
</div>
</body>
</html>