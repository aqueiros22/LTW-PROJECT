<?php
declare(strict_types = 1);
session_start();
require_once('../database/items.class.php');
require_once('../database/connection.db.php');
require_once('../database/transactions.class.php');
require_once('../database/shippingform.class.php');
$dbh = getDatabaseConnection();
$tradeId = $_POST['trade_id'];
$tradeResponse = $_POST['response_message'];
$tradeId = intval($tradeId);
$address2 = $_POST['address'];
$user = $_SESSION['_Username'];



if ($tradeResponse == 'accept') {
    $trade = getTrade($dbh, $tradeId); 
    $offeredItemId = $trade['_OfferedItemID'];
    $requestedItemId = $trade['_RequestedItemID'];
    $address1 = $trade['_Adress'];
    $offeredItemId = intval($offeredItemId);
    $requestedItemId = intval($requestedItemId);
    removeItem($dbh, $offeredItemId);
    removeItem($dbh, $requestedItemId);
    create_transaction($dbh, intval($trade['_ReceiverId']), $offeredItemId, floatval('0'));
    $transactionID = get_transaction_id($dbh, intval($trade['_ReceiverId']), $offeredItemId);
    create_transaction($dbh, intval($trade['_ProposerID']), $requestedItemId, floatval('0'));
    $transactionID2 = get_transaction_id($dbh, intval($trade['_ProposerID']), $requestedItemId);
    create_shipping_form($dbh, $transactionID, $address2);
    create_shipping_form($dbh, $transactionID2, $address1);
}

updateTradeStatus($dbh, $tradeId, $tradeResponse);

header('Location: ../pages/my_trades.php');
?>