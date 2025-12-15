<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Ecobazar - Organic Food &amp; Grocery</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
       <script src="https://cdn.tailwindcss.com?plugins=forms,typography"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&amp;display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet" /></script>
      <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        primary: "#00B207", // Green from the design
                        "primary-dark": "#009906",
                        "background-light": "#F2F2F2",
                        "background-dark": "#1a1a1a",
                        "surface-light": "#FFFFFF",
                        "surface-dark": "#2d2d2d",
                        "text-light": "#1A1A1A",
                        "text-dark": "#E5E5E5",
                        "text-muted": "#808080",
                        "border-light": "#E6E6E6",
                        "border-dark": "#404040",
                    },
                    fontFamily: {
                        display: ["Poppins", "sans-serif"],
                        sans: ["Poppins", "sans-serif"],
                    },
                    borderRadius: {
                        DEFAULT: "0.5rem",
                        'xl': '1rem',
                    },
                    spacing: {
                        '128': '32rem',
                    }
                },
            },
        };
    </script>
        <style>
        body {
            font-family: 'Poppins', sans-serif;
        }

        .hide-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .hide-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
    @livewireStyles
    @livewireScripts
    {{ $styles ?? '' }}
</head>

<body>
  <div class="hidden md:block bg-surface-light dark:bg-surface-dark border-b border-border-light dark:border-border-dark py-2 text-xs text-text-muted">
        <div class="container mx-auto px-4 flex justify-between items-center">
            <div class="flex items-center space-x-2">
                <span class="material-icons-outlined text-sm">location_on</span>
                <span>Store Location: Lincoln- 344, Illinois, Chicago, USA</span>
            </div>
            <div class="flex items-center space-x-6">
                <div class="flex items-center space-x-1 cursor-pointer hover:text-primary">
                    <span>Eng</span>
                    <span class="material-icons-outlined text-sm">expand_more</span>
                </div>
                <div class="flex items-center space-x-1 cursor-pointer hover:text-primary">
                    <span>USD</span>
                    <span class="material-icons-outlined text-sm">expand_more</span>
                </div>
                <div class="h-4 border-r border-border-light dark:border-border-dark"></div>
                <a class="hover:text-primary" href="#">Sign In / Sign Up</a>
            </div>
        </div>
    </div>
    <header class="bg-surface-light dark:bg-surface-dark sticky top-0 z-50 shadow-sm transition-colors duration-300">
        <div class="container mx-auto px-4 py-6">
            <div class="flex items-center justify-between gap-8">
                <a class="flex items-center gap-2 text-2xl font-bold text-text-light dark:text-white" href="#">
                    <span class="material-icons-outlined text-primary text-4xl">eco</span>
                    Ecobazar
                </a>
                <div class="hidden lg:flex flex-1 max-w-xl relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <span class="material-icons-outlined text-text-muted">search</span>
                    </div>
                    <input class="w-full pl-10 pr-24 py-3 rounded-l-lg border border-border-light dark:border-border-dark bg-white dark:bg-surface-dark text-text-light dark:text-text-dark focus:ring-1 focus:ring-primary focus:border-primary" placeholder="Search" type="text" />
                    <button class="absolute right-0 top-0 bottom-0 bg-primary hover:bg-primary-dark text-white font-medium px-6 rounded-r-lg transition-colors">
                        Search
                    </button>
                </div>
                <div class="flex items-center space-x-6">
                    <button class="relative p-2 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-full transition">
                        <span class="material-icons-outlined text-2xl">favorite_border</span>
                    </button>
                    <div class="flex items-center gap-3">
                        <button class="relative p-2 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-full transition">
                            <span class="material-icons-outlined text-2xl">shopping_bag</span>
                            <span class="absolute top-0 right-0 bg-primary text-white text-xs font-bold w-5 h-5 flex items-center justify-center rounded-full border-2 border-white dark:border-surface-dark">2</span>
                        </button>
                        <div class="hidden md:block">
                            <div class="text-xs text-text-muted">Shopping cart:</div>
                            <div class="font-bold text-text-light dark:text-white">$57.00</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <nav class="bg-surface-dark dark:bg-black text-white py-4 hidden md:block">
        <div class="container mx-auto px-4 flex justify-between items-center">
            <ul class="flex space-x-8 text-sm font-medium">
                <li><a class="text-primary hover:text-white transition" href="#">Home</a></li>
                <li class="group relative">
                    <a class="flex items-center gap-1 hover:text-primary transition" href="#">Shop <span class="material-icons-outlined text-sm">expand_more</span></a>
                </li>
                <li class="group relative">
                    <a class="flex items-center gap-1 hover:text-primary transition" href="#">Pages <span class="material-icons-outlined text-sm">expand_more</span></a>
                </li>
                <li class="group relative">
                    <a class="flex items-center gap-1 hover:text-primary transition" href="#">Blog <span class="material-icons-outlined text-sm">expand_more</span></a>
                </li>
                <li><a class="hover:text-primary transition" href="#">About Us</a></li>
                <li><a class="hover:text-primary transition" href="#">Contact Us</a></li>
            </ul>
            <div class="flex items-center gap-2 text-sm">
                <span class="material-icons-outlined">phone</span>
                <span>(219) 555-0114</span>
            </div>
        </div>
    </nav>
    {{$slot ?? ''}}


    {{$script ?? ''}}
        <footer class="bg-surface-dark dark:bg-black text-gray-400 py-16 text-sm">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-8 mb-12">
                <div class="lg:col-span-2">
                    <a class="flex items-center gap-2 text-2xl font-bold text-white mb-6" href="#">
                        <span class="material-icons-outlined text-primary text-3xl">eco</span>
                        Ecobazar
                    </a>
                    <p class="mb-6 max-w-sm">Morbi cursus porttitor enim lobortis molestie. Duis gravida turpis dui, eget bibendum magna congue nec.</p>
                    <div class="flex items-center gap-4">
                        <span class="border-b-2 border-primary text-white font-medium pb-1">(219) 555-0114</span>
                        <span>or</span>
                        <span class="border-b-2 border-primary text-white font-medium pb-1">Proxy@gmail.com</span>
                    </div>
                </div>
                <div>
                    <h4 class="text-white font-medium mb-4">My Account</h4>
                    <ul class="space-y-3">
                        <li><a class="hover:text-white transition" href="#">My Account</a></li>
                        <li><a class="hover:text-white transition" href="#">Order History</a></li>
                        <li><a class="hover:text-white transition" href="#">Shopping Cart</a></li>
                        <li><a class="hover:text-white transition" href="#">Wishlist</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-medium mb-4">Helps</h4>
                    <ul class="space-y-3">
                        <li><a class="hover:text-white transition" href="#">Contact</a></li>
                        <li><a class="hover:text-white transition" href="#">Faqs</a></li>
                        <li><a class="hover:text-white transition" href="#">Terms &amp; Condition</a></li>
                        <li><a class="hover:text-white transition" href="#">Privacy Policy</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-medium mb-4">Proxy</h4>
                    <ul class="space-y-3">
                        <li><a class="hover:text-white transition" href="#">About</a></li>
                        <li><a class="hover:text-white transition" href="#">Shop</a></li>
                        <li><a class="hover:text-white transition" href="#">Product</a></li>
                        <li><a class="hover:text-white transition" href="#">Track Order</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-medium mb-4">Categories</h4>
                    <ul class="space-y-3">
                        <li><a class="hover:text-white transition" href="#">Fruit &amp; Vegetables</a></li>
                        <li><a class="hover:text-white transition" href="#">Meat &amp; Fish</a></li>
                        <li><a class="hover:text-white transition" href="#">Bread &amp; Bakery</a></li>
                        <li><a class="hover:text-white transition" href="#">Beauty &amp; Health</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
                <p>Ecobazar eCommerce © 2021. All Rights Reserved</p>
                <div class="flex gap-2 items-center">
                    <div class="h-6 w-10 bg-white rounded flex items-center justify-center"><span class="text-xs font-bold text-black">Pay</span></div>
                    <div class="h-6 w-10 bg-white rounded flex items-center justify-center"><span class="text-xs font-bold text-blue-800">VISA</span></div>
                    <div class="h-6 w-10 bg-white rounded flex items-center justify-center"><span class="text-xs font-bold text-red-600">MC</span></div>
                    <div class="h-6 w-10 bg-white rounded flex items-center justify-center"><span class="text-xs font-bold text-black">Sec</span></div>
                </div>
            </div>
        </div>
    </footer>
</body>

</html>