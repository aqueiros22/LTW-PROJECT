<?php

declare(strict_types=1);

ini_set('display_errors', 1);
  ini_set('display_startup_errors', 1);
  error_reporting(E_ALL);


    require_once('../database/connection.db.php');
    require_once('../database/Category.class.php');
    require_once('../Template/common.tpl.php');
    require_once('../database/items.class.php');
    require_once('../database/Size.class.php');
    require_once('../Template/admin.tpl.php');
    require_once('../database/Condition.class.php');
    

    $db = getDatabaseConnection();

    if (session_status() == PHP_SESSION_NONE) {
        session_start();
      }
    
      if (isset($_SESSION['_Username'])) {
        drawHeaderwithoutLogin();
    
      } else {
        drawHeader();
      }

      
    drawAddEntities($db);
    drawRemoveEntities($db);