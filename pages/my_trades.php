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
  $userId = $_SESSION['_Username'];
  $trades = getReceivedTrades($db, $userId);
  ?>
  <h2>Trades Received</h2>
  <?php
  drawTrades($db, $trades);
  drawTradeResponseForm($db, $userId, $trades);
  ?>
  <h2>Trades Proposed</h2>
  <?php
  drawProposedTrades($db, $userId);
  drawFooter();
  ?>

