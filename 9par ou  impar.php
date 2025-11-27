<!DOCTYPE html>
<html>
<head><title>Par ou Ímpar</title></head>
<body>

<form action="" method="post">
    Digite um número:<br>
    <input type="text" name="txtNumero"><br><br>
    <input type="submit" value="Verificar">
</form>

<?php
if ($_POST) {
    $numero = (int) $_POST["txtNumero"];

    if (($numero % 2) == 0) {
        print "O número inteiro $numero é par";
    } else {
        print "O número inteiro $numero é impar";
    }
}
?>

</body>
</html>
