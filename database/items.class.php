<?php
  declare(strict_types = 1);

  function getItems(PDO $db, int $count) {
    $stmt = $db->prepare('SELECT _ItemID, _SellerID, _Category, _Brand, _Model, _Size, _Condition, _Price, _Quantity, _Description FROM Items LIMIT ?');
    $stmt->bindValue(1, $count, PDO::PARAM_INT);
    $stmt->execute();

    $items = array();
    while ($item = $stmt->fetch()) {
      $items[] = array(
      'id' => $item['_ItemID'], 
      'seller' => $item['_SellerID'],
      'category' => $item['_Category'],
      'brand' => $item['_Brand'],
      'model' => $item['_Model'],
      'size' => $item['_Size'],
      'condition' => $item['_Condition'],
      'price' => $item['_Price'],
      'quantity' => $item['_Quantity'],
      'description' => $item['_Description'],
      );
    }

    return $items;
  }

  function getItem(PDO $db, int $id) : array {
    $stmt = $db->prepare('SELECT _ItemID, _SellerID, _Category, _Brand, _Model, _Size, _Condition, _Price, _Quantity, _Description FROM Items WHERE _ItemID = ?');
    $stmt->execute(array($id));

    $item = $stmt->fetch();

    return array(
      'id' => $item['_ItemID'], 
      'seller' => $item['_SellerID'],
      'category' => $item['_Category'],
      'brand' => $item['_Brand'],
      'model' => $item['_Model'],
      'size' => $item['_Size'],
      'condition' => $item['_Condition'],
      'price' => $item['_Price'],
      'quantity' => $item['_Quantity'],
      'description' => $item['_Description'],
    );
  }
?>