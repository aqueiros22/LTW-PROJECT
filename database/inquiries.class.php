<?php
  declare(strict_types = 1);

  class Inquiry {

    public int $_InquiryID;
    public int $_SellerID;
    public int $_BuyerID;
    public int $_ItemID;
    public string $_Message;
    public date $_InquiryDate;

    public function __construct(int $_InquiryID, int $_SellerID, int $_BuyerID, int $_ItemID, string $_Message, date $_InquiryDate)
    {
      $this->_InquiryID = $_InquiryID;
      $this->_SellerID= $_SellerID;
      $this->_BuyerID= $_BuyerID;
      $this->_ItemID= $_ItemID;
      $this->_Message= $_Message;
      $this->_InquiryDate= $_InquiryDate;
    }
  }
?>
