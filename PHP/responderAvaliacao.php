<?php
require_once '../PHP/auth.php';
$pdo = ConnectDB();
exigirLogin($pdo);
if (!is_admin($pdo)){header('Location: ' . URL_INICIO);}

$codigo = $_GET['cod'];
$vis = (bool) $_GET['vis'];

if ($vis) {
    $vis = 0;
} else {
    $vis = 1;
}

INSERT($pdo, "UPDATE avaliacao SET visibilidade = $vis WHERE codAvaliacao = :cod", [':cod'=> $codigo]);

if (isset($_SERVER['HTTP_REFERER'])) {
    $urlAnterior = $_SERVER['HTTP_REFERER'];
    header("Location: $urlAnterior");
    exit();
} else {
    // Fallback (plano B) caso não haja histórico, redireciona para uma página padrão
    header('Location: ../paginas/paginaadmin.php');
    exit();
}

