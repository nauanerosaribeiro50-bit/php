<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Problema 7</title></head>
<body>

<h2>Problema 7 — Imposto de Renda</h2>

<form method="POST">
    CPF: <input type="text" name="cpf"><br><br>
    Dependentes: <input type="number" name="dep"><br><br>
    Renda mensal (R$): <input type="number" name="renda" step="0.01"><br><br>
    Salário mínimo (R$): <input type="number" name="sm" step="0.01"><br><br>
    <button type="submit">Calcular</button>
</form>

<?php
function calcularIR($renda, $dep, $sm) {

    $desconto = $dep * (0.05 * $sm);
    $rendaLiquida = $renda - $desconto;

    if($rendaLiquida <= 2 * $sm) return 0;
    if($rendaLiquida <= 3 * $sm) return $rendaLiquida * 0.05;
    if($rendaLiquida <= 5 * $sm) return $rendaLiquida * 0.10;
    if($rendaLiquida <= 7 * $sm) return $rendaLiquida * 0.15;
    return $rendaLiquida * 0.20;
}

if($_POST) {

    $cpf = $_POST["cpf"];
    $dep = $_POST["dep"];
    $renda = $_POST["renda"];
    $sm = $_POST["sm"];

    $imposto = calcularIR($renda, $dep, $sm);

    echo "<h3>Resultado</h3>";
    echo "<p>CPF: <b>$cpf</b></p>";
    echo "<p>Imposto devido: <b>R$ " . number_format($imposto, 2, ',', '.') . "</b></p>";
}
?>

</body>
</html>
