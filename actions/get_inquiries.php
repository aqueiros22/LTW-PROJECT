<?php
session_start(); // Inicia a sessão

require_once('../database/inquiries.class.php');
require_once('../database/users.class.php');
require_once('../database/items.class.php');

$dbh = getDatabaseConnection();

$username = $_SESSION['_Username']; // Assume que o nome de usuário é uma string

$inquiries = getRespondedInquiries($dbh, $username);

header('Content-Type: application/json');
echo json_encode($inquiries);
?>