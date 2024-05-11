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

if (isset($_POST['respond'])) {
    $response = $_POST['response'];
    respond_inquiry($dbh, $inquiryID, $userID, $response);
} elseif (isset($_POST['delete'])) {
    delete_inquiry($dbh, $inquiryID);
}


header('Location: ../pages/inquiries.php');