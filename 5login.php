<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Página de Login</title>
</head>
<body>
  <h2>Página de Login</h2>

  <form method="POST">
    <table>
      <tr>
        <td>Login:</td>
        <td><input type="text" name="txtlogin" required></td>
      </tr>
      <tr>
        <td>Senha:</td>
        <td><input type="password" name="txtsenha" required></td>
      </tr>
      <tr>
        <td></td>
        <td><input type="submit" value="OK"></td>
      </tr>
    </table>
  </form>

  <?php
    // Só executa quando o formulário for enviado
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        // Evita o erro de "Undefined array key"
        $login = $_POST["txtlogin"] ?? '';
        $senha = $_POST["txtsenha"] ?? '';

        echo "<hr>";
        echo "Seu login: <b>$login</b><br>";
        echo "Sua senha: <b>$senha</b><br>";
    }
  ?>
</body>
</html>
