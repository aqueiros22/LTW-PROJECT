<?php

declare(strict_types=1);


function getItems(PDO $db, string $price, string $condition, string $category, string $size) {
  $query = 'SELECT Items._ItemID, Items._SellerID, Users._Username, Items._Category, Items._Brand, Items._Model, Items._Size, Items._Condition, Items._Price, Items._Quantity, Items._Description, Items._ImageURL FROM Items INNER JOIN Users ON Items._SellerID = Users._UserID WHERE 1=1';
  $params = [];

    if ($price != "-1") {
        $priceRange = explode('-', $price);
        $query .= ' AND _Price >= ? AND _Price <= ?';
        $params[] = $priceRange[0];
        $params[] = $priceRange[1];
    }

    if ($condition != '') {
        $query .= ' AND _Condition = ?';
        $params[] = $condition;
    }

    if ($category != '') {
        $query .= ' AND _Category = ?';
        $params[] = $category;
    }
    if ($size != '') {
        $query .= ' AND _Size = ?';
        $params[] = $size;
    }

    $stmt = $db->prepare($query);
    $stmt->execute($params);

    $items = array();
    while ($item = $stmt->fetch()) {
      $items[] = array(
      'id' => $item['_ItemID'], 
      'sellerid' => $item['_SellerID'], 
      'seller' => $item['_Username'],
      'category' => $item['_Category'],
      'brand' => $item['_Brand'],
      'model' => $item['_Model'],
      'size' => $item['_Size'],
      'condition' => $item['_Condition'],
      'price' => $item['_Price'],
      'quantity' => $item['_Quantity'],
      'description' => $item['_Description'],
      'image' => $item['_ImageURL'],
      );
    }

    return $items;
}

  function getItem(PDO $db, int $id) {
    $stmt = $db->prepare('SELECT Items._ItemID, Items._SellerID, Users._Username, Items._Category, Items._Brand, Items._Model, Items._Size, Items._Condition, Items._Price, Items._Quantity, Items._Description, Items._ImageURL FROM Items INNER JOIN Users ON Items._SellerID = Users._UserID WHERE Items._ItemID = ?');
    $stmt->execute(array($id));
  
      $item = $stmt->fetch();
  
      if ($item) {
          return array(
              'id' => $item['_ItemID'],
              'sellerid' => $item['_SellerID'], 
              'seller' => $item['_Username'],
              'category' => $item['_Category'],
              'brand' => $item['_Brand'],
              'model' => $item['_Model'],
              'size' => $item['_Size'],
              'condition' => $item['_Condition'],
              'price' => $item['_Price'],
              'quantity' => $item['_Quantity'],
              'description' => $item['_Description'],
              'image' => $item['_ImageURL'],
          );
      } else {
          return null;
      }
  }

  function add_item(PDO $db, string $_Category, string $_Brand, string $_Model, string $_Size, string $_Condition, float $_Price, int $_Quantity, string $_Description): void {
    $stmt = $db->prepare('INSERT INTO Items (_Category, _Brand, _Model, _Size, _Condition, _Price, _Quantity, _Description) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
    $stmt->execute([$_Category, $_Brand, $_Model, $_Size, $_Condition, $_Price, $_Quantity, $_Description]);
  }

  function add_item_with_image(PDO $db, string $_Category, string $_Brand, string $_Model, string $_Size, string $_Condition, float $_Price, int $_Quantity, string $_Description, string $_Image): void {
    $stmt = $db->prepare('INSERT INTO Items (_Category, _Brand, _Model, _Size, _Condition, _Price, _Quantity, _Description, _Image) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
    $stmt->execute([$_Category, $_Brand, $_Model, $_Size, $_Condition, $_Price, $_Quantity, $_Description, $_Image]);
  }

  function getMyItems(PDO $db, int $seller) {
    $stmt = $db->prepare('SELECT _ItemID, _SellerID, _Category, _Brand, _Model, _Size, _Condition, _Price, _Quantity, _Description, _ImageURL FROM Items WHERE _SellerID = ?');
    $stmt->execute([$seller]);
  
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
      'image' => $item['_ImageURL'],
      );
    }
  
    return $items;
  }


  function removeItem(PDO $db, int $id): bool {
    $stmt = $db->prepare('DELETE FROM Items WHERE _ItemID = ?');
    $stmt->execute([$id]);
    return $stmt->rowCount() > 0;
  }

  function get_item_price(PDO $db, int $id): float {
    $stmt = $db->prepare('SELECT _Price FROM Items WHERE _ItemID = ?');
    $stmt->execute([$id]);
    return $stmt->fetchColumn();
  }

