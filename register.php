<?php
$pageTitle = "Register";
include "DBConn.php";
include "includes/functions.php";

$message = "";
$formValues = ["name" => "", "surname" => "", "username" => "", "email" => "", "contact" => "", "address" => ""];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $formValues["name"] = cleanInput($_POST["name"]);
    $formValues["surname"] = cleanInput($_POST["surname"]);
    $formValues["username"] = cleanInput($_POST["username"]);
    $formValues["email"] = cleanInput($_POST["email"]);
    $formValues["contact"] = cleanInput($_POST["contact"]);
    $formValues["address"] = cleanInput($_POST["address"]);
    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";

    if (strlen($password) !== 8) {
        $message = "Password must be exactly 8 characters.";
    } elseif ($password !== $confirmPassword) {
        $message = "Password and confirmation do not match.";
    } elseif (findUserByEmail($conn, $formValues["email"])) {
        $message = "A user with this email address already exists.";
    } else {
        $passwordHash = createPasswordHash($password);
        $stmt = $conn->prepare("INSERT INTO tblUser (Name, Surname, Username, Email, PasswordHash, ContactNumber, Address, IsVerified) VALUES (?, ?, ?, ?, ?, ?, ?, 0)");
        $stmt->bind_param("sssssss", $formValues["name"], $formValues["surname"], $formValues["username"], $formValues["email"], $passwordHash, $formValues["contact"], $formValues["address"]);

        if ($stmt->execute()) {
            $message = "Registration successful. Your account is pending administrator verification.";
            $formValues = ["name" => "", "surname" => "", "username" => "", "email" => "", "contact" => "", "address" => ""];
        } else {
            $message = "Registration failed: " . $conn->error;
        }
    }
}

include "includes/header.php";
?>
<section class="form-layout">
    <div>
        <p class="eyebrow">New customer</p>
        <h1>Create your Pastimes account</h1>
        <p>All fields are required. New customers are added to the pending list until an administrator verifies them.</p>
        <?php if ($message): ?><p class="notice"><?php echo $message; ?></p><?php endif; ?>
    </div>

    <form method="post" action="register.php" class="form-card">
        <label>Name <input type="text" name="name" required value="<?php echo $formValues["name"]; ?>"></label>
        <label>Surname <input type="text" name="surname" required value="<?php echo $formValues["surname"]; ?>"></label>
        <label>Username <input type="text" name="username" required value="<?php echo $formValues["username"]; ?>"></label>
        <label>Email <input type="email" name="email" required value="<?php echo $formValues["email"]; ?>"></label>
        <label>Contact Number <input type="tel" name="contact" required value="<?php echo $formValues["contact"]; ?>"></label>
        <label>Delivery Address <textarea name="address" required><?php echo $formValues["address"]; ?></textarea></label>
        <label>Password <input type="password" name="password" minlength="8" maxlength="8" required></label>
        <label>Confirm Password <input type="password" name="confirm_password" minlength="8" maxlength="8" required></label>
        <button class="button primary" type="submit">Register</button>
    </form>
</section>
<?php include "includes/footer.php"; ?>
