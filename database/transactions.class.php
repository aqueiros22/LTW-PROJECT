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
  
  function create_transaction(PDO $db, int $_BuyerID, int $_ItemID, float $_TransactionAmount): void {
      $stmt = $db->prepare('INSERT INTO Transactions (_BuyerID, _ItemID, _TransactionAmount) VALUES (?, ?, ?)');
      $stmt->execute([$_BuyerID, $_ItemID, $_TransactionAmount]);
  }
  
  function get_transaction_id(PDO $db, int $_BuyerID, int $_ItemID): int {
      $stmt = $db->prepare('SELECT _TransactionID FROM Transactions WHERE _BuyerID = ? AND _ItemID = ?');
      $stmt->execute([$_BuyerID, $_ItemID]);
      return $stmt->fetch()['_TransactionID'];
  }

  function clean_all_transactions(PDO $db): void {
      $stmt = $db->prepare('DELETE FROM Transactions');
      $stmt->execute();
  }
  
?>