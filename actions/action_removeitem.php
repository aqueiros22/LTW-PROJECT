<?php

declare(strict_types = 1);

session_start();

require_once('../database/items.class.php');
require_once('../database/connection.db.php');


$dbh = getDatabaseConnection();

$itemID = $_POST['itemID'];
$itemID = intval($itemID);
$cartID = $_SESSION['_Username'];

removeItem($dbh, $itemID);

header('Location: ../pages/my_items.php');
