<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Leitura com fgets</title>
</head>
<body>

<h2>Exemplo: Leitura linha a linha</h2>

<?php
$nomeArquivo = "paragrafo.txt";
$f = fopen($nomeArquivo, "r") or die("Não foi possível abrir arquivo");

while (!feof($f)) {
    $linha = fgets($f);
    echo "$linha<br>";
}

fclose($f);
?>

</body>
</html>
