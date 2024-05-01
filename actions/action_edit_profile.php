<?php

declare(strict_types = 1);

session_start();

require_once('../database/users.class.php');


$dbh = getDatabaseConnection();
$UserID = $_SESSION['_Username'];
$_Username = $_POST['_Username'];
$_Email = $_POST['_Email'];
$_Fullname = $_POST['_Fullname'];
$_Password = $_POST['_PasswordHash'];


update_user_profile($dbh, $UserID, $_Username, $_Email, $_Fullname, $_Password);


header('Location: ../pages/logedindex.php');


?>