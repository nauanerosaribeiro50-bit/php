<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Problema 2</title></head>
<body>

<h2>Problema 2 — Criar Tabela HTML</h2>

<form method="POST">
    Linhas: <input type="number" name="linhas"><br><br>
    Colunas: <input type="number" name="colunas"><br><br>
    Conteúdo: <input type="text" name="conteudo"><br><br>
    <button type="submit">Gerar</button>
</form>

<?php
function criarTabela($lin, $col, $conteudo) {
    echo "<table border='1' cellpadding='10' style='margin-top:20px;'>";
    for($i = 0; $i < $lin; $i++) {
        echo "<tr>";
        for($j = 0; $j < $col; $j++) {
            echo "<td>$conteudo</td>";
        }
        echo "</tr>";
    }
    echo "</table>";
}

if($_POST) {
    criarTabela($_POST["linhas"], $_POST["colunas"], $_POST["conteudo"]);
}
?>

</body>
</html>
