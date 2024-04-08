<?php
  declare(strict_types = 1);

  class WishList {

    public int $_WishlistID;
    public int $_UserID;

    public function __construct(int $_WishlistID, int $_UserID)
    {
      $this->_WishlistID = $_WishlistID;
      $this->_UserID= $_UserID;
    }
  }
?>