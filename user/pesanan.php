]<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart Cards</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f7fa;
        }
        
        .card {
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }
        
        .product-image {
            height: 180px;
            object-fit: cover;
            object-position: center;
        }
        
        .quantity-btn {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            user-select: none;
        }
        
        .empty-state {
            height: 400px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>
<body class="min-h-screen py-8 px-4 sm:px-6 lg:px-8">
    
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-10">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">Your Shopping Cart</h1>
            <p class="text-gray-600">Review and manage your selected items</p>
        </div>
        
        <div id="cart-container" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Kartu akan di-generate oleh JavaScript -->
        </div>
        
        <div id="empty-state" class="empty-state hidden">
            <img src="https://placehold.co/300x200" alt="Empty shopping cart illustration with a sad face and text 'Your cart is empty'" class="mb-6 rounded-lg" />
            <h2 class="text-xl font-semibold text-gray-700 mb-2">Your cart is empty</h2>
            <p class="text-gray-500 mb-4">Add some items to get started!</p>
            <button class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                Start Shopping
            </button>
        </div>
        
        <div class="mt-10 p-6 bg-white rounded-lg shadow-sm flex justify-between items-center">
            <div>
                <p class="text-gray-600">Total Items: <span id="total-items" class="font-medium">0</span></p>
                <p class="text-gray-600">Total Price: <span id="total-price" class="font-medium text-green-600">$0.00</span></p>
            </div>
            <button id="checkout-btn" class="px-8 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors disabled:opacity-50" disabled>
                Proceed to Checkout
            </button>
        </div>
    </div>

    <script>
        // Sample data for shopping cart items
        const cartItems = [
            {
                id: 1,
                name: "Premium Wireless Headphones",
                price: 199.99,
                quantity: 1,
                image: "https://placehold.co/400x225",
                description: "Noise cancelling wireless headphones with 30-hour battery life",
                alt: "Black wireless headphones with silver accents on a white background"
            },
            {
                id: 2,
                name: "Organic Cotton T-Shirt",
                price: 29.99,
                quantity: 2,
                image: "https://placehold.co/400x225",
                description: "100% organic cotton, breathable and comfortable",
                alt: "Plain white t-shirt folded neatly on a wooden surface"
            },
            {
                id: 3,
                name: "Stainless Steel Water Bottle",
                price: 24.95,
                quantity: 1,
                image: "https://placehold.co/400x225",
                description: "Insulated bottle keeps drinks cold for 24 hours",
                alt: "Silver stainless steel water bottle with black lid on a marble countertop"
            }
        ];

        // DOM elements
        const cartContainer = document.getElementById('cart-container');
        const emptyState = document.getElementById('empty-state');
        const totalItemsEl = document.getElementById('total-items');
        const totalPriceEl = document.getElementById('total-price');
        const checkoutBtn = document.getElementById('checkout-btn');

        // Render cart items
        function renderCart() {
            cartContainer.innerHTML = '';
            
            if (cartItems.length === 0) {
                emptyState.classList.remove('hidden');
                checkoutBtn.disabled = true;
                return;
            }
            
            emptyState.classList.add('hidden');
            checkoutBtn.disabled = false;
            
            cartItems.forEach(item => {
                const card = document.createElement('div');
                card.className = 'card bg-white rounded-lg overflow-hidden';
                card.innerHTML = `
                    <div class="relative">
                        <img src="${item.image}" alt="${item.alt}" class="product-image w-full">
                        <span class="absolute top-3 right-3 bg-yellow-400 text-yellow-800 text-xs font-bold px-2 py-1 rounded-full">NEW</span>
                    </div>
                    <div class="p-5">
                        <h3 class="text-lg font-semibold text-gray-800 mb-2">${item.name}</h3>
                        <p class="text-gray-600 text-sm mb-4">${item.description}</p>
                        
                        <div class="flex justify-between items-center mb-4">
                            <span class="text-lg font-bold text-gray-800">$${item.price.toFixed(2)}</span>
                            <div class="flex items-center">
                                <span class="quantity-btn bg-gray-200 mr-2" onclick="updateQuantity(${item.id}, -1)">-</span>
                                <span class="mx-2 w-8 text-center">${item.quantity}</span>
                                <span class="quantity-btn bg-gray-200 ml-2" onclick="updateQuantity(${item.id}, 1)">+</span>
                            </div>
                        </div>
                        
                        <div class="flex justify-between">
                            <button class="text-red-500 hover:text-red-700 text-sm" onclick="removeItem(${item.id})">
                                Remove
                            </button>
                            <button class="text-blue-500 hover:text-blue-700 text-sm">
                                Save for later
                            </button>
                        </div>
                    </div>
                `;
                cartContainer.appendChild(card);
            });
            
            updateTotals();
        }

        // Update quantity of an item
        function updateQuantity(id, change) {
            const item = cartItems.find(item => item.id === id);
            if (item) {
                item.quantity += change;
                if (item.quantity <= 0) {
                    removeItem(id);
                } else {
                    renderCart();
                }
            }
        }

        // Remove item from cart
        function removeItem(id) {
            const index = cartItems.findIndex(item => item.id === id);
            if (index !== -1) {
                cartItems.splice(index, 1);
                renderCart();
            }
        }

        // Update total items and price
        function updateTotals() {
            const totalItems = cartItems.reduce((sum, item) => sum + item.quantity, 0);
            const totalPrice = cartItems.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            
            totalItemsEl.textContent = totalItems;
            totalPriceEl.textContent = `$${totalPrice.toFixed(2)}`;
            
            // Update checkout button text based on quantity
            checkoutBtn.textContent = totalItems > 0 
                ? `Proceed to Checkout (${totalItems})` 
                : 'Proceed to Checkout';
        }

        // Initialize the page
        renderCart();

        // Add event listener for checkout button
        checkoutBtn.addEventListener('click', () => {
            alert('Proceeding to checkout with ' + 
                  cartItems.reduce((sum, item) => sum + item.quantity, 0) + 
                  ' items. Total: $' + 
                  cartItems.reduce((sum, item) => sum + (item.price * item.quantity), 0).toFixed(2));
        });
    </script>
</body>
</html>
