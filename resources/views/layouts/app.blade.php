<!-- resources/views/layouts/app.blade.php -->
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'POS System')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .product-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px -8px rgba(0, 0, 0, 0.15);
        }

        .product-card img {
            transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .product-card:hover img {
            transform: scale(1.08);
        }

        .category-btn {
            transition: all 0.2s ease-in-out;
        }

        .category-btn.active {
            background: #14b8a6;
            color: white;
            box-shadow: 0 2px 8px rgba(20, 184, 166, 0.3);
        }

        .category-btn:hover:not(.active) {
            background: #f1f5f9;
        }

        .add-btn {
            transition: all 0.3s ease;
        }

        .add-btn:hover:not(:disabled) {
            background: #0d9488;
            transform: translateY(-1px);
        }

        .add-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .low-stock-badge {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }

        @keyframes pulse {
            0%, 100% {
                opacity: 1;
            }
            50% {
                opacity: .85;
            }
        }

        .cart-button {
            animation: slideInRight 0.4s ease-out;
        }

        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        .cart-badge {
            animation: bounce 0.5s ease;
        }

        @keyframes bounce {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.2);
            }
        }
    </style>

    @stack('styles')
</head>
<body class="bg-gray-100">
    @yield('content')

    @stack('scripts')


   {{--  <div id="sideMenu" class="fixed inset-0 bg-black/50 z-50 hidden opacity-0 transition-opacity duration-300">
        <div id="menuPanel" class="absolute right-0 top-0 h-full w-80 bg-white shadow-2xl transform translate-x-full transition-transform duration-300">
            <div class="p-6">
                <div class="flex items-center justify-between mb-8 border-b pb-4">
                    <h3 class="text-xl font-bold text-gray-800">Menu</h3>
                    <button id="closeMenuBtn" class="p-2 hover:bg-gray-100 rounded-full transition-colors">
                        <svg class="w-6 h-6 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <nav class="space-y-2">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-teal-50 text-gray-700 hover:text-teal-600 transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12h18M3 6h18M3 18h18"></path>
                        </svg>
                        <span class="font-semibold">Catalog</span>
                    </a>

                    <a href="{{ route('reports.daily') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-teal-50 text-gray-700 hover:text-teal-600 transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2a4 4 0 10-8 0v2"></path>
                        </svg>
                        <span class="font-semibold">Daily Reports</span>
                    </a>

                    <div class="border-t border-gray-100 my-4"></div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-red-50 text-red-600 transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7"></path>
                            </svg>
                            <span class="font-semibold">Logout / End Shift</span>
                        </button>
                    </form>
                </nav>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const openBtn = document.getElementById('openMenuBtn');
            const closeBtn = document.getElementById('closeMenuBtn');
            const sideMenu = document.getElementById('sideMenu');
            const menuPanel = document.getElementById('menuPanel');

            function openMenu() {
                sideMenu.classList.remove('hidden');
                setTimeout(() => {
                    sideMenu.classList.add('opacity-100');
                    menuPanel.classList.remove('translate-x-full');
                }, 10);
            }

            function closeMenu() {
                sideMenu.classList.remove('opacity-100');
                menuPanel.classList.add('translate-x-full');
                setTimeout(() => {
                    sideMenu.classList.add('hidden');
                }, 300);
            }

            if(openBtn) openBtn.addEventListener('click', openMenu);
            if(closeBtn) closeBtn.addEventListener('click', closeMenu);

            // Fermer en cliquant sur l'arrière-plan
            sideMenu.addEventListener('click', (e) => {
                if (e.target === sideMenu) closeMenu();
            });
        });
    </script> --}}
</body>
</html>
