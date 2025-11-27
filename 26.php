<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Problema 6</title></head>
<body>

<h2>Problema 6 — Fatorial Iterativo</h2>

<form method="POST">
    Número: <input type="number" name="n">
    <button type="submit">Calcular</button>
</form>

<?php
function fatorialIterativo($n) {
    $fat = 1;
    for($i = 2; $i <= $n; $i++) {
        $fat *= $i;
    }
    return $fat;
}

if($_POST) {
    echo "<p>Fatorial de {$_POST["n"]} = <b>" . 
         fatorialIterativo($_POST["n"]) . "</b></p>";
}
?>

</body>
</html>
