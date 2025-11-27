<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Problema 3</title></head>
<body>

<h2>Problema 3 — Converter para Segundos</h2>

<form method="POST">
    Horas: <input type="number" name="h"><br><br>
    Minutos: <input type="number" name="m"><br><br>
    Segundos: <input type="number" name="s"><br><br>
    <button type="submit">Converter</button>
</form>

<?php
function converterParaSegundos($h, $m, $s) {
    return $h * 3600 + $m * 60 + $s;
}

if($_POST) {
    $total = converterParaSegundos($_POST["h"], $_POST["m"], $_POST["s"]);
    echo "<p>Total em segundos = <b>$total</b></p>";
}
?>

</body>
</html>
