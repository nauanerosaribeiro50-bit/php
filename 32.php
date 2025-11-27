<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Contador de Página</title>
</head>
<body>

<?php
$arquivo = "contadorPagina.txt";

$contagem = 0;

if (file_exists($arquivo)) {
    $f = fopen($arquivo, "r");
    $contagem = (int) fread($f, filesize($arquivo));
    fclose($f);
}

$contagem++;

$f = fopen($arquivo, "w");
fwrite($f, $contagem);
fclose($f);
?>

<h2>Quantidade de acessos: <?= $contagem ?></h2>

</body>
</html>
