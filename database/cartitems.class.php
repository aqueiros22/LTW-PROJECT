<?php
  declare(strict_types = 1);

  class CartItem {

    public int $_CartID;
    public int $_ItemID;
    public int $_Quantity;

    public function __construct(int $_CartID, int $_ItemID, int $_Quantity)
    {
      $this->_CartID = $_CartID;
      $this->_ItemID= $_ItemID;
      $this->_Quantity= $_Quantity;
    }
  }
?>
