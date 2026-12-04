<?php
    $semImagem     = 'imagens/imagens/sem-imagem.svg'; // usada quando falta a associação
    require_once "PHP/auth.php";
    $pdo = ConnectDB();
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <!--
        Pasta do projeto vista pelo browser. Serve para que as imagens e o CSS
        carreguem mesmo quando o servidor mostra esta página num endereço
        "fundo" (ex.: /sites/projeto-alojamento/a/b/c). Ajustar se mudar de pasta.
    -->
    <base href="/sites/projeto-alojamento/">
    <title>Página não encontrada | Oasis Dune</title>
    <link rel="icon" href="<?= $semImagem ?>" data-secao="Logo" data-pos="0">
    <link rel="stylesheet" href="css/erro.css">
    <script src="script/imagens-dinamicas.js" defer></script>
</head>
<body data-alojamento="<?= (int) $codAlojamento ?>" data-sem-imagem="<?= $semImagem ?>" data-endpoint="PHP/imagens-secao.php" data-base="" class="erro">
    <div class="fundo-fixo" data-secao="404" data-pos="0" data-fundo style="background-image: url('<?= $semImagem ?>');"></div>

    <header class="erro-header">
        <a class="marca" href="paginas/index.php" aria-label="Oasis Dune – página inicial">
            <img src="<?= $semImagem ?>" data-secao="Logo" data-pos="2" alt="">
            <span>Oasis Dune</span>
        </a>
        <nav>
            <a class="opcional" href="paginas/oalojamento.php">O Alojamento</a>
            <a class="opcional" href="paginas/experiencias.php">Experiências</a>
            <a href="paginas/contactos.php">Contactos</a>
            <a href="paginas/calendario.php">Reservar</a>
            <?php
                admPage($pdo, true);
                paginaLogin($pdo, true);
            ?>
        </nav>
    </header>

    <main class="erro-centro">
        <section class="erro-painel">
            <p class="etiqueta">Erro 404</p>

            <p class="codigo" role="img" aria-label="404">
                <span aria-hidden="true">4</span>
                <svg aria-hidden="true" viewBox="0 0 100 120" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <linearGradient id="anel" x1="0" y1="0" x2="1" y2="1">
                            <stop offset="0" stop-color="#dc8030"/>
                            <stop offset="1" stop-color="#9F1209"/>
                        </linearGradient>
                        <linearGradient id="solg" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0" stop-color="#f6c36b"/>
                            <stop offset="1" stop-color="#dc8030"/>
                        </linearGradient>
                        <clipPath id="dentro"><ellipse cx="50" cy="60" rx="40" ry="52"/></clipPath>
                    </defs>
                    <g clip-path="url(#dentro)">
                        <rect x="0" y="0" width="100" height="120" fill="#201009" fill-opacity=".55"/>
                        <circle class="sol" cx="50" cy="66" r="26" fill="url(#solg)"/>
                        <path d="M0 86 C 24 78, 40 80, 58 86 S 88 90, 100 84 V120 H0Z" fill="#f5deb3"/>
                        <path d="M0 99 C 28 93, 54 98, 100 96 V120 H0Z" fill="#B73312"/>
                    </g>
                    <ellipse cx="50" cy="60" rx="40" ry="52" fill="none" stroke="url(#anel)" stroke-width="12"/>
                </svg>
                <span aria-hidden="true">4</span>
            </p>

            <h1>Perdeu-se nas dunas</h1>
            <p class="texto">
                A página que procura não existe ou mudou de sítio. Volte ao início
                e continue a descobrir o Oasis Dune.
            </p>

            <div class="acoes">
                <a class="btn" href="paginas/index.php">Voltar ao início</a>
                <a class="btn contorno" href="paginas/calendario.php">Reservar estadia</a>
            </div>
        </section>
    </main>

    <footer class="erro-rodape">
        <a href="mailto:info.oasisdune@gmail.com">info.oasisdune@gmail.com</a>
        <a href="tel:+351935334117">+351 935 334 117</a>
        <span>Praia do Cabedelo, Viana do Castelo</span>
    </footer>
</body>
</html>
