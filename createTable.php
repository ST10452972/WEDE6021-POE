<?php
/*
 * WEDE6021 Part 2 Prototype - Pastimes
 * Students: Jared Williams (ST10452972) and Aashiq Petersen (ST10435507)
 * Purpose: Drop, recreate and reload tblUser from userData.txt.
 */

include "DBConn.php";

$conn->query("SET FOREIGN_KEY_CHECKS = 0");
$dropTableSql = "DROP TABLE IF EXISTS tblUser";
$createTableSql = "
    CREATE TABLE IF NOT EXISTS tblUser (
        UserID INT AUTO_INCREMENT PRIMARY KEY,
        Name VARCHAR(50) NOT NULL,
        Surname VARCHAR(50) NOT NULL,
        Username VARCHAR(50) NOT NULL UNIQUE,
        Email VARCHAR(100) NOT NULL UNIQUE,
        PasswordHash VARCHAR(32) NOT NULL,
        ContactNumber VARCHAR(20) NOT NULL,
        Address VARCHAR(255) NOT NULL,
        IsVerified TINYINT(1) NOT NULL DEFAULT 0,
        CreatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
";

if (!$conn->query($dropTableSql)) {
    die("Could not delete tblUser: " . $conn->error);
}

if (!$conn->query($createTableSql)) {
    die("Could not create tblUser: " . $conn->error);
}
$conn->query("SET FOREIGN_KEY_CHECKS = 1");

$filePath = __DIR__ . "/userData.txt";
$fileRows = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
$insertSql = "INSERT INTO tblUser (Name, Surname, Username, Email, PasswordHash, ContactNumber, Address, IsVerified) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($insertSql);

foreach ($fileRows as $row) {
    $fields = explode("\t", $row);
    if (count($fields) === 8) {
        [$name, $surname, $username, $email, $passwordHash, $contactNumber, $address, $isVerified] = $fields;
        $isVerified = (int)$isVerified;
        $stmt->bind_param("sssssssi", $name, $surname, $username, $email, $passwordHash, $contactNumber, $address, $isVerified);
        $stmt->execute();
    }
}

echo "tblUser was deleted, recreated and loaded from userData.txt.";
?>
