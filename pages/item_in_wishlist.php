<?php
  declare(strict_types = 1);

  ini_set('display_errors', 1);
  ini_set('display_startup_errors', 1);
  error_reporting(E_ALL);

  
  require_once('../database/connection.db.php');
  require_once('../database/items.class.php');
  require_once('../Template/common.tpl.php');
  require_once('../Template/wishlist.tpl.php');
  require_once('../Template/drawItemsinCart.php');

  $db = getDatabaseConnection();
  $id = $_GET['id'];
  $id = intval($id);
  $item = getItem($db, $id);

  if (session_status() == PHP_SESSION_NONE) {
    session_start();
  }

  if (isset($_SESSION['_Username'])) {
    drawHeaderwithoutLogin();

  } else {
    drawHeader();
  }
  drawIteminWishlist($item);
?>