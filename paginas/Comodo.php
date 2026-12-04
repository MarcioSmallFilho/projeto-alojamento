<?php
    $semImagem     = '../imagens/imagens/sem-imagem.svg'; // usada quando falta a associação
    require_once "../PHP/auth.php";
    $pdo = ConnectDB();
    $codComodo = $_GET['comodo'];
    $comodo = SELECT($pdo, "select * from comodo where codComodo = $codComodo")[0];
    if (empty( $comodo )) {header('Location: ../404.html');}
?>
<!DOCTYPE html>
<html lang="pt-pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Quarto I do Oasis Dune: cama de casal, ar condicionado, acesso a closet e roupa de cama de elevada qualidade.">
    <meta property="og:title" content="Quarto I | Oasis Dune">
    <meta property="og:description" content="Quarto I do Oasis Dune: cama de casal, ar condicionado, acesso a closet e roupa de cama de elevada qualidade.">
    <meta property="og:type" content="website">
    <link rel="icon" href="<?= $semImagem ?>" data-secao="Logo" data-pos="0">
    <link rel="stylesheet" href="../css/styleconfig.css">
    <link rel="stylesheet" href="../css/styleComodo.css">
    <script src="../script/script.js" defer></script>
    <script src="../script/ampliarimgscript.js" defer></script>
    <script src="../script/imagens-dinamicas.js" defer></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <title><?= $comodo['nomeComodo'] ?> | Oasis Dune</title>
</head>
<body data-alojamento="<?= (int) $codAlojamento ?>" data-sem-imagem="<?= $semImagem ?>">
    <div class="fundo-fixo" data-secao="<?= $comodo['nomeComodo'] ?>" data-pos="0" data-fundo style="background-image: url('<?= $semImagem ?>');"></div>

    <div class="conteudo-site">
        <header>
            <div class="h-esq">
                <img src="../imagens/sem-imagem.svg" data-secao="Logo" data-pos="2" class='logotipo' height="100px" onclick="goto('index.php')" alt="Oasis Dune – página inicial">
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
                <h1><?php echo $comodo['nomeComodo'];?></h1>
            </div>
        </div>

        <div class="conteudoA">
            <h1>Sobre o Comodo</h1>
            <?php 
            echo '<p>'.$comodo['sobreComodo'].'</p>';
            ?>
        </div>

        <div class="areaA">
            <h1>Comodidades</h1>
            <div class="areaB">
                <div class="areaBPrincipal">
                    <div class="comodidades">
                        <?php
                        
                        $comodidades = SELECT($pdo, "SELECT * FROM comodidade INNER JOIN comodo on comodidade.codComodo = comodo.codComodo
                         WHERE comodidade.codComodo = $codComodo AND comodo.codAlojamento = $codAlojamento");
                        foreach($comodidades as $comodidade){
                            echo "<span class='comodidade'><i class='fa-solid fa-{$comodidade['iconeComodidade']}'></i>{$comodidade['nomeComodidade']}</span>";
                        }

                        ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="conteudoB">
            <h1>Galeria</h1>
            <div class="areaImg">
                <?php
                    $imagens = SELECT($pdo, 'SELECT ordem FROM imagemassociacao AS i INNER JOIN secao AS s ON s.idSecao = i.idSecao WHERE s.nomeSecao = :nomeSecao;', ['nomeSecao' => $comodo['nomeComodo']]);

                    for ( $x = 0; $x < count($imagens); $x++ ) {
                        echo "<img src=\"<?= $semImagem ?>\" data-secao=\"". $comodo['nomeComodo'] ."\" data-pos=\"$x\" alt=\"". $comodo['nomeComodo'] ."\" loading=\"lazy\">";
                    }
                ?>             
            </div>
        </div>

        <div class="modal-lightbox" id="modalLightbox">
            <span class="fechar-lightbox">&times;</span>
            <img id="imgLightbox" src="" alt="Imagem ampliada">
        </div>

        <div class="areaReservar">
            <h1>O que achou? Gostou? ...</h1>
            <input type="button" value="Reserve neste instante!" onclick="gotoAIRBNB()">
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