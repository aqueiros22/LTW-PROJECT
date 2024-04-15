<?php
  declare(strict_types = 1);

  function getDatabaseConnection() : PDO {
    $db = new PDO('sqlite:' . __DIR__ . '/../database/database.db');
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    return $db;
  }
?>
  <?php
  function resetDatabase($db) {
    $db->exec('DROP TABLE IF EXISTS Items');
    $db->exec('CREATE TABLE Items (_ItemID INTEGER PRIMARY KEY, _SellerID INTEGER, _Category TEXT, _Brand TEXT, _Model TEXT, _Size TEXT, _Condition TEXT, _Price REAL, _Quantity INTEGER, _Description TEXT)');

    $stmt = $db->prepare('INSERT INTO Items (_SellerID, _Category, _Brand, _Model, _Size, _Condition, _Price, _Quantity, _Description) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');

    $stmt->execute([1, 'Shoes', 'Nike', 'Air Max', '10', 'New', 100.00, 10, 'New Nike Air Max']);
    $stmt->execute([2, 'Shoes', 'Adidas', 'Superstar', '9', 'Used', 50.00, 5, 'Used Adidas Superstar']);
    $stmt->execute([3, 'Shoes', 'Vans', 'Old Skool', '8', 'New', 60.00, 3, 'New Vans Old Skool']);
    $stmt->execute([4, 'Shoes', 'Converse', 'Chuck Taylor', '7', 'Used', 40.00, 2, 'Used Converse Chuck Taylor']);
    $stmt->execute([5, 'Shoes', 'Puma', 'Suede', '6', 'New', 70.00, 1, 'New Puma Suede']);
        $stmt->execute([6, 'Shoes', 'Reebok', 'Classic', '5', 'Used', 30.00, 4, 'Used Reebok Classic']);
  }
  ?>