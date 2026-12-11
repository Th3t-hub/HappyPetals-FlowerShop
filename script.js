// Smooth Scrolling
const navLinks = document.querySelectorAll('.nav-links a');
navLinks.forEach(link => {
    link.addEventListener('click', function (e) {
        e.preventDefault();
        const targetId = this.getAttribute('href').slice(1);
        const targetElement = document.getElementById(targetId);
        window.scrollTo({
            top: targetElement.offsetTop - 50,
            behavior: 'smooth'
        });
    });
});

// Add to Cart Functionality
let cart = [];
const addToCartButtons = document.querySelectorAll('.shop-item button');
addToCartButtons.forEach((button, index) => {
    button.addEventListener('click', function () {
        const shopItem = button.parentElement;
        const itemName = shopItem.querySelector('h3').textContent;
        const itemPrice = parseFloat(shopItem.querySelector('p').textContent.replace('$', ''));

        // Add item to cart
        const cartItem = cart.find(item => item.name === itemName);
        if (cartItem) {
            cartItem.quantity += 1;
        } else {
            cart.push({ name: itemName, price: itemPrice, quantity: 1 });
        }

        updateCartDisplay();
        alert(`${itemName} added to your cart.`);
    });
});

// Update Cart Display
function updateCartDisplay() {
    console.log('Cart:', cart);
    // Example: Display total items and cost
    let totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
    let totalCost = cart.reduce((sum, item) => sum + item.price * item.quantity, 0).toFixed(2);
    console.log(`Items in Cart: ${totalItems}, Total Cost: $${totalCost}`);
    // You can add a cart section in the UI and dynamically display these details.
}

// Filter Gallery (Example Code)
const galleryItems = document.querySelectorAll('.gallery-item');
function filterGallery(category) {
    galleryItems.forEach(item => {
        if (category === 'all' || item.dataset.category === category) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
}
// Example of order form submission handling
document.getElementById("orderForm").addEventListener("submit", function(event) {
  event.preventDefault();
  
  const name = document.getElementById("name").value;
  const quantity = document.getElementById("quantity").value;
  
  document.getElementById("confirmationMessage").innerHTML = `Thank you, ${name}! Your order for ${quantity} flowers has been received.`;
});

// Example of contact form validation
document.getElementById("contactForm").addEventListener("submit", function(event) {
  event.preventDefault();
  
  const name = document.getElementById("contactName").value;
  const email = document.getElementById("contactEmail").value;
  const message = document.getElementById("message").value;
  
  if (name && email && message) {
    alert("Thank you for contacting us!");
  } else {
    alert("Please fill in all fields.");
  }
});

function sendCartToServer(itemName, itemPrice, itemQuantity) {
    const userId = 1; // Assuming a logged-in user with ID = 1

    fetch('cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: new URLSearchParams({
            product_name: itemName,
            product_price: itemPrice,
            quantity: itemQuantity,
            user_id: userId,
        }),
    })
        .then(response => response.text())
        .then(data => {
            console.log(data);
        })
        .catch(error => {
            console.error('Error:', error);
        });
}

// Update Add to Cart Functionality
addToCartButtons.forEach((button) => {
    button.addEventListener('click', function () {
        const shopItem = button.parentElement;
        const itemName = shopItem.querySelector('h3').textContent;
        const itemPrice = parseFloat(shopItem.querySelector('p').textContent.replace('$', ''));
        const itemQuantity = 1;

        // Add to the cart array
        const cartItem = cart.find(item => item.name === itemName);
        if (cartItem) {
            cartItem.quantity += 1;
        } else {
            cart.push({ name: itemName, price: itemPrice, quantity: 1 });
        }

        // Send cart item to backend
        sendCartToServer(itemName, itemPrice, itemQuantity);

        updateCartDisplay();
        alert(`${itemName} added to your cart.`);
    });
});

