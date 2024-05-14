<?php

declare(strict_types = 1);

session_start();

require_once('../database/connection.db.php');
require_once('../database/items.class.php');
require_once('../database/users.class.php');
$db = getDatabaseConnection();

if(verify_if_item_exist($db, $_POST['_Brand'], $_POST['_Model'], $_POST['_Description'], $_SESSION['_Username'], $_POST['_Image'])) {
    echo json_encode(['status' => 'error', 'message' => 'Already added this item']);
    exit;
}


    $_Category = $_POST["_Category"];
    $_Brand = $_POST["_Brand"];
    $_Model = $_POST["_Model"];
    $_Size = $_POST["_Size"];
    $_Condition = $_POST["_Condition"];
    $_Price = $_POST["_Price"];
    $_Quantity = 1;
    $_Description = $_POST["_Description"];
    $_SellerID = $_SESSION['_Username'];
    $_ImgURL = $_POST["_Image"];

    // Prepare a consulta SQL
    $stmt = $db->prepare('INSERT INTO items ( _Category, _Brand, _Model, _Size, _Condition, _Price, _Quantity, _Description, _SellerID, _ImageURL) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');

    // Execute a consulta com os valores dos campos do formulário
    $result = $stmt->execute([$_Category, $_Brand, $_Model, $_Size, $_Condition, $_Price, $_Quantity, $_Description , $_SellerID, $_ImgURL]);

    echo json_encode(['status' => 'success', 'message' => 'Item added successfully']);
