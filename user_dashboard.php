<?php
$pageTitle = "My Account";
include "DBConn.php";
include "includes/functions.php";
requireCustomerLogin();

$stmt = $conn->prepare("SELECT * FROM tblUser WHERE UserID = ?");
$stmt->bind_param("i", $_SESSION["user_id"]);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

include "includes/header.php";
?>
<section>
    <p class="eyebrow">Verified customer</p>
    <h1>User <?php echo $user["Name"] . " " . $user["Surname"]; ?> is logged in</h1>
    <p>Your data is displayed from the associative columns fetched from the tblUser table.</p>

    <table class="data-table">
        <thead>
            <tr>
                <th>Column</th>
                <th>Value</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($user as $columnName => $columnValue): ?>
                <?php if ($columnName !== "PasswordHash"): ?>
                    <tr>
                        <td><?php echo $columnName; ?></td>
                        <td><?php echo $columnValue; ?></td>
                    </tr>
                <?php endif; ?>
            <?php endforeach; ?>
        </tbody>
    </table>
    <div class="button-row">
        <a class="button primary" href="products.php">View Clothes</a>
        <a class="button secondary" href="logout.php">Logout</a>
    </div>
</section>
<?php include "includes/footer.php"; ?>
