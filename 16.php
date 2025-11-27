<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Switch de Voto</title></head>
<body>

<h2>Sistema de Votação</h2>

<form method="POST">
    Digite 1, 2 ou 3: <br>
    <input type="number" name="voto">
    <button type="submit">Confirmar</button>
</form>

<?php
if(isset($_POST["voto"])) {

    $voto = (int) $_POST["voto"];

    switch ($voto) {
        case 1: print "Opção 1 = Lula"; break;
        case 2: print "Opção 2 = Ciro"; break;
        case 3: print "Opção 3 = Enéas"; break;
        default: print "Opção inválida!";
    }
}
?>

</body>
</html>
