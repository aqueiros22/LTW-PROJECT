<?php
function add_item_to_cart(PDO $dbh, int $cartID, int $itemID, int $quantity): void
{
    // Prepare a declaração SQL
    $stmt = $dbh->prepare('INSERT INTO CartItems (_CartID, _ItemID, _Quantity) VALUES (?, ?, ?)');

    // Execute a declaração com os valores fornecidos
    $stmt->execute([$cartID, $itemID, $quantity]);
}

function create_cart(PDO $dbh, int $userID): int
{
    // Prepare a declaração SQL
    $stmt = $dbh->prepare('INSERT INTO ShoppingCart (_UserID) VALUES (?)');

    // Execute a declaração com o valor fornecido
    $stmt->execute([$userID]);

    // Retorne o ID do carrinho de compras recém-criado
    return $dbh->lastInsertId();
}

function verify_if_item_exists_in_cart(PDO $dbh, int $cartID, int $itemID): bool
{
    // Prepare a declaração SQL
    $stmt = $dbh->prepare('SELECT * FROM CartItems WHERE _CartID = ? AND _ItemID = ?');

    // Execute a declaração com os valores fornecidos
    $stmt->execute([$cartID, $itemID]);

    // Obtenha a linha correspondente
    $row = $stmt->fetch();

    // Verifique se a linha existe
    return $row !== false;
}

function verify_if_cart_exists(PDO $dbh, int $cartID): bool
{
    // Prepare a declaração SQL
    $stmt = $dbh->prepare('SELECT * FROM ShoppingCart WHERE _UserID = ?');

    // Execute a declaração com o valor fornecido
    $stmt->execute([$cartID]);

    // Obtenha a linha correspondente
    $row = $stmt->fetch();

    // Verifique se a linha existe
    return $row !== false;
}


function getCartItems(PDO $dbh, int $cartID): array
{
    // Prepare a declaração SQL
    $stmt = $dbh->prepare('SELECT _ItemID FROM CartItems WHERE _CartID = ?');

    // Execute a declaração com o valor fornecido
    $stmt->execute([$cartID]);

    // Obtenha todas as linhas correspondentes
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
    // Prepare a declaração SQL
    $stmt = $dbh->prepare('DELETE FROM CartItems WHERE _CartID = ? AND _ItemID = ?');

    // Execute a declaração com os valores fornecidos
    $stmt->execute([$cartID, $itemID]);
}


function verify_if_buyer_its_owner_of_the_item(PDO $dbh, int $userID, int $itemID): bool
{
    // Prepare a declaração SQL
    $stmt = $dbh->prepare('SELECT * FROM Items WHERE _ItemID = ? AND _SellerID = ?');

    // Execute a declaração com os valores fornecidos
    $stmt->execute([$itemID, $userID]);

    // Obtenha a linha correspondente
    $row = $stmt->fetch();

    // Verifique se a linha existe
    return $row !== false;
}
?>
