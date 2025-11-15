console.log("cart_script.js loaded");

function addToCart(productId) {
    fetch("add_to_cart.php", {
        method: "POST",
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: "product_id=" + productId
    })
        .then(res => res.text())
        .then(data => {
            if (data === 'added') {
                updateCartCount();
            } else if (data === 'not_logged_in') {
                alert("Please login to add items to your cart.");
            }
        });
}

function updateCartCount() {
    fetch("get_cart_count.php")
        .then(res => res.text())
        .then(count => {
            document.getElementById("cart-count").textContent = count;
        });
}

window.onload = updateCartCount;