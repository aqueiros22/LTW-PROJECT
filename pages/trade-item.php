<?php
  declare(strict_types = 1);
  session_start();

  require_once('../database/connection.db.php');
  require_once('../database/items.class.php');
  require_once('../Template/common.tpl.php');
  require('../Template/add_item.tpl.php');
  require_once('../database/Category.class.php');
  require_once('../database/Size.class.php');
  require_once('../database/Condition.class.php');
  require_once('../Template/item.tpl.php');

  $db = getDatabaseConnection();
  drawHeaderwithoutLogin();
  $My_items = $_SESSION['_Username'];

  $item_id = $_GET['item_id'];
  $item_id = intval($item_id);
  $item = getItem($db, $item_id);
  drawTradeForm($db, $item, $My_items);
  drawFooter();
?>
