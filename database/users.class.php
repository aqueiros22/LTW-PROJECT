<?php

declare(strict_types=1);
require_once('../database/connection.db.php');

function register_user(PDO $dbh, string $_Username, string $_Password, string $_Email, string $_Fullname): void
{
    $_PasswordHash = password_hash($_Password, PASSWORD_DEFAULT);

    if ($_PasswordHash === false) {
        throw new Exception('Password hashing failed');
    }
    
    $stmt = $dbh->prepare('INSERT INTO Users (_Username, _PasswordHash, _Email, _Fullname) VALUES (?, ?, ?, ?)');
    $stmt->execute([$_Username, $_PasswordHash, $_Email, $_Fullname]);
}


function promoteToAdmin(PDO $dbh, string $_Username): void
{
    $stmt = $dbh->prepare('UPDATE Users SET _IsAdmin = 1 WHERE _Username = ?');
    $stmt->execute([$_Username]);
}

function demoteFromAdmin(PDO $dbh, string $_Username): void
{
    $stmt = $dbh->prepare('UPDATE Users SET _IsAdmin = 0 WHERE _Username = ?');
    $stmt->execute([$_Username]);
}


function verify_user($dbh, $username, $password) {
    // Buscar o usuário no banco de dados
    $stmt = $dbh->prepare("SELECT * FROM Users WHERE _Username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    // Verificar se o usuário existe e a senha está correta
    return $user !== false && password_verify($password, $user['_PasswordHash']);
}
function verify_user_byID($dbh, $userID, $password) {
    // Buscar o usuário no banco de dados
    $stmt = $dbh->prepare("SELECT * FROM Users WHERE _UserID = ?");
    $stmt->execute([$userID]);
    $user = $stmt->fetch();

    // Verificar se o usuário existe e a senha está correta
    return $user !== false && password_verify($password, $user['_PasswordHash']);
}

function get_userid(PDO $dbh, string $_Username): int
{
    $stmt = $dbh->prepare('SELECT _UserID FROM Users WHERE _Username = ?');
    $stmt->execute([$_Username]);
    $user = $stmt->fetch();

    if ($user === false) {
        throw new Exception('User not found');
    }

    return (int) $user['_UserID'];
}

function update_user_profile(PDO $dbh, int $_UserID, string $_Username, string $_Email, string $_Fullname, string $_Password ): void
{
    // If a new password is provided, hash it
    $_PasswordHash = password_hash($_Password, PASSWORD_DEFAULT);

    if ($_Password && $_PasswordHash === false) {
        throw new Exception('Password hashing failed');
    }
    $stmt = $dbh->prepare('UPDATE Users SET _Email = ?, _Fullname = ?, _PasswordHash = ?, _Username = ? WHERE _UserID = ?');
    
    $stmt->execute([$_Email, $_Fullname, $_PasswordHash, $_Username, $_UserID]);

    
}


function get_user_admin_status(PDO $dbh, int $_UserID): bool
{
    $stmt = $dbh->prepare('SELECT _IsAdmin FROM Users WHERE _UserID = ?');
    $stmt->execute([$_UserID]);
    $user = $stmt->fetch();

    if ($user === false) {
        throw new Exception('User not found');
    }

    return (bool) $user['_IsAdmin'];
}


function removeUser(PDO $dbh, string $_Username): void
{
    $stmt = $dbh->prepare('DELETE FROM Users WHERE _Username = ?');
    $stmt->execute([$_Username]);
}


function verify_if_user_exists(PDO $dbh, string $_Username): bool
{
    $stmt = $dbh->prepare('SELECT * FROM Users WHERE _Username = ?');
    $stmt->execute([$_Username]);
    return $stmt->fetch() !== false;
}


function get_user_name(PDO $dbh, int $_UserID): string
{
    $stmt = $dbh->prepare('SELECT _Username FROM Users WHERE _UserID = ?');
    $stmt->execute([$_UserID]);
    $user = $stmt->fetch();

    if ($user === false) {
        throw new Exception('User not found');
    }

    return $user['_Username'];
}
