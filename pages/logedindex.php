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


// consertarrrrrrrrrrrrr
<script>
window.onload = function() {
    <?php if ($_SESSION['itemExistsW']): ?>
        alert("The item is already in the wishlist.");
        unset($_SESSION['itemExistsW']);
    <?php elseif ($_SESSION['itemExists']): ?>
        alert("The item is already in the cart.");
        unset($_SESSION['itemExists']);
    <?php elseif ($_SESSION['buyerIsOwnerW']): ?>
        alert("You can't add your own item to the wishlist.");
        unset($_SESSION['buyerIsOwnerW']);
    <?php elseif ($_SESSION['buyerIsOwner']): ?>
        alert("You can't buy your own item.");
        unset($_SESSION['buyerIsOwner']);
    <?php elseif ($_SESSION['messageToYourself']): ?>
        alert("You can't send a message to yourself.");
        unset($_SESSION['messageToYourself']);
    <?php endif; ?>
}
</script>