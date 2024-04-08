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
?>
