<?php

declare(strict_types = 1);

session_start();

require_once('../database/users.class.php');


$dbh = getDatabaseConnection();


if (verify_user($dbh, $_POST['_Username'], $_POST['_PasswordHash'])) {
    $_SESSION['_Username'] = $_POST['_Username'];
    header('Location: ../pages/logedindex.php');
}
else {
    header('Location: ../index.php');
}

?>