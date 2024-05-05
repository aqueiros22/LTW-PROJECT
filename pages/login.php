<?php
  declare(strict_types = 1);

  session_start();
  
  require_once('../database/connection.db.php');
  require_once('../database/items.class.php');
  require_once('../Template/common.tpl.php');
  require_once('../Template/item.tpl.php');



  drawHeaderForLogin();
  drawLoginForm();
  drawFooter();
?>

<script>
window.onload = function() {
    <?php if ($_SESSION['errorl']): ?>
        alert("Username or password incorrect.");
        <?php unset($_SESSION['errorl']); ?>
    <?php endif; ?>
}

</script>