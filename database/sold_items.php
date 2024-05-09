<?php
declare(strict_types = 1);

function get_my_sold_items(PDO $db, int $SellerID) {
    $stmt = $db->prepare('SELECT ShippingForms._TransactionID, ShippingForms._ShippingAddress, ShippingForms._ShippingDate, Items.*, Buyer._Username as BuyerUsername, Seller._Username as SellerUsername 
                          FROM ShippingForms
                          INNER JOIN Transactions ON ShippingForms._TransactionID = Transactions._TransactionID
                          INNER JOIN Items ON Transactions._ItemID = Items._ItemID
                          INNER JOIN Users as Seller ON Items._SellerID = Seller._UserID
                          INNER JOIN Users as Buyer ON Transactions._BuyerID = Buyer._UserID
                          WHERE Items._SellerID = ?');
    $stmt->execute([$SellerID]);

    $items = array();
    while ($item = $stmt->fetch()) {
      $items[] = array(
        'TransactionID' => $item['_TransactionID'],
        'ShippingAddress' => $item['_ShippingAddress'],
        'ShippingDate' => $item['_ShippingDate'],
        'ItemID' => $item['_ItemID'],
        'SellerID' => $item['_SellerID'],
        'Category' => $item['_Category'],
        'Brand' => $item['_Brand'],
        'Model' => $item['_Model'],
        'Size' => $item['_Size'],
        'Condition' => $item['_Condition'],
        'Price' => $item['_Price'],
        'BuyerUsername' => $item['BuyerUsername'],
        'SellerUsername' => $item['SellerUsername'],
      );
    }
    return $items;
}


function add_sold_item(PDO $db, $itemID, $buyerID) {
    // Primeiro, obtenha os detalhes do item da tabela Items
    $stmt = $db->prepare('SELECT _SellerID, _Category, _Brand, _Model, _Size, _Condition, _Price, _Quantity, _Description FROM Items WHERE _ItemID = ?');
    $stmt->execute([$itemID]);
    $item = $stmt->fetch();

    // Em seguida, insira os detalhes do item na tabela Sold_Items
    $stmt = $db->prepare('INSERT INTO Sold_Items (_ItemID, _SellerID, _BuyerID, _Category, _Brand, _Model, _Size, _Condition, _Price, _Quantity, _Description) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
    $stmt->execute([$itemID, $item['_SellerID'], $buyerID, $item['_Category'], $item['_Brand'], $item['_Model'], $item['_Size'], $item['_Condition'], $item['_Price'], $item['_Quantity'], $item['_Description']]);

}

?>