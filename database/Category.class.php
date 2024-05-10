<?php
declare(strict_types=1);

function verify_if_category_exists(PDO $db, string $category): bool
{
    $stmt = $db->prepare('SELECT * FROM Category WHERE _CategoryName = ?');
    $stmt->execute([$category]);
    return $stmt->fetch() !== false;
}

function addCategory(PDO $db, string $category): void
{
    $stmt = $db->prepare('INSERT INTO Category (_CategoryName) VALUES (?)');
    $stmt->execute([$category]);
}

function get_all_Categories(PDO $db): array
{
    $stmt = $db->prepare('SELECT * FROM Category');
    $stmt->execute();
    return $stmt->fetchAll();
}

function removeCategory(PDO $db, string $category): void
{
    $stmt = $db->prepare('DELETE FROM Category WHERE _CategoryName = ?');
    $stmt->execute([$category]);
}