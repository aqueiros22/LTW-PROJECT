<?php

declare(strict_types = 1);

session_start();

require_once('../database/users.class.php');
require_once('../database/shoppingcart.class.php');
require_once('../database/wishlist.class.php');


$dbh = getDatabaseConnection();
if (verify_user($dbh, $_POST['_Username'], $_POST['_PasswordHash'])) {
    $id = get_userid($dbh, $_POST['_Username']);
    $_SESSION['_Username'] = $id ;
    $_SESSION['_IsAdmin'] = get_user_admin_status($dbh, $id); 
    if(!verify_if_cart_exists($dbh, $id)){
        create_cart($dbh, $id);
    }
    if(!verify_if_wishlist_exists($dbh, $id)){
        create_wishlist($dbh, $id);
    }
    header('Location: ../pages/logedindex.php');
    exit();
}
else {
    $_SESSION['errorl'] = true;
    header('Location: ../pages/login.php');
    exit();
}

?>