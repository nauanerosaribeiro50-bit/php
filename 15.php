<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Maior Valor</title></head>
<body>

<h2>Maior entre dois números</h2>

<form method="POST">
    Valor X: <br><input type="number" name="txtx"><br><br>
    Valor Y: <br><input type="number" name="txty"><br><br>
    <button type="submit">Descobrir</button>
</form>

<?php
if(isset($_POST["txtx"]) && isset($_POST["txty"])) {

    $x = (int) $_POST["txtx"];
    $y = (int) $_POST["txty"];

    $maior = ($x > $y) ? $x : $y;

    echo "<p>Maior valor = $maior</p>";
}
?>

</body>
</html>
