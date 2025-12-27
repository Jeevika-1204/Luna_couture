console.log("shop.js loaded");

// ---------- PRODUCT SOURCE ----------
if (window.products && window.products.length > 0) {
  localStorage.setItem("products", JSON.stringify(window.products));
}
let products = JSON.parse(localStorage.getItem("products")) || [];
let currentCategory = "all";

// ---------- CART HELPERS ----------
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

function addToCart(product) {
  let cart = getCart();

  if (!cart.find(p => String(p.id) === String(product.id))) {
    cart.push(product);
    saveCart(cart);
  } else {
    cart = cart.filter(p => String(p.id) !== String(product.id));
    saveCart(cart);
  }

  updateCartCount();
  renderProducts(currentCategory);
}

// ---------- RENDER PRODUCTS ----------
function renderProducts(category = "all") {
  currentCategory = category;
  const list = document.getElementById("productList");
  list.innerHTML = "";

  const filtered =
    category === "all"
      ? products
      : products.filter(p => p.category === category);

  filtered.forEach(p => {
    const inCart = getCart().some(item => String(item.id) === String(p.id));

    list.innerHTML += `
      <div class="col-md-3 mb-4">
        <div class="card h-100 shop-card">
          <img src="${p.image}" class="card-img-top shop-img">

          <div class="card-body text-center">
            <h6 class="shop-title">${p.name}</h6>
            <div class="shop-price">₹${p.price}</div>

            <div class="row g-2 mb-2">
              <div class="col-6">
                <button class="btn btn-sm w-100 shop-btn ${inCart ? 'btn-danger' : 'btn-dark'}"
                  onclick='addToCart(${JSON.stringify(p)})'>
                  ${inCart ? 'Remove' : 'Add to Cart'}
                </button>
              </div>

              <div class="col-6">
                <a href="product.php?id=${p.id}"
                   class="btn btn-outline-dark btn-sm w-100 shop-btn">
                  View
                </a>
              </div>
            </div>

            <a href="order.php?single=${p.id}"
               class="btn btn-success btn-sm shop-btn">
              Buy This
            </a>
          </div>
        </div>
      </div>
    `;
  });
}

// ---------- FILTER ----------
document.querySelectorAll(".filter-btn").forEach(btn => {
  btn.addEventListener("click", () => {
    renderProducts(btn.dataset.category);
  });
});


// ---------- RE-SYNC SHOP WHEN USER RETURNS ----------
document.addEventListener("visibilitychange", () => {
  if (!document.hidden) {
    updateCartCount();
    renderProducts(currentCategory);
  }
});


// ---------- INIT ----------
updateCartCount();
renderProducts();
