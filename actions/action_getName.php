<?php
function getFullName($userID) {
    global $pdo; // Supondo que $pdo é sua conexão PDO

    $stmt = $pdo->prepare("SELECT _FullName FROM Users WHERE _UserID = :userID");
    $stmt->execute(['userID' => $userID]);

    return $stmt->fetchColumn();
}
?>