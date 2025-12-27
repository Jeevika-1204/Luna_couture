let cart = JSON.parse(localStorage.getItem("cart")) || [];
let products = JSON.parse(localStorage.getItem("products")) || [];
const single = new URLSearchParams(location.search).get("single");

let items = single
  ? [products.find(p => String(p.id) === String(single))]
  : cart;

let summaryBox = document.getElementById("summary");
let total = 0;

summaryBox.innerHTML = "";

items.forEach(p => {
  if (!p) return;

  total += Number(p.price);
  summaryBox.innerHTML += `
    <p>${p.name} – ₹${p.price}</p>
  `;
});

summaryBox.innerHTML += `<hr><b>Total: ₹${total}</b>`;

document.getElementById("items").value = JSON.stringify(items);
document.getElementById("total").value = total;
