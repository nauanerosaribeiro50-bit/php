<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Resultado</title>
</head>
<body>

<h2>Resultado da Enquete</h2>

<?php
$arquivo = "votos.txt";

if (!file_exists($arquivo)) die("Nenhum voto registrado ainda!");

$votos = explode(",", file_get_contents($arquivo));

$total = array_sum($votos);
if ($total == 0) $total = 1; // Evita divisão por zero

$linguagens = ["PHP", "Python", "JavaScript", "Java"];

foreach ($votos as $i => $v) {
    $porcento = round(($v / $total) * 100, 1);
    echo "<b>{$linguagens[$i]}:</b> $porcento% ($v votos)<br>";
}
?>

<br>
<a href="votar.php">Voltar para votar</a>

</body>
</html>
