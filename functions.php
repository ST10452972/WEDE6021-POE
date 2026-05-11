<?php
/*
 * WEDE6021 Part 2 Prototype - Pastimes
 * Students: Jared Williams (ST10452972) and Aashiq Petersen (ST10435507)
 */

function cleanInput($value)
{
    return trim(htmlspecialchars($value ?? "", ENT_QUOTES, "UTF-8"));
}

function createPasswordHash($password)
{
    return md5($password);
}

function requireCustomerLogin()
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (!isset($_SESSION["user_id"])) {
        header("Location: login.php");
        exit();
    }
}

function requireAdminLogin()
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (!isset($_SESSION["admin_id"])) {
        header("Location: admin_login.php");
        exit();
    }
}

function findUserByEmail($conn, $email)
{
    $sql = "SELECT * FROM tbluser WHERE Email = ? LIMIT 1";
    
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("SQL Error: " . $conn->error);
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    return $result->fetch_assoc();
}

function fetchAllUsers($conn)
{
    $result = $conn->query("SELECT * FROM tbluser ORDER BY IsVerified ASC, Surname ASC, Name ASC");

    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

function fetchAllClothes($conn)
{
    $result = $conn->query("SELECT * FROM tblclothes ORDER BY ClothesID ASC");

    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}
?>