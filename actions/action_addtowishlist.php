<?php

declare(strict_types = 1);

session_start();

require_once('../database/users.class.php');
require_once('../database/wishlist.class.php'); // Make sure this file contains the wishlist functions
$dbh = getDatabaseConnection();

$itemID = $_POST['itemID'];
$itemID = intval($itemID);
$wishlistID = $_SESSION['_Username'];

if(verify_if_item_exists_in_wishlist($dbh, $wishlistID, $itemID)) {
    // Set a session variable to indicate that the item is already in the wishlist
    $_SESSION['itemExistsW'] = true;
} else {
    // Add the item to the wishlist
    add_item_to_wishlist($dbh, $wishlistID, $itemID);
    $_SESSION['itemExistsW'] = false;
}

header('Location: ../pages/logedindex.php');

?>