<?php
  declare(strict_types = 1);

  require_once('../database/connection.db.php');
  require_once('../database/items.class.php');
  require_once('../Template/common.tpl.php');
  require_once('../Template/drawItemsinCart.php');
  require_once('../Template/item.tpl.php');
  require_once('../database/shoppingcart.class.php');
  require_once('../Template/checkout.tpl.php');

    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }


    Checkout_Header();
    $db = getDatabaseConnection();
    $cartID = $_SESSION['_Username'];
    $items = getCartItems($db, $cartID);

    checkout($items);

    ?>