<?php
  declare(strict_types = 1);

  require_once('database/users.class.php');
  require_once('Template/login.tpl.php');
  require_once('Template/common.tpl.php');
  require_once('Template/register.tpl.php');


  drawHeaderLogged();
  drawRegister();
?>
