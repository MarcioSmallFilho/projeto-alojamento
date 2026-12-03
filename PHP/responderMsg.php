<?php
require_once '../PHP/auth.php';
$pdo = ConnectDB();
exigirLogin($pdo);
if (!is_admin($pdo)){header('Location: ' . URL_INICIO);}

$codigo = $_GET['cod'];
$mensagem = $_GET['msg'];

if ($_GET['TipoMsg'] == 'R') {
    $codigoMsg = $_GET['codMsg'];
    responderMsg($pdo, $codigo, $codigoMsg, $mensagem);
} elseif ($_GET['TipoMsg'] == 'E') {
    mandarMsg($pdo, $codigo, $mensagem);
}

if (isset($_SERVER['HTTP_REFERER'])) {
    $urlAnterior = $_SERVER['HTTP_REFERER'];
    header("Location: $urlAnterior");
    exit();
} else {
    // Fallback (plano B) caso não haja histórico, redireciona para uma página padrão
    header('Location: ../paginas/paginaadmin.php');
    exit();
}

