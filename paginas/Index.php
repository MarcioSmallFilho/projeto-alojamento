<?php
    $semImagem     = '../imagens/imagens/sem-imagem.svg'; // usada quando falta a associação
    require_once "../PHP/auth.php";
    $pdo = ConnectDB();
?>
<!DOCTYPE html>
<html lang="pt-pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Moradia para seis pessoas na Praia do Cabedelo, em Viana do Castelo, com acesso direto às dunas, vista mar, jacuzzi e jardim. Reserve a sua estadia.">
    <meta property="og:title" content="Oasis Dune | Alojamento na Praia do Cabedelo, Viana do Castelo">
    <meta property="og:description" content="Moradia para seis pessoas na Praia do Cabedelo, em Viana do Castelo, com acesso direto às dunas, vista mar, jacuzzi e jardim. Reserve a sua estadia.">
    <meta property="og:type" content="website">
    <link rel="icon" href="<?= $semImagem ?>" data-secao="Logo" data-pos="0">
    <link rel="stylesheet" href="../css/styleconfig.css">
    <link rel="stylesheet" href="../css/style.css">
    <script src="../script/script.js" defer></script>
    <script src="../script/ampliarimgscript.js" defer></script>
    <script src="../script/imagens-dinamicas.js" defer></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <title><?php echo SELECT($pdo, 'SELECT nomeAlojamento from Alojamento where codAlojamento = :cod', [':cod' => $codAlojamento])[0]['nomeAlojamento'] ?></title>
</head>
<body data-alojamento="<?= (int) $codAlojamento ?>" data-sem-imagem="<?= $semImagem ?>">
    <div class="fundo-fixo" data-secao="Index - Fundo" data-pos="0" data-fundo style="background-image: url('<?= $semImagem ?>');"></div>
    <div class="conteudo-site">
        <header>
            <div class="h-esq">
                
                <img src="<?= $semImagem ?>" data-secao="Logo" data-pos="2" class='logotipo' height="100px" onclick="goto('index.php')" alt="Oasis Dune – página inicial">
            </div>
            <div class="h-dir">
                <nav class="nav-menu" id="nav-menu">
                    <a href="oalojamento.php">O Alojamento</a> 
                    <a href="experiencias.php">Experiências</a> 
                    <a href="contactos.php">Contactos</a>
                    <a href="calendario.php">Reservar</a>
                    <?php
                        admPage($pdo);
                        paginaLogin($pdo);
                    ?>
                </nav>
                 <a href="https://www.airbnb.pt/rooms/1193985038143849991?source_impression_id=p3_1792669220_P3AOW4b4XqChBI5x" class="airbnb_btn">Airbnb</a>
                <button class="menu-mobile-btn" id="btn-menu" aria-label="Abrir Menu">
                </button>
            </div>
        </header>

        <div class="titulo">
            <div class="conteudo-titulo">
                <h1><?php echo SELECT($pdo, 'SELECT nomeAlojamento from Alojamento where codAlojamento = :cod', [':cod' => $codAlojamento])[0]['nomeAlojamento'] ?></h1>
                <input type="button" value="Reservar" class="but-reservar" onclick="goto('calendario.php')">
            </div>
        </div>

        <div class="conteudoA">
            <h1>O Alojamento</h1>
            <p>Descontraia e aproveite o melhor de Cabedelo.</p>
            <div class="conteiner-imgs">
                <img src="<?= $semImagem ?>" data-secao="Index" data-pos="0" alt="Alojamento Oasis Dune, Praia do Cabedelo" loading="lazy">
                <img src="<?= $semImagem ?>" data-secao="Index" data-pos="1" alt="Alojamento Oasis Dune, Praia do Cabedelo" loading="lazy">
                <img src="<?= $semImagem ?>" data-secao="Index" data-pos="2" alt="Alojamento Oasis Dune, Praia do Cabedelo" loading="lazy">
            </div>

            <div class="modal-lightbox" id="modalLightbox">
                <span class="fechar-lightbox">&times;</span>
                <img id="imgLightbox" src="" alt="Imagem ampliada">
            </div>

            <div class="conteiner-video">
                <div class="texto">
                <h2>O seu refúgio de paz e descanso</h2>
                <p>Espaços desenhados ao pormenor para garantir o descanso máximo. Com luz natural, ambiente acolhedor e todas as comodidades essenciais, os nossos quartos são o seu refúgio privado no Oasís Dune.</p>
                </div>
                <img src="<?= $semImagem ?>" data-secao="Index" data-pos="3" alt="Alojamento Oasis Dune, Praia do Cabedelo" loading="lazy">
            </div>
        </div>
        <div class="conteudoB">
            <h1>Quartos</h1>
            <p>Simplicidade e conforto para uma noite sem preocupações.</p>
            <div class="cards">
                <?php 
                    $comodidades = SELECT($pdo, 'SELECT nomeComodo,codComodo FROM comodo WHERE codAlojamento = :codAloj', [':codAloj' => $codAlojamento]);

                    foreach ($comodidades as $comodidade) {
                        echo '<div class="card1" data-secao="'.$comodidade['nomeComodo'].'" data-pos="0" data-fundo style="background-image: url(\''.$semImagem.'\');"><div>'.$comodidade['nomeComodo'].'<button class="btn-card" onclick="goto(\'Comodo.php?comodo='.$comodidade['codComodo'].'\')">Saber Mais</button></div></div>'; 
                    }
                ?>
            </div>
        </div>
        <div class="conteudoC">
            <div>
                <div>
                    <h1>Atendimento exclusivo</h1>
                    <p>O seu bem-estar vem em primeiro lugar. Oferecemos um serviço genuíno, atento e discreto, para que a sua única preocupação seja relaxar.</p>
                </div>
                <div>
                    <img src="<?= $semImagem ?>" data-secao="Index" data-pos="4" alt="Alojamento Oasis Dune, Praia do Cabedelo" loading="lazy">
                </div>
            </div>
            <div>
                <div>
                    <img src="<?= $semImagem ?>" data-secao="Index" data-pos="5" alt="Praia do Cabedelo, Viana do Castelo" loading="lazy">
                </div>
                <div>
                    <h1>Centralidade</h1>
                    <p>A poucos minutos das atrações, praias, restaurantes e acessos da região. A base perfeita para explorar tudo com facilidade e regressar à tranquilidade.</p>
                </div>
            </div>
        </div>
        <div class="avaliacao">
            <?php
                $avaliacoesBoas = SELECT($pdo, "SELECT * FROM avaliacao inner join reserva on avaliacao.codReserva = reserva.codReserva where reserva.codAlojamento = $codAlojamento AND conteudo != '' order by nota DESC LIMIT 20");
                if(!empty($avaliacoesBoas)){
                    $escolhido = $avaliacoesBoas[array_rand($avaliacoesBoas)];
                    echo "<h2>'{$escolhido['conteudo']}'</h2>";

                    echo '<div class="estrelas" role="img">';

                    $nome = SELECT($pdo, "select nomeUtilizador from utilizador where codUtilizador = {$escolhido['codUtilizador']}")[0]['nomeUtilizador'];
                    echo mostrarAvaliacaoEstrelas($escolhido['nota']);
                    echo '</div>';
                
                //Substituir pela foto de perfil
                echo "<i class='fa-solid fa-circle-user' style='font-size: 50px;'></i>";
                echo '<h3>' .  $nome . '</h3>';
                }else{
                    echo '<style>.avaliacao{display:none;}</style>';
                }
            ?>
        </div>
        <footer>
            <?php
            $infoFooter = SELECT($pdo, "SELECT tel, nRegisto, morada, email, sobreFooter FROM Alojamento WHERE codAlojamento = $codAlojamento")[0];
            echo"
            <div>
                <img src= '$semImagem' data-secao='Logo' data-pos='2' class='logotipo' height='100px' onclick='goto('index.php')'>
                <p>{$infoFooter['tel']}</p> 
                <p>{$infoFooter['email']}</p> 
                <p>{$infoFooter['morada']}</p> 
                <p>Registro nº {$infoFooter['nRegisto']}</p>
            </div>
            <div>
                <b>Sobre o alojamento</b>
                <p>{$infoFooter['sobreFooter']}</p>
            </div>
            <div>
                <h2>Alojamento</h2>
                <a href='oalojamento.php'>O Alojamento</a> 
                <a href='experiencias.php'>Experiências</a> 
                <a href='contactos.php'>Contactos</a>
                <a href='calendario.php'>Reservar</a>
                <a href='https://www.livroreclamacoes.pt/' target='_blank' rel='noopener'>Livro de Reclamações</a><br>
                <a href='https://www.airbnb.pt/rooms/1193985038143849991?source_impression_id=p3_1792669220_P3AOW4b4XqChBI5x' class='airbnb_btn'>Mais no Airbnb</a>
            </div>";
            ?>
        </footer>
    </div>
</body>
</html>