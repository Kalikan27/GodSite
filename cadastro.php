
<?php

require_once "conexao.php";

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = trim($_POST["nome"]);
    $email = trim($_POST["email"]);
    $senha = $_POST["senha"];

    if (empty($nome) || empty($email) || empty($senha)) {
        $mensagem = "Preencha todos os campos!";
    } else {

        $senha_protegida = password_hash($senha, PASSWORD_DEFAULT);

        $sql = "INSERT INTO usuarios (nome, email, senha)
                VALUES (?, ?, ?)";

        $stmt = $conexao->prepare($sql);
        $stmt->bind_param("sss", $nome, $email, $senha_protegida);

        if ($stmt->execute()) {
            $mensagem = "Cadastro realizado com sucesso!";
        } else {
            $mensagem = "Erro: esse e-mail pode já estar cadastrado.";
        }

        $stmt->close();
    }
}
?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - Godsite</title>

    <link rel="stylesheet" href="KK-CSS.css">

    <style>
        body {
            background: #080d18;
            color: white;
            font-family: Arial, sans-serif;
        }

        .cadastro-container {
            width: 350px;
            max-width: calc(100% - 60px);
            margin: 80px auto;
            padding: 30px;
            background: #111c30;
            border-radius: 15px;
            box-shadow: 0 0 20px #143b68;
            text-align: center;
        }

        .cadastro-container h1 {
            color: #e63946;
            margin-bottom: 25px;
        }

        .cadastro-container input {
            width: 100%;
            box-sizing: border-box;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #345477;
            border-radius: 6px;
            background: #080d18;
            color: white;
        }

        .cadastro-container button {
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

        .cadastro-container button:hover {
            background: #e63946;
        }

        .cadastro-container a {
            color: #4da3ff;
            text-decoration: none;
        }

        .mensagem {
            color: #ff7777;
        }
    </style>
</head>

<body>

    <div class="cadastro-container">

        <h1>CRIAR CONTA</h1>

        <p class="mensagem">
            <?php echo htmlspecialchars($mensagem); ?>
        </p>

        <form method="POST">

            <input
                type="text"
                name="nome"
                placeholder="Seu nome"
                required
            >

            <input
                type="email"
                name="email"
                placeholder="Seu e-mail"
                required
            >

            <input
                type="password"
                name="senha"
                placeholder="Crie uma senha"
                required
            >

            <button type="submit">CADASTRAR</button>

        </form>

        <p>Já possui uma conta?</p>

        <a href="login.php">Fazer login</a>

        <br><br>

        <a href="index.php">Voltar ao Godsite</a>

    </div>

</body>
</html>

