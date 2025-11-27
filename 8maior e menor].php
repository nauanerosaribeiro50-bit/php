<!DOCTYPE html>
<html>
<head><title>Maior Número</title></head>
<body>

<form action="" method="post">
    Número X: <input type="text" name="txtx"><br><br>
    Número Y: <input type="text" name="txty"><br><br>
    <input type="submit" value="Calcular">
</form>

<?php
if ($_POST) {
    $x = (int) $_POST["txtx"];
    $y = (int) $_POST["txty"];

    $maior = ($x > $y) ? $x : $y;

    print "Maior valor = $maior";
}
?>

</body>
</html>
