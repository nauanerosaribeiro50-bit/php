<html>
<head>
  <title>Parâmetros GET</title>
</head>
<body>
<?php
if (isset($_GET["nome"]) && isset($_GET["idade"])) {
    $nome = $_GET["nome"];
    $idade = $_GET["idade"];
    print "<font size='5'>";
    print "<i>$nome</i> possui <i>$idade</i> anos.";
    print "</font>";
} else {
    print "<font size='5'>Por favor, informe os parâmetros na URL.<br>";
    print "Exemplo: ?nome=Maria&idade=20</font>";
}
?>
</body>
</html>
