<?php
require_once '../PHP/auth.php';
$pdo = ConnectDB();
if (realpath($_SERVER['SCRIPT_FILENAME']) === realpath(__FILE__)) {
  exigirLogin($pdo);

  if (!is_admin($pdo)){
      http_response_code(403);
      exit('Acesso negado.');
  }
}$f = $_SESSION['filtro'] ?? [];
?>
<form action="" method="post" id="filtro">
      <input type="hidden" name="form_id" value="filtro">
      <select name="tipoReserva" id="">
        <option value="" disabled selected>Filtro de reserva</option>
        <option value="Todos">Todos</option>
        <option value="Pendente">Pendente</option>
        <option value="Aceite">Aceite</option>
        <option value="Recusada">Recusada</option>
        <option value="Bloqueado">Bloqueado</option>
      </select>
      <label for="nReservas_user">Quantidade de registos: </label>
      <input type="number" name="nReservas" min="1" value="<?= htmlspecialchars($f['nReservas'] ?? '15', ENT_QUOTES, 'UTF-8') ?>">
      <Label>Visibilidade:</Label>
      <input type="checkbox" name="vis" id="" value="on" <?php echo isset($_POST['vis']) ? 'checked' : ''; ?> >
      <input type="submit" value="Filtrar">
    </form>
  <div class="reservas">
  <?php
      if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form_id'] ?? '') === 'filtro') {
        $_SESSION['filtro'] = $_POST;
        header('Location: ' . $_SERVER['REQUEST_URI']);
        exit;
     }

      $filtroReserva = 'Todos';
      $filtroVis = 1;
      if(isset($f['tipoReserva'])){
        $filtroReserva = $f['tipoReserva'];
      }
      if (isset($f['vis'])){
        $filtroVis = $f['vis'];
      }
      // ==========================================
      // 2. CONSULTAR AS RESERVAS
      // ==========================================

      if(!isset($f['nReservas'])){
        $f['nReservas'] = 15;
      }

      $hoje = date('Y-m-d');
      $sql = "
          SELECT
              codReserva, 
              reserva.codUtilizador, 
              utilizador.nomeUtilizador, 
              reserva.codAlojamento, 
              alojamento.nomeAlojamento, 
              checkIn, 
              checkOut, 
              dataReserva, 
              precoTotal, 
              estadoReserva, 
              numeroAdultos, 
              numeroCriancas, 
              numeroBebes
          FROM Reserva inner join utilizador
          ON reserva.codUtilizador = utilizador.codUtilizador
          inner join alojamento 
          ON reserva.codAlojamento = alojamento.codAlojamento
          WHERE ativo = :ativo AND reserva.codAlojamento = :cod AND (estadoReserva = :state OR :state = 'Todos')
          ORDER BY dataReserva DESC
          LIMIT {$f['nReservas']}
      ";
      $parametros = ['codReserva', 'nomeUtilizador', 'checkIn', 'checkOut', 'dataReserva', 'precoTotal', 'estadoReserva', 'nPessoas' ];
      $stmt = $pdo->prepare($sql);
      $stmt->execute(['hoje' => $hoje, ':cod' => $codAlojamento, ':state' => $filtroReserva, ':ativo' => $filtroVis]);
      $reservas = $stmt->fetchAll(PDO::FETCH_ASSOC);
      $agora = date('Y-m-d H:i:s');
      //Se existem reservas
      if(!empty($reservas)){

        foreach($reservas as $reserva){

          $reserva['nPessoas'] = $reserva['numeroAdultos'] + $reserva['numeroCriancas'] + $reserva['numeroBebes'];
          echo '<div class="reserva '.$reserva['estadoReserva'].'" style="display: flex;"><p style="margin: 0px;">';
          foreach($reserva as $chave => $valor){

            if(in_array($chave, $parametros)) {
              //adicionar o valor no card
              echo $valor. '|';
            }
          }
          if($reserva['estadoReserva'] == 'Pendente'){//Se a reserva estiver em pendente

            $reservasAceites = SELECT($pdo, 'SELECT checkIn, checkOut FROM reserva WHERE (estadoReserva = "Aceite" OR estadoReserva = "Bloqueado")  AND codAlojamento = '.$codAlojamento.'');  
            
            $Sobreposto = false;
            
            foreach($reservasAceites as $reservaAceite){
                // Condição correta de sobreposição de datas em alojamentos
                if ($reserva['checkIn'] < $reservaAceite['checkOut'] && $reserva['checkOut'] > $reservaAceite['checkIn']) {
                    $Sobreposto = true;
                    break;
                }
            }
            
          if($Sobreposto){
              echo "<i style='text-decoration: underline;'>Sobreposto: </i> <a href='../PHP/responderPedido.php?request="."Recusada"."&cod=".$reserva['codReserva']."'>Recusar</a>";
          }else{
              echo "<a href='../PHP/responderPedido.php?request="."Aceite"."&cod=".$reserva['codReserva']."'>Aceitar</a> / <a href='../PHP/responderPedido.php?request="."Recusada"."&cod=".$reserva['codReserva']."'>Recusar</a>";
          }
          }elseif($reserva['estadoReserva'] == 'Bloqueado'){
            echo "";
          }elseif($reserva['estadoReserva'] == 'Aceite'){
            echo "<a href='../PHP/responderPedido.php?request="."Pendente"."&cod=".$reserva['codReserva']."'>Cancelar</a>";
          }elseif($reserva['estadoReserva'] == 'Recusada'){
            echo "<a href='../PHP/responderPedido.php?request="."Pendente"."&cod=".$reserva['codReserva']."'>Anular</a>";
          }
          if($reserva['checkIn'] < $agora OR $reserva['estadoReserva'] === 'Bloqueado'){
            echo "<a href='../PHP/responderPedido.php?request=Inativo&cod={$reserva['codReserva']}'>Inativar</a>";
          }
          echo '</p>';
          echo '</div>';
        }
      }else{
        echo '<div class="reserva Pendente" style="display: flex;"><p style="margin: 0px;"> Sem Reservas... </p></div>';
      }
  ?>
  </div>
  
  
  

  </div>