<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ToyStore Wonderland</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50 flex flex-col min-h-screen font-sans text-gray-800">

<header class="bg-white shadow-md sticky top-0 z-50">
    <div class="container mx-auto px-4 py-4 flex justify-between items-center">
        <a href="/ToyStore_Project/public/" class="text-2xl font-black text-indigo-600 tracking-wider flex items-center gap-2">
            <i class="fas fa-cubes"></i> TOYSTORE
        </a>
        
        <?php 
            $cartCount = 0;
            if (isset($_SESSION['cart'])) { 
                $cartCount = array_sum($_SESSION['cart']); 
            }
        ?>

        <nav class="hidden md:flex items-center space-x-6 font-semibold text-gray-600">
            <a href="/ToyStore_Project/public/" class="hover:text-indigo-600 transition duration-300">Home</a>
            <a href="/ToyStore_Project/public/products" class="hover:text-indigo-600 transition duration-300">Products</a>
            
            <a href="/ToyStore_Project/public/cart" class="hover:text-indigo-600 transition duration-300 flex items-center gap-1 relative">
                <i class="fas fa-shopping-cart text-lg"></i> Cart 
                <span class="bg-rose-500 text-white text-xs px-2 py-0.5 rounded-full shadow-sm ml-1"><?php echo $cartCount; ?></span>
            </a>

            <div class="border-l-2 border-gray-200 pl-6 ml-2 flex items-center gap-4">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <span class="text-sm text-gray-500">Hello, <span class="text-indigo-600 font-bold"><?php echo htmlspecialchars($_SESSION['user_name']); ?></span></span>
                    <a href="/ToyStore_Project/public/logout" class="text-sm font-bold text-rose-500 hover:text-white border border-rose-500 hover:bg-rose-500 px-4 py-2 rounded-lg transition duration-300">Logout</a>
                <?php else: ?>
                    <a href="/ToyStore_Project/public/login" class="text-sm font-bold bg-indigo-600 text-white px-5 py-2 rounded-lg hover:bg-indigo-700 shadow-md hover:shadow-lg transition duration-300">Login</a>
                <?php endif; ?>
            </div>
        </nav>

        <button id="mobile-menu-btn" class="md:hidden text-gray-600 hover:text-indigo-600 focus:outline-none text-2xl">
            <i class="fas fa-bars"></i>
        </button>
    </div>

    <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-gray-100 px-4 py-4 space-y-4 shadow-inner">
        <a href="/ToyStore_Project/public/" class="block text-gray-600 hover:text-indigo-600 font-semibold">Home</a>
        <a href="/ToyStore_Project/public/products" class="block text-gray-600 hover:text-indigo-600 font-semibold">Products</a>
        <a href="/ToyStore_Project/public/cart" class="block text-gray-600 hover:text-indigo-600 font-semibold">
            Cart <span class="bg-rose-500 text-white text-xs px-2 py-0.5 rounded-full shadow-sm ml-1"><?php echo $cartCount; ?></span>
        </a>
        
        <div class="border-t border-gray-200 pt-4 mt-2">
            <?php if (isset($_SESSION['user_id'])): ?>
                <p class="text-sm text-gray-500 mb-3">Hello, <span class="text-indigo-600 font-bold"><?php echo htmlspecialchars($_SESSION['user_name']); ?></span></p>
                <a href="/ToyStore_Project/public/logout" class="block w-full text-center text-sm font-bold text-rose-500 border border-rose-500 px-4 py-2 rounded-lg">Logout</a>
            <?php else: ?>
                <a href="/ToyStore_Project/public/login" class="block w-full text-center text-sm font-bold bg-indigo-600 text-white px-5 py-2 rounded-lg">Login</a>
            <?php endif; ?>
        </div>
    </div>
</header>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const btn = document.getElementById('mobile-menu-btn');
        const menu = document.getElementById('mobile-menu');
        const icon = btn.querySelector('i');

        btn.addEventListener('click', () => {
            menu.classList.toggle('hidden');
            // Đổi icon từ bars (hamburger) sang times (dấu X) khi mở
            if (menu.classList.contains('hidden')) {
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            } else {
                icon.classList.remove('fa-bars');
                icon.classList.add('fa-times');
            }
        });
    });
</script>

<main class="container mx-auto px-4 py-8 flex-grow">