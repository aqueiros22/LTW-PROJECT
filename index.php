<?php
  declare(strict_types = 1);

  require_once('database/connection.db.php');
  require_once('database/items.class.php');
  require_once('Template/common.tpl.php');
  require_once('Template/item.tpl.php');

  
  $db = getDatabaseConnection();

  $items = getItems($db, 6);
  if (session_status() == PHP_SESSION_NONE) {
    session_start();
  }

  if (isset($_SESSION['_Username'])) {
    drawHeaderwithoutLogin();

  } else {
    drawHeader();
  }

  drawItems($items);
  if (isset($_SESSION['message'])) {
    echo "<script>alert('" . $_SESSION['message'] . "');</script>";
    unset($_SESSION['message']);   }
?>
