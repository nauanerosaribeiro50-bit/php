<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Enquete</title>
</head>
<body>

<h2>Qual sua linguagem favorita?</h2>

<form action="processa_voto.php" method="post">
    <input type="radio" name="opcao" value="php"> PHP<br>
    <input type="radio" name="opcao" value="python"> Python<br>
    <input type="radio" name="opcao" value="javascript"> JavaScript<br>
    <input type="radio" name="opcao" value="java"> Java<br><br>

    <button type="submit">Votar</button>
</form>

<a href="resultado.php">Ver resultado</a>

</body>
</html>
