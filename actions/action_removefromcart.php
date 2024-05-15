<?php

declare(strict_types = 1);

session_start();

require_once('../database/users.class.php');
require_once('../database/shoppingcart.class.php');
require_once('../database/connection.db.php');
$dbh = getDatabaseConnection();

$itemID = $_POST['itemID'];
$itemID = intval($itemID);
$cartID = $_SESSION['_Username'];


remove_item_from_cart($dbh, $cartID, $itemID);

header('Location: ../pages/cart.php');

?>