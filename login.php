<?php
$pageTitle = "Customer Login";
include "DBConn.php";
include "includes/functions.php";

$message = "";
$email = "";
$username = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = cleanInput($_POST["username"]);
    $email = cleanInput($_POST["email"]);
    $passwordHash = createPasswordHash($_POST["password"] ?? "");
    $user = findUserByEmail($conn, $email);

    if (!$user) {
        $message = "User does not exist. Please register first.";
    } elseif ($user["Username"] !== $username) {
        $message = "Username and email address do not match.";
    } elseif ((int)$user["IsVerified"] !== 1) {
        $message = "Your registration is pending administrator verification.";
    } elseif ($user["PasswordHash"] !== $passwordHash) {
        $message = "Incorrect password. Please check the details below and try again.";
    } else {
        session_start();
        $_SESSION["user_id"] = $user["UserID"];
        $_SESSION["user_name"] = $user["Name"] . " " . $user["Surname"];
        header("Location: user_dashboard.php");
        exit();
    }
}

include "includes/header.php";
?>
<section class="form-layout">
    <div>
        <p class="eyebrow">Customer login</p>
        <h1>Login to Pastimes</h1>
        <p>Enter your username, email address and 8-character password. If the password is incorrect, the sticky form keeps your entered details.</p>
        <?php if ($message): ?><p class="notice error"><?php echo $message; ?></p><?php endif; ?>
    </div>

    <form method="post" action="login.php" class="form-card">
        <label>Username <input type="text" name="username" required value="<?php echo $username; ?>"></label>
        <label>Email <input type="email" name="email" required value="<?php echo $email; ?>"></label>
        <label>Password <input type="password" name="password" minlength="8" maxlength="8" required></label>
        <button class="button primary" type="submit">Login</button>
        <a href="register.php">Register a new account</a>
    </form>
</section>
<?php include "includes/footer.php"; ?>
