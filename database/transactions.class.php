<?php
  declare(strict_types = 1);

  class Transaction {

    public int $_TransactionID;
    public int $_BuyerID;
    public int $_ItemID;
    public date $_TransactionDate;
    public float $_TransactionAmount;

    public function __construct(int $_TransactionID, int $_BuyerID, int $_ItemID, date $_TransactionDate, float $_TransactionAmount)
    {
      $this->_TransactionID = $_TransactionID;
      $this->_BuyerID = $_BuyerID;
      $this->_ItemID= $_ItemID;
      $this->_TransactionDate = $_TransactionDate;
      $this->_TransactionAmount = $_TransactionAmount;
    }
  }
?>