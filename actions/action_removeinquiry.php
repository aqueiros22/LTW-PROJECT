<?php
declare(strict_types = 1);

session_start();

require_once('../database/inquiries.class.php');
require_once('../database/users.class.php');
require_once('../database/items.class.php');
$dbh = getDatabaseConnection();

$inquiryID = intval($_POST['inquiryID']);


header('Content-Type: application/json');

    $inquiry = delete_inquiry($dbh, $inquiryID);

    if ($inquiry) {
        echo json_encode(['status' => 'success', 'message' => 'Inquiry removed successfully']);
    } else {
        echo json_encode(['success' => 'error', 'message' => 'Error removing inquiry']);
    }