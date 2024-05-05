<?php

session_start();
require_once('../database/connection.db.php');
require_once('../database/shoppingcart.class.php');
require_once('../database/wishlist.class.php');
require_once('../database/items.class.php');
require_once('../database/transactions.class.php');

$dbh = getDatabaseConnection();
$itemID = $_POST['itemID'];
$itemID = intval($itemID);
$buyerID = $_SESSION['_Username'];


create_transaction($dbh, $buyerID, $itemID, get_item_price($dbh, $itemID));
remove_item_from_cart($dbh, $buyerID, $itemID);
remove_item_from_wishlist($dbh, $buyerID, $itemID);
removeItem($dbh, $itemID);


header('Location: ../pages/checkout.php');
?>