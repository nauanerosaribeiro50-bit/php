<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Conta Bancária</title>
</head>
<body>

<h2>Operações Bancárias</h2>

<?php
class ContaBancaria {
    var $nome;
    var $agencia;
    var $conta;
    var $saldo;

    function __construct($n, $ag, $c, $s=0) {
        $this->nome = $n;
        $this->agencia = $ag;
        $this->conta = $c;
        $this->saldo = $s;
    }

    function depositar($valor) {
        $this->saldo += $valor;
    }

    function sacar($valor) {
        if ($valor > $this->saldo) {
            echo "Saldo insuficiente!<br>";
            return;
        }
        $this->saldo -= $valor;
    }

    function imprimirSaldo() {
        echo "<h3>Saldo atual: R$ " . number_format($this->saldo, 2, ",", ".") . "</h3>";
    }
}

$conta = new ContaBancaria("João Silva", "001", "12345-6", 100);

$conta->depositar(50);
$conta->sacar(110);

echo "<p>Cliente: {$conta->nome}</p>";
echo "<p>Agência: {$conta->agencia}</p>";
echo "<p>Conta: {$conta->conta}</p>";

$conta->imprimirSaldo();
?>

</body>
</html>
