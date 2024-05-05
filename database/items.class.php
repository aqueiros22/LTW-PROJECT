<?php

declare(strict_types=1);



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

  function getItem(PDO $db, int $id) {
      $stmt = $db->prepare('SELECT _ItemID, _SellerID, _Category, _Brand, _Model, _Size, _Condition, _Price, _Quantity, _Description FROM Items WHERE _ItemID = ?');
      $stmt->execute(array($id));
  
      $item = $stmt->fetch();
  
      if ($item) {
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
      } else {
          return null;
      }
  }

  function add_item(PDO $db, string $_Category, string $_Brand, string $_Model, string $_Size, string $_Condition, float $_Price, int $_Quantity, string $_Description): void {
    $stmt = $db->prepare('INSERT INTO Items (_Category, _Brand, _Model, _Size, _Condition, _Price, _Quantity, _Description) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
    $stmt->execute([$_Category, $_Brand, $_Model, $_Size, $_Condition, $_Price, $_Quantity, $_Description]);
  }


  function getMyItems(PDO $db, int $seller) {
    $stmt = $db->prepare('SELECT _ItemID, _SellerID, _Category, _Brand, _Model, _Size, _Condition, _Price, _Quantity, _Description FROM Items WHERE _SellerID = ?');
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