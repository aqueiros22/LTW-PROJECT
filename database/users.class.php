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
function verify_user(PDO $dbh, string $_Username, string $_Password): bool
{
    $stmt = $dbh->prepare('SELECT _PasswordHash FROM Users WHERE _Username = ?');
    $stmt->execute([$_Username]);
    $row = $stmt->fetch();

    if ($row === false) {
        return false;
    }
    return password_verify($_Password, $row['_PasswordHash']);
}

