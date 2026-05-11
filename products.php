<?php
$pageTitle = "Shop Clothes";
include "DBConn.php";
include "includes/functions.php";

$clothingItems = fetchAllClothes($conn);

include "includes/header.php";
?>
<section>
    <p class="eyebrow">Available clothing</p>
    <h1>Browse Pastimes items</h1>
    <p>Clothes are read from tblClothes into an associative array and displayed with headers, item pictures and AddToCart controls.</p>

    <table class="data-table product-table">
        <thead>
            <tr>
                <th>Picture</th>
                <th>Brand</th>
                <th>Item</th>
                <th>Category</th>
                <th>Condition</th>
                <th>Sell Price</th>
                <th>Cart</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($clothingItems as $item): ?>
                <tr>
                    <td><img class="product-thumb" src="images/<?php echo $item["ImageName"]; ?>" alt="<?php echo $item["ClothesName"]; ?>"></td>
                    <td><?php echo $item["Brand"]; ?></td>
                    <td><?php echo $item["ClothesName"]; ?></td>
                    <td><?php echo $item["Category"]; ?></td>
                    <td><?php echo $item["ConditionStatus"]; ?></td>
                    <td>R<?php echo number_format((float)$item["SellPrice"], 2); ?></td>
                    <td>
                        <form method="post" action="add_to_cart.php">
                            <input type="hidden" name="clothes_id" value="<?php echo $item["ClothesID"]; ?>">
                            <button class="cart-image-button" type="submit" data-price="R<?php echo number_format((float)$item["SellPrice"], 2); ?>">
                                <img src="images/cart-button.jpg" alt="Add to cart">
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>
<?php include "includes/footer.php"; ?>
