<?php

declare(strict_types=1);

function addSize(PDO $db, string $size): void
{
    $stmt = $db->prepare('INSERT INTO Size (_Size) VALUES (?)');
    $stmt->execute([$size]);
}

function get_all_Sizes(PDO $db): array
{
    $stmt = $db->prepare('SELECT * FROM Size');
    $stmt->execute();
    return $stmt->fetchAll();
}