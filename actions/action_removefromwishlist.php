<?php

declare(strict_types = 1);

session_start();

require_once('../database/users.class.php');
require_once('../database/wishlist.class.php'); // Make sure this file contains the wishlist functions
$dbh = getDatabaseConnection();

$itemID = $_POST['itemID'];
$itemID = intval($itemID);
$wishlistID = $_SESSION['_Username'];


remove_item_from_wishlist($dbh, $wishlistID, $itemID);


header('Location: ../pages/wishlist.php');