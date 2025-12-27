function getCart() {
  return JSON.parse(localStorage.getItem("cart")) || [];
}

function saveCart(cart) {
  localStorage.setItem("cart", JSON.stringify(cart));
}

function updateCartCount() {
  const count = document.getElementById("cartCount");
  if (count) count.innerText = getCart().length;
}

function removeFromCart(id) {
  let cart = getCart().filter(p => String(p.id) !== String(id));
  saveCart(cart);
  renderCartItems();
  updateCartCount();
}

function renderCartItems() {
  const box = document.getElementById("cartItems");
  const cart = getCart();
  box.innerHTML = "";

  if (cart.length === 0) {
    box.innerHTML = "<div class='cart-empty'>Your cart is empty</div>";
    return;
  }

  cart.forEach(p => {
    box.innerHTML += `
      <div class="cart-item">
        <span class="cart-item-name">${p.name} - ₹${p.price}</span>
        <button class="btn btn-sm btn-danger"
          onclick="removeFromCart(${p.id})">
          Remove
        </button>
      </div>
    `;
  });
}

function handleBuyAll() {
  const cart = getCart();   // 👈 THIS WAS MISSING

  if (cart.length === 0) {
    const msg = document.getElementById("cartMsg");
    msg.style.display = "block";

    setTimeout(() => {
      msg.style.display = "none";
    }, 3000);
  } else {
    window.location.href = "order.php";
  }
}



renderCartItems();
updateCartCount();
