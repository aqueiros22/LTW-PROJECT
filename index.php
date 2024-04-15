<?php
  declare(strict_types = 1);

  require_once('database/connection.db.php');
  require_once('database/items.class.php');
  require_once('Template/common.tpl.php');
  require_once('Template/item.tpl.php');

  
  $db = getDatabaseConnection();

  resetDatabase($db);
  $items = getItems($db, 5);

  drawHeader();
  drawItems($items);
?>