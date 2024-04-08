<?php
  declare(strict_types = 1);

  require_once(__DIR__ . '/../utils/session.php');
  $session = new Session(); //cria uma nova sessão para o utilizador

  require_once(__DIR__ . '/../database/connection.db.php');

  require_once(__DIR__ . '/../templates/common.tpl.php');


  $db = getDatabaseConnection();

  $artists = Artist::getArtists($db, 8);

  drawItem($session);
  drawFooter();
?>