<?php
declare(strict_types = 1);

session_start();

require_once('../database/inquiries.class.php');
require_once('../database/users.class.php');
require_once('../database/items.class.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dbh = getDatabaseConnection();

    if (isset($_POST['sellerID'], $_POST['itemID'], $_POST['buyerID'], $_POST['message'])) {
        $sellerID = intval($_POST['sellerID']);
        $itemID = intval($_POST['itemID']);
        $buyerID = intval($_POST['buyerID']);
        $message = $_POST['message'];

        if (!verify_message_to_yourself($dbh, $sellerID, $buyerID)) {
            add_inquiry($dbh, $sellerID, $buyerID, $itemID, $message);
                        echo json_encode(['status' => 'success', 'message' => 'Message sent successfully']);
            exit; 
        } else {
            echo json_encode(['status' => 'error', 'message' => 'You cannot send a message to yourself']);
            exit;
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Missing required fields']);
        exit;
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
    exit;
}
?>
