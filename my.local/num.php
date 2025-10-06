<h2>Средний уровень № 17</h2>
<?php
if ($_POST) {
    $x = floatval($_POST['x']);
    $y = floatval($_POST['y']);
    $eps = 0.001;
    if (abs($x) > 1) {
        $f_x = pow(sin(pow($x, 3)), 2);
    } else {
        $f_x = sqrt(abs(sin(pow($x, 7))) + 4.5 * pow($x, 6) + 4 * pow($x, 2) + 2);
    }
    if (abs($f_x - $y) < $eps) {
        echo "Точка ($x, $y) на кривой";
    } else {
        echo "Точка ($x, $y) не на кривой";
    }
}

?>

<form method="post">
    x: <input type="number" name="x" step="any" required><br>
    y: <input type="number" name="y" step="any" required><br>
    <input type="submit" value="Проверить">

