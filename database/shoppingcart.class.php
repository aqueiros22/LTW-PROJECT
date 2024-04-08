<?php
  declare(strict_types = 1);

  class ShoppingCart {

    public int $_CartID;
    public int $_UserID;

    public function __construct(int $_CartID, int $_UserID)
    {
      $this->_CartID = $_CartID;
      $this->_UserID= $_UserID;
    }
  }
?>
