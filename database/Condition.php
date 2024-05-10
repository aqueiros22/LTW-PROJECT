<?php

declare(strict_types=1);

function addCondition(PDO $db, string $condition): void
{
    $stmt = $db->prepare('INSERT INTO Condition (_Condition) VALUES (?)');
    $stmt->execute([$condition]);
}

function get_all_Conditions(PDO $db): array
{
    $stmt = $db->prepare('SELECT * FROM Condition');
    $stmt->execute();
    return $stmt->fetchAll();
}