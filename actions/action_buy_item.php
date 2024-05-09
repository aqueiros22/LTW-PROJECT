<?php

session_start();
require_once('../database/connection.db.php');
require_once('../database/shoppingcart.class.php');
require_once('../database/wishlist.class.php');
require_once('../database/items.class.php');
require_once('../database/transactions.class.php');
require_once('../database/shippingform.class.php');
require_once('../database/sold_items.php');

$dbh = getDatabaseConnection();
$itemID = $_POST['itemID'];
$itemID = intval($itemID);
$buyerID = $_SESSION['_Username'];
$address = $_POST['address'];

create_transaction($dbh, $buyerID, $itemID, get_item_price($dbh, $itemID));
$transactionID = get_transaction_id($dbh, $buyerID, $itemID);
create_shipping_form($dbh, $transactionID, $address);
remove_item_from_cart($dbh, $buyerID, $itemID);
remove_item_from_wishlist($dbh, $buyerID, $itemID);

add_sold_item($dbh, $itemID, $buyerID);

removeItem($dbh, $itemID);


header('Location: ../pages/checkout.php');
?>