<?php
  declare(strict_types = 1);

  require_once('../database/connection.db.php');
  require_once('../database/items.class.php');
  require_once('../Template/common.tpl.php');
  require_once('../Template/wishlist.tpl.php');
  require_once('../Template/item.tpl.php');
  require_once('../database/wishlist.class.php');


  if (session_status() == PHP_SESSION_NONE) {
    session_start();
  }

  if (isset($_SESSION['_Username'])) {
    drawHeaderwithoutLogin();

  } else {
    drawHeader();
  }
  $db = getDatabaseConnection();
  $wishlistID = $_SESSION['_Username'];
  $items = getWishlistItems($db, $wishlistID);

  drawItemsinWishlist($items);

?>