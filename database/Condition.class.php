<?php

declare(strict_types=1);

function verify_if_condition_exists(PDO $db, string $condition): bool
{
    $stmt = $db->prepare('SELECT * FROM Condition WHERE _ConditionName = ?');
    $stmt->execute([$condition]);
    return $stmt->fetch() !== false;
}

function addCondition(PDO $db, string $condition): void
{
    $stmt = $db->prepare('INSERT INTO Condition (_ConditionName) VALUES (?)');
    $stmt->execute([$condition]);
}

function get_all_Conditions(PDO $db): array
{
    $stmt = $db->prepare('SELECT * FROM Condition');
    $stmt->execute();
    return $stmt->fetchAll();
}

function removeCondition(PDO $db, string $condition): void
{
    $stmt = $db->prepare('DELETE FROM Condition WHERE _ConditionName = ?');
    $stmt->execute([$condition]);
}