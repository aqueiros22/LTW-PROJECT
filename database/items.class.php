<?php

declare(strict_types=1);


function verify_if_item_exist(PDO $db, string $brand, string $model, string $description, int $seller, string $image): bool {
    $stmt = $db->prepare('SELECT * FROM Items WHERE  _Brand = ? AND _Model = ? AND _Description = ? AND _SellerID = ? AND _ImageURL = ?');
    $stmt->execute([$brand, $model, $description, $seller, $image]);
    return $stmt->fetch() !== false;
}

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


  function proposeTrade(PDO $db, int $proposerId, int $receiverId, int $offeredItemId, int $requestedItemId, string $address): bool {
      $stmt = $db->prepare("INSERT INTO Trades (_ProposerID, _ReceiverID, _OfferedItemID, _RequestedItemID, _Adress) VALUES (?, ?, ?, ?, ?)");
  
      $stmt->execute([$proposerId, $receiverId, $offeredItemId, $requestedItemId, $address]);
 
  
      if ($stmt->rowCount() > 0) {
          return true;
      } else {
          return false;
      }
  }



function getItemImage(PDO $db, int $id): string {
    $stmt = $db->prepare('SELECT _ImageURL FROM Items WHERE _ItemID = ?');
    $stmt->execute([$id]);
    return $stmt->fetchColumn();
}

function getReceivedTrades(PDO $db, int $userId) {
    $stmt = $db->prepare("SELECT * FROM Trades WHERE _ReceiverID = ?");
    $stmt->execute([$userId]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}



function drawTrades(PDO $db, array $trades) {
    echo '<table class="trades-table">';
    echo '<tr>
            <th class="header">Trade ID</th>
            <th class="header">Proposer username</th>
            <th class="header">Receiver username</th>
            <th class="header">Offered Item</th>
            <th class="header">Requested Item</th>
            <th class="header">Trade Status</th>
          </tr>';

    foreach ($trades as $trade) {
        if ($trade['_TradeStatus'] != 'Pending') {
            continue;
        }
        echo '<tr>';
        echo '<td>' . $trade['_TradeID'] . '</td>';
        echo '<td>' . getUsernameFromId($db, $trade['_ProposerID']) . '</td>';
        echo '<td>' . getUsernameFromId($db, $trade['_ReceiverID']) . '</td>';
        echo '<td><img src="' . getItemImageUrl($db, $trade['_OfferedItemID']) . '" alt="Offered Item Image"></td>';
        echo '<td><img src="' . getItemImageUrl($db, $trade['_RequestedItemID']) . '" alt="Requested Item Image"></td>';
        echo '<td>' . $trade['_TradeStatus'] . '</td>';
        echo '</tr>';
    }

    echo '</table>';
}



function getTrade(PDO $db, int $tradeId): array {
    $stmt = $db->prepare('SELECT * FROM Trades WHERE _TradeID = ?');
    $stmt->execute([$tradeId]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function updateTradeStatus(PDO $db, int $tradeId, string $status): bool {
    $stmt = $db->prepare('UPDATE Trades SET _TradeStatus = ? WHERE _TradeID = ?');
    $stmt->execute([$status, $tradeId]);
    return $stmt->rowCount() > 0;
}


function drawProposedTrades(PDO $db, int $userId) {

    $stmt = $db->prepare('SELECT * FROM Trades WHERE _ProposerID = ?');
    $stmt->execute([$userId]);
    $proposedTrades = $stmt->fetchAll();

?>
    <table class="styled-table">
    <tr>
        <th>Trade ID</th>
        <th>Proposed to</th>
        <th>Status</th>
        <th>Offered Item</th>
        <th>Requested Item</th>
    </tr>
    <?php foreach ($proposedTrades as $trade): ?>
        <tr>
            <td><?= htmlspecialchars(strval($trade['_TradeID'])) ?></td>
            <td><?= htmlspecialchars(strval($trade['_ReceiverID'])) ?></td>
            <td><?= htmlspecialchars(strval($trade['_TradeStatus'])) ?></td>
            <td><img src="<?= htmlspecialchars(getItemImage($db, $trade['_OfferedItemID'])) ?>" alt="Offered Item Image"></td>
            <td><img src="<?= htmlspecialchars(getItemImage($db, $trade['_RequestedItemID'])) ?>" alt="Requested Item Image"></td>
        </tr>
    <?php endforeach; ?>
</table>
<?php
}

function getItemImageURL(PDO $db, int $id): string {
    $stmt = $db->prepare('SELECT _ImageURL FROM Items WHERE _ItemID = ?');
    $stmt->execute([$id]);
    $result = $stmt->fetchColumn();
    return $result !== false ? $result : '';
}



function getUsernameFromId(PDO $db, int $userId): string {
    $stmt = $db->prepare('SELECT _Username FROM Users WHERE _UserID = ?');
    $stmt->execute([$userId]);
    $result = $stmt->fetchColumn();
    return $result !== false ? $result : '';
}


?>
