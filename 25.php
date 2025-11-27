<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Problema 5</title></head>
<body>

<h2>Problema 5 — Ordenar Array</h2>

<form method="POST">
    Valores separados por vírgula:<br>
    <input type="text" name="numeros">
    <button type="submit">Ordenar</button>
</form>

<?php
function ordenarCrescente($arr) {
    sort($arr);
    return $arr;
}

if($_POST) {
    $array = array_map('intval', explode(',', $_POST["numeros"]));
    $ordenado = ordenarCrescente($array);

    echo "<p>Array ordenado:</p>";
    echo "<pre>";
    print_r($ordenado);
    echo "</pre>";
}
?>

</body>
</html>
