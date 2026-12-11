<?php

require_once 'C:/xampp/database.php';
require_once __DIR__ . '/../enviar.php';

const COOKIE_TOKEN    = 'remember_me';
const TOKEN_DIAS      = 30;
const URL_LOGIN       = '../paginas/login.php';
const URL_LOGOUT      = '../PHP/logout.php';
const URL_INICIO      = '../paginas/index.php'; // ajuste para a sua página inicial
const Email           = 'smallmarcio48@gmail.com';

//Variavel Temporaria para identificação do Alojamento
 $codAlojamento = 2;

function iniciarSessaoSegura(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => !empty($_SERVER['HTTPS']),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function iniciarSessao(array $u): void
{
    session_regenerate_id(true); // evita session fixation
    $_SESSION['codUtilizador']   = (int)$u['codUtilizador'];
    $_SESSION['nomeUtilizador'] = $u['nomeUtilizador'];
    $_SESSION['csrf']           = bin2hex(random_bytes(32));
}

function definirCookie(string $valor, int $expira): void
{
    setcookie(COOKIE_TOKEN, $valor, [
        'expires'  => $expira,
        'path'     => '/',
        'secure'   => !empty($_SERVER['HTTPS']),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

function criarTokenPersistente(PDO $pdo, int $codUtilizador): void
{
    $selector  = bin2hex(random_bytes(12));
    $validator = bin2hex(random_bytes(32));
    $expira    = time() + TOKEN_DIAS * 86400;

    $pdo->prepare(
        "INSERT INTO TokenSessao (codUtilizador, selector, validatorHash, expira)
         VALUES (:id, :sel, :hash, :exp)"
    )->execute([
        ':id'   => $codUtilizador,
        ':sel'  => $selector,
        ':hash' => hash('sha256', $validator),
        ':exp'  => date('Y-m-d H:i:s', $expira), 
    ]);

    definirCookie($selector . ':' . $validator, $expira);
}

function loginPorCookie(PDO $pdo): bool
{
    if (empty($_COOKIE[COOKIE_TOKEN]) || !str_contains($_COOKIE[COOKIE_TOKEN], ':')) {
        return false;
    }

    [$selector, $validator] = explode(':', $_COOKIE[COOKIE_TOKEN], 2);

    $stmt = $pdo->prepare(
        "SELECT t.idToken, t.validatorHash, u.codUtilizador, u.nomeUtilizador 
         FROM TokenSessao t
         JOIN Utilizador u ON u.codUtilizador = t.codUtilizador
         WHERE t.selector = :sel AND t.expira > NOW()"
    );
    $stmt->execute([':sel' => $selector]);
    $linha = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$linha) {
        definirCookie('', time() - 3600);
        return false;
    }

    if (!hash_equals($linha['validatorHash'], hash('sha256', $validator))) {
        $pdo->prepare("DELETE FROM TokenSessao WHERE selector = :sel")->execute([':sel' => $selector]); 
        definirCookie('', time() - 3600);
        return false;
    }

    // Rotação do token
    $pdo->prepare("DELETE FROM TokenSessao WHERE idToken = :id")->execute([':id' => $linha['idToken']]);
    iniciarSessao($linha);
    criarTokenPersistente($pdo, (int)$linha['codUtilizador']);
    return true;
}
 
function utilizadorAutenticado(PDO $pdo): bool
{
    return !empty($_SESSION['codUtilizador']) || loginPorCookie($pdo);
}

/** Chamar no topo de qualquer página que exija conta. */
function exigirLogin(PDO $pdo, $source = ''): void
{
    header('Cache-Control: no-store'); // o botão "voltar" não mostra páginas depois do logout
    if (!utilizadorAutenticado($pdo)) {
        if($source != ''){
        header('Location: ' . URL_LOGIN . '?source=' . $source); 
        exit;
        }
        header('Location: ' . URL_LOGIN);
        exit;
    }else{
        $ban = SELECT($pdo, 'SELECT ban from utilizador where codUtilizador = :cod', [':cod' => $_SESSION['codUtilizador']]);
        if(isset($ban)){
            $ban = $ban[0];
            if ($ban['ban'] == True){
                header('Location: ../banido.php');
                exit();
            }
        }
    }
}
  
function csrfToken(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrfValido(?string $token): bool
{
    return is_string($token) && !empty($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $token);
}

function terminarSessao(PDO $pdo): void
{
    if (!empty($_COOKIE[COOKIE_TOKEN]) && str_contains($_COOKIE[COOKIE_TOKEN], ':')) {
        [$selector] = explode(':', $_COOKIE[COOKIE_TOKEN], 2);
        $pdo->prepare("DELETE FROM TokenSessao WHERE selector = :sel")->execute([':sel' => $selector]);
    }   
    definirCookie('', time() - 3600);
    $_SESSION = [];
    session_destroy();
}

function is_admin(PDO $pdo) {
    if (!utilizadorAutenticado($pdo)) {
        return ;
    }
    $r = $pdo->prepare("SELECT admin FROM utilizador WHERE nomeUtilizador = :nome");
    $r->execute([":nome"=> $_SESSION['nomeUtilizador']]);

    $resultado = $r->fetch(PDO::FETCH_ASSOC);
    if ($resultado["admin"] == 1) {
       return TRUE; 
    }
}

//Botão para mandar a pagina de admin
function admPage(PDO $pdo, $raiz = false){
    if (is_admin($pdo)){
        if ($raiz) {
            echo "<a href=\"paginas/paginaadmin.php\">Admin Page</a>";
        }else {
            echo '<a href="paginaadmin.php">Admin Page</a>';
        }
    }
}

function validarCaptcha(?string $token): bool
{
    if (!$token) { 
        return false;
    }

    $contexto = stream_context_create(['http' => [
        'method'  => 'POST',
        'header'  => "Content-Type: application/x-www-form-urlencoded\r\n",
        'content' => http_build_query([
            'secret'   => CAPTCHA_SECRET,
            'response' => $token,
            'remoteip' => $_SERVER['REMOTE_ADDR'] ?? '',
        ]),
        'timeout' => 5,
    ]]);

    $resposta = @file_get_contents(
        'https://challenges.cloudflare.com/turnstile/v0/siteverify',
        false,
        $contexto
    );

    if ($resposta === false) { 
        return false; // se não der para verificar, não deixa passar
    }

    $resultado = json_decode($resposta, true);

    return is_array($resultado) && ($resultado['success'] ?? false) === true;
}
//========================================
// 5. Funções Globais
//========================================

function SELECT($pdo, $sql, $params = []){
    try{ 
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        $fetch = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }catch(PDOException $e){
        echo 'Erro no acesso à base de dados:' . $e;
        return false;
    }
    return $fetch;
}
function INSERT($pdo, $sql, $params=[]){   
    //prepara o SQL  
    $stmt = $pdo->prepare($sql);
    //executa o SQL 
    if ($stmt->execute($params)) {  
        //caso funcione 
        return true;}
    return NULL; 
    }

//Se está logado aparece o logout, se não aparece para logar
function paginaLogin(PDO $pdo, $raiz = false){
    
    if (utilizadorAutenticado($pdo)){
        if ($raiz) {
            $link = 'PHP/logout.php';
        }else {
            $link = '../PHP/logout.php';
        }
        echo '<a href="'.$link.'">Logout</a>';
    }
    else{
        if ($raiz) {
            $link = 'paginas/login.php';
        }else {
            $link = '../paginas/login.php';
        }
        echo '<a href="'. $link .'">Login/Register</a>';
    }
}

function botaoReservar(){
    $frase = [
        'Que tal descansar?',
        'Gostou? Reserve!',
        'Vamos de férias?',
        'O seu descanso espera!',
        'Pronto para relaxar?',
        'Merece esta pausa!',
        'Partiu viajar?',
        'Fique por cá!',
        'Aproveite o momento!',
        'A sua estadia começa aqui!'
    ];
    $botao = [
        'Reserve Agora!',
        'Reservar',
        'Reserve Neste Instante!',
        'Quero Reservar!',
        'Garantir Estadia!',
        'Marcar Férias!',
        'Escolher Datas!',
        'Não Vou Perder!',
        'Quero Conhecer!',
        'Reservar Já!'
    ];

    echo '<div class="areaReservar"> <h1>'.$frase[rand(0,9)].'</h1> <input type="button" value="'.$botao[rand(0,9)].'" onclick="goto(\'calendario.php\')"> </div>';
}

function verificarEmailExiste($email) {
    // 1. Valida a sintaxe primeiro
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return false;
    }

    // 2. Extrai o domínio do e-mail
    $dominio = explode('@', $email)[1];

    // 3. Verifica se o domínio possui registros MX (Mail Exchange)
    if (checkdnsrr($dominio, 'MX')) {
        return true;
    }

    return false;
}
function mostrarResumo($checkin='-', $checkout='-', $nnoites='-', $adultos='-', $criancas='-', $bebes='-', $preconoite='-', $totalreserva='-'){
    echo "<div id='modalReserva' class='modal-reserva' style='display: none;'>
                <div class='resumo-reserva'>
                    <h2>Confirmar reserva</h2>
                    <p class='subtitulo-reserva'>
                        Confirma os dados da tua estadia antes de enviar o pedido.
                    </p>
                    <div class='resumo-dados'>
                        <div class='resumo-item'>
                            <span>Check-in</span>
                            <strong id='resumoCheckin'>-</strong>
                        </div>
                        <div class='resumo-item'>
                            <span>Check-out</span>
                            <strong id='resumoCheckout'>-</strong>
                        </div>
                        <div class='resumo-item'>
                            <span>Número de noites</span>
                            <strong id='resumoNoites'>-</strong>
                        </div>
                        <div class='resumo-item'>
                            <span>Adultos</span>
                            <strong id='resumoAdultos'>-</strong>
                        </div>
                        <div class='resumo-item'>
                            <span>Crianças</span>
                            <strong id='resumoCriancas'>-</strong>
                        </div>
                        <div class='resumo-item'>
                            <span>Bebés</span>
                            <strong id='resumoBebes'>-</strong>
                        </div>
                    </div>
                    <div class='resumo-preco'>
                        <div>
                            <span>Preço por noite</span>
                            <strong id='resumoPrecoNoite'>-</strong>
                        </div>
                        <div class='total-reserva'>
                            <span>Preço total</span>
                            <strong id='resumoPrecoTotal'>-</strong>
                        </div>
                    </div>
                    <div class='botoes-reserva'>
                        <button type='button' id='voltarReserva'>
                            Voltar e editar
                        </button>
                        <button type='button' id='confirmarPedido'>
                            Confirmar e enviar pedido
                        </button>
                    </div>
                </div>
            </div>";
}

function responderMsg($pdo, $codUtilizador, $codMsg, $msg) {
    $utilizadorMsg = SELECT($pdo, "SELECT nomeUtilizador,emailUtilizador,mensagem FROM Utilizador AS u INNER JOIN contacto AS c ON u.codUtilizador = c.codUtilizador WHERE c.codUtilizador = :cod AND codMensagem = :codMsg", [':cod' => $codUtilizador, ':codMsg' => $codMsg])[0];

    if (!empty($msg)){
        $msg = '<p>Resposta para o utilizador: <b>' . $utilizadorMsg['nomeUtilizador'] . '</b> para a mensagem: <b>"' . $utilizadorMsg['mensagem'] . '"</b></p><br>' . "<p><b>Resposta:</b>" . $msg . "</p>";
        enviarEmail([Email, 'Proprietario'], $utilizadorMsg['emailUtilizador'], 'Resposta', $msg);
    }else{
        return 'Não foi possivel fazer essa operação';
    }
}

function mandarMsg($pdo, $codUtilizador, $msg) {
    $utilizador = SELECT($pdo, "SELECT nomeUtilizador,emailUtilizador FROM Utilizador WHERE codUtilizador = :cod", [':cod' => $codUtilizador])[0];

    if (!empty($msg)){
        $msg = '<p>Mensagem enviada para o utilizador: <b>' . $utilizador['nomeUtilizador'] . '</b></p><br>' . "<p>" . $msg . "</p>";
        enviarEmail([Email, 'Proprietario'], $utilizador['emailUtilizador'], 'Mensagem Enviada', $msg);
    }else{
        return 'Não foi possivel fazer essa operação';
    }
}

function msgEnviada($pdo, $codUtilizador, $msg) {
    $utilizador = SELECT($pdo, "SELECT nomeUtilizador,emailUtilizador FROM Utilizador WHERE codUtilizador = :cod", [':cod' => $codUtilizador])[0];
    
    if (!empty($msg)){
        $msg = '<p>Mensagem enviada pelo utilizador: <b>' . $utilizador['nomeUtilizador'] . '</b></p><br><p>"' . $msg . '"</p><p><b>Responda a mensagem:</b><a href="http://localhost/sites/projeto-alojamento/paginas/paginaadmin.php?secao=msg">Gerir Mensagens</a></p>';
        enviarEmail([Email, $utilizador['nomeUtilizador']], Email, 'Mensagem Recebida', $msg);
    }else{
        return 'Não foi possivel fazer essa operação';
    }
}
//função para mostrar estrelas
function mostrarAvaliacaoEstrelas($avaliacao) {

    $avaliacao = (float) str_replace(',', '.', (string) $avaliacao);
    $avaliacao = max(0, min(5, $avaliacao));
    $avaliacao = round($avaliacao * 2) / 2;

    $texto = rtrim(rtrim(number_format($avaliacao, 1, ',', ''), '0'), ',');

    $html = '<div class="avaliacao-estrelas" role="img" aria-label="Avaliação de ' . $texto . ' em 5">';

    for ($i = 1; $i <= 5; $i++) {

        $preenchimento = $avaliacao - ($i - 1);

        if ($preenchimento >= 1) {
            $classe = 'avaliacao-estrelas-inteira';
        } elseif ($preenchimento >= 0.5) {
            $classe = 'avaliacao-estrelas-meia';
        } else {
            $classe = 'avaliacao-estrelas-vazia';
        }

        $html .= '<span class="' . $classe . '" aria-hidden="true"></span>';
    }

    return $html . '</div>';
}

function verificarTexto($texto, $limite = 200, $conteudo = TRUE){
    if (!(strlen($texto) < $limite)) {return "A mensagem é muito longa, maximo $limite characteres";}
    elseif (empty($texto) AND $conteudo) { return "Precisa de conteudo para mandar a mensagem";}
    elseif (empty(trim($texto))) { return "A mensagem não pode conter só espaços";}
    elseif (preg_match_all('/[^\p{Latin}\p{M}0-9!#$@%&\/()=£{}\[\]\'"+*_,.?€| -]/u', $texto, $m)) {
        $erros = array_unique($m[0]);
        return "A mensagem não pode conter " . implode(', ', $erros);
    }
    return TRUE;
}

function atualizarURL($parametro = null, $valor = null, $ancora = '', $remover = []) {
    $query = $_GET;

    // Remover parâmetros
    foreach ((array)$remover as $item) {
        unset($query[$item]);
    }

    // Adicionar ou atualizar parâmetro
    if ($parametro !== null) {
        $query[$parametro] = $valor;
    }

    $url = strtok($_SERVER['REQUEST_URI'], '?');

    return $url . (empty($query) ? '' : '?' . http_build_query($query)) . $ancora;
}

function atualizarURLPlural($parametros = null, $ancora = '', $remover = []){
    $query = $_GET;

    // Remover parâmetros
    foreach ((array)$remover as $item) {
        unset($query[$item]);
    }

    // Adicionar ou atualizar parâmetro
    if ($parametros !== null) {
        foreach ($parametros as $parametro => $valor){
            $query[$parametro] = $valor;
        }
    }

    $url = strtok($_SERVER['REQUEST_URI'], '?');

    return $url . (empty($query) ? '' : '?' . http_build_query($query)) . $ancora;
}

iniciarSessaoSegura();