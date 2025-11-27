<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Problema 1</title></head>
<body>

<h2>Problema 1 — Tabela com Nome do Aluno</h2>

<form method="POST">
    Nome do aluno:<br>
    <input type="text" name="nome">
    <button type="submit">Gerar Tabela</button>
</form>

<?php
function imprimirTabelaAluno($nome) {
    echo "
    <table border='1' cellpadding='10' style='margin-top:20px;'>
        <tr><td><b>ESCOLA TÉCNICA DE BRASÍLIA – ETB</b></td></tr>
        <tr><td>Curso Básico: PHP</td></tr>
        <tr><td>Turno: matutino – Turma: 3124</td></tr>
        <tr><td>Aluno: $nome</td></tr>
    </table>
    ";
}

if(isset($_POST["nome"])) {
    imprimirTabelaAluno($_POST["nome"]);
}
?>

</body>
</html>
