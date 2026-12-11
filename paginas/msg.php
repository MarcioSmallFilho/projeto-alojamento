<?php
    include_once("../PHP/auth.php");
    $pdo = ConnectDB();
    
    if (realpath($_SERVER['SCRIPT_FILENAME']) === realpath(__FILE__)) {
        exigirLogin($pdo);

        if (!is_admin($pdo)){
            http_response_code(403);
            exit('Acesso negado.');
        }
    }
?>
<form action="" method="post" id="filtro">
        <input type="hidden" name="form_id" value="filtro">
        <Label>Banido:</Label>
        <input type="checkbox" name="ban" id="" value="on" <?php echo isset($_POST['ban']) ? 'checked' : ''; ?> >
        <label for="nReservas_user">Qualtidade de registos: </label>
        <input type="number" name="nReservas_msg" min="1" value="<?php echo htmlspecialchars($_POST['nReservas_msg'] ?? '5', ENT_QUOTES, 'UTF-8'); ?>">
        <input type="submit" value="Filtrar">
    </form>
<?php
    $limite = 5; // valor por defeito
      if (isset($_POST['nReservas_msg']) && is_numeric($_POST['nReservas_msg']) && (int)$_POST['nReservas_msg'] > 0) {
        $limite = (int)$_POST['nReservas_msg'];
      }

    $ban = 0; // valor por defeito
      if (isset($_POST['form_id']) && $_POST['form_id'] == 'filtro' && isset($_POST['ban']) && $_POST['ban'] == 'on') {
        $ban = 'on';
      }
    $mensagens = SELECT($pdo, "SELECT * FROM contacto AS m INNER JOIN utilizador AS u ON m.codUtilizador = u.codUtilizador WHERE codAlojamento = :cod AND (ban = :banlim OR :banlim = 'on' ) ORDER BY dataEnvio DESC LIMIT $limite", [':cod' => $codAlojamento, ':banlim' => $ban]);
    echo '<div class="mensagens">';
    if(!empty($mensagens)){
        foreach($mensagens as $msg){
            if ($msg['ban'] == 1){
                echo "<div class='msg ban'>(" . $msg['dataEnvio'] . ") ". $msg['nomeUtilizador'] .": ". $msg['mensagem'] . " <a href='../PHP/responderBan.php?request=0&cod=".$msg['codUtilizador']."'>Desbanir</a> <a href='paginaadmin.php?secao=msg&msg=RMsg&cod=".$msg['codUtilizador']."&codMsg=".$msg['codMensagem']."'>Responder</a></div>";
            }else{
                echo "<div class='msg'>(" . $msg['dataEnvio'] . ") ". $msg['nomeUtilizador'] .": ". $msg['mensagem'] . " <a href='../PHP/responderBan.php?request=1&cod=".$msg['codUtilizador']."'>Banir</a> <a href='paginaadmin.php?secao=msg&msg=RMsg&cod=".$msg['codUtilizador']."&codMsg=".$msg['codMensagem']."'>Responder</a></div>";
            }
        }
    }else{
        echo "<div class='msg'>Nenhuma mensagem...</div>";
    }
    echo '</div>';

    
    if (isset($_GET['msg']) AND !empty($_GET['msg'])) {
        $codigo = $_GET['cod'];
        $codigoMsg = $_GET['codMsg'];
        $nomeUtilizador = SELECT($pdo,'SELECT nomeUtilizador FROM Utilizador WHERE codUtilizador = :cod', [":cod" => $codigo])[0]['nomeUtilizador'];
        echo '
        <div class="formulario">
            <h2>Enviar Resposta</h2>
            <form action="../PHP/responderMsg.php" method="GET" class="formulario">

            <input type="hidden" name="cod" value="'.$codigo.'">
            <input type="hidden" name="codMsg" value="'.$codigoMsg.'">
            <input type="hidden" name="TipoMsg" value="R">

            <label for="titulo">Resposta para <b>'. $nomeUtilizador .'</b>:</label>
            <textarea name="msg" placeholder="Escreva uma resposta..." required></textarea>

            <button type="submit">Enviar</button>

            </form>
        </div>';       
    }