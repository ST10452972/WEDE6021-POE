<?php
/*
 * WEDE6021 Part 2 Prototype - Pastimes
 * Students: Jared Williams (ST10452972) and Aashiq Petersen (ST10435507)
 * Purpose: Create all ClothingStore tables and load prototype data.
 */

$dbHost = "localhost";
$dbUser = "root";
$dbPassword = "";
$dbName = "ClothingStore";

$serverConn = new mysqli($dbHost, $dbUser, $dbPassword);
if ($serverConn->connect_error) {
    die("Server connection failed: " . $serverConn->connect_error);
}

$serverConn->query("CREATE DATABASE IF NOT EXISTS $dbName CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
$serverConn->close();

include "DBConn.php";

$tables = ["tblAorder", "tblClothes", "tblAdmin", "tblUser"];
foreach ($tables as $table) {
    $conn->query("DROP TABLE IF EXISTS $table");
}

$conn->query("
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
");

$conn->query("
    CREATE TABLE IF NOT EXISTS tblAdmin (
        AdminID INT AUTO_INCREMENT PRIMARY KEY,
        AdminName VARCHAR(100) NOT NULL,
        AdminEmail VARCHAR(100) NOT NULL UNIQUE,
        PasswordHash VARCHAR(32) NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
");

$conn->query("
    CREATE TABLE IF NOT EXISTS tblClothes (
        ClothesID INT AUTO_INCREMENT PRIMARY KEY,
        ClothesName VARCHAR(100) NOT NULL,
        Brand VARCHAR(60) NOT NULL,
        Category VARCHAR(60) NOT NULL,
        ConditionStatus VARCHAR(40) NOT NULL,
        Description VARCHAR(255) NOT NULL,
        SellPrice DECIMAL(10,2) NOT NULL,
        ImageName VARCHAR(120) NOT NULL,
        SellerID INT NOT NULL,
        IsAvailable TINYINT(1) NOT NULL DEFAULT 1,
        CONSTRAINT fk_clothes_seller FOREIGN KEY (SellerID) REFERENCES tblUser(UserID)
            ON UPDATE CASCADE ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
");

$conn->query("
    CREATE TABLE IF NOT EXISTS tblAorder (
        OrderID INT AUTO_INCREMENT PRIMARY KEY,
        BuyerID INT NOT NULL,
        ClothesID INT NOT NULL,
        TotalPrice DECIMAL(10,2) NOT NULL,
        OrderStatus VARCHAR(30) NOT NULL,
        OrderDate DATE NOT NULL,
        CONSTRAINT fk_order_buyer FOREIGN KEY (BuyerID) REFERENCES tblUser(UserID)
            ON UPDATE CASCADE ON DELETE CASCADE,
        CONSTRAINT fk_order_clothes FOREIGN KEY (ClothesID) REFERENCES tblClothes(ClothesID)
            ON UPDATE CASCADE ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
");

function loadTabbedFile($fileName)
{
    $path = __DIR__ . "/" . $fileName;
    return file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
}

$userStmt = $conn->prepare("INSERT INTO tblUser (Name, Surname, Username, Email, PasswordHash, ContactNumber, Address, IsVerified) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
foreach (loadTabbedFile("userData.txt") as $row) {
    [$name, $surname, $username, $email, $passwordHash, $contact, $address, $isVerified] = explode("\t", $row);
    $isVerified = (int)$isVerified;
    $userStmt->bind_param("sssssssi", $name, $surname, $username, $email, $passwordHash, $contact, $address, $isVerified);
    $userStmt->execute();
}

$adminStmt = $conn->prepare("INSERT INTO tblAdmin (AdminName, AdminEmail, PasswordHash) VALUES (?, ?, ?)");
foreach (loadTabbedFile("adminData.txt") as $row) {
    [$adminName, $adminEmail, $passwordHash] = explode("\t", $row);
    $adminStmt->bind_param("sss", $adminName, $adminEmail, $passwordHash);
    $adminStmt->execute();
}

$clothesStmt = $conn->prepare("INSERT INTO tblClothes (ClothesName, Brand, Category, ConditionStatus, Description, SellPrice, ImageName, SellerID, IsAvailable) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
foreach (loadTabbedFile("clothesData.txt") as $row) {
    [$clothesName, $brand, $category, $conditionStatus, $description, $sellPrice, $imageName, $sellerID, $isAvailable] = explode("\t", $row);
    $sellPrice = (float)$sellPrice;
    $sellerID = (int)$sellerID;
    $isAvailable = (int)$isAvailable;
    $clothesStmt->bind_param("sssssdsii", $clothesName, $brand, $category, $conditionStatus, $description, $sellPrice, $imageName, $sellerID, $isAvailable);
    $clothesStmt->execute();
}

$orderStmt = $conn->prepare("INSERT INTO tblAorder (BuyerID, ClothesID, TotalPrice, OrderStatus, OrderDate) VALUES (?, ?, ?, ?, ?)");
foreach (loadTabbedFile("orderData.txt") as $row) {
    [$buyerID, $clothesID, $totalPrice, $orderStatus, $orderDate] = explode("\t", $row);
    $buyerID = (int)$buyerID;
    $clothesID = (int)$clothesID;
    $totalPrice = (float)$totalPrice;
    $orderStmt->bind_param("iidss", $buyerID, $clothesID, $totalPrice, $orderStatus, $orderDate);
    $orderStmt->execute();
}

echo "ClothingStore tables were dropped, recreated and loaded successfully.";
?>
