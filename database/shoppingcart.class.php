<?php
function add_item_to_cart(PDO $dbh, int $cartID, int $itemID, int $quantity): void
{
 
    $stmt = $dbh->prepare('INSERT INTO CartItems (_CartID, _ItemID, _Quantity) VALUES (?, ?, ?)');

    $stmt->execute([$cartID, $itemID, $quantity]);
}

function create_cart(PDO $dbh, int $userID): int
{

    $stmt = $dbh->prepare('INSERT INTO ShoppingCart (_UserID) VALUES (?)');

    $stmt->execute([$userID]);

    
    return $dbh->lastInsertId();
}

function verify_if_item_exists_in_cart(PDO $dbh, int $cartID, int $itemID): bool
{

    $stmt = $dbh->prepare('SELECT * FROM CartItems WHERE _CartID = ? AND _ItemID = ?');


    $stmt->execute([$cartID, $itemID]);
    $row = $stmt->fetch();

    return $row !== false;
}

function verify_if_cart_exists(PDO $dbh, int $cartID): bool
{
    $stmt = $dbh->prepare('SELECT * FROM ShoppingCart WHERE _UserID = ?');

    $stmt->execute([$cartID]);


    $row = $stmt->fetch();

    return $row !== false;
}


function getCartItems(PDO $dbh, int $cartID): array
{
    $stmt = $dbh->prepare('SELECT _ItemID FROM CartItems WHERE _CartID = ?');

    $stmt->execute([$cartID]);

    $cartItems = $stmt->fetchAll();

    $items = array();
    foreach ($cartItems as $cartItem) {
        $item = getItem($dbh, $cartItem['_ItemID']);
        if ($item !== null) {
            $items[] = $item;
        }
    }

    return $items;
}


function remove_item_from_cart(PDO $dbh, int $cartID, int $itemID): void
{
    $stmt = $dbh->prepare('DELETE FROM CartItems WHERE _CartID = ? AND _ItemID = ?');

    $stmt->execute([$cartID, $itemID]);
}


function verify_if_buyer_its_owner_of_the_item(PDO $dbh, int $userID, int $itemID): bool
{
    $stmt = $dbh->prepare('SELECT * FROM Items WHERE _ItemID = ? AND _SellerID = ?');

    $stmt->execute([$itemID, $userID]);

    $row = $stmt->fetch();

    return $row !== false;
}
?>
