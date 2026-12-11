<?php
require_once '../PHP/auth.php';
$pdo = ConnectDB();
exigirLogin($pdo);
if (!is_admin($pdo)){header('Location: ' . URL_INICIO);}

$codigo = $_GET['cod'];
$nome = $_GET['nomeComodo'];
$sobre = $_GET['sobreComodo'];

if ($_GET['TipoComodo'] == 'm') {
    INSERT($pdo, 'UPDATE comodo SET nomeComodo = :nome, sobreComodo = :sobre WHERE codComodo = :cod', [':nome'=> $nome,':sobre'=> $sobre, ':cod'=> $codigo]);
} elseif ($_GET['TipoComodo'] == 'n') {
    INSERT($pdo, 'INSERT INTO comodo(codAlojamento, nomeComodo, sobreComodo) VALUES(:cod, :nome, :sobre);', [':nome'=> $nome,':sobre'=> $sobre, ':cod'=> $codigo]);
} elseif ($_GET['TipoComodo'] == 'd') {
    INSERT($pdo, 'DELETE FROM comodo WHERE codComodo = :cod', [':cod' => $codigo]);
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

