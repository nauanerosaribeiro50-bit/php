<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Leitura com file()</title>
</head>
<body>

<h2>Exemplo: Leitura com file()</h2>

<?php
$nomeArquivo = "paragrafo.txt";

$linhas = file($nomeArquivo) or die("Erro ao ler arquivo");

foreach ($linhas as $linha) {
    echo "$linha<br>";
}
?>

</body>
</html>
