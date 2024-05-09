<?php
  declare(strict_types = 1);

  class ShippingForm {

    public int $_TransactionID;
    public string $_ShippingAddress;
    public date $_ShippingDate;

    public function __construct(int $_TransactionID, string $_ShippingAddress, date $_ShippingDate)
    {
      $this->_TransactionID = $_TransactionID;
      $this->_ShippingAdress= $_ShippingAdress;
      $this->_ShippingDate= $_ShippingDate;
    }
  }

  
  function create_shipping_form(PDO $db, int $_TransactionID, string $_ShippingAddress): void {
      $currentDate = date('Y-m-d');
      $stmt = $db->prepare('INSERT INTO ShippingForms (_TransactionID, _ShippingAddress, _ShippingDate) VALUES (?, ?, ?)');
      $stmt->execute([$_TransactionID, $_ShippingAddress, $currentDate]);
  }
  
  
  function clean_all_shipping_form(PDO $db): void {
      $stmt = $db->prepare('DELETE FROM ShippingForms');
      $stmt->execute();
  }

?>
