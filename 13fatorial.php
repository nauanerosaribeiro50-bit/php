<!DOCTYPE html>
<html>
<head><title>Fatorial</title></head>
<body>

<?php
$n = 6;
$fatorial = 1;
$contador = 1;

while ($contador <= $n) {
    $fatorial = $fatorial * $contador;
    $contador++;
}

print "Resultado do fatorial de 6 = $fatorial";
?>
<br><br>
<!-- Alternativa correta: 720 → d) Nenhuma das alternativas -->

</body>
</html>
