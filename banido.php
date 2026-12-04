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
    <title>Conta suspensa | Oasis Dune</title>
    <link rel="icon" href="<?= $semImagem ?>" data-secao="Logo" data-pos="0">
    <link rel="stylesheet" href="css/erro.css">
    <script src="script/imagens-dinamicas.js" defer></script>
</head>
<body data-alojamento="<?= (int) $codAlojamento ?>" data-sem-imagem="<?= $semImagem ?>" data-endpoint="PHP/imagens-secao.php" data-base="" class="erro ban">
    <div class="fundo-fixo" data-secao="ban" data-pos="0" data-fundo style="background-image: url('<?= $semImagem ?>');"></div>

    <header class="erro-header">
        <div class="marca">
            <img src="<?= $semImagem ?>" data-secao="Logo" data-pos="2" alt="">
            <span>Oasis Dune</span>
        </div>
    </header>

    <main class="erro-centro">
        <section class="cartao-ban" role="alert">
            <div class="selo" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="4" y="11" width="16" height="10" rx="2"/>
                    <path d="M8 11V7a4 4 0 0 1 8 0v4"/>
                    <circle cx="12" cy="16" r="1.2" fill="currentColor"/>
                </svg>
            </div>

            <p class="etiqueta">Oasis Dune</p>
            <h1>Acesso suspenso</h1>
            <p class="texto">
                A sua conta foi suspensa por não cumprir as regras de utilização do site.
            </p>

            <div class="aviso">
                <strong>Enquanto a suspensão estiver ativa:</strong>
                <ul>
                    <li>não pode fazer pedidos de reserva;</li>
                    <li>não pode enviar mensagens ao alojamento.</li>
                </ul>
            </div>

            <p class="contacto-ban">
                Acha que foi um engano? Fale connosco em
                <a href="mailto:info.oasisdune@gmail.com">info.oasisdune@gmail.com</a>
                ou pelo <a href="tel:+351935334117">+351 935 334 117</a>.
            </p>

            <div class="acoes">
                <a class="btn" href="PHP/logout.php">Terminar sessão</a>
                <a class="btn contorno" href="mailto:info.oasisdune@gmail.com?subject=Conta%20suspensa">Contactar o alojamento</a>
            </div>
        </section>
    </main>
</body>
</html>
