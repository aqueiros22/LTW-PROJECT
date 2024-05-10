<?php
function addAdmin($db, $username, $email, $password, $fullName) {
    $isAdmin = 1; // 1 for true, as we're dealing with a boolean in the database

    // Hash the password
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    // Prepare an SQL statement
    $stmt = $db->prepare("INSERT INTO Users (_Username, _PasswordHash, _Email, _FullName, _IsAdmin) VALUES (?, ?, ?, ?, ?)");

    // Bind the parameters to the SQL query
    $stmt->bindValue(1, $username);
    $stmt->bindValue(2, $passwordHash);
    $stmt->bindValue(3, $email);
    $stmt->bindValue(4, $fullName);
    $stmt->bindValue(5, $isAdmin);

    // Execute the SQL statement
    if ($stmt->execute()) {
        echo "Admin added successfully.";
    } else {
        echo "Error adding admin: " . $stmt->errorInfo()[2];
    }

    // Close the statement
    $stmt = null;
}

?>