<?php

declare(strict_types = 1);

session_start();

require_once('../database/users.class.php');
require_once('../database/shoppingcart.class.php');


$dbh = getDatabaseConnection();
if (verify_user($dbh, $_POST['_Username'], $_POST['_PasswordHash'])) {
    $id = get_userid($dbh, $_POST['_Username']);
    $_SESSION['_Username'] = $id ;
    if(!verify_if_cart_exists($dbh, $id)){
        create_cart($dbh, $id);
    }
    header('Location: ../pages/logedindex.php');
}
else {
    header('Location: ../index.php');
}

?>