<?php
    include_once("auth.php");
    $pdo = ConnectDB();
    
    if (realpath($_SERVER['SCRIPT_FILENAME']) === realpath(__FILE__)) {
        exigirLogin($pdo);

        if (!is_admin($pdo)){
            http_response_code(403);
            exit('Acesso negado.');
        }
    }
?>
<hr>
<form action="" method="post" id="filtro2">
        <input type="hidden" name="form_id" value="filtroAva">
        <Label>Banido:</Label>
        <input type="checkbox" name="ban" id="" value="on" <?php echo isset($_POST['ban']) ? 'checked' : ''; ?> >
        <Label>Visibilidade:</Label>
        <input type="checkbox" name="vis" id="" value="on" <?php echo isset($_POST['vis']) ? 'checked' : ''; ?> >
        <input type="number" name="nReservas_msg" min="1" value="<?php echo htmlspecialchars($_POST['nReservas_msg'] ?? '5', ENT_QUOTES, 'UTF-8'); ?>">
        <input type="submit" value="Filtrar">
    </form>
<?php
    $limite = 5; // valor por defeito
      if (isset($_POST['nReservas_msg']) && is_numeric($_POST['nReservas_msg']) && (int)$_POST['nReservas_msg'] > 0) {
        $limite = (int)$_POST['nReservas_msg'];
      }

    $ban = 0; // valor por defeito
      if (isset($_POST['form_id']) && $_POST['form_id'] == 'filtroAva' && isset($_POST['ban']) && $_POST['ban'] == 'on') {
        $ban = 1;
      }
    
    $vis = 1; // valor por defeito
      if (isset($_POST['form_id']) && $_POST['form_id'] == 'filtroAva' && isset($_POST['vis']) && $_POST['vis'] == 'on') {
        $vis = 0;
      }

    $avaliacoes = SELECT($pdo, "SELECT a.*, u.codUtilizador, u.nomeUtilizador, u.ban, r.codAlojamento FROM avaliacao AS a INNER JOIN utilizador AS u INNER JOIN reserva AS r ON a.codUtilizador = u.codUtilizador AND r.codReserva = a.codReserva WHERE r.codAlojamento = :cod AND u.ban = :banlim AND a.visibilidade = :vislim LIMIT $limite", [':cod' => $codAlojamento, ':banlim' => $ban, ':vislim' => $vis]);
    echo '<div class="mensagens">';
    if (!empty($avaliacoes)) {
        foreach ($avaliacoes as $avaliacao) {
            $texto = 'Tornar Invisivel';
            $classe = [];
            if ($avaliacao['ban'] == TRUE) {$classe[] = ' ban';}
            if ($avaliacao['visibilidade'] == FALSE) {$classe[] = ' invisivel'; $texto = 'Tornar Visivel';}
            if (empty($classe)) { $classe[] = '';}
            echo "<div class='msg $classe[0]'>(" . $avaliacao['codUtilizador'] . ") ". $avaliacao['nomeUtilizador'] .": [". $avaliacao['nota'] . "] \"". $avaliacao['conteudo'] ."\"[".implode('|', $classe)."]| <a href='../PHP/responderAvaliacao.php?cod=".$avaliacao['codAvaliacao']."&vis=".$avaliacao['visibilidade']."'>$texto</a></div>";
        }
    }
    else {
        echo "<div class='msg'>Nenhuma avaliação...</div>";
    }

    echo '</div>';
?>