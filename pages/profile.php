<?php
  declare(strict_types = 1);
  
  session_start();
  
  require_once('../database/connection.db.php');
  require_once('../database/items.class.php');
  require_once('../Template/common.tpl.php');
  require_once('../Template/item.tpl.php');

  $dbh = getDatabaseConnection();
  $_UserID = $_SESSION['_Username'];
  
  drawHeaderwithoutLogin();
  drawEditProfileForm($dbh, $_UserID);
  drawFooter();
?>

<script>
window.onload = function() {
    <?php if ($_SESSION['error']): ?>
        alert("Password incorrect.");
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>
}

</script>