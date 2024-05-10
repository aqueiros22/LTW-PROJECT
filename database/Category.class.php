<?php
declare(strict_types=1);

function addCategory(PDO $db, string $category): void
{
    $stmt = $db->prepare('INSERT INTO Category (_Category) VALUES (?)');
    $stmt->execute([$category]);
}

function get_all_Categories(PDO $db): array
{
    $stmt = $db->prepare('SELECT * FROM Category');
    $stmt->execute();
    return $stmt->fetchAll();
}
