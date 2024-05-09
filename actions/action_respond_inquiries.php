<?php
declare(strict_types = 1);

session_start();

require_once('../database/inquiries.class.php');
require_once('../database/users.class.php');
require_once('../database/items.class.php');
$dbh = getDatabaseConnection();


$inquiryID = intval($_POST['inquiryID']);
$response = $_POST['response'];

respond_inquiry($dbh, $inquiryID, $response);

header('Location: ../pages/inquiries.php');