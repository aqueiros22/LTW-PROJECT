<?php
function add_item_to_wishlist(PDO $dbh, int $wishlistID, int $itemID): void
{
    // Prepare the SQL statement
    $stmt = $dbh->prepare('INSERT INTO WishlistItems (_WishlistID, _ItemID) VALUES (?, ?)');

    // Execute the statement with the provided values
    $stmt->execute([$wishlistID, $itemID]);
}

function create_wishlist(PDO $dbh, int $userID): int
{
    // Prepare the SQL statement
    $stmt = $dbh->prepare('INSERT INTO Wishlist (_UserID) VALUES (?)');

    // Execute the statement with the provided value
    $stmt->execute([$userID]);

    // Return the ID of the newly created wishlist
    return $dbh->lastInsertId();
}

function verify_if_item_exists_in_wishlist(PDO $dbh, int $wishlistID, int $itemID): bool
{
    // Prepare the SQL statement
    $stmt = $dbh->prepare('SELECT * FROM WishlistItems WHERE _WishlistID = ? AND _ItemID = ?');

    // Execute the statement with the provided values
    $stmt->execute([$wishlistID, $itemID]);

    // Get the corresponding row
    $row = $stmt->fetch();

    // Check if the row exists
    return $row !== false;
}

function getWishlistItems(PDO $dbh, int $wishlistID): array
{
    // Prepare the SQL statement
    $stmt = $dbh->prepare('SELECT * FROM WishlistItems WHERE _WishlistID = ?');

    // Execute the statement with the provided value
    $stmt->execute([$wishlistID]);

    // Get all the corresponding rows
    return $stmt->fetchAll();
}
function verify_if_wishlist_exists(PDO $dbh, int $userID): bool
{
    // Prepare the SQL statement
    $stmt = $dbh->prepare('SELECT * FROM Wishlist WHERE _UserID = ?');

    // Execute the statement with the provided value
    $stmt->execute([$userID]);

    // Get the corresponding row
    $row = $stmt->fetch();

    // Check if the row exists
    return $row !== false;
}
?>