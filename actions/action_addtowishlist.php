<?php

declare(strict_types = 1);

session_start();

require_once('../database/users.class.php');
require_once('../database/items.class.php');
require_once('../database/wishlist.class.php'); // Make sure this file contains the wishlist functions
$dbh = getDatabaseConnection();

$itemID = $_POST['itemID'];
$itemID = intval($itemID);
$wishlistID = $_SESSION['_Username'];

if(verify_if_item_exists_in_wishlist($dbh, $wishlistID, $itemID)) {
    echo json_encode(['status' => 'error', 'message' => 'Item already exists in wish']);
    $_SESSION['itemExistsW'] = true;
} else {
    if(verify_if_buyer_its_owner_of_the_item_W($dbh, $wishlistID, $itemID) ){
        echo json_encode(['status' => 'error', 'message' => 'Buyer is owner of the item']);
    } else {
        add_item_to_wishlist($dbh, $wishlistID, $itemID);
        echo json_encode(['status' => 'success', 'message' => 'Item added to wishlist']);

    }
}


?>