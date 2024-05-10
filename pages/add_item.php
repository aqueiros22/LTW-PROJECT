<?php
  declare(strict_types = 1);
  session_start();

  require_once('../database/connection.db.php');
  require_once('../database/items.class.php');
  require_once('../Template/common.tpl.php');
  require('../Template/add_item.tpl.php');
  require_once('../database/Category.class.php');
  require_once('../database/Size.class.php');
  require_once('../database/Condition.class.php');

  $db = getDatabaseConnection();
  drawHeaderwithoutLogin();
  drawAddItem($db);
  drawFooter();
?>

<script>
window.onload = function() {
    <?php if ($_SESSION['itemAdded']): ?>
        alert("Item added successfully.");
    <?php endif; ?>
}
</script>