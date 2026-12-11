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
        <input type="hidden" name="form_id" value="filtro">
        <label for="nReservas_user">Quantidade de registos: </label>
        <input type="number" name="nReservas_msg" min="1" value="<?php echo htmlspecialchars($_POST['nReservas_msg'] ?? '5', ENT_QUOTES, 'UTF-8'); ?>">
        <input type="submit" value="Filtrar">
        <?= "<a href='".atualizarURL('novo', 1, '#formulario', ['codComodo'])."'>Adicionar Comodo</a>" ?>
    </form>
<?php
    $limite = 5; // valor por defeito
      if (isset($_POST['nReservas_msg']) && is_numeric($_POST['nReservas_msg']) && (int)$_POST['nReservas_msg'] > 0) {
        $limite = (int)$_POST['nReservas_msg'];
      }

    $comodos = SELECT($pdo, "SELECT * FROM comodo WHERE codAlojamento = $codAlojamento LIMIT $limite");
    echo '<div class="mensagens">';
    if (!empty($comodos)) {
        foreach ($comodos as $comodo) {
            echo "<div class='msg'>(" . $comodo['codComodo'] . ") ". $comodo['nomeComodo'] .": <br>\"". $comodo['sobreComodo'] ."\" <a href='".atualizarURL('codComodo', $comodo['codComodo'], '#formulario', ['novo'])."'><i class=\"fa-solid fa-pen\"></i></a></div>";
        }
    }
    else {
        echo "<div class='msg'>Nenhum comodo...</div>";
    }
    echo '</div>';

    if (isset($_GET['codComodo']) AND !empty($_GET['codComodo'])) {
    $codigo = $_GET['codComodo'];
    $comodo = SELECT($pdo,'SELECT * FROM comodo WHERE codAlojamento = :cod AND codComodo = :codComodo', [":cod" => $codAlojamento, ':codComodo' => $codigo]);
    if (!is_null($comodo)){
        $comodo = $comodo[0];
        echo '
        <div class="formulario" id="formulario">
            <h2>Atualizar comodo</h2>
            <form action="../PHP/responderComodo.php" method="GET" class="formulario">

            <input type="hidden" name="cod" value="'.$codigo.'">

            <label for="titulo">Nome do comodo:</label>
            <input type="text" name="nomeComodo" value="'. $comodo['nomeComodo'] .'" placeholder="Escreva um nome...">

            <label for="titulo">Sobre o comodo:</label>
            <textarea name="sobreComodo" placeholder="Escreva um sobre..." required>'.$comodo['sobreComodo'].'</textarea>

            <button type="submit" name="TipoComodo" value="m">Atualizar</button>
            <button type="submit" name="TipoComodo" value="d">Deletar</button>


            </form>
        </div>';
    }
    } elseif (isset($_GET['novo']) AND !empty($_GET['novo'])) {
        echo '
        <div class="formulario" id="formulario">
            <h2>Adicionar comodo</h2>
            <form action="../PHP/responderComodo.php" method="GET" class="formulario">

            <input type="hidden" name="cod" value="'.$codAlojamento.'">

            <label for="titulo">Nome do comodo:</label>
            <input type="text" name="nomeComodo" placeholder="Escreva um nome...">

            <label for="titulo">Sobre o comodo:</label>
            <textarea name="sobreComodo" placeholder="Escreva um sobre..." required></textarea>

            <button type="submit" name="TipoComodo" value="n">Criar</button>
            

            </form>
        </div>';    
    }
?>