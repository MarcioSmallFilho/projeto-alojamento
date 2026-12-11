<?php
require_once '../PHP/auth.php';
$pdo = ConnectDB();
exigirLogin($pdo);
if (!is_admin($pdo)){header('Location: ' . URL_INICIO);}


if(isset($_GET['request'])){
    $pedido = $_GET['request'];
}

if(isset($_GET['cod'])){
    $codigo = $_GET['cod'];
}

if(isset($_GET['quarto']) AND !empty($_GET['quarto'])){
    $quarto = $_GET['quarto'];
}else{
    $quarto = NULL;
}

if(isset($_GET['nome'])){
    $conteudo = $_GET['nome'];
}

if(isset($_GET['ico'])){
    $icone = $_GET['ico'];
}

if(isset($pedido)){
    if($pedido == 'apagar'){
        INSERT($pdo, "DELETE FROM comodidade WHERE codComodidade = '$codigo'");
    }
}else{
    $upd = INSERT($pdo, "INSERT INTO Comodidade(iconeComodidade, nomeComodidade, codAlojamento) VALUE(:icone, :conteudo, :codAlojamento)", [':icone' => $icone,':conteudo' => $conteudo,':codAlojamento' => $codAlojamento]);
    if($upd){
        $_SESSION['sucesso'] = 'Comodidade criada com sucesso!';
    }
}


if (isset($_SERVER['HTTP_REFERER'])) {
    $urlAnterior = $_SERVER['HTTP_REFERER'];
    header("Location: $urlAnterior");
    exit();
} else {
    // Fallback (plano B) caso não haja histórico, redireciona para uma página padrão
    header('Location: ../paginas/paginaadmin.php?secao=comodi');
    exit();
}

?>