<?php
// index.php
require_once 'config.php';

$database = new Database();
$db = $database->getConnection();

// Fetch categories
$category_query = "SELECT * FROM categories ORDER BY name";
$category_stmt = $db->prepare($category_query);
$category_stmt->execute();
$categories = $category_stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch products
$product_query = "SELECT p.*, c.name as category_name, c.slug as category_slug 
                  FROM products p 
                  LEFT JOIN categories c ON p.category_id = c.id 
                  WHERE p.is_active = 1 
                  ORDER BY p.created_at DESC";
$product_stmt = $db->prepare($product_query);
$product_stmt->execute();
$products = $product_stmt->fetchAll(PDO::FETCH_ASSOC);

// Get cart count
$cart_count = 0;
if (isLoggedIn()) {
    $cart_query = "SELECT SUM(quantity) as total FROM cart WHERE user_id = ?";
    $cart_stmt = $db->prepare($cart_query);
    $cart_stmt->execute([$_SESSION['user_id']]);
    $cart_result = $cart_stmt->fetch(PDO::FETCH_ASSOC);
    $cart_count = $cart_result['total'] ?? 0;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RC & RK Bakery Shop</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Poppins:wght@300;400;600&display=swap');
        
        :root {
            --primary-color: #f5b700;
            --secondary-color: #584b42;
            --accent-color: #ff6b6b;
            --light-color: #f8f4f0;
            --dark-color: #2a2829;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--light-color);
            color: var(--dark-color);
        }
        
        h1, h2, h3 {
            font-family: 'Playfair Display', serif;
        }
        
        .logo-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        
        .logo-main {
            font-family: 'Playfair Display', serif;
            font-size: 3.5rem;
            font-weight: 700;
            color: var(--secondary-color);
            position: relative;
            display: inline-block;
        }
        
        .logo-main::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), var(--accent-color));
            border-radius: 2px;
        }
        
        .logo-sub {
            font-family: 'Poppins', sans-serif;
            font-size: 1rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--secondary-color);
            margin-top: -10px;
        }
        
        .hero-image {
            height: 500px;
            background-size: cover;
            background-position: center;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .product-card {
            transition: transform 0.3s ease;
            background-color: white;
            overflow: hidden;
        }
        
        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        
        .product-image {
            height: 200px;
            object-fit: cover;
            width: 100%;
        }
        
        @media (max-width: 768px) {
            .logo-main {
                font-size: 2.5rem;
            }
            
            .hero-image {
                height: 300px;
            }
        }
    </style>
</head>
<body class="min-h-screen">
    <!-- Header -->
    <header class="bg-white shadow-md py-4 sticky top-0 z-50">
        <div class="container mx-auto px-4 flex justify-between items-center">
            <div class="logo-container">
                <div class="logo-main">RC & RK</div>
                <div class="logo-sub">Bakery Shop</div>
            </div>
            
            <nav class="hidden md:block">
                <ul class="flex space-x-8">
                    <li><a href="#home" class="font-medium hover:text-yellow-600 transition">Home</a></li>
                    <li><a href="#menu" class="font-medium hover:text-yellow-600 transition">Menu</a></li>
                    <li><a href="#about" class="font-medium hover:text-yellow-600 transition">About Us</a></li>
                    <li><a href="#contact" class="font-medium hover:text-yellow-600 transition">Contact</a></li>
                    <?php if (isLoggedIn()): ?>
                        <li><a href="dashboard.php" class="font-medium hover:text-yellow-600 transition">Dashboard</a></li>
                        <li><a href="logout.php" class="font-medium hover:text-yellow-600 transition">Logout</a></li>
                    <?php else: ?>
                        <li><a href="login.php" class="font-medium hover:text-yellow-600 transition">Login</a></li>
                    <?php endif; ?>
                </ul>
            </nav>

            <div class="flex items-center space-x-4">
                <button class="relative" id="cartBtn">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                    <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center" id="cartCount"><?php echo $cart_count; ?></span>
                </button>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section id="home" class="hero-image mb-16" style="background-image: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/dfeb4ded-e346-4e57-8d63-c31d71428566.png');">
        <div class="text-center px-4">
            <h1 class="text-4xl md:text-6xl font-bold text-white mb-4">Fresh Baked Goodness</h1>
            <p class="text-xl text-white mb-8 max-w-2xl mx-auto">Artisanal breads, decadent pastries, and custom cakes made with love</p>
            <a href="#menu" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-3 px-8 rounded-full transition inline-block">View Menu</a>
        </div>
    </section>

    <!-- Featured Section -->
    <section class="container mx-auto px-4 mb-16">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white rounded-lg p-6 shadow-md text-center">
                <div class="h-16 mb-4 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-yellow-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </div>
                <h3 class="text-xl font-bold mb-2">Premium Ingredients</h3>
                <p class="text-gray-600">We source only the highest quality ingredients for our baked goods</p>
            </div>
            
            <div class="bg-white rounded-lg p-6 shadow-md text-center">
                <div class="h-16 mb-4 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-yellow-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h3 class="text-xl font-bold mb-2">Fresh Daily</h3>
                <p class="text-gray-600">Everything is baked fresh each morning for optimal taste and texture</p>
            </div>
            
            <div class="bg-white rounded-lg p-6 shadow-md text-center">
                <div class="h-16 mb-4 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-yellow-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z" />
                    </svg>
                </div>
                <h3 class="text-xl font-bold mb-2">Free Delivery</h3>
                <p class="text-gray-600">Free delivery on orders over ₹300 within city limits</p>
            </div>
        </div>
    </section>

    <!-- Menu Section -->
    <section id="menu" class="container mx-auto px-4 mb-16">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold mb-4">Our Menu</h2>
            <div class="max-w-2xl mx-auto">
                <p class="text-gray-600">Browse our selection of freshly baked goods. We offer gluten-free and vegan options - just ask!</p>
            </div>
        </div>
        
        <div class="flex justify-center mb-8">
            <div class="flex flex-wrap justify-center gap-2">
                <button class="filter-btn px-4 py-2 rounded-full bg-yellow-500 text-white" data-category="all">All Items</button>
                <?php foreach ($categories as $category): ?>
                    <button class="filter-btn px-4 py-2 rounded-full bg-gray-200 hover:bg-yellow-500 hover:text-white" data-category="<?php echo $category['slug']; ?>">
                        <?php echo $category['name']; ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8" id="productsContainer">
            <?php foreach ($products as $product): ?>
                <div class="product-card rounded-lg shadow-md overflow-hidden" data-category="<?php echo $product['category_slug']; ?>">
                    <div class="relative">
                        <img src="<?php 
    $imageUrl = '';
    if (empty($product['image'])) {
        $imageUrl = 'images/no-image-placeholder.jpg';
    } elseif (filter_var($product['image'], FILTER_VALIDATE_URL)) {
        // It's a full URL (like Google Storage)
        $imageUrl = $product['image'];
    } elseif (strpos($product['image'], 'uploads/') === 0) {
        // Already starts with uploads/
        $imageUrl = $product['image'];
    } else {
        // Just a filename, add uploads/ prefix
        $imageUrl = 'uploads/' . $product['image'];
    }
    echo htmlspecialchars($imageUrl);
?>" 
     alt="<?php echo htmlspecialchars($product['name']); ?>" 
     class="product-image">

                        <?php if (isLoggedIn()): ?>
                            <button class="absolute top-3 right-3 bg-white p-2 rounded-full shadow-md hover:bg-yellow-500 hover:text-white transition add-to-cart-btn" data-id="<?php echo $product['id']; ?>">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H6.28l-.31-1.243A1 1 0 005 1H3zM16 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM6.5 18a1.5 1.5 0 100-3 1.5 1.5 0 000 3z" />
                                </svg>
                            </button>
                        <?php endif; ?>
                    </div>
                    <div class="p-4">
                        <h3 class="font-bold text-lg mb-2"><?php echo htmlspecialchars($product['name']); ?></h3>
                        <p class="text-gray-600 text-sm mb-4"><?php echo htmlspecialchars($product['description']); ?></p>
                        <div class="flex justify-between items-center">
                            <span class="font-bold text-yellow-600"><?php echo formatPrice($product['price']); ?></span>
                            <?php if (!isLoggedIn()): ?>
                                <a href="login.php" class="bg-yellow-500 hover:bg-yellow-600 text-white text-sm py-1 px-3 rounded-full transition">Login to Order</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="bg-gray-50 py-16 mb-16">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row items-center gap-12">
                <div class="md:w-1/2">
                    <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/95d8e20b-1af0-4860-9aee-094466818d49.png" alt="RC & RK Bakery shop interior" class="rounded-lg shadow-lg w-full">
                </div>
                
                <div class="md:w-1/2">
                    <h2 class="text-3xl font-bold mb-6">Our Story</h2>
                    <p class="text-gray-600 mb-4">Founded in 2025 by two friends Rangpara Chitrak and Rathod Kevin, RC & RK Bakery Shop brings fresh, artisanal baked goods to Amreli with love and dedication.</p>
                    <p class="text-gray-600 mb-4">What started as a small shop near the bus stand has grown into a beloved local institution while maintaining its commitment to quality, craftsmanship, and customer service.</p>
                    <p class="text-gray-600 mb-6">Every item in our bakery is made by hand following time-honored techniques - we wouldn't have it any other way.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="container mx-auto px-4 mb-16">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold mb-4">What Our Customers Say</h2>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white rounded-lg p-6 shadow-md">
                <div class="flex items-center mb-4">
                    <img src="munir_shekh.jpg" alt="Happy customer munir smiling while holding bakery box" class="rounded-full w-12 h-12 object-cover">
                    <div class="ml-4">
                        <h4 class="font-bold">Munir Shekh</h4>
                        <div class="flex text-yellow-400">
                            <span>★</span>
                            <span>★</span>
                            <span>★</span>
                            <span>★</span>
                            <span>★</span>
                        </div>
                    </div>
                </div>
                <p class="text-gray-600">"The croissants are absolutely heavenly! Flaky, buttery perfection every single time. I've tried many bakeries and RC & RK is simply the best."</p>
            </div>
            
            <div class="bg-white rounded-lg p-6 shadow-md">
                <div class="flex items-center mb-4">
                    <img src="keval_siddhpura.jpg" alt="Satisfied customer keval enjoying coffee with bakery item" class="rounded-full w-12 h-12 object-cover">
                    <div class="ml-4">
                        <h4 class="font-bold">Keval Siddhpura</h4>
                        <div class="flex text-yellow-400">
                            <span>★</span>
                            <span>★</span>
                            <span>★</span>
                            <span>★</span>
                            <span>★</span>
                        </div>
                    </div>
                </div>
                <p class="text-gray-600">"I order their celebration cakes for all family events. Not only do they look beautiful, but they taste amazing. The red velvet is my favorite!"</p>
            </div>
            
            <div class="bg-white rounded-lg p-6 shadow-md">
                <div class="flex items-center mb-4">
                    <img src="tushar_vaghela.jpg" alt="Regular customer tushar selecting bakery items" class="rounded-full w-12 h-12 object-cover">
                    <div class="ml-4">
                        <h4 class="font-bold">Tushar vaghela</h4>
                        <div class="flex text-yellow-400">
                            <span>★</span>
                            <span>★</span>
                            <span>★</span>
                            <span>★</span>
                            <span>★</span>
                        </div>
                    </div>
                </div>
                <p class="text-gray-600">"As someone with gluten sensitivity, I'm so grateful they offer celiac-safe options that actually taste good. The almond flour cookies are divine!"</p>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="bg-white py-16 mb-16">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto">
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-bold mb-4">Get in Touch</h2>
                    <p class="text-gray-600">Have questions about our menu or want to place a custom order? Reach out to us!</p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                    <div>
                        <h3 class="text-xl font-bold mb-4">Contact Information</h3>
                        <div class="space-y-4">
                            <div class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-yellow-500 mt-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                                <div class="ml-4">
                                    <h4 class="font-bold">Phone</h4>
                                    <p class="text-gray-600">+91 8866013076</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-yellow-500 mt-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                                <div class="ml-4">
                                    <h4 class="font-bold">Email</h4>
                                    <p class="text-gray-600">orders@rcrkbakery.com</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-yellow-500 mt-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <div class="ml-4">
                                    <h4 class="font-bold">Location</h4>
                                    <p class="text-gray-600">12/New Bus Stand Shop, Amreli, Gujarat 365601</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-yellow-500 mt-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <div class="ml-4">
                                    <h4 class="font-bold">Hours</h4>
                                    <p class="text-gray-600">Monday-Saturday: 8:00 AM - 8:00 PM<br>Sunday: 9:00 AM - 5:00 PM</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div>
                        <h3 class="text-xl font-bold mb-4">Send us a Message</h3>
                        <form action="contact_handler.php" method="POST" class="space-y-4">
                            <div>
                                <label for="name" class="block text-gray-700 mb-2">Your Name</label>
                                <input type="text" id="name" name="name" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500">
                            </div>
                            
                            <div>
                                <label for="email" class="block text-gray-700 mb-2">Email Address</label>
                                <input type="email" id="email" name="email" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500">
                            </div>
                            
                            <div>
                                <label for="phone" class="block text-gray-700 mb-2">Phone Number</label>
                                <input type="tel" id="phone" name="phone" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500">
                            </div>
                            
                            <div>
                                <label for="message" class="block text-gray-700 mb-2">Message</label>
                                <textarea id="message" name="message" rows="4" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500"></textarea>
                            </div>
                            
                            <button type="submit" class="w-full bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-3 px-4 rounded-full transition">Send Message</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12">
                <div>
                    <div class="logo-container mb-4">
                        <div class="logo-main text-white">RC & RK</div>
                        <div class="logo-sub text-gray-300">Bakery Shop</div>
                    </div>
                    <p class="text-gray-400 mb-4">Bringing fresh baked joy to Amreli since 2025.</p>
                </div>
                
                <div>
                    <h3 class="text-xl font-bold mb-4">Quick Links</h3>
                    <ul class="space-y-2">
                        <li><a href="#home" class="text-gray-400 hover:text-white transition">Home</a></li>
                        <li><a href="#menu" class="text-gray-400 hover:text-white transition">Menu</a></li>
                        <li><a href="#about" class="text-gray-400 hover:text-white transition">About Us</a></li>
                        <li><a href="#contact" class="text-gray-400 hover:text-white transition">Contact</a></li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="text-xl font-bold mb-4">Categories</h3>
                    <ul class="space-y-2">
                        <?php foreach ($categories as $category): ?>
                            <li><a href="#" class="text-gray-400 hover:text-white transition" data-category="<?php echo $category['slug']; ?>"><?php echo $category['name']; ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                
                <div>
                    <h3 class="text-xl font-bold mb-4">Newsletter</h3>
                    <p class="text-gray-400 mb-4">Subscribe to our newsletter for weekly specials and updates!</p>
                    <form action="newsletter.php" method="POST" class="flex">
                        <input type="email" name="email" placeholder="Your email" required class="px-4 py-2 rounded-l-lg w-full text-gray-800 focus:outline-none">
                        <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-r-lg transition">Subscribe</button>
                    </form>
                </div>
            </div>
            
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
                <p>© 2025 RC & RK Bakery Shop. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Cart Modal -->
    <div class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden" id="cartModal">
        <div class="absolute right-0 top-0 h-full bg-white w-full max-w-md overflow-y-auto">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-2xl font-bold">Your Cart</h3>
                    <button id="closeCartModal" class="text-gray-500 hover:text-gray-700">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                
                <div class="space-y-4 mb-8" id="cartItems">
                    <!-- Cart items will be loaded here via AJAX -->
                </div>
                
                <div class="border-t border-gray-200 pt-4 mb-4">
                     <div class="flex justify-between mb-2">
                        <span class="font-medium">Subtotal</span>
                        <span id="cartSubtotal">₹0</span>
                    </div>
                    <div class="flex justify-between mb-2">
                        <span class="font-medium">Delivery</span>
                        <span id="deliveryFee">₹50</span>
                    </div>
                    <div class="flex justify-between mb-4 font-bold">
                        <span>Total</span>
                        <span id="cartTotal">₹50</span>
                    </div>
                </div>
                
                <button id="checkoutBtn" class="w-full bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-3 px-4 rounded-full transition">Proceed to Checkout</button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Filter products
            document.querySelectorAll('.filter-btn').forEach(button => {
                button.addEventListener('click', function() {
                    // Remove active class from all buttons
                    document.querySelectorAll('.filter-btn').forEach(btn => {
                        btn.classList.remove('bg-yellow-500', 'text-white');
                        btn.classList.add('bg-gray-200', 'hover:bg-yellow-500');
                    });
                    
                    // Add active class to clicked button
                    this.classList.remove('bg-gray-200', 'hover:bg-yellow-500');
                    this.classList.add('bg-yellow-500', 'text-white');
                    
                    const category = this.getAttribute('data-category');
                    filterProducts(category);
                });
            });

            function filterProducts(category) {
                const products = document.querySelectorAll('.product-card');
                products.forEach(product => {
                    if (category === 'all' || product.getAttribute('data-category') === category) {
                        product.style.display = 'block';
                    } else {
                        product.style.display = 'none';
                    }
                });
            }

            // Add to cart functionality
            document.querySelectorAll('.add-to-cart-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const productId = this.getAttribute('data-id');
                    addToCart(productId);
                });
            });

            function addToCart(productId) {
                fetch('cart_handler.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `action=add&product_id=${productId}`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('cartCount').textContent = data.cart_count;
                        showNotification('Added to cart!', 'success');
                    } else {
                        showNotification(data.message || 'Error adding to cart', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification('Error adding to cart', 'error');
                });
            }

            function showNotification(message, type) {
                const notification = document.createElement('div');
                notification.className = `fixed top-20 right-4 px-4 py-2 rounded-lg shadow-lg flex items-center z-50 ${type === 'success' ? 'bg-green-500' : 'bg-red-500'} text-white`;
                notification.textContent = message;
                
                document.body.appendChild(notification);
                
                setTimeout(() => {
                    notification.remove();
                }, 3000);
            }

            // Cart modal
            const cartBtn = document.getElementById('cartBtn');
            const cartModal = document.getElementById('cartModal');
            const closeCartModal = document.getElementById('closeCartModal');

            cartBtn.addEventListener('click', function() {
                loadCart();
                cartModal.classList.remove('hidden');
            });

            closeCartModal.addEventListener('click', function() {
                cartModal.classList.add('hidden');
            });

            cartModal.addEventListener('click', function(e) {
                if (e.target === cartModal) {
                    cartModal.classList.add('hidden');
                }
            });

            function loadCart() {
                fetch('cart_handler.php?action=get')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        displayCartItems(data.items, data.subtotal, data.total);
                    }
                });
            }

            function displayCartItems(items, subtotal, total) {
                const cartItems = document.getElementById('cartItems');
                cartItems.innerHTML = '';

                if (items.length === 0) {
                    cartItems.innerHTML = '<div class="text-center py-8"><p class="text-gray-600">Your cart is empty</p></div>';
                } else {
                    items.forEach(item => {
                        const cartItem = document.createElement('div');
                        cartItem.className = 'flex justify-between items-center border-b border-gray-200 py-4';
                        cartItem.innerHTML = `
                            <div class="flex items-center">
                                <img src="./uploads/${item.image}" alt="${item.name}" class="w-16 h-16 object-cover rounded">
                                <div class="ml-4">
                                    <h4 class="font-medium">${item.name}</h4>
                                    <div class="text-sm text-gray-600">₹${item.price} x ${item.quantity}</div>
                                </div>
                            </div>
                            <div class="flex items-center">
                                <div class="font-bold mr-4">₹${(item.price * item.quantity).toFixed(2)}</div>
                                <button class="remove-from-cart text-red-500 hover:text-red-700" data-id="${item.product_id}">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                            </div>
                        `;
                        cartItems.appendChild(cartItem);
                    });

                    // Add remove functionality
                    document.querySelectorAll('.remove-from-cart').forEach(button => {
                        button.addEventListener('click', function() {
                            const productId = this.getAttribute('data-id');
                            removeFromCart(productId);
                        });
                    });
                }

                document.getElementById('cartSubtotal').textContent = `₹${subtotal.toFixed(2)}`;
                document.getElementById('cartTotal').textContent = `₹${total.toFixed(2)}`;
            }

            function removeFromCart(productId) {
                fetch('cart_handler.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `action=remove&product_id=${productId}`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('cartCount').textContent = data.cart_count;
                        loadCart(); // Reload cart
                    }
                });
            }

            // Checkout
            document.getElementById('checkoutBtn').addEventListener('click', function() {
                window.location.href = 'checkout.php';
            });
        });
    </script>
</body>
</html>
