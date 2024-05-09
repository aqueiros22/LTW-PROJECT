<?php
  declare(strict_types = 1);

  function add_inquiry(PDO $db, int $_SellerID, int $_BuyerID, int $_ItemID, string $_Message): void {
    $stmt = $db->prepare('INSERT INTO Inquiries (_SellerID, _BuyerID, _ItemID, _Message) VALUES (?, ?, ?, ?)');
    $stmt->execute([$_SellerID, $_BuyerID, $_ItemID, $_Message]);
  }
  
  function verify_message_to_yourself(PDO $db, int $_SellerID, int $_BuyerID): bool {
    $stmt = $db->prepare('SELECT _SellerID, _BuyerID FROM Inquiries WHERE _SellerID = ? AND _BuyerID = ?');
    $stmt->execute([$_SellerID, $_BuyerID]);
    return $stmt->fetch() !== false;
  }
  


// Inquiries são mensagens para o vendedor, ou seja, o userID tem que ser o vendedor
function getMyInquiries(PDO $db, int $userID){
    $stmt = $db->prepare('SELECT Inquiries._InquiryID, Seller._Username as SellerUsername, Buyer._Username as BuyerUsername, Item._Brand as ItemBrand , _Message, _InquiryDate 
                          FROM Inquiries 
                          INNER JOIN Users as Seller ON Inquiries._SellerID = Seller._UserID 
                          INNER JOIN Users as Buyer ON Inquiries._BuyerID = Buyer._UserID 
                          INNER JOIN Items as Item ON Inquiries._ItemID = Item._ItemID
                          WHERE Inquiries._SellerID = ?');
    $stmt->execute([$userID]);

    $inquiries = array();
    while ($inquiry = $stmt->fetch()) {
        $inquiries[] = array(

        '_InquiryID' => $inquiry['_InquiryID'],
        '_SellerUsername' => $inquiry['SellerUsername'],
        '_BuyerUsername' => $inquiry['BuyerUsername'],
        '_ItemBrand' => $inquiry['ItemBrand'],
        '_Message' => $inquiry['_Message'],
        '_InquiryDate' => $inquiry['_InquiryDate']
        );
    }

    return $inquiries;
}

function get_requirie(PDO $db, int $_InquiryID) {
    $stmt = $db->prepare('SELECT _InquiryID, _SellerID, _BuyerID, _ItemID, _Message, _InquiryDate FROM Inquiries WHERE _InquiryID = ?');
    $stmt->execute([$_InquiryID]);

    $inquiry = $stmt->fetch();
    if ($inquiry){
      return array(
        '_InquiryID' => $inquiry['_InquiryID'],
        '_SellerID' => $inquiry['_SellerID'],
        '_BuyerID' => $inquiry['_BuyerID'],
        '_ItemID' => $inquiry['_ItemID'],
        '_Message' => $inquiry['_Message'],
        '_InquiryDate' => $inquiry['_InquiryDate']
      );
    }
    else {
      return null;
    }
}



function respond_inquiry(PDO $db, int $_InquiryID, string $_Response) {
    $stmt = $db->prepare('UPDATE Inquiries SET _Message = ? WHERE _InquiryID = ?');
    $stmt->execute([$_Response, $_InquiryID]);
}



function getRespondedInquiries(PDO $db, int $userID){

    $stmt = $db->prepare('SELECT Inquiries._InquiryID, Seller._Username as SellerUsername, Buyer._Username as BuyerUsername, Item._Brand as ItemBrand , _Message, _InquiryDate 
                          FROM Inquiries 
                          INNER JOIN Users as Seller ON Inquiries._SellerID = Seller._UserID 
                          INNER JOIN Users as Buyer ON Inquiries._BuyerID = Buyer._UserID 
                          INNER JOIN Items as Item ON Inquiries._ItemID = Item._ItemID
                          WHERE Inquiries._BuyerID = ?');
    $stmt->execute([$userID]);

    $inquiries = array();
    while ($inquiry = $stmt->fetch()) {
        $inquiries[] = array(

        '_InquiryID' => $inquiry['_InquiryID'],
        '_SellerUsername' => $inquiry['SellerUsername'],
        '_BuyerUsername' => $inquiry['BuyerUsername'],
        '_ItemBrand' => $inquiry['ItemBrand'],
        '_Message' => $inquiry['_Message'],
        '_InquiryDate' => $inquiry['_InquiryDate']
        );
    }

    return $inquiries;
}
  
?>

