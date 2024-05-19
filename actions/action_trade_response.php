<?php
declare(strict_types = 1);
session_start();
require_once('../database/items.class.php');
require_once('../database/connection.db.php');
$dbh = getDatabaseConnection();
$tradeId = $_POST['trade_id'];
$tradeResponse = $_POST['response_message'];
$tradeId = intval($tradeId);

if ($tradeResponse == 'accept') {
    $trade = getTrade($dbh, $tradeId); 
    $offeredItemId = $trade['_OfferedItemID'];
    $requestedItemId = $trade['_RequestedItemID'];
    $offeredItemId = intval($offeredItemId);
    $requestedItemId = intval($requestedItemId);
    removeItem($dbh, $offeredItemId);
    removeItem($dbh, $requestedItemId);
}

updateTradeStatus($dbh, $tradeId, $tradeResponse);

header('Location: ../pages/my_trades.php');
?>