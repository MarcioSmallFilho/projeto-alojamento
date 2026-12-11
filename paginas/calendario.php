<?php
    require_once '../PHP/notificacoes.php';
    require_once '../PHP/auth.php'; 
    $semImagem     = '../imagens/imagens/sem-imagem.svg'; // usada quando falta a associação
    $pdo = ConnectDB();
    exigirLogin($pdo, 'calendario.php');

    $valor = SELECT(
    $pdo,
    'SELECT precoNoite, limitePessoas
     FROM Alojamento
     WHERE codAlojamento = :cod',
    [':cod' => $codAlojamento]
);

$valor = $valor[0];
?>
<!DOCTYPE html>
<html lang="pt-pt" style="scroll-behavior: none;">
<head> 
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Consulte a disponibilidade do Oasis Dune e reserve a sua estadia na Praia do Cabedelo através do Airbnb.">
    <meta property="og:title" content="Reservar | Oasis Dune">
    <meta property="og:description" content="Consulte a disponibilidade do Oasis Dune e reserve a sua estadia na Praia do Cabedelo através do Airbnb.">
    <meta property="og:type" content="website">
    <link rel="icon" href="<?= $semImagem ?>" data-secao="Logo" data-pos="0">
    <link rel="stylesheet" href="../css/styleconfig.css">
    <link rel="stylesheet" href="../css/styleCal.css">
    <script src="../script/script.js" defer></script>
    <script src="../script/ampliarimgscript.js" defer></script>
    <script src="../script/calendario.js" defer></script>
    <script src="../script/imagens-dinamicas.js" defer></script>

    <!-- FullCalendar Core & Plugins via CDN -->
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>
    <title>Reservar | Oasis Dune</title>
</head> 
    <body data-alojamento="<?= (int) $codAlojamento ?>" data-sem-imagem="<?= $semImagem ?>">
        <div class="fundo-fixo" data-secao="reservar - fundo" data-pos="0" data-fundo style="background-image: url('<?= $semImagem ?>');"></div>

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
                    <h1>Calendário</h1>
                </div> 
            </div>
            
            <div class="conteudoB">
                <h1>Calendário de Disponibilidade</h1>
                <div class="areaCalendarioReserva">
                    <section class="seccao-calendario">                    
                        <div id="meu-calendario-pc"></div>
                    </section>

                    <section class="seccao-calendario">                    
                        <div id="meu-calendario-tll"></div>
                    </section> 

                   <form id="bookingForm" method="post" data-preco-noite="<?= htmlspecialchars((string)$valor['precoNoite'], ENT_QUOTES, 'UTF-8') ?>" data-admin="<?= is_admin($pdo) ? '1' : '0' ?>" data-limite="<?= (int) $valor['limitePessoas'] ?>">
                        <h1>Reserva</h1>
                        <input type="date" name="checkin" style="display: none;">
                        <input type="date" name="checkout" style="display: none;">
                        <input type="hidden" name="confirmarReserva" id="confirmarReserva" value="0">
                        <input type="hidden" name="formulario" value="reservar">
                        
                        <div>
                            <div>
                                <h3>Adultos:</h3>
                                <h3>Crianças:</h3>
                                <h3>Bebés:</h3>
                            </div>
                            <div style="gap: 4px;">
                                <input type="number" name="numberOfAdults" value="1" min="1" required>
                                <input type="number" name="numberOfChildren" value="0" min="0" required>
                                <input type="number" name="numberOfInfants" value="0" min="0" required>
                            </div>
                        </div>
                        <?php mostrarResumo(); // modal escondido; o JavaScript e que o abre ?>
                        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
                        <div class="cf-turnstile" data-sitekey="<?php echo CAPTCHA_PUBLIC; ?>" data-appearance="interaction-only"></div>
                        <?php 
                            if (is_admin($pdo)) {
                                echo '<button type="submit" class="block" style="margin-bottom: 10px; background-color: gray;">
                                        Bloquear Datas
                                    </button>';
                            } else {
                                echo '<button type="submit" class="btn-gradient">
                                        Fazer pedido de reserva
                                    </button>';
                            }

                            if ($_SERVER['REQUEST_METHOD'] === 'POST' 
                                && isset($_POST['formulario']) 
                                && $_POST['formulario'] === 'reservar') {

                                $erro = '';
                                $checkinStr = $_POST['checkin'] ?? '';
                                $checkoutStr = $_POST['checkout'] ?? '';
                                $adultos = filter_var(
                                    $_POST['numberOfAdults'] ?? null,
                                    FILTER_VALIDATE_INT
                                );
                                $criancas = filter_var(
                                    $_POST['numberOfChildren'] ?? null,
                                    FILTER_VALIDATE_INT
                                );
                                $bebes = filter_var(
                                    $_POST['numberOfInfants'] ?? null,
                                    FILTER_VALIDATE_INT
                                );
                                $admin = is_admin($pdo);
                                
                                // Validar campos
                                if (empty($checkinStr) || empty($checkoutStr) || $adultos === false || $adultos === null || $criancas === false || $criancas === null || $bebes === false || $bebes === null) {
                                    $erro = 'Preenche corretamente todos os dados da reserva.';
                                } else {
                                    // Validar datas
                                    $checkin = DateTime::createFromFormat('!Y-m-d', $checkinStr);
                                    $checkout = DateTime::createFromFormat('!Y-m-d', $checkoutStr);

                                    if (!$checkin ||!$checkout || $checkin->format('Y-m-d') !== $checkinStr ||$checkout->format('Y-m-d') !== $checkoutStr
                                    ) {
                                        $erro = 'As datas introduzidas são inválidas.';
                                    } elseif ($checkin >= $checkout) {
                                        $erro = 'A data de check-in tem de ser anterior à data de check-out.';
                                    } elseif ($adultos < 1 || $criancas < 0 || $bebes < 0) {
                                        $erro = 'O número de hóspedes introduzido é inválido.';
                                    } elseif (($adultos + $criancas + $bebes) > $valor['limitePessoas']) {
                                        $erro = 'Limite de pessoas ultrapassado. (' .
                                                $valor['limitePessoas'] . ')';
                                    } elseif (!validarCaptcha($_POST['cf-turnstile-response'] ?? null)) {
                                        $erro = 'Verificação CAPTCHA falhada. Tente novamente.';
                                    }
                                }
                                // Se existir algum erro
                                if (!empty($erro)) {
                                    notificacao($erro);
                                } else {
                                    if (($_POST['confirmarReserva'] ?? '0') !== '1') {
                                        // Dados validos, mas o resumo ainda nao foi confirmado: nao grava nada
                                        notificacao('Confirma o resumo da reserva antes de enviar o pedido.', 'aviso');
                                    } else {
                                        // Executar código após clicar em confirmar

                                        $agora = new DateTime();
                                        $dataHora = $agora->format('Y-m-d H:i:s');
                                        if ($admin) {
                                            // Bloquear datas
                                            $insert = INSERT(
                                                $pdo,
                                                'INSERT INTO reserva(
                                                    checkIn,
                                                    checkOut,
                                                    codAlojamento,
                                                    dataReserva,
                                                    codUtilizador,
                                                    estadoReserva
                                                )
                                                VALUES(
                                                    :ckIn,
                                                    :ckOut,
                                                    :codAloj,
                                                    :hoje,
                                                    :codUtil,
                                                    "Bloqueado"
                                                )',
                                                [
                                                    ':ckIn' => $checkinStr,
                                                    ':ckOut' => $checkoutStr,
                                                    ':codAloj' => $codAlojamento,
                                                    ':hoje' => $dataHora,
                                                    ':codUtil' => $_SESSION['codUtilizador']
                                                ]
                                            );
                                            if ($insert) {
                                                notificacao('Datas bloqueadas com sucesso.','sucesso');
                                            }
                                        } else {
                                            // Calcular preço no servidor
                                            $numeroDias = $checkin->diff($checkout)->days;
                                            $preco = $numeroDias * $valor['precoNoite'];
                                            // Criar pedido de reserva
                                            $insert = INSERT(
                                                $pdo,
                                                'INSERT INTO reserva(
                                                    checkIn,
                                                    checkOut,
                                                    codAlojamento,
                                                    codUtilizador,
                                                    dataReserva,
                                                    numeroAdultos,
                                                    numeroBebes,
                                                    numeroCriancas,
                                                    precoTotal
                                                )
                                                VALUES(
                                                    :ckIn,
                                                    :ckOut,
                                                    :codAloj,
                                                    :codUtil,
                                                    :hoje,
                                                    :nAdultos,
                                                    :nBebes,
                                                    :nCriancas,
                                                    :preco
                                                )',
                                                [
                                                    ':ckIn' => $checkinStr,
                                                    ':ckOut' => $checkoutStr,
                                                    ':codAloj' => $codAlojamento,
                                                    ':codUtil' => $_SESSION['codUtilizador'],
                                                    ':hoje' => $dataHora,
                                                    ':nAdultos' => $adultos,
                                                    ':nBebes' => $bebes,
                                                    ':nCriancas' => $criancas,
                                                    ':preco' => $preco
                                                ]
                                            );
                                            if ($insert) {
                                                notificacao('Pedido enviado com sucesso.','sucesso'
                                                );
                                            }
                                        }
                                    }
                                }
                            }
                        ?>                  
                </form>
                </div>
            </div>
            
            <div class="conteudoA">
                <h1>Avaliações</h1>
                <div class="avaliacao" id="avaliacao" style="scroll-margin-top: 200px;">
                    <form class="avaliacao" method="POST">
                        <h1>Enviar avaliação</h1>
                        
                        <input type="hidden" name="formulario" value="avaliacao">
                        <div class="stars">
                            <input type="radio" name="nota" id="s10" value="5"><label for="s10" class="inteira" title="5"></label>
                            <input type="radio" name="nota" id="s9" value="4.5"><label for="s9" class="meia" title="4.5"></label>
                            <input type="radio" name="nota" id="s8" value="4"><label for="s8" class="inteira" title="4"></label>
                            <input type="radio" name="nota" id="s7" value="3.5"><label for="s7" class="meia" title="3.5"></label>
                            <input type="radio" name="nota" id="s6" value="3"><label for="s6" class="inteira" title="3"></label>
                            <input type="radio" name="nota" id="s5" value="2.5"><label for="s5" class="meia" title="2.5"></label>
                            <input type="radio" name="nota" id="s4" value="2"><label for="s4" class="inteira" title="2"></label>
                            <input type="radio" name="nota" id="s3" value="1.5"><label for="s3" class="meia" title="1.5"></label>
                            <input type="radio" name="nota" id="s2" value="1"><label for="s2" class="inteira" title="1"></label>
                            <input type="radio" name="nota" id="s1" value="0.5"><label for="s1" class="meia" title="0.5"></label>
                        </div>
                        <p>
                            <label for="texto">Comentário</label><br>
                            <textarea id="texto" name="texto" rows="6" cols="40"></textarea>
                        </p>

                        <button type="submit">Enviar</button>
                        <p id="msg"></p>
                    </form>
                    <div class="reservasPassadas">
                        <?php
                            $codR = $_GET['codR'] ?? null;

                            $reservas = SELECT($pdo, "
                                SELECT reserva.codReserva, reserva.checkIn, reserva.checkOut
                                FROM reserva
                                LEFT JOIN avaliacao 
                                    ON avaliacao.codReserva = reserva.codReserva
                                WHERE reserva.codUtilizador = {$_SESSION['codUtilizador']}
                                AND avaliacao.codReserva IS NULL AND reserva.estadoReserva = 'Aceite' AND reserva.checkIn < NOW()
                            ");

                            //verificar se o cod de reserva selecionado existe, se não, não permite a avaliação
                            $existe = False;
                            foreach ($reservas as $r) {
                                $cod = $r['codReserva'];

                                if (isset($codR) && ($codR == $cod)) {
                                    echo "<div class=\"selecionado\"><div onclick=\"goto('#avaliacao')\"><p>CheckIn: " . $r['checkIn'] . "</p><p>CheckOut: " . $r['checkOut'] . "</p></div>A ser Avaliado</div>";
                                } else {
                                    echo "<div><div onclick=\"goto('?codR=$cod#avaliacao')\"><p>CheckIn: " . $r['checkIn'] . "</p><p>CheckOut: " . $r['checkOut'] . "</p></div>Avaliar</div>";
                                }
                                if (isset($codR) && $cod == $codR) {
                                    $existe = true;
                                }
                            }
                            if($reservas)
                                echo "<script>document.querySelectorAll('.avaliacao').forEach(elemento => {
                                elemento.style.display = 'grid';
                            });</script>";
                            else{
                                echo "<script>document.querySelectorAll('.avaliacao').forEach(elemento => {
                                elemento.style.display = 'none';
                            });</script>";
                            }
                        ?>
                    </div>
                    <?php
                    if ($_SERVER['REQUEST_METHOD'] === 'POST' 
                        && isset($_POST['formulario']) 
                        && $_POST['formulario'] === 'avaliacao') {
                        if(!isset($_POST['nota'])){
                            $_POST['nota'] = 0;
                        }
                        if(!$existe){notificacao('A reserva não existe, ou já foi avaliada');}
                        elseif($_POST['nota'] > 5.0) {notificacao('A nota não pode ser maior que 5.0');}
                        elseif($_POST['nota'] < 0.0) {notificacao('A nota não pode ser menor que 0.0');}
                        elseif($_POST['nota']*10 % 5 != 0) {notificacao('A nota tem de está no intervalo de 0 a 5 de 0.5 em 0.5');}
                        elseif (!is_bool(verificarTexto($_POST['texto'], conteudo: FALSE))){notificacao(verificarTexto($_POST['texto'], conteudo: FALSE));}
                        else {
                            INSERT($pdo, "
                                INSERT INTO avaliacao (codReserva, nota, conteudo, codUtilizador, dataEnvio)
                                VALUES ($codR, {$_POST['nota']}, '{$_POST['texto']}', {$_SESSION['codUtilizador']}, NOW())
                            ");
                        }
                    }
                    ?>
                </div>
                <?php
                    $media = ['soma' => 0, 'QT' => 0];
                    $minAva = 3;
                    $texto = '';
                    $avaliacoes = SELECT($pdo, "SELECT nota, COUNT(*) AS total FROM avaliacao as a INNER JOIN reserva AS r ON r.codReserva = a.codReserva WHERE codAlojamento = $codAlojamento GROUP BY nota;");
                    $ancora = '#sumarioAvaliacao';
                    echo '<div class="sumarioAvaliacao" id="sumarioAvaliacao">';

                    foreach ($avaliacoes as $avaliacao) {
                        if ($avaliacao['total'] >= $minAva) {
                            $media['soma'] += $avaliacao['nota'] * $avaliacao['total'];
                            $media['QT'] += $avaliacao['total'];
                        }
                        $url = atualizarURL('nota', $avaliacao['nota'], $ancora);
                        $texto .= '<div onclick="goto(\''. $url .'\')"><h2>' . $avaliacao['nota'] . '</h2><p>' . $avaliacao['total'] . '</p></div>';
                    }
                    $url = $_SERVER['PHP_SELF'].$ancora;
                    echo '<div class="avaliacaoMedia">' . round($media['soma']/$media['QT'], 1) . '</div><div class="totalAvaliacao">'.$texto.'</div></div><div class="filtro">
                    <button class="btnFiltro" onclick="goto(\''. atualizarURL('recente', 1, $ancora, ['antiga', 'maior', 'menor']) .'\')">Mais recentes</button>
                    <button class="btnFiltro" onclick="goto(\''. atualizarURL('antiga', 1, $ancora, ['recente', 'maior', 'menor']) .'\')">Mais antigas</button>
                    <button class="btnFiltro" onclick="goto(\''. atualizarURL('maior', 1, $ancora, ['menor','recente', 'antiga']) .'\')">Melhor classificação</button>
                    <button class="btnFiltro" onclick="goto(\''. atualizarURL('menor', 1, $ancora, ['maior', 'recente', 'antiga']) .'\')">Pior classificação</button>
                    <button class="btnFiltro" onclick="goto(\''. $url .'\')">Limpar Filtro</button>
                    </div>';
                ?>
                <?php
                    
                    $filtro = ['codAlojamento = :cod', 'visibilidade = 1'];
                    $param = [':cod' => $codAlojamento];
                    $ordem = 'nota DESC';

                    if (!empty($_GET['nota'])) {$filtro[] = 'nota = :nota'; $param[':nota'] = $_GET['nota'];} 
                    else {$filtro[] = "conteudo != ''";}

                    if (!empty($_GET['recente'])) {$ordem = 'dataEnvio DESC';}
                    if (!empty($_GET['antiga'])) {$ordem = 'dataEnvio ASC';}
                    if (!empty($_GET['maior'])) {$ordem = 'nota DESC';}
                    if (!empty($_GET['menor'])) {$ordem = 'nota ASC';}

                    $ordem = ' ORDER BY ' . $ordem;
                    $filtro = ' WHERE ' . implode(' AND ', $filtro);
                

                    $avaliacoes = SELECT($pdo, "SELECT nomeUtilizador, conteudo, dataEnvio, nota FROM avaliacao AS a INNER JOIN utilizador AS u INNER JOIN reserva AS r ON u.codUtilizador = a.codUtilizador AND a.codReserva = r.codReserva$filtro $ordem;", $param);
                    echo '<div class="listaAvaliacoes">';

                    foreach ($avaliacoes as $avaliacao) {
                        $nome   = htmlspecialchars($avaliacao['nomeUtilizador'], ENT_QUOTES, 'UTF-8');
                        $texto  = htmlspecialchars($avaliacao['conteudo'], ENT_QUOTES, 'UTF-8');
                        $nota   = (float) $avaliacao['nota'];
                        $data   = date('d/m/Y', strtotime($avaliacao['dataEnvio']));
                        $inicial = mb_strtoupper(mb_substr($avaliacao['nomeUtilizador'], 0, 1, 'UTF-8'), 'UTF-8');

                        echo '<div class="avaliacaoCard">'
                            . '<div class="avaliacaoTopo">'
                            .   '<span class="avatar">' . htmlspecialchars($inicial, ENT_QUOTES, 'UTF-8') . '</span>'
                            .   '<div class="avaliacaoInfo">'
                            .     '<p class="nome">' . $nome . '</p>'
                            .     '<span class="data">' . $data . '</span>'
                            .   '</div>'
                            .   '<span class="estrelas" style="--nota:' . $nota . '" title="' . $nota . '/5" aria-label="Nota ' . $nota . ' de 5"></span>'
                            . '</div>'
                            . '<p class="comentario">' . $texto . '</p>'
                            . '</div>';
                    }

                    echo '</div>';
                ?>
            </div>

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
    </body>
</html>