<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Leitura com fread</title>
</head>
<body>

<h2>Exemplo: Leitura com fread()</h2>

<?php
$nomeArquivo = "paragrafo.txt";

$f = fopen($nomeArquivo, "r") or die("Não foi possível abrir arquivo");
$dados = fread($f, filesize($nomeArquivo)) or die("Erro na leitura");
fclose($f);

echo "<pre>$dados</pre>";
?>

</body>
</html>
