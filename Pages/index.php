<?php
  declare(strict_types = 1);

  require_once(__DIR__ . '/../utils/session.php');
  $session = new Session(); //cria uma nova sessão para o utilizador

  require_once(__DIR__ . '/../database/connection.db.php');
  

  $db = getDatabaseConnection();

  if(!$session->isLoggedIn()){
    drawHeaderWithoutLogin($session);
  }
  else{
    drawHeader($session);
  }
  drawFooter();
?>