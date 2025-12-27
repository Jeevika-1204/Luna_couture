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
  }

  updateCartCount();
}

let products = JSON.parse(localStorage.getItem("products")) || [];
let cart = getCart();

const id = new URLSearchParams(location.search).get("id");
const product = products.find(p => String(p.id) === String(id));

document.getElementById("productDetails").innerHTML = `
<div class="row h-100 align-items-center">
  <div class="col-md-6 text-center">
    <img src="${product.image}" class="img-fluid product-img-large">
  </div>

  <div class="col-md-6">
    <h2 class="product-title mb-3">${product.name}</h2>
    <p class="product-desc mb-3">${product.description}</p>
    <h4 class="product-price mb-4">₹${product.price}.00</h4>

    <div class="d-flex gap-3">
      <button id="productCartBtn"
  class="btn btn-dark px-4 py-2"
  onclick="addToCartClick()">
  Add to Cart
</button>

      <a href="order.php?single=${product.id}"
         class="btn btn-success px-4 py-2">
        Buy This
      </a>
    </div>
  </div>
</div>
`;

function addToCartClick() {
  toggleProductCart();
}
function toggleProductCart() {
  let cart = getCart();

  const exists = cart.some(p => String(p.id) === String(product.id));

  if (!exists) {
    cart.push(product);
  } else {
    cart = cart.filter(p => String(p.id) !== String(product.id));
  }

  saveCart(cart);
  updateCartCount();
  updateProductButton();
}
function updateProductButton() {
  const btn = document.getElementById("productCartBtn");
  const inCart = getCart().some(p => String(p.id) === String(product.id));

  if (inCart) {
    btn.classList.remove("btn-dark");
    btn.classList.add("btn-danger");
    btn.innerText = "Remove";
  } else {
    btn.classList.remove("btn-danger");
    btn.classList.add("btn-dark");
    btn.innerText = "Add to Cart";
  }
}

updateProductButton();




