<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Problema 4</title></head>
<body>

<h2>Problema 4 — Maior valor do array</h2>

<form method="POST">
    Digite valores separados por vírgula:<br>
    <input type="text" name="numeros" placeholder="ex: 10,4,55,12">
    <button type="submit">Calcular</button>
</form>

<?php
function maiorValor($arr) {
    $maior = $arr[0];
    foreach($arr as $n) {
        if($n > $maior) {
            $maior = $n;
        }
    }
    return $maior;
}

if($_POST) {
    $array = array_map('intval', explode(',', $_POST["numeros"]));
    echo "<p>Maior valor = <b>" . maiorValor($array) . "</b></p>";
}
?>

</body>
</html>
