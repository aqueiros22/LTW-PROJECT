<?php
  declare(strict_types = 1);

  ini_set('display_errors', 1);
  ini_set('display_startup_errors', 1);
  error_reporting(E_ALL);


    require_once('../database/connection.db.php');
    require_once('../database/items.class.php');
    require_once('../Template/common.tpl.php');
    require_once('../database/shippingform.class.php');
    require_once('../database/users.class.php');
    require_once('../Template/sold_items.tpl.php');
    require_once('../database/sold_items.php');


    $db = getDatabaseConnection();

    $items = getItems($db, -1);
    if (session_status() == PHP_SESSION_NONE) {
      session_start();
    }
  
    if (isset($_SESSION['_Username'])) {
      drawHeaderwithoutLogin();
  
    } else {
      drawHeader();
    }

      $MysoldItems = get_my_sold_items($db, $_SESSION['_Username']);
      drawSoldItems($MysoldItems);