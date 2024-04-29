<?php

declare(strict_types = 1);

session_start();

require_once('../database/users.class.php');
require_once('../database/shoppingcart.class.php');
$dbh = getDatabaseConnection();

$cartID = $_SESSION['_UserID'];
if(isset($_SESSION['_CartID']) && verify_if_cart_exists($dbh, $_SESSION['_CartID'])) {
    $cartID = $_SESSION['_CartID'];
}
else if(isset($_SESSION['_UserID'])){
    $cartID = create_cart($dbh, $_SESSION['_UserID']);
    $_SESSION['_CartID'] = $cartID;
}
$cartID = intval($cartID);
$itemID = $_POST['itemID'];
$itemID = intval($itemID);

    add_item_to_cart($dbh, $cartID, $itemID, 1);
   $_SESSION['message'] = 'Item added to cart.';


header('Location: ../pages/logedindex.php');
exit();
?>