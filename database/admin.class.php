<?php
function addAdmin($db, $username, $email, $password, $fullName) {
    $isAdmin = 1; 

   
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

   
    $stmt = $db->prepare("INSERT INTO Users (_Username, _PasswordHash, _Email, _FullName, _IsAdmin) VALUES (?, ?, ?, ?, ?)");

    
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

    $stmt = null;
}

?>