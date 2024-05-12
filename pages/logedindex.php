<?php
  declare(strict_types = 1);

  require_once('../database/connection.db.php');
  require_once('../database/items.class.php');
  require_once('../Template/common.tpl.php');
  require_once('../Template/item.tpl.php');
  require_once('../database/Category.class.php');
  require_once('../database/Size.class.php');
  require_once('../database/Condition.class.php');

  session_start();
  $db = getDatabaseConnection();
  $price_filter = isset($_POST['price']) ? $_POST['price'] : '-1';
  $category_filter = isset($_POST['category']) ? $_POST['category'] : '';
  $condition_filter = isset($_POST['condition']) ? $_POST['condition'] : '';
  
  $items = getItems($db, '-1', '', '');

  if (isset($_SESSION['_Username'])) {
      if (isset($_SESSION['_IsAdmin']) && $_SESSION['_IsAdmin']) {
          drawAdminHeader();
      } else {
          drawHeaderwithoutLogin();
      }
  } else {
      drawHeader();
  }
  
  drawfilter($db);
  $filteredItems = getItems($db, $price_filter, $condition_filter, $category_filter);
  if($filteredItems != null){
      drawItems($filteredItems);
  }
  else{
    echo "No items match your filter criteria.";
      drawItems($items);
  }
  ?>

<script>
window.onload = function() {
    <?php if ($_SESSION['itemExists']): ?>
        alert("Item already in cart");
        <?php unset($_SESSION['itemExists']); ?>
    <?php endif; ?>

    <?php if ($_SESSION['itemExistsW']): ?>
        alert("Item already in wishlist");
        <?php unset($_SESSION['itemExistsW']); ?>
    <?php endif; ?>

    <?php if ($_SESSION['buyerIsOwnerW']): ?>
        alert("You can't add your own item to wishlist");
        <?php unset($_SESSION['buyerIsOwnerW']); ?>
    <?php endif; ?>

    <?php if ($_SESSION['buyerIsOwner']): ?>
        alert("You can't add your own item to cart");
        <?php unset($_SESSION['buyerIsOwner']); ?>
    <?php endif; ?>
}
</script>