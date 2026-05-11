/*
 * WEDE6021 Part 2 Prototype - Pastimes
 * Students: Jared Williams (ST10452972) and Aashiq Petersen (ST10435507)
 */

document.querySelectorAll(".cart-image-button").forEach((button) => {
    button.addEventListener("click", () => {
        const price = button.getAttribute("data-price");
        if (price) {
            alert(`SellPrice: ${price}`);
        }
    });
});
