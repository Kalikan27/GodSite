<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="referrer" content="strict-origin-when-cross-origin">

    <title>GOD-zilla | GodSite</title>

    <link rel="stylesheet" href="KK-CSS.css">
</head>

<body>

    <!-- Cabeçalho e menu -->
    <header class="cabecalho">
        <a href="#inicio" class="logo">GODSITE</a>
  
<nav>
    <a href="#inicio">Início</a>
    <a href="#filme">O filme</a>
    <a href="#trailer">Trailer</a>
    <a href="#cinema">Onde assistir</a>

    <?php if (isset($_SESSION["id"])): ?>

        <a href="painel.php">Minha conta</a>
        <a href="logout.php">Sair da conta</a>

    <?php else: ?>

        <a href="login.php">Login</a>
        <a href="cadastro.php">Cadastro</a>

    <?php endif; ?>
</nav>

    </header>

    <main>

        <!-- Apresentação principal -->
        <section id="inicio" class="destaque">

            <div class="conteudo-destaque">

                <p class="etiqueta">
                    UMA NOVA AMEAÇA SURGIU
                </p>

                <h1>GOD-<span>zilla</span></h1>

                <p class="frase">
                    Dois gigantes. Uma batalha épica.
                </p>

                <p class="data">
                    ESTREIA EM 04 DE MAIO DE 2027
                </p>

                <a href="#trailer" class="botao">
                    Assistir ao trailer
                </a>

            </div>

        </section>

        <!-- Informações e pôster -->
        <section id="filme" class="secao">

            <h2>Conheça o filme</h2>

            <div class="sobre-filme">

                <img
                    src="KK-Imagem/god%20e%20king%20azul%20e%20vermelho.jpg"
                    alt="Pôster promocional de Godzilla contra Donkey Kong"
                    class="poster"
                >

                <div class="descricao">

                    <h3>O confronto definitivo</h3>

                    <p>
                        Um Godzilla de metal surge para enfrentar
                        seu arqui-inimigo Donkey Kong em uma batalha
                        colossal que ameaça mudar o destino do mundo.
                    </p>

                    <p>
                        Prepare-se para uma aventura repleta de ação,
                        destruição e surpresas.
                    </p>

                    <p class="data-filme">
                        LANÇAMENTO: 04/05/2027
                    </p>

                </div>

            </div>

        </section>

        <!-- Trailer -->
        <section id="trailer" class="secao secao-trailer">

            <h2>Trailer oficial</h2>

            <p>
                Confira uma prévia da batalha entre os dois gigantes.
            </p>

            <div class="video">

                <iframe width="560" height="315" src="https://www.youtube.com/embed/nFhZVu2z3p4?si=4iztjSsr0T8xSXe1" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>

            </div>

            <p>
                Se o vídeo não carregar nesta página, você pode
                assisti-lo diretamente no YouTube.
            </p>

            <a
                href="https://www.youtube.com/watch?v=nFhZVu2z3p4"
                target="_blank"
                rel="noopener noreferrer"
                class="botao">
                Assistir no YouTube
            </a>

        </section>

        <!-- Cinema -->
        <section id="cinema" class="secao cinema">

            <h2>Prepare-se para a estreia</h2>

            <p>
                A batalha está chegando. Prepare-se para assistir
                a GOD-zilla nos cinemas a partir de 4 de maio de 2027.
            </p>

            <a
                href="https://www.cinemark.com.br/"
                target="_blank"
                rel="noopener noreferrer"
                class="botao">
                Acessar Cinemark
            </a>

            <p class="observacao">
                Consulte o cinema para verificar a disponibilidade
                de sessões do filme.
            </p>

        </section>

    </main>

    <!-- Créditos -->
    <footer>

        <h2>GOD-zilla</h2>

        <p>Produção: Gold-Silver</p>
        <p>Diretor: Gódi Silva</p>
        <p>Distribuidora: Cod-Filma</p>

        <p class="rodape-final">
            Projeto acadêmico — GodSite
        </p>

    </footer>

    <script src="KK-JS.js"></script>

</body>
</html>
