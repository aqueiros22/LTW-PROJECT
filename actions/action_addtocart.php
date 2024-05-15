<?php

declare(strict_types = 1);

session_start();

require_once('../database/connection.db.php');
require_once('../database/items.class.php');
require_once('../database/shoppingcart.class.php');

$dbh = getDatabaseConnection();

$itemID = $_POST['itemID'];
$itemID = intval($itemID);
$cartID = $_SESSION['_Username'];

if(verify_if_item_exists_in_cart($dbh, $cartID, $itemID)) {
    remove_item_from_cart($dbh, $cartID, $itemID);;
    $buttonHtml = '<button class="add-to-cart" data-item-id="' . $itemID . '">Add to cart</button>';
    echo json_encode(['status' => 'success', 'message' => 'Item removed from cart', 'button_html' => $buttonHtml]);
} else {
    if(verify_if_buyer_its_owner_of_the_item($dbh, $cartID, $itemID)) {
        echo json_encode(['status' => 'error', 'message' => 'Buyer is owner of the item']);
    } else {
        add_item_to_cart($dbh, $cartID, $itemID, 1);
        $buttonHtml = '<button class="remove-from-cart" data-item-id="' . $itemID . '">Remove from cart</button>';
        echo json_encode(['status' => 'success', 'message' => 'Item added to cart', 'button_html' => $buttonHtml]);
    }
}
?>
