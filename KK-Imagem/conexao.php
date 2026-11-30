
<?php

$host = "sql204.infinityfree.com";
$usuario = "if0_43517315";
$senha = "Godsite271126";
$banco = "if0_43517315_GodSite";
$porta = 3306;

$conexao = new mysqli(
    $host,
    $usuario,
    $senha,
    $banco,
    $porta
);

if ($conexao->connect_error) {
    die("Erro na conexão: " . $conexao->connect_error);
}

$conexao->set_charset("utf8mb4");

?>
