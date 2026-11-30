
<?php

session_start();

if (!isset($_SESSION["id"])) {
    header("Location: login.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Painel - Godsite</title>
</head>
<body>

    <h1>Bem-vindo ao Godsite!</h1>

    <h2>
        Olá, <?php echo htmlspecialchars($_SESSION["nome"]); ?>!
    </h2>

    <p>Você entrou na sua conta com sucesso.</p>

    <a href="index.php">Voltar ao site</a>

    <br><br>

    <a href="logout.php">Sair da conta</a>

</body>
</html>
