const currentUser = window.catalogUsername;

console.log("Catalog JS loaded");

const products = [
  {
    id: 1,
    name: "Tylenol Extra Strength (Acetaminophen 500mg)",
    price: 8,
    image: window.catalogImages.goodb,
    description: "Pain reliever and fever reducer commonly used for headaches, muscle aches, and fevers."
  },
  {
    id: 2,
    name: "Advil (Ibuprofen 200mg)",
    price: 10,
    image: window.catalogImages.wkai,
    description: "NSAID that reduces pain, swelling, and inflammation from headaches or minor injuries."
  },
  {
    id: 3,
    name: "Zyrtec (Cetirizine 10mg)",
    price: 15,
    image: window.catalogImages.huh,
    description: "Antihistamine used to relieve allergy symptoms like runny nose and itchy eyes."
  },
  {
    id: 4,
    name: "Pepto-Bismol",
    price: 12,
    image: window.catalogImages.kaister,
    description: "Used to relieve nausea, upset stomach, heartburn, and indigestion."
  },
  {
    id: 5,
    name: "Tums Antacid Tablets",
    price: 7,
    image: window.catalogImages.chipster,
    description: "Chewable tablets that relieve heartburn and acid indigestion."
  },
  {
    id: 6,
    name: "NyQuil Cold & Flu Relief",
    price: 14,
    image: window.catalogImages.dont,
    description: "Nighttime medicine that helps relieve cold and flu symptoms and promotes rest."
  }
];

let cart = [];


function renderProducts() {
  const productList = document.getElementById('product-list');

  productList.innerHTML = products.map(product => `
    <div class="col-md-4 mb-4">
      <div class="card h-100">
        <img src="${product.image}" class="card-img-top" alt="${product.name}">
        <div class="card-body d-flex flex-column">
          <h5 class="card-title">${product.name}</h5>
          <p class="card-text">${product.description}</p>
          <div class="mt-auto">
            <h5>$ ${product.price.toLocaleString('en-US')}</h5>
            <button class="btn btn-primary w-100" onclick="addToCart(${product.id})">
              <i class="bi bi-cart-plus"></i> Add to Cart
            </button>
          </div>
        </div>
      </div>
    </div>
  `).join('');
}

function addToCart(productId) {
  const product = products.find(p => p.id === productId);
  const existingItem = cart.find(item => item.id === productId);

  if (existingItem) {
    existingItem.quantity++;
  } else {
    cart.push({ ...product, quantity: 1 });
  }
  updateCartUI();
}

function removeFromCart(productId) {
  cart = cart.filter(item => item.id !== productId);
  updateCartUI();
}

function updateCartUI() {
  const cartItemsContainer = document.getElementById('cart-items');
  const cartCount = document.getElementById('cart-count');
  const cartTotal = document.getElementById('cart-total');

  if (cart.length === 0) {
    cartItemsContainer.innerHTML = '<li class="list-group-item">Your cart is empty.</li>';
  } else {
    cartItemsContainer.innerHTML = cart.map(item => `
      <li class="list-group-item d-flex justify-content-between align-items-center">
        <div>${item.name} (x${item.quantity})</div>
        <div>
          <span>$ ${(item.price * item.quantity).toLocaleString('en-US')}</span>
          <button class="btn btn-sm btn-danger ms-2" onclick="removeFromCart(${item.id})">
            <i class="bi bi-trash"></i>
          </button>
        </div>
      </li>
    `).join('');
  }

  const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
  const totalPrice = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);

  cartCount.textContent = totalItems;
  cartTotal.textContent = totalPrice.toLocaleString('en-US');
}

document.addEventListener('DOMContentLoaded', () => {
  renderProducts();
  updateCartUI();
});

function saveOrder() {
  if (cart.length === 0) {
    alert('Your cart is empty.');
    return;
  }

  const orderData = {
    customer_name: currentUser,
    items: cart,
    total: cart.reduce((sum, item) => sum + item.price * item.quantity, 0)
  };

  fetch('/save-order', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
    },
    body: JSON.stringify(orderData)
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      alert('Order saved successfully! Order ID: ' + data.order_id);
      cart = [];
      updateCartUI();
    } else {
      alert('Error saving order.');
    }
  })
  .catch(error => {
    console.error('Error saving order:', error);
    alert('Failed to save order.');
  });
}
