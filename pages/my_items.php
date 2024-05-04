<?php

declare(strict_types = 1);

require_once('../database/connection.db.php');
require_once('../database/items.class.php');
require_once('../Template/common.tpl.php');
require_once('../Template/MyItems.tpl.php');

if (session_status() == PHP_SESSION_NONE) {
  session_start();
}

if (isset($_SESSION['_Username'])) {
  drawHeaderwithoutLogin();
} else {
  drawHeader();
}

$db = getDatabaseConnection();
$My_items = $_SESSION['_Username'];
$items = getMyItems($db, $My_items);

drawMyItems($items);
?>
