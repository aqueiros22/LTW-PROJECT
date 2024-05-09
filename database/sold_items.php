<?php
declare(strict_types = 1);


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

<?php
function get_my_sold_items(PDO $db, int $SellerID) {
    $stmt = $db->prepare('SELECT t._TransactionID, sf._ShippingAddress, sf._ShippingDate, si._ItemID, si._SellerID, si._Category, si._Brand, si._Model, si._Size, si._Condition, si._Price, b._Username as BuyerUsername, s._Username as SellerUsername FROM Sold_Items si INNER JOIN Users b ON si._BuyerID = b._UserID INNER JOIN Users s ON si._SellerID = s._UserID INNER JOIN Transactions t ON si._ItemID = t._ItemID INNER JOIN ShippingForms sf ON t._TransactionID = sf._TransactionID WHERE si._SellerID = ?');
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
?>