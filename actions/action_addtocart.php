<?php

declare(strict_types = 1);

session_start();

require_once('../database/users.class.php');
require_once('../database/shoppingcart.class.php');
$dbh = getDatabaseConnection();

$cartID = null;
if(isset($_SESSION['_CartID']) && verify_if_cart_exists($dbh, $_SESSION['_CartID'])) {
    $cartID = $_SESSION['_CartID'];
}
else{
    $cartID = create_cart($dbh, $_SESSION['_UserID']);
    $_SESSION['_CartID'] = $cartID;
}

$itemID = $_POST['itemID'];

if(verify_if_item_exists_in_cart($dbh, $cartID, $itemID)) {
    // O item já está no carrinho, você pode querer aumentar a quantidade aqui
}
else{
    add_item_to_cart($dbh, $cartID, $itemID, 1);
}
header('Location: ../pages/logedindex.php');
?>