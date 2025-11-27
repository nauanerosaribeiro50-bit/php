<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Conversão de Temperatura</title>
</head>
<body>

<h3>Conversor de Temperatura</h3>

<form action="" method="POST">
<table>
 <tr>
     <td>Temperatura inicial em F</td>
     <td><input type="text" name="tempInicial" value=""></td>
 </tr>

 <tr>
     <td>Temperatura final em F</td>
     <td><input type="text" name="tempFinal" value=""></td>
 </tr>

 <tr>
     <td colspan="2" align="right">
         <input type="submit" value="Calcular" name="btnAcao"/>
     </td>
 </tr>
</table>
</form>

<?php
if ($_POST != NULL) {

    $inicial = $_POST["tempInicial"];
    $final   = $_POST["tempFinal"];

    if ($inicial == NULL || $final == NULL || !is_numeric($inicial) || !is_numeric($final)) {
        echo "<p style='color:red;'>Parâmetros inválidos. Tente novamente!</p>";
        exit();
    }
?>

<br>Resultado:<br>
<hr width="40%">

<table border="1" width="30%">
    <tr bgcolor="#cccccc" align="center">
        <td>Fahrenheit</td>
        <td>Celsius</td>
    </tr>

<?php
    for ($t = $inicial; $t <= $final; $t += 10) {
        echo "<tr align='center'>
                <td>$t</td>
                <td>" . number_format(($t - 32) * (5.0/9.0), 4) . "</td>
              </tr>";
    }
}
?>
</table>

</body>
</html>
