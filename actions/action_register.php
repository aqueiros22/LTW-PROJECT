<?php

declare(strict_types = 1);

session_start();

require_once('../database/users.class.php');


$dbh = getDatabaseConnection();
if(verify_if_user_exists($dbh, $_POST['_Username'], $_POST['_Email'])) {
    header('Location: ../pages/register.php?error=userexists');
    exit();
}
else{
register_user($dbh, $_POST['_Username'], $_POST['_PasswordHash'], $_POST['_Email'], $_POST['_Fullname']);
}
header('Location: ../pages/login.php');

?>