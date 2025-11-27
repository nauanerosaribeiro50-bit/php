<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Escrita em Arquivo</title>
</head>
<body>

<h2>Arquivo criado com sucesso</h2>

<?php
$nomeArquivo = "mensagem.txt";

$f = fopen($nomeArquivo, "w") or die("Erro ao abrir arquivo");

fwrite($f, "Seja bem vindo!\n") or die("Erro ao escrever no arquivo");

fclose($f);

echo "Foi escrito: <b>Seja bem vindo!</b>";
?>

</body>
</html>
