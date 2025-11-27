<?php
$arquivo = "votos.txt";

$opcao = $_POST["opcao"] ?? "";

if ($opcao == "") {
    die("Selecione uma opção!");
}

$votos = file_exists($arquivo) ? explode(",", file_get_contents($arquivo)) : [0,0,0,0];

switch ($opcao) {
    case "php": $votos[0]++; break;
    case "python": $votos[1]++; break;
    case "javascript": $votos[2]++; break;
    case "java": $votos[3]++; break;
}

file_put_contents($arquivo, implode(",", $votos));

header("Location: resultado.php");
exit;
