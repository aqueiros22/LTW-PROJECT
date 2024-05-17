<?php
  declare(strict_types = 1);

  //envia uma mensagem para o vendedor (buyer -> seller )
  function add_inquiry(PDO $db, int $_SellerID, int $_BuyerID, int $_ItemID, string $_MessageBuyer): void {
    $stmt = $db->prepare('INSERT INTO Inquiries (_SellerID, _BuyerID, _ItemID, _MessageBuyer) VALUES (?, ?, ?, ?)');
    $stmt->execute([$_SellerID, $_BuyerID, $_ItemID, $_MessageBuyer]);
  }
  
  function verify_message_to_yourself(PDO $db, int $_SellerID, int $_BuyerID): bool {
    return $_SellerID === $_BuyerID;
}

// Inquiries são mensagens para o vendedor, ou seja, o userID tem que ser o vendedor
function getMyInquiries(PDO $db, int $userID){
    $stmt = $db->prepare('SELECT Inquiries._InquiryID, Seller._Username as SellerUsername, Buyer._Username as BuyerUsername, Item._Brand as ItemBrand , _MessageBuyer,_MessageSeller , _InquiryDate 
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
        '_MessageBuyer' => $inquiry['_MessageBuyer'],
        '_MessageSeller' => $inquiry['_MessageSeller'],
        '_InquiryDate' => $inquiry['_InquiryDate']
        );
    }

    return $inquiries;
}


function get_requirie(PDO $db, int $_InquiryID) {
    $stmt = $db->prepare('SELECT _InquiryID, _SellerID, _BuyerID, _ItemID, _MessageBuyer, _MessageSeller, _InquiryDate FROM Inquiries WHERE _InquiryID = ?');
    $stmt->execute([$_InquiryID]);

    $inquiry = $stmt->fetch();
    if ($inquiry){
      return array(
        '_InquiryID' => $inquiry['_InquiryID'],
        '_SellerID' => $inquiry['_SellerID'],
        '_BuyerID' => $inquiry['_BuyerID'],
        '_ItemID' => $inquiry['_ItemID'],
        '_InquiryDate' => $inquiry['_InquiryDate'],
        '_MessageBuyer' => $inquiry['_MessageBuyer'],
        '_MessageSeller' => $inquiry['_MessageSeller']
      );
    }
    else {
      return null;
    }
}

function respond_inquiry(PDO $db, int $_InquiryID, int $_UserID, string $_Message) {
    $inquiry = get_requirie($db, $_InquiryID);
    if ($inquiry['_BuyerID'] == $_UserID) {
        $stmt = $db->prepare('UPDATE Inquiries SET _MessageBuyer = ? WHERE _InquiryID = ?');
    } else if ($inquiry['_SellerID'] == $_UserID) {
        $stmt = $db->prepare('UPDATE Inquiries SET _MessageSeller = ? WHERE _InquiryID = ?');
    } else {
        throw new Exception("User ID does not match buyer or seller in inquiry");
    }
    $stmt->execute([$_Message, $_InquiryID]);
}



function getRespondedInquiries(PDO $db, int $userID){

    $stmt = $db->prepare('SELECT Inquiries._InquiryID, Seller._Username as SellerUsername, Buyer._Username as BuyerUsername, Item._Brand as ItemBrand , _MessageBuyer, _MessageSeller , _InquiryDate 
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
        '_InquiryDate' => $inquiry['_InquiryDate'],
        '_MessageBuyer' => $inquiry['_MessageBuyer'],
        '_MessageSeller' => $inquiry['_MessageSeller']
        );
    }

    return $inquiries;
}
  

function delete_inquiry(PDO $db, int $_InquiryID) : bool {
    $stmt = $db->prepare('DELETE FROM Inquiries WHERE _InquiryID = ?');
    return $stmt->execute([$_InquiryID]);
}


function verify_if_i_am_buyer(PDO $db, int $_InquiryID, int $_UserID): bool {
    $stmt = $db->prepare('SELECT _BuyerID FROM Inquiries WHERE _InquiryID = ?');
    $stmt->execute([$_InquiryID]);
    $buyerID = $stmt->fetch();
    return $buyerID['_BuyerID'] == $_UserID;
}