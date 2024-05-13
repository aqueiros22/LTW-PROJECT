<?php
declare(strict_types = 1);

session_start();

require_once('../database/inquiries.class.php');
require_once('../database/users.class.php');
require_once('../database/items.class.php');
$dbh = getDatabaseConnection();

$userID = intval($_SESSION['_Username']);
$inquiryID = intval($_POST['inquiryID']);
$response = $_POST['response'];

header('Content-Type: application/json');

if (isset($_POST['respond'])) {
    $response = $_POST['response'];
    $result = respond_inquiry($dbh, $inquiryID, $userID, $response);
    if ($result) {
        echo json_encode(['status' => 'success', 'message' => 'Inquiry responded successfully']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to respond to inquiry']);
    }
} elseif (isset($_POST['delete'])) {
    $result = delete_inquiry($dbh, $inquiryID);
    if ($result) {
        echo json_encode(['status' => 'success', 'message' => 'Inquiry deleted successfully']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to delete inquiry']);
    }
}