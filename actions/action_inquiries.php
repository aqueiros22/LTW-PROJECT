<?php
declare(strict_types = 1);

session_start();

require_once('../database/inquiries.class.php');
require_once('../database/users.class.php');
require_once('../database/items.class.php');
$dbh = getDatabaseConnection();

$sellerID = intval($_POST['sellerID']);
$itemID = intval($_POST['itemID']);
$buyerID = intval($_POST['buyerID']);
$message = $_POST['message'];


if(verify_message_to_yourself($dbh, $sellerID, $buyerID)) {
    $_SESSION['messageToYourself'] = true;
} else {
    $_SESSION['messageToYourself'] = false;
    add_inquiry($dbh, $sellerID, $buyerID, $itemID, $message);
}



header('Location: ../pages/logedindex.php');

