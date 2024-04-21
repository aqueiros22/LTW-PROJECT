<?php
  declare(strict_types = 1);

  require_once('../database/connection.db.php');
  require_once('../database/items.class.php');
  require_once('../Template/common.tpl.php');
  require_once('../Template/item.tpl.php');

  
  $db = getDatabaseConnection();

  $items = getCartItems($db, $_SESSION['_CartID']);

  drawHeaderwithoutLogin();
  drawItems($items);
?>