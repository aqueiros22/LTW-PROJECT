<?php

declare(strict_types = 1);

session_start();

require_once('../database/users.class.php');
require_once('../database/items.class.php');
require_once('../database/wishlist.class.php');
$dbh = getDatabaseConnection();

$itemID = $_POST['itemID'];
$itemID = intval($itemID);
$wishlistID = $_SESSION['_Username'];

if(verify_if_item_exists_in_wishlist($dbh, $wishlistID, $itemID)) {
    remove_item_from_wishlist($dbh, $wishlistID, $itemID);;
    $buttonHtml = '<button class="add-to-wishlist" data-item-id="' . $itemID . '">Add to cart</button>';
    echo json_encode(['status' => 'success', 'message' => 'Item removed from wishlist', 'button_html' => $buttonHtml]);
} else {
    if(verify_if_buyer_its_owner_of_the_item_W($dbh, $wishlistID, $itemID) ){
        echo json_encode(['status' => 'error', 'message' => 'Buyer is owner of the item']);
    } else {
        add_item_to_wishlist($dbh, $wishlistID, $itemID);
        $buttonHtml = '<button class="remove-from-wishlist" data-item-id="' . $itemID . '">Remove from cart</button>';
        echo json_encode(['status' => 'success', 'message' => 'Item added to wishlist', 'button_html' => $buttonHtml]);

    }
}


?>