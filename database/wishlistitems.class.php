<?php
  declare(strict_types = 1);

  class WishListItem {

    public int $_WishlistID;
    public int $_ItemID;

    public function __construct(int $_WishlistID, int $_ItemID)
    {
      $this->_WishlistID = $_WishlistID;
      $this->_ItemID= $_ItemID;
    }
  }
?>
