<?php
$pageTitle = "Home";
include "includes/header.php";
?>
<section class="hero">
    <div>
        <p class="eyebrow">Second-hand branded clothing</p>
        <h1>Buy and sell pre-loved fashion with local confidence.</h1>
        <p>Pastimes helps customers register, browse available clothing, message sellers, and buy quality second-hand items in a simple marketplace.</p>
        <div class="button-row">
            <a class="button primary" href="products.php">Browse Clothes</a>
            <a class="button secondary" href="register.php">Create Account</a>
        </div>
    </div>
    <div class="hero-panel">
        <h2>Prototype Features</h2>
        <ul>
            <li>Customer registration with required fields</li>
            <li>Hashed customer and admin login</li>
            <li>Pending registration until admin verification</li>
            <li>Clothes table with images and cart action</li>
            <li>Admin user add, update, delete and verify</li>
        </ul>
    </div>
</section>

<section class="content-grid">
    <article>
        <h2>Clean local shopping</h2>
        <p>The interface follows the Part 1 planning direction by combining Depop-style interaction with Yaga-style simplicity and local usability.</p>
    </article>
    <article>
        <h2>Seller support</h2>
        <p>Administrators verify customer status and manage users before selling or buying features become available.</p>
    </article>
    <article>
        <h2>Database driven</h2>
        <p>Users, administrators, clothing items and orders are loaded into the ClothingStore MySQL database through the supplied scripts and text files.</p>
    </article>
</section>
<?php include "includes/footer.php"; ?>
