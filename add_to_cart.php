<?php
$pageTitle = "Cart";
include "DBConn.php";
include "includes/functions.php";

$clothesID = (int)($_POST["clothes_id"] ?? 0);
$stmt = $conn->prepare("SELECT * FROM tblClothes WHERE ClothesID = ?");
$stmt->bind_param("i", $clothesID);
$stmt->execute();
$item = $stmt->get_result()->fetch_assoc();

include "includes/header.php";
?>
<section class="cart-result">
    <?php if ($item): ?>
        <p class="eyebrow">AddToCart result</p>
        <h1><?php echo $item["ClothesName"]; ?> added to cart</h1>
        <p class="price-callout">SellPrice: R<?php echo number_format((float)$item["SellPrice"], 2); ?></p>
        <p>The selected sell price is displayed and the button below returns to the clothes table.</p>
        <a class="button primary" href="products.php">Return to Table</a>
    <?php else: ?>
        <h1>Item not found</h1>
        <a class="button primary" href="products.php">Return to Table</a>
    <?php endif; ?>
</section>
<script>
<?php if ($item): ?>
alert("SellPrice: R<?php echo number_format((float)$item["SellPrice"], 2); ?>");
<?php endif; ?>
</script>
<?php include "includes/footer.php"; ?>
