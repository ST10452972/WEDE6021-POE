<?php
$pageTitle = "Admin Login";
include "DBConn.php";
include "includes/functions.php";

$message = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = cleanInput($_POST["email"]);
    $passwordHash = createPasswordHash($_POST["password"] ?? "");

    $stmt = $conn->prepare("SELECT * FROM tblAdmin WHERE AdminEmail = ? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $admin = $stmt->get_result()->fetch_assoc();

    if ($admin && $admin["PasswordHash"] === $passwordHash) {
        session_start();
        $_SESSION["admin_id"] = $admin["AdminID"];
        $_SESSION["admin_name"] = $admin["AdminName"];
        header("Location: admin_dashboard.php");
        exit();
    }

    $message = "Administrator login failed. Use an admin email address and valid password.";
}

include "includes/header.php";
?>
<section class="form-layout">
    <div>
        <p class="eyebrow">Administrator</p>
        <h1>Admin login</h1>
        <p>Administrators log in with their email address and a password checked against a hash in tblAdmin.</p>
        <?php if ($message): ?><p class="notice error"><?php echo $message; ?></p><?php endif; ?>
    </div>

    <form method="post" action="admin_login.php" class="form-card">
        <label>Admin Email <input type="email" name="email" required value="<?php echo $email; ?>"></label>
        <label>Password <input type="password" name="password" minlength="8" maxlength="8" required></label>
        <button class="button primary" type="submit">Admin Login</button>
    </form>
</section>
<?php include "includes/footer.php"; ?>
