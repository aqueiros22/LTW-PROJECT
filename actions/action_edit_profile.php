<?php

declare(strict_types = 1);

session_start();

require_once('../database/users.class.php');

$dbh = getDatabaseConnection();
$UserID = $_SESSION['_UserID'];
$_Username = $_POST['_Username'];
$_Email = $_POST['_Email'];
$_Fullname = $_POST['_Fullname'];
$_Password = $_POST['_PasswordHash'];
$_CurrentPassword = $_POST['_CurrentPassword'];
$_hashing = password_hash($_Password, PASSWORD_DEFAULT);

// Fetch the user's current password hash from the database
$stmt = $dbh->prepare('SELECT _PasswordHash FROM Users WHERE _UserID = ?');
$stmt->execute([$UserID]);
$user = $stmt->fetch();


if (!verify_user_byID($dbh, $UserID, $_hashing)) {
    $_SESSION['error'] = true;
    header('Location: ../pages/profile.php');
    exit();
}
else{
    update_user_profile($dbh, $UserID, $_Username, $_Email, $_Fullname, $_Password);
    header('Location: ../pages/logedindex.php');
    exit();
}


?>

