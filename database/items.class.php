<?php
  declare(strict_types = 1);

  class Item {

    public int $_ItemID;
    public int $_SellerID;
    public string $_Category;
    public string $_Brand;
    public string $_Model;
    public string $_Size;
    public string $_Condition;
    public float $_Price;
    public int $_Quantity;
    public string $_Description;

    public function __construct(int $_ItemID, int $_SellerID, string $_Category, string $_Brand, string $_Model, string $_Size, string $_Condition, float $_Price, int $_Quantity, string $_Description)
    { 
        $this->_ItemID = $_ItemID;
        $this->_SellerId = $_SellerID;
        $this->_Category = $_Category;
        $this->_Brand = $_Brand;
        $this->_Model = $_Model;
        $this->_Size = $_Size;
        $this->_Condition = $_Condition;
        $this->_Price = $_Price;
        $this->_Quantity = $_Quantity;
        $this->_Description = $_Description;
    }

  }
?>

<?php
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
?>