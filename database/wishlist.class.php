<?php
function add_item_to_wishlist(PDO $dbh, int $wishlistID, int $itemID): void
{

    $stmt = $dbh->prepare('INSERT INTO WishlistItems (_WishlistID, _ItemID) VALUES (?, ?)');


    $stmt->execute([$wishlistID, $itemID]);
}

function create_wishlist(PDO $dbh, int $userID): int
{

    $stmt = $dbh->prepare('INSERT INTO Wishlist (_UserID) VALUES (?)');

    $stmt->execute([$userID]);

    return $dbh->lastInsertId();
}

function verify_if_item_exists_in_wishlist(PDO $dbh, int $wishlistID, int $itemID): bool
{

    $stmt = $dbh->prepare('SELECT * FROM WishlistItems WHERE _WishlistID = ? AND _ItemID = ?');

    $stmt->execute([$wishlistID, $itemID]);

    $row = $stmt->fetch();

    return $row !== false;
}

function getWishlistItems(PDO $dbh, int $wishlistID): array
{

    $stmt = $dbh->prepare('SELECT _ItemID FROM WishlistItems WHERE _WishlistID = ?');


    $stmt->execute([$wishlistID]);
    $wishItems = $stmt->fetchAll();

    $items = array();
    
    foreach ($wishItems as $wishItem){
        $item = getItem($dbh, $wishItem['_ItemID']);
        if($item != null){
            $items[] = $item;
        }
    }
    return $items;
}
function verify_if_wishlist_exists(PDO $dbh, int $userID): bool
{
    $stmt = $dbh->prepare('SELECT * FROM Wishlist WHERE _UserID = ?');

    $stmt->execute([$userID]);
    $row = $stmt->fetch();

    return $row !== false;
}

function remove_item_from_wishlist(PDO $dbh, int $wishlistID, int $itemID): void
{

    $stmt = $dbh->prepare('DELETE FROM WishlistItems WHERE _WishlistID = ? AND _ItemID = ?');

    $stmt->execute([$wishlistID, $itemID]);
}


function verify_if_buyer_its_owner_of_the_item_W(PDO $dbh, int $userID, int $itemID): bool
{

    $stmt = $dbh->prepare('SELECT * FROM Items WHERE _ItemID = ? AND _SellerID = ?');

    $stmt->execute([$itemID, $userID]);

    $row = $stmt->fetch();

    return $row !== false;
}
?>