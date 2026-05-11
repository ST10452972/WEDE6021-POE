<?php
$pageTitle = "Admin Dashboard";
include "DBConn.php";
include "includes/functions.php";
requireAdminLogin();

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";
    $userID = (int)($_POST["user_id"] ?? 0);

    if ($action === "verify" && $userID > 0) {
        $stmt = $conn->prepare("UPDATE tblUser SET IsVerified = 1 WHERE UserID = ?");
        $stmt->bind_param("i", $userID);
        $stmt->execute();
        $message = "Customer verified successfully.";
    }

    if ($action === "delete" && $userID > 0) {
        $stmt = $conn->prepare("DELETE FROM tblUser WHERE UserID = ?");
        $stmt->bind_param("i", $userID);
        $stmt->execute();
        $message = "Customer deleted successfully.";
    }

    if ($action === "add") {
        $name = cleanInput($_POST["name"]);
        $surname = cleanInput($_POST["surname"]);
        $username = cleanInput($_POST["username"]);
        $email = cleanInput($_POST["email"]);
        $contact = cleanInput($_POST["contact"]);
        $address = cleanInput($_POST["address"]);
        $passwordHash = createPasswordHash($_POST["password"]);
        $isVerified = isset($_POST["is_verified"]) ? 1 : 0;

        $stmt = $conn->prepare("INSERT INTO tblUser (Name, Surname, Username, Email, PasswordHash, ContactNumber, Address, IsVerified) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssssi", $name, $surname, $username, $email, $passwordHash, $contact, $address, $isVerified);
        $stmt->execute();
        $message = "Customer added successfully.";
    }

    if ($action === "update" && $userID > 0) {
        $name = cleanInput($_POST["name"]);
        $surname = cleanInput($_POST["surname"]);
        $username = cleanInput($_POST["username"]);
        $email = cleanInput($_POST["email"]);
        $contact = cleanInput($_POST["contact"]);
        $address = cleanInput($_POST["address"]);
        $isVerified = isset($_POST["is_verified"]) ? 1 : 0;

        $stmt = $conn->prepare("UPDATE tblUser SET Name = ?, Surname = ?, Username = ?, Email = ?, ContactNumber = ?, Address = ?, IsVerified = ? WHERE UserID = ?");
        $stmt->bind_param("ssssssii", $name, $surname, $username, $email, $contact, $address, $isVerified, $userID);
        $stmt->execute();
        $message = "Customer updated successfully.";
    }
}

$users = fetchAllUsers($conn);
include "includes/header.php";
?>
<section>
    <p class="eyebrow">Admin dashboard</p>
    <h1>Verify and manage customers</h1>
    <p>Use this page to verify pending registrations and add, update or delete users.</p>
    <?php if ($message): ?><p class="notice"><?php echo $message; ?></p><?php endif; ?>

    <section class="admin-panel">
        <h2>Add Customer</h2>
        <form method="post" class="admin-form">
            <input type="hidden" name="action" value="add">
            <input type="text" name="name" placeholder="Name" required>
            <input type="text" name="surname" placeholder="Surname" required>
            <input type="text" name="username" placeholder="Username" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="text" name="contact" placeholder="Contact number" required>
            <input type="text" name="address" placeholder="Delivery address" required>
            <input type="password" name="password" placeholder="8-char password" minlength="8" maxlength="8" required>
            <label class="inline-check"><input type="checkbox" name="is_verified"> Verified</label>
            <button class="button primary" type="submit">Add</button>
        </form>
    </section>

    <table class="data-table admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Surname</th>
                <th>Username</th>
                <th>Email</th>
                <th>Contact</th>
                <th>Address</th>
                <th>Verified</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <form method="post">
                        <td><?php echo $user["UserID"]; ?><input type="hidden" name="user_id" value="<?php echo $user["UserID"]; ?>"></td>
                        <td><input type="text" name="name" value="<?php echo $user["Name"]; ?>" required></td>
                        <td><input type="text" name="surname" value="<?php echo $user["Surname"]; ?>" required></td>
                        <td><input type="text" name="username" value="<?php echo $user["Username"]; ?>" required></td>
                        <td><input type="email" name="email" value="<?php echo $user["Email"]; ?>" required></td>
                        <td><input type="text" name="contact" value="<?php echo $user["ContactNumber"]; ?>" required></td>
                        <td><input type="text" name="address" value="<?php echo $user["Address"]; ?>" required></td>
                        <td><input type="checkbox" name="is_verified" <?php echo (int)$user["IsVerified"] === 1 ? "checked" : ""; ?>></td>
                        <td class="action-buttons">
                            <button class="button small" name="action" value="update" type="submit">Update</button>
                            <button class="button small" name="action" value="verify" type="submit">Verify</button>
                            <button class="button small danger" name="action" value="delete" type="submit" onclick="return confirm('Delete this customer?')">Delete</button>
                        </td>
                    </form>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>
<?php include "includes/footer.php"; ?>
