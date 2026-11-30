
<?php

session_start();

require_once "conexao.php";

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);
    $senha = $_POST["senha"];

    $sql = "SELECT id, nome, email, senha FROM usuarios WHERE email = ?";

    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $resultado = $stmt->get_result();

    if ($resultado->num_rows == 1) {

        $usuario = $resultado->fetch_assoc();

        if (password_verify($senha, $usuario["senha"])) {

            $_SESSION["id"] = $usuario["id"];
            $_SESSION["nome"] = $usuario["nome"];
            $_SESSION["email"] = $usuario["email"];

            header("Location: painel.php");
            exit();

        } else {
            $mensagem = "E-mail ou senha incorretos!";
        }

    } else {
        $mensagem = "E-mail ou senha incorretos!";
    }

    $stmt->close();
}
?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Godsite</title>

    <link rel="stylesheet" href="KK-CSS.css">

    <style>
        body {
            background: #080d18;
            color: white;
            font-family: Arial, sans-serif;
        }

        .login-container {
            width: 350px;
            max-width: calc(100% - 60px);
            margin: 100px auto;
            padding: 30px;
            background: #111c30;
            border-radius: 15px;
            box-shadow: 0 0 20px #143b68;
            text-align: center;
        }

        .login-container h1 {
            color: #e63946;
            margin-bottom: 25px;
        }

        .login-container input {
            width: 100%;
            box-sizing: border-box;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #345477;
            border-radius: 6px;
            background: #080d18;
            color: white;
        }

        .login-container button {
            width: 100%;
            padding: 12px;
            margin-top: 15px;
            background: #b32632;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
        }

        .login-container button:hover {
            background: #e63946;
        }

        .login-container a {
            color: #4da3ff;
            text-decoration: none;
        }

        .mensagem {
            color: #ff7777;
        }
    </style>
</head>

<body>

    <div class="login-container">

        <h1>LOGIN GODSITE</h1>

        <p class="mensagem">
            <?php echo htmlspecialchars($mensagem); ?>
        </p>

        <form method="POST">

            <input
                type="email"
                name="email"
                placeholder="Seu e-mail"
                required
            >

            <input
                type="password"
                name="senha"
                placeholder="Sua senha"
                required
            >

            <button type="submit">ENTRAR</button>

        </form>

        <p>Não possui uma conta?</p>

        <a href="cadastro.php">Criar cadastro</a>

        <br><br>

        <a href="index.php">Voltar ao Godsite</a>

    </div>

</body>
</html>

