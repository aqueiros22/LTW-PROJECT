<?php

declare(strict_types = 1);

require_once('../database/connection.db.php');
require_once('../database/inquiries.class.php');
require_once('../Template/common.tpl.php');
require_once('../Template/myInquiries.tpl.php');
require_once('../Template/myRespondedInquiries.tpl.php');


if (session_status() == PHP_SESSION_NONE) {
  session_start();
}

if (isset($_SESSION['_Username'])) {
  drawHeaderwithoutLogin();
} else {
  drawHeader();
}

$db = getDatabaseConnection();
$My_inquiries = $_SESSION['_Username'];
$inquiries = getMyInquiries($db, $My_inquiries);

if (is_null($inquiries)) {
    // Handle the case where $inquiries is null
    echo "No inquiries found.";
}

$responded_inquiries = getRespondedInquiries($db, $My_inquiries);
drawMyInquiries();
drawRespondedInquiries($responded_inquiries);
?>