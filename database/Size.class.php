<?php

declare(strict_types=1);

function verify_if_size_exists(PDO $db, string $size): bool
{
    $stmt = $db->prepare('SELECT * FROM Size WHERE _SizeName = ?');
    $stmt->execute([$size]);
    return $stmt->fetch() !== false;
}

function addSize(PDO $db, string $size): void
{
    $stmt = $db->prepare('INSERT INTO Size (_SizeName) VALUES (?)');
    $stmt->execute([$size]);
}

function get_all_Sizes(PDO $db): array
{
    $stmt = $db->prepare('SELECT * FROM Size');
    $stmt->execute();
    return $stmt->fetchAll();
}

function removeSize(PDO $db, string $size): void
{
    $stmt = $db->prepare('DELETE FROM Size WHERE _SizeName = ?');
    $stmt->execute([$size]);
}