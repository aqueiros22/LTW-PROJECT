<?php
  declare(strict_types = 1);

  require_once('../database/connection.db.php');
  require_once('../database/items.class.php');
  require_once('../Template/common.tpl.php');
  require_once('../Template/item.tpl.php');


  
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
  drawItems($items);
?>

<script>
window.onload = function() {
    <?php if ($_SESSION['itemExists']): ?>
        alert("The item is already in the cart.");
    <?php endif; ?>
}
window.onload = function() {
    <?php if ($_SESSION['itemExistsW']): ?>
        alert("The item is already in the wishlist.");
    <?php endif; ?>
}
</script>

