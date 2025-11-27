<!DOCTYPE html>
<html>
<head>
    <title>Conversão F → C</title>
</head>
<body>

<h3>Conversor de Temperatura</h3>

<form action="" method="POST">
<table>
    <tr>
        <td>Temperatura inicial em F</td>
        <td>
            <input type="text" name="tempInicial" value="<?= $_POST["tempInicial"] ?>" maxlength="5"/>
        </td>
    </tr>
    <tr>
        <td>Temperatura final em F</td>
        <td>
            <input type="text" name="tempFinal" value="<?= $_POST["tempFinal"] ?>" maxlength="5"/>
        </td>
    </tr>
    <tr>
        <td colspan="2" align="right">
            <input type="submit" value="Calcular" name="btnAcao"/>
        </td>
    </tr>
</table>
<br>

<?php
if ($_POST != NULL) {

    $inicial = $_POST["tempInicial"];
    $final = $_POST["tempFinal"];

    if ($inicial == NULL || $final == NULL || !is_numeric($inicial) || !is_numeric($final)) {
        echo "<font color='red'>Parâmetros inválidos. Tente novamente!</font>";
        exit();
    }
?>

Resultado<br>
<hr width="40%" align="left">

<table border="1" width="30%">
    <tr bgcolor="#7f7fa5" align="center">
        <td>Fahrenheit</td>
        <td>Celsius</td>
    </tr>

<?php
    for ($t = $inicial; $t <= $final; $t += 10) {
?>
    <tr align="center">
        <td><?= $t ?></td>
        <td><?= number_format(($t - 32) * (5.0/9.0), 4) ?></td>
    </tr>
<?php
    }
?>
</table>
<?php
}
?>
</form>

</body>
</html>
