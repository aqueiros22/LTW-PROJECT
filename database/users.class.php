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


function verify_user($dbh, $username, $password) {
    // Buscar o usuário no banco de dados
    $stmt = $dbh->prepare("SELECT * FROM Users WHERE _Username = ?");
    $stmt->execute([$username]);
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