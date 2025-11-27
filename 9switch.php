<!DOCTYPE html>
<html>
<head><title>Switch Voto</title></head>
<body>

<form action="" method="post">
    Digite 1, 2 ou 3:<br>
    <input type="text" name="voto"><br><br>
    <input type="submit" value="Enviar">
</form>

<?php
if ($_POST) {
    $voto = (int) $_POST["voto"];

    switch ($voto) {
        case 1: print "Opção 1 = Lula"; break;
        case 2: print "Opção 2 = Ciro"; break;
        case 3: print "Opção 3 = Eneias"; break;
        default: print "Opção inválida!";
    }
}
?>

</body>
</html>
