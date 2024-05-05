<?php

declare(strict_types = 1);

session_start();

require_once('../database/users.class.php');
require_once('../database/items.class.php');
require_once('../database/shoppingcart.class.php');
$dbh = getDatabaseConnection();

$itemID = $_POST['itemID'];
$itemID = intval($itemID);
$cartID = $_SESSION['_Username'];

if(verify_if_item_exists_in_cart($dbh, $cartID, $itemID)) {
// Set a session variable to indicate that the item is already in the cart
    $_SESSION['itemExists'] = true;
} else {
// Add the item to the cart
if(verify_if_buyer_its_owner_of_the_item($dbh, $cartID, $itemID) ){
    $_SESSION['buyerIsOwner'] = true;
} else {
    $_SESSION['buyerIsOwner'] = false;
    add_item_to_cart($dbh, $cartID, $itemID, 1);
    $_SESSION['itemExists'] = false;
    }
}


header('Location: ../pages/logedindex.php');

?>

